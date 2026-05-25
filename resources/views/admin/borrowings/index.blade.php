@extends('layouts.admin')

@section('admin-content')
<div class="admin-wrapper">
    <div class="page-header">
        <div class="header-info">
            <h1>Borrowing History</h1>
            <p>Kelola dan pantau seluruh data peminjaman buku perpustakaan.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.borrowings.export') }}" class="btn-export">Export Excel</a>
        </div>
    </div>

    <div class="glass-card filter-box">
        <form action="{{ route('admin.borrowings') }}" method="GET" class="filter-form">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by user or book..." class="input-search">

            <select name="status" class="input-select">
                <option value="">All Status</option>
                <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>

            <button type="submit" class="btn-filter">Filter</button>

            @if(request('search') || request('status'))
                <a href="{{ route('admin.borrowings') }}" class="btn-export">Reset</a>
            @endif
        </form>
    </div>

    <div class="glass-card table-container">
        <table class="willread-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Book Title</th>
                    <th>Borrowed At</th>
                    <th>Due Date</th>
                    <th>Returned At</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrow)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $borrow->user->name ?? 'User Tidak Ditemukan' }}</strong></td>
                    <td>{{ $borrow->book->title ?? 'Buku Telah Dihapus' }}</td>
                    <td>{{ date('d M Y', strtotime($borrow->borrowed_at)) }}</td>
                    <td>{{ date('d M Y', strtotime($borrow->due_at)) }}</td>
                    <td>
                        {{ $borrow->returned_at ? date('d M Y', strtotime($borrow->returned_at)) : '-' }}
                    </td>
                    <td>
                        <span class="status-pill {{ $borrow->returned_at ? 'returned' : (now() > $borrow->due_at ? 'overdue' : 'borrowed') }}">
                            {{ $borrow->returned_at ? 'Returned' : (now() > $borrow->due_at ? 'Overdue' : 'Borrowed') }}
                        </span>
                    </td>
                    <td class="action-cell">
                        <button class="btn-icon" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        @if(!$borrow->returned_at)
                        <button class="btn-icon success" title="Confirm Return">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $borrowings->links() }}
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .btn-export, .btn-primary {
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        font-weight: 700;
    }

    .btn-export {
        background: transparent;
        border: 2px solid #4B3D2D;
        color: #4B3D2D;
        padding: 10px 20px;
        border-radius: 12px;
        margin-right: 10px;
    }

    .btn-export:hover {
        background: #4B3D2D;
        color: #E3D4B9;
        transform: translateY(-2px);
    }

    .btn-primary {
        background: #4B3D2D;
        color: #E3D4B9;
        padding: 12px 25px;
        border-radius: 12px;
        border: none;
    }

    .btn-primary:hover {
        background: #5d4d3b;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .filter-form { display: flex; align-items: center; gap: 10px; }
    .btn-filter { background: #4B3D2D; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 700; }
    .input-select { cursor: pointer; }

    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .header-info h1 { font-size: 32px; font-weight: 800; color: #4B3D2D; }
    .header-info p { color: #8B5B29; font-weight: 600; font-size: 14px; }

    .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border-radius: 25px; border: 1px solid white; box-shadow: 0 10px 30px rgba(75, 61, 45, 0.05); padding: 25px; margin-bottom: 25px; }

    .filter-form { display: flex; gap: 15px; }
    .input-search, .input-select { background: rgba(255, 255, 255, 0.5); border: 1px solid rgba(75, 61, 45, 0.2); padding: 12px 20px; border-radius: 12px; font-size: 14px; color: #4B3D2D; outline: none; }
    .input-search { flex-grow: 1; }

    .table-container { overflow-x: auto; }
    .willread-table { width: 100%; border-collapse: collapse; }
    .willread-table th { text-align: left; padding: 15px; font-size: 12px; color: #8B5B29; text-transform: uppercase; border-bottom: 2px solid rgba(75, 61, 45, 0.1); }
    .willread-table td { padding: 18px 15px; font-size: 14px; color: #4B3D2D; border-bottom: 1px solid rgba(75, 61, 45, 0.05); }

    .status-pill { padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
    .borrowed { background: #FFF4E5; color: #D35400; }
    .returned { background: #E8F5E9; color: #2E7D32; }
    .overdue { background: #FFEBEE; color: #C62828; }

    .btn-primary { background: #4B3D2D; color: #E3D4B9; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; }
    .btn-export { background: transparent; border: 2px solid #4B3D2D; color: #4B3D2D; padding: 10px 20px; border-radius: 12px; font-weight: 700; margin-right: 10px; cursor: pointer; }
    .btn-filter { background: #8B5B29; color: white; border: none; padding: 10px 25px; border-radius: 12px; font-weight: 700; cursor: pointer; }
    .btn-icon { background: rgba(255, 255, 255, 0.5); border: 1px solid rgba(0,0,0,0.05); padding: 8px; border-radius: 8px; cursor: pointer; font-size: 16px; margin-right: 5px; }
    .btn-icon.success:hover { background: #E8F5E9; }

    .pagination-wrapper { margin-top: 25px; display: flex; justify-content: center; }
</style>
@endpush
