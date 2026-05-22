<?php
namespace App\Exports;

use App\Models\DecisionSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SessionExport implements FromCollection, WithHeadings, WithTitle, WithStyles
{
    public function __construct(private DecisionSession $session) {}

    public function collection()
    {
        $session = $this->session->load(['alternatives.scores', 'creator', 'approver']);
        $rows = collect();

        foreach ($session->final_rankings ?? [] as $r) {
            $alt = $session->alternatives->find($r['alternative_id']);
            if (!$alt) continue;
            $rows->push([
                'rank'    => $r['rank'],
                'name'    => $alt->getLocalizedTitle(),
                'type'    => $alt->type === 'local' ? 'Mahalliy' : 'Xorijiy',
                'country' => $alt->country ?? $alt->region ?? '—',
                'score'   => number_format($r['closeness_coefficient'] ?? $r['score'] ?? 0, 4),
            ]);
        }
        return $rows;
    }

    public function headings(): array
    {
        return ['#', 'Nomi', 'Turi', 'Mamlakat/Viloyat', 'Koeffitsient'];
    }

    public function title(): string
    {
        return 'Reyting';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}