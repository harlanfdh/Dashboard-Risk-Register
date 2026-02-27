<?php

namespace App\Services;

use App\Models\Risk;
use Illuminate\Support\Facades\Http;

class GoogleSheetsRiskSync
{
    public function sync(): array
    {
        $risks = Risk::query()
            ->latest()
            ->get([
                'code',
                'title',
                'likelihood',
                'impact',
                'score',
                'level',
                'status',
                'created_at',
            ]);

        $rows = [];
        $rows[] = ['Code', 'Title', 'Likelihood', 'Impact', 'Score', 'Level', 'Status', 'Created At'];

        foreach ($risks as $r) {
            $rows[] = [
                $r->code,
                $r->title,
                $r->likelihood,
                $r->impact,
                $r->score,
                $r->level,
                $r->status,
                optional($r->created_at)->format('Y-m-d H:i:s'),
            ];
        }

       $payload = [
    'token' => env('GSHEETS_TOKEN'),
    'spreadsheetId' => env('GSHEETS_SPREADSHEET_ID'),
    'sheet' => env('GSHEETS_SHEET_NAME', 'Risks'),
    'rows' => $rows,
];

$res = \Illuminate\Support\Facades\Http::timeout(30)
    ->asJson()
    ->post(env('GSHEETS_WEBAPP_URL'), $payload);

if (! $res->successful()) {
    return [
        'ok' => false,
        'message' => 'HTTP error',
        'status' => $res->status(),
        'headers' => $res->headers(),
        'body' => substr($res->body(), 0, 400),
    ];
}

        $json = $res->json();

        if (!($json['ok'] ?? false)) {
            return [
                'ok' => false,
                'message' => $json['error'] ?? 'Unknown error',
                'body' => $json,
            ];
        }

        return [
            'ok' => true,
            'inserted' => $json['inserted'] ?? 0,
        ];
    }
}