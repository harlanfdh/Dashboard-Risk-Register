<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        static::saving(function (Risk $risk) {
            $risk->score = (int) $risk->likelihood * (int) $risk->impact;
            $risk->level = self::levelFromScore($risk->score);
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
