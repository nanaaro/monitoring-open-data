<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Resource;
use Carbon\Carbon;

class ApiSourcesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Resource::query()->orderBy('id', 'desc');

        // Filter created (periode)
        if (!empty($this->filters['created'])) {
            $dateInput = $this->filters['created'];

            if (str_contains($dateInput, " to ")) {
                [$start, $end] = explode(" to ", $dateInput);
                $startDate = Carbon::parse("1 " . $start)->startOfMonth();
                $endDate   = Carbon::parse("1 " . $end)->endOfMonth();
                $query->whereBetween('created', [$startDate, $endDate]);
            } else {
                $startDate = Carbon::parse("1 " . $dateInput)->startOfMonth();
                $endDate   = Carbon::parse("1 " . $dateInput)->endOfMonth();
                $query->whereBetween('created', [$startDate, $endDate]);
            }
        }

        // Filter organization_id
        if (!empty($this->filters['organization_id'])) {
            $query->whereHas('dataset', function ($q) {
                $q->where('organization_id', $this->filters['organization_id']);
            });
        }

        // Filter search
        if (!empty($this->filters['search'])) {
            $query->where('name', 'like', '%' . $this->filters['search'] . '%');
        }

        return $query->with(['dataset.organization'])->get();
    }

    public function map($res): array
    {
        static $rowNumber = 0;
        $rowNumber++;

        return [
            $rowNumber,
            $res->dataset->organization->title ?? '-',
            $res->name,
            $res->created ? $res->created->format('d-m-Y H:i') : '-',
            $res->last_modified ? $res->last_modified->format('d-m-Y H:i') : '-',
            $res->format,
        ];
    }

    public function headings(): array
    {
        return [
            'No.',
            'Nama OPD',
            'Judul Dataset',
            'Tanggal Dibuat',
            'Terakhir Diperbarui',
            'Format File',
        ];
    }
}
