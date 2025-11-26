<?php

namespace App\Exports;

use App\Models\Document;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DocumentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        $query = Document::with(['category', 'user']);

        // Apply filters if any
        if (isset($this->filters['search']) && $this->filters['search']) {
            $search = $this->filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (isset($this->filters['category']) && $this->filters['category']) {
            $query->where('category_id', $this->filters['category']);
        }

        if (isset($this->filters['status']) && $this->filters['status']) {
            $query->where('status', $this->filters['status']);
        }

        return $query->latest()->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Nomor Dokumen',
            'Judul',
            'Kategori',
            'Tanggal Dokumen',
            'Status',
            'Deskripsi',
            'Tipe File',
            'Ukuran File',
            'Diupload Oleh',
            'Tanggal Upload'
        ];
    }

    /**
     * @param mixed $document
     * @return array
     */
    public function map($document): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $document->document_number,
            $document->title,
            $document->category->name ?? '-',
            $document->document_date->format('d/m/Y'),
            ucfirst($document->status),
            $document->description ?? '-',
            strtoupper($document->file_type),
            $document->file_size_formatted,
            $document->user->name ?? '-',
            $document->created_at->format('d/m/Y H:i')
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
