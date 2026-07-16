<?php

namespace App\Exports;

use App\Models\Vulnerability;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VulnerabilitiesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Vulnerability::with('asset.organization')->get()->map(function ($vulnerability) {
            return [
                'organization' => $vulnerability->asset->organization->name ?? '-',
                'asset' => $vulnerability->asset->asset_name ?? '-',
                'vulnerability' => $vulnerability->vulnerability_name ?? '-',
                'severity' => $vulnerability->severity ?? '-',
                'risk_level' => $vulnerability->risk_level ?? '-',
                'status' => $vulnerability->status ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Organization',
            'Asset',
            'Vulnerability',
            'Severity',
            'Risk Level',
            'Status',
        ];
    }
}