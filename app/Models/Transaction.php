<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'transaction_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'date_nusraw_puchal' => 'date',
        'date_nusraw_mrur' => 'date',
        'date_nusraw_gumrg' => 'date',
        'passport_issue_date' => 'date',
        'user_edit_date' => 'datetime',
        'inspected_at' => 'datetime',
        'audited_at' => 'datetime',
        'paid_at' => 'datetime',
        'booklet_completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'is_inspected' => 'boolean',
        'is_audited' => 'boolean',
        'is_paid' => 'boolean',
        'is_booklet_completed' => 'boolean',
        'is_pledge_completed' => 'boolean',
        'is_printed' => 'boolean',
        'is_cancelled' => 'boolean',
        'is_returned' => 'boolean',
        'is_bus' => 'boolean',
        'is_booklet_lost' => 'boolean',
        'has_guarantor' => 'boolean',
        'is_guarantor_pledge' => 'boolean',
        'lost_letter_date' => 'date',
        'guarantor_passport_issue_date' => 'date',
    ];

    public function getIsCancelledAttribute(): bool
    {
        return (bool)($this->attributes['is_cancelled'] ?? false) || !is_null($this->cancelled_at);
    }

    public function parentTransaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'parent_transaction_id');
    }

    public function relatedTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'parent_transaction_id');
    }

    /**
     * Get the primary companion transaction (Booklet <-> Pledge)
     */
    public function getLinkedPledgeOrParent(bool $withTrashed = false): ?Transaction
    {
        if (in_array((int)$this->transaction_type_id, [1, 2])) {
            $query = $this->relatedTransactions();
            if ($withTrashed) {
                $query = $query->withTrashed();
            } else {
                $found = $this->relatedTransactions->where('transaction_type_id', 6)->sortBy('is_guarantor_pledge')->first();
                if ($found) return $found;
            }
            return $query->where('transaction_type_id', 6)->orderBy('is_guarantor_pledge')->first();
        }
        if ((int)$this->transaction_type_id === 6 && $this->parent_transaction_id) {
            if ($withTrashed) {
                return Transaction::withTrashed()->find($this->parent_transaction_id);
            }
            return $this->parentTransaction;
        }
        return null;
    }

    /**
     * Get ALL linked companion transactions (Booklet <-> Normal Pledge + Guarantor Pledge).
     */
    public function getLinkedCompanions(bool $withTrashed = false): \Illuminate\Support\Collection
    {
        if (in_array((int)$this->transaction_type_id, [1, 2])) {
            $query = $this->relatedTransactions();
            if ($withTrashed) {
                $query = $query->withTrashed();
            }
            return $query->where('transaction_type_id', 6)->orderBy('is_guarantor_pledge')->get();
        }
        if ((int)$this->transaction_type_id === 6 && $this->parent_transaction_id) {
            $parent = $withTrashed
                ? Transaction::withTrashed()->find($this->parent_transaction_id)
                : $this->parentTransaction;
            if (!$parent) {
                return collect();
            }
            $siblingsQuery = $parent->relatedTransactions();
            if ($withTrashed) {
                $siblingsQuery = $siblingsQuery->withTrashed();
            }
            $siblings = $siblingsQuery->where('transaction_type_id', 6)
                ->where('id', '!=', $this->id)
                ->get();
            return collect([$parent])->merge($siblings);
        }
        return collect();
    }

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('tx_excluded_by_newer_ids');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('tx_excluded_by_newer_ids');
        });
    }

    /**
     * Compute IDs of expired/booklet transactions that already have a newer non-cancelled transaction
     * (O(N) cached hash-map lookup — avoids O(N^2) correlated NOT EXISTS scans on SQLite).
     */
    public static function getExcludedByNewerIds(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('tx_excluded_by_newer_ids', 60, function () {
            $rows = \Illuminate\Support\Facades\DB::table('transactions')
                ->whereNull('deleted_at')
                ->whereNull('cancelled_at')
                ->select('id', 'transaction_type_id', 'end_date', 'parent_transaction_id', 'plate_number', 'chassis_number', 'booklet_number', 'phone_number')
                ->orderBy('id')
                ->get();

            $maxIdByPlate = [];
            $maxIdByNormPlate = [];
            $maxIdByChassis = [];
            $maxIdByBooklet = [];
            $maxIdByPhone = [];
            $parentIdsWithNewer = [];

            $normalizePlate = static function (?string $p): string {
                $p = strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim((string)$p)));
                if ($p === '' || $p === '-') return '';
                if (strlen($p) > 4 && preg_match('/^(21|22|23|24)(.+)$/', $p, $m)) {
                    return $m[2];
                }
                return $p;
            };

            foreach ($rows as $r) {
                $id = (int)$r->id;
                if (!empty($r->parent_transaction_id)) {
                    $parentIdsWithNewer[(int)$r->parent_transaction_id] = true;
                }
                $plate = strtoupper(trim((string)($r->plate_number ?? '')));
                if ($plate !== '' && $plate !== '-') {
                    $maxIdByPlate[$plate] = $id;
                    $np = $normalizePlate($plate);
                    if ($np !== '') {
                        $maxIdByNormPlate[$np] = $id;
                    }
                }
                $chassis = strtoupper(trim((string)($r->chassis_number ?? '')));
                if ($chassis !== '' && $chassis !== '-') {
                    $maxIdByChassis[$chassis] = $id;
                }
                $booklet = trim((string)($r->booklet_number ?? ''));
                if ($booklet !== '' && $booklet !== '-') {
                    $maxIdByBooklet[$booklet] = $id;
                }
                $phone = trim((string)($r->phone_number ?? ''));
                if ($phone !== '' && $phone !== '-') {
                    $maxIdByPhone[$phone] = $id;
                }
            }

            $excluded = [];
            $bookletTypes = [1, 2, 3, 4, 7];
            foreach ($rows as $r) {
                if (!in_array((int)$r->transaction_type_id, $bookletTypes, true) || empty($r->end_date)) {
                    continue;
                }
                $id = (int)$r->id;
                if (isset($parentIdsWithNewer[$id])) {
                    $excluded[] = $id;
                    continue;
                }
                $plate = strtoupper(trim((string)($r->plate_number ?? '')));
                if ($plate !== '' && $plate !== '-') {
                    if (($maxIdByPlate[$plate] ?? 0) > $id) {
                        $excluded[] = $id;
                        continue;
                    }
                    $np = $normalizePlate($plate);
                    if ($np !== '' && ($maxIdByNormPlate[$np] ?? 0) > $id) {
                        $excluded[] = $id;
                        continue;
                    }
                }
                $booklet = trim((string)($r->booklet_number ?? ''));
                if ($booklet !== '' && $booklet !== '-' && ($maxIdByBooklet[$booklet] ?? 0) > $id) {
                    $excluded[] = $id;
                    continue;
                }
                $chassis = strtoupper(trim((string)($r->chassis_number ?? '')));
                if ($chassis !== '' && $chassis !== '-') {
                    if (($maxIdByChassis[$chassis] ?? 0) > $id) {
                        $excluded[] = $id;
                        continue;
                    }
                } else {
                    $phone = trim((string)($r->phone_number ?? ''));
                    if ($phone !== '' && $phone !== '-' && ($maxIdByPhone[$phone] ?? 0) > $id) {
                        $excluded[] = $id;
                        continue;
                    }
                }
            }

            return $excluded;
        });
    }

    /**
     * Scope to exclude transactions that already have a newer non-cancelled transaction.
     */
    public function scopeWhereNoNewerTransaction($query)
    {
        $excludedIds = static::getExcludedByNewerIds();
        if (empty($excludedIds)) {
            return $query;
        }
        foreach (array_chunk($excludedIds, 500) as $chunk) {
            $query->whereNotIn('transactions.id', $chunk);
        }
        return $query;
    }

    /**
     * Scope to exclude attached companion pledges (Type 6 with a parent transaction) from general lists.
     */
    public function scopeWithoutCompanionPledges($query)
    {
        return $query->where(function ($sub) {
            $sub->where('transaction_type_id', '!=', 6)
                ->orWhereNull('parent_transaction_id');
        });
    }

    /**
     * Get the guarantor pledge if this is a Type 1 booklet (or sibling guarantor pledge).
     */
    public function getLinkedGuarantorPledge(bool $withTrashed = false): ?Transaction
    {
        if (in_array((int)$this->transaction_type_id, [1, 2])) {
            $query = $this->relatedTransactions();
            if ($withTrashed) {
                $query = $query->withTrashed();
            }
            return $query->where('transaction_type_id', 6)->where('is_guarantor_pledge', true)->first();
        }
        if ((int)$this->transaction_type_id === 6 && $this->is_guarantor_pledge) {
            return $this;
        }
        if ((int)$this->transaction_type_id === 6 && !$this->is_guarantor_pledge && $this->parent_transaction_id) {
            $query = Transaction::where('parent_transaction_id', $this->parent_transaction_id)
                ->where('transaction_type_id', 6)
                ->where('is_guarantor_pledge', true);
            if ($withTrashed) {
                $query = $query->withTrashed();
            }
            return $query->first();
        }
        return null;
    }

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by_user_id');
    }



    public function trafficDirectorate(): BelongsTo
    {
        return $this->belongsTo(TrafficDirectorate::class, 'traffic_directorate_id');
    }

    public function director(): BelongsTo
    {
        return $this->belongsTo(Director::class, 'director_id');
    }

    public function transactionType(): BelongsTo
    {
        return $this->belongsTo(TransactionType::class, 'transaction_type_id');
    }

    public function plateType(): BelongsTo
    {
        return $this->belongsTo(PlateType::class, 'plate_type_id');
    }

    public function carMake(): BelongsTo
    {
        return $this->belongsTo(CarMake::class, 'car_make_id');
    }

    public function carColor(): BelongsTo
    {
        return $this->belongsTo(CarColor::class, 'car_color_id');
    }

    public function bookletNotices(): HasMany
    {
        return $this->hasMany(BookletNotice::class, 'transaction_id');
    }

    public function latestBookletNotice(): HasOne
    {
        return $this->hasOne(BookletNotice::class, 'transaction_id')->latestOfMany();
    }

    public function canBeEditedByDataEntry(): bool
    {
        if ($this->is_returned) {
            return true;
        }
        return !$this->is_inspected && !$this->is_audited && !$this->is_paid && !$this->is_booklet_completed && !$this->is_cancelled && !$this->is_submitted;
    }

    /**
     * Check if the transaction can be edited by the given user based on workflow stages.
     * Rule: Data Entry and Inspector can edit at all stages before Audit (and subsequent stages).
     * Once Audit or any later stage is completed, edit authority belongs strictly to Admin.
     */
    public function canBeEditedByUser($user = null): bool
    {
        $user = $user ?? auth()->user();
        if (!$user) return false;
        if ($this->is_cancelled) return false;

        // 1. Admin can edit at any non-cancelled stage (financial/official numbers remain protected after Audit)
        if ($user->isAdmin()) {
            return true;
        }

        // 2. Once Audit or any subsequent stage is completed, edit authority moves strictly to Admin
        $hasPassedAuditOrLater = ($this->is_audited || $this->is_paid || $this->is_booklet_completed || $this->is_submitted);
        if ($hasPassedAuditOrLater) {
            return false;
        }

        // 3. Before Audit (whether in Data Entry, Inspection, or Returned):
        //    Both Data Entry and Inspector/Estimator (as well as Auditor / explicit edit permission) can edit.
        if ($this->is_returned) {
            return true;
        }

        return in_array($user->role, ['data_entry', 'inspector', 'auditor'])
            || $user->hasPermission('transactions.create')
            || $user->hasPermission('transactions.inspect')
            || $user->hasPermission('transactions.edit');
    }

    /**
     * Check if transaction type requires Booklet Printing (چاپی دەفتەر).
     * Types requiring Booklet Print:
     * 1: دەرهێنانی دەفتەر (New Booklet Issue)
     * 2: تازەکردنەوەی دەفتەر (Booklet Renewal)
     * 3: ناوگۆڕینی دەفتەر (Name Change)
     * 4: دەفتەر گۆڕین (Booklet Replacement)
     * 7: ناوگۆڕین و دەفتەرگۆڕین (Name & Booklet Change)
     */
    public function requiresBooklet(): bool
    {
        if (in_array((int)$this->transaction_type_id, [1, 2, 3, 4, 7])) {
            return true;
        }

        if ($this->transactionType) {
            $name = $this->transactionType->name_kurdish;
            if (str_contains($name, 'دەرهێنان') || 
                str_contains($name, 'تازە') || str_contains($name, 'تازه') ||
                str_contains($name, 'ناوگۆڕین') || 
                str_contains($name, 'دەفتەر گۆڕین') || str_contains($name, 'دەفتەرگۆڕین')) {
                return true;
            }
        }

        return false;
    }

    public function isFullBookletForm(): bool
    {
        return $this->requiresBooklet();
    }

    public function isCancellationOrInspection(): bool
    {
        if (in_array((int)$this->transaction_type_id, [5, 6, 8])) {
            return true;
        }
        if ($this->transactionType) {
            $name = $this->transactionType->name_kurdish;
            return str_contains($name, 'پووچەڵ') || str_contains($name, 'پشکنین') || str_contains($name, 'بەڵێننامە');
        }
        return false;
    }

    public function isCancellation(): bool
    {
        if ((int)$this->transaction_type_id === 5) {
            return true;
        }
        return $this->transactionType && str_contains($this->transactionType->name_kurdish, 'پووچەڵ');
    }

    public function isInspection(): bool
    {
        if ((int)$this->transaction_type_id === 8) {
            return true;
        }
        return $this->transactionType && str_contains($this->transactionType->name_kurdish, 'پشکنین');
    }

    public function isBookletIssue(): bool
    {
        if ((int)$this->transaction_type_id === 1) {
            return true;
        }
        return $this->transactionType && str_contains($this->transactionType->name_kurdish, 'دەرهێنان');
    }

    /**
     * Retrieve the previous booklet transaction (for cancellation or renewals).
     */
    public function getPreviousBookletTransaction(): ?Transaction
    {
        if ($this->parent_transaction_id) {
            $parent = $this->parentTransaction;
            if ($parent && (int)$parent->transaction_type_id !== 5) {
                return $parent;
            }
        }

        if (!empty($this->chassis_number) && $this->chassis_number !== '-') {
            $cleanChassis = strtoupper(str_replace([' ', '-'], '', $this->chassis_number));
            $prev = self::where(function ($q) use ($cleanChassis) {
                $q->whereRaw("UPPER(REPLACE(REPLACE(chassis_number, ' ', ''), '-', '')) = ?", [$cleanChassis])
                  ->orWhere('chassis_number', $this->chassis_number);
            })
            ->where('id', '!=', $this->id)
            ->where('transaction_type_id', '!=', 5)
            ->latest('id')
            ->first();

            if ($prev) {
                return $prev;
            }
        }

        if (!empty($this->plate_number) && $this->plate_number !== '00000') {
            return self::where('plate_number', $this->plate_number)
                ->where('id', '!=', $this->id)
                ->where('transaction_type_id', '!=', 5)
                ->latest('id')
                ->first();
        }

        return null;
    }

    /**
     * Get resolved customs letter number (from own cancellation record, own booklet record, or previous booklet issue).
     */
    public function getResolvedCustomsLetterNumber(): ?string
    {
        if (!empty($this->no_nusraw_puchal)) {
            return $this->no_nusraw_puchal;
        }

        if (!empty($this->no_nusraw_gumrg)) {
            return $this->no_nusraw_gumrg;
        }

        $prev = $this->getPreviousBookletTransaction();
        if ($prev) {
            if (!empty($prev->no_nusraw_gumrg)) {
                return $prev->no_nusraw_gumrg;
            }
            if (!empty($prev->no_nusraw_puchal)) {
                return $prev->no_nusraw_puchal;
            }
        }

        return null;
    }

    /**
     * Get resolved customs letter date (from own cancellation record, own booklet record, or previous booklet issue).
     */
    public function getResolvedCustomsLetterDate(): ?\Carbon\Carbon
    {
        if ($this->date_nusraw_puchal) {
            return $this->date_nusraw_puchal;
        }

        if ($this->date_nusraw_gumrg) {
            return $this->date_nusraw_gumrg;
        }

        $prev = $this->getPreviousBookletTransaction();
        if ($prev) {
            return $prev->date_nusraw_gumrg ?? $prev->date_nusraw_puchal ?? $prev->transaction_date;
        }

        return null;
    }

    public function isAdminCancelled(): bool
    {
        if (!$this->is_cancelled && empty($this->cancelled_at)) {
            return false;
        }
        if ($this->cancellation_code === 'ACC-PUCHAL' || $this->cancelled_by === 'سیستەمی ئەکسس') {
            return false;
        }
        return true;
    }

    /**
     * Get human readable Kurdish description of current stage and status.
     */
    public function getCurrentStageName(): string
    {
        if ($this->isAdminCancelled()) {
            return 'هەڵوەشاوە';
        }
        if ($this->is_submitted) {
            return 'سەبمیت و ئەرشیفکراو (کۆتایی)';
        }
        if ($this->is_booklet_completed) {
            return 'دەفتەری بۆ تەواوکراوە (چاوەڕێی سەبمیتە)';
        }
        if ($this->is_paid) {
            if ($this->requiresBooklet()) {
                return 'پارەدانی بۆ ئەنجامدراوە (چاوەڕێی چاپی دەفتەرە)';
            } else {
                return 'پارەدانی بۆ ئەنجامدراوە (چاپی دەفتەر ناکەن - چاوەڕێی سەبمیتە)';
            }
        }
        if ($this->is_audited) {
            return 'وردبینی بۆ ئەنجامدراوە (چاوەڕێی پارەدان و وەسڵە)';
        }
        if ($this->is_inspected) {
            return 'کەشف و تەخمینی بۆ ئەنجامدراوە (چاوەڕێی وردبینییە)';
        }
        return 'داتا ئەنتەری بۆ کراوە (چاوەڕێی کەشف و تەخمینە)';
    }

    /**
     * Get detailed status of exactly WHERE the transaction is right now.
     */
    public function getCurrentLocationDescription(): array
    {
        if ($this->isAdminCancelled()) {
            return [
                'title' => 'هەڵوەشاوە',
                'description' => 'ئەم مامەڵەیە بە تەواوی ڕاگیراوە و هەڵوەشاوەتەوە' . ($this->cancellation_reason ? " (هۆکار: {$this->cancellation_reason})" : ''),
                'badge_color' => 'rose',
                'icon' => 'fa-ban',
                'step' => 0,
            ];
        }

        if ($this->is_returned) {
            return [
                'title' => 'گەڕێنراوەتەوە (پێویستی بە ڕاستکردنەوەیە)',
                'description' => 'گەڕێنراوەتەوە بۆ داتائەنتەری. هۆکار: ' . ($this->return_reason ?? 'هۆکار دیارینەکراوە'),
                'badge_color' => 'rose',
                'icon' => 'fa-triangle-exclamation',
                'step' => 1,
            ];
        }

        if ($this->is_submitted) {
            return [
                'title' => 'سەبمیت و ئەرشیفکراو',
                'description' => 'مامەڵەکە بە تەواوی تەواوبووە و لە ئەرشیف پارێزراوە لەلایەن ' . ($this->submitted_by ?? 'کارمەند'),
                'badge_color' => 'emerald',
                'icon' => 'fa-box-archive',
                'step' => 6,
            ];
        }

        if ($this->is_booklet_completed) {
            return [
                'title' => 'دەفتەری گەشتیاری دەرکراوە',
                'description' => 'ژمارەی دەفتەر: ' . $this->booklet_number . ' - ئامادەیە بۆ ڕادەستکردن و سەبمیت',
                'badge_color' => 'indigo',
                'icon' => 'fa-passport',
                'step' => 5,
            ];
        }

        if ($this->is_paid) {
            if ($this->requiresBooklet()) {
                return [
                    'title' => 'لە بەشی دەفتەرە (چاوەڕوانی دەفتەر)',
                    'description' => 'پارە دراوە (وەسڵی ۳۷-ئـ: ' . ($this->receipt_37a_number ?? '-') . ') - ئێستا لە بەشی دەفتەرە بۆ لێدانی ژمارەی دەفتەری گەشتیاری',
                    'badge_color' => 'sky',
                    'icon' => 'fa-passport',
                    'step' => 5,
                ];
            } else {
                return [
                    'title' => 'پارە دراوە (چاوەڕوانی سەبمیت)',
                    'description' => 'وەسڵی ۳۷-ئـ بڕاوە (ژمارە: ' . ($this->receipt_37a_number ?? '-') . ') - پێویستی بە دەفتەر نییە، چاوەڕێی کۆتاییهێنانە',
                    'badge_color' => 'emerald',
                    'icon' => 'fa-check-circle',
                    'step' => 5,
                ];
            }
        }

        if ($this->is_audited) {
            return [
                'title' => 'لە قاسەیە (چاوەڕوانی پارەدان و وەسڵ)',
                'description' => 'وردبینی لەلایەن ' . ($this->audited_by ?? 'وردبین') . ' کراوە - ئێستا لە بەردەم قاسەیە بۆ بڕینی وەسڵی ۳۷-ئـ و وەرگرتنی پارە',
                'badge_color' => 'amber',
                'icon' => 'fa-cash-register',
                'step' => 4,
            ];
        }

        if ($this->is_inspected) {
            return [
                'title' => 'لە ژووری وردبینییە (چاوەڕوانی وردبین)',
                'description' => 'کەشف و تەخمین لەلایەن ' . ($this->inspected_by ?? 'ئەندازیار') . ' تەواوکراوە - ئێستا لەلای وردبینی ژمێریارییە',
                'badge_color' => 'purple',
                'icon' => 'fa-clipboard-check',
                'step' => 3,
            ];
        }

        return [
            'title' => 'لە بەشی کەشف و تەخمینە (لای ئەندازیار)',
            'description' => 'داتاکان داخڵکراون لەلایەن ' . ($this->user_input ?? 'داتائەنتەری') . ' - ئێستا چاوەڕێی پشکنینی ئۆتۆمبێلە لەلایەن ئەندازیاری تەخمین',
            'badge_color' => 'orange',
            'icon' => 'fa-magnifying-glass',
            'step' => 2,
        ];
    }

    /**
     * Check if given user can pass the CURRENT active stage.
     */
    public function canUserPassStage(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($this->is_cancelled || $this->is_submitted) {
            return false;
        }

        // Active Stage 2: Inspection
        if (!$this->is_inspected) {
            return $user->hasPermission('transactions.inspect') || $user->role === 'inspector';
        }

        // Active Stage 3: Audit
        if (!$this->is_audited) {
            return $user->hasPermission('transactions.audit') || $user->role === 'auditor';
        }

        // Active Stage 4: Payment
        if (!$this->is_paid) {
            return $user->hasPermission('transactions.pay') || $user->role === 'cashier';
        }

        // Active Stage 5: Booklet (if applicable)
        if ($this->requiresBooklet() && !$this->is_booklet_completed) {
            return $user->hasPermission('transactions.complete_booklet') || $user->role === 'booklet';
        }

        // Final Submit
        return $user->hasPermission('transactions.submit') || in_array($user->role, ['archiver', 'data_entry', 'booklet', 'cashier']);
    }

    public function scopeExpiredBooklets($query)
    {
        // Booklet types: 1: New Issue, 2: Renewal, 3: Name Change, 4: Booklet Replacement, 7: Both
        $bookletTypeIds = [1, 2, 3, 4, 7];
        return $query->whereIn('transactions.transaction_type_id', $bookletTypeIds)
            ->whereNotNull('transactions.end_date')
            ->whereNull('transactions.cancelled_at')
            ->where(function($q) {
                $q->whereNull('transactions.is_cancelled')->orWhere('transactions.is_cancelled', false);
            })
            ->where('transactions.end_date', '<', now()->startOfDay())
            ->whereNotExists(function($q) {
                $q->select(\Illuminate\Support\Facades\DB::raw(1))
                  ->from('transactions as t_newer')
                  ->whereColumn('t_newer.plate_number', 'transactions.plate_number')
                  ->where('t_newer.id', '>', \Illuminate\Support\Facades\DB::raw('transactions.id'))
                  ->whereNull('t_newer.deleted_at');
            });
    }

    public function scopeExpiringSoonBooklets($query, $days = 30)
    {
        $bookletTypeIds = [1, 2, 3, 4, 7];
        $now = now()->startOfDay();
        $soon = now()->addDays($days)->endOfDay();
        return $query->whereIn('transactions.transaction_type_id', $bookletTypeIds)
            ->whereNotNull('transactions.end_date')
            ->whereNull('transactions.cancelled_at')
            ->where(function($q) {
                $q->whereNull('transactions.is_cancelled')->orWhere('transactions.is_cancelled', false);
            })
            ->where('transactions.end_date', '>=', $now)
            ->where('transactions.end_date', '<=', $soon)
            ->whereNotExists(function($q) {
                $q->select(\Illuminate\Support\Facades\DB::raw(1))
                  ->from('transactions as t_newer')
                  ->whereColumn('t_newer.plate_number', 'transactions.plate_number')
                  ->where('t_newer.id', '>', \Illuminate\Support\Facades\DB::raw('transactions.id'))
                  ->whereNull('t_newer.deleted_at');
            });
    }
}

