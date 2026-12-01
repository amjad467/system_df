<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalBlock extends Model
{
    protected $fillable = [
        'transaction_id',
        'block_type',
        'chassis_number',
        'plate_number',
        'visitor_name',
        'phone_number',
        'passport_number',
        'reason',
        'is_active',
        'created_by',
        'lifted_by',
        'lifted_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'lifted_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Find all active legal blocks / admin alerts matching the given vehicle or citizen identifiers.
     */
    public static function findActiveMatches(
        ?string $chassis = null,
        ?string $plate = null,
        ?string $name = null,
        ?string $phone = null,
        ?string $passport = null,
        ?int $transactionId = null
    ) {
        $cleanChassis = $chassis ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($chassis))) : null;
        if ($cleanChassis === '-' || $cleanChassis === '') {
            $cleanChassis = null;
        }

        $cleanPlate = $plate ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($plate))) : null;
        if ($cleanPlate === '-' || $cleanPlate === '') {
            $cleanPlate = null;
        }

        $cleanName = $name ? trim($name) : null;
        $cleanPhone = $phone ? preg_replace('/\s+/', '', trim($phone)) : null;
        $cleanPassport = $passport ? strtoupper(trim($passport)) : null;

        if (!$cleanChassis && !$cleanPlate && !$cleanName && !$cleanPhone && !$cleanPassport && !$transactionId) {
            return collect();
        }

        return static::where('is_active', true)
            ->where(function ($q) use ($cleanChassis, $cleanPlate, $cleanName, $cleanPhone, $cleanPassport, $transactionId) {
                $hasCondition = false;

                if ($transactionId) {
                    $q->orWhere('transaction_id', $transactionId);
                    $hasCondition = true;
                }
                if ($cleanChassis) {
                    $q->orWhere('chassis_number', $cleanChassis);
                    $hasCondition = true;
                }
                if ($cleanPlate) {
                    $q->orWhere('plate_number', $cleanPlate);
                    $hasCondition = true;
                }
                if ($cleanPhone) {
                    $q->orWhere('phone_number', $cleanPhone);
                    $hasCondition = true;
                }
                if ($cleanPassport) {
                    $q->orWhere('passport_number', $cleanPassport);
                    $hasCondition = true;
                }
                if ($cleanName && mb_strlen($cleanName) >= 4) {
                    $q->orWhere('visitor_name', $cleanName);
                    $hasCondition = true;
                }

                if (!$hasCondition) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->latest('id')
            ->get();
    }
}
