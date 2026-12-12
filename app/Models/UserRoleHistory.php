<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRoleHistory extends Model
{
    protected $fillable = [
        'user_id',
        'from_role',
        'to_role',
        'changed_by_id',
        'changed_by',
        'note',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function roleLabel(?string $role): string
    {
        return match ($role) {
            'data_entry' => '١. بەشی داتا ئەنتەری',
            'inspector' => '٢. بەشی کەشف و تەخمین',
            'auditor' => '٣. بەشی وردبینی',
            'cashier' => '٤. بەشی ژمێریاری و وەسڵبڕ',
            'booklet' => '٥. بەشی دەفتەر',
            'archiver' => '٦. بەشی ئەرشیف و سەپمیت',
            'legal' => 'بەشی یاسایی (بەڵێننامە)',
            'admin' => 'کارگێڕی گشتی / سەرپەرشتیار',
            null, '' => 'دەستپێکی ئەکاونت',
            default => (string) $role,
        };
    }
}
