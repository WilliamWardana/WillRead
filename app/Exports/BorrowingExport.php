<?php

namespace App\Exports;

use App\Models\BorrowingModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BorrowingExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return BorrowingModel::with(['user', 'book'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Peminjam',
            'Judul Buku',
            'Tanggal Pinjam',
            'Batas Kembali',
            'Status',
        ];
    }

    public function map($borrow): array
    {
        return [
            $borrow->id,
            $borrow->user->name ?? 'User Terhapus',
            $borrow->book->title ?? 'Buku Terhapus',
            $borrow->borrowed_at,
            $borrow->due_at,
            $borrow->returned_at ? 'Dikembalikan' : 'Dipinjam',
        ];
    }
}
