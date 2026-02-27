<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Risk extends Model
{
    protected $fillable = [
        'code',
        'title',
        'likelihood',
        'impact',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (Risk $risk) {
            // Kalau user isi manual, biarkan
            if (! empty($risk->code)) {
                return;
            }

            $nextNumber = DB::transaction(function () {
                $lastCode = self::query()
                    ->lockForUpdate()
                    ->orderByDesc('id')
                    ->value('code');

                $lastNumber = 0;
                if ($lastCode && preg_match('/RISK-(\d+)/', $lastCode, $m)) {
                    $lastNumber = (int) $m[1];
                }

                return $lastNumber + 1;
            });

            $risk->code = 'RISK-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        });

        static::saving(function (Risk $risk) {
            $risk->score = (int) $risk->likelihood * (int) $risk->impact;
            $risk->level = self::levelFromScore((int) $risk->score);
        });
    }

    public static function levelFromScore(int $score): string
    {
        if ($score >= 20) return 'Critical';
        if ($score >= 15) return 'High';
        if ($score >= 8)  return 'Medium';
        return 'Low';
    }
}
