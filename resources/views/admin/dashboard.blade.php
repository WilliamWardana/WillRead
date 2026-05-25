@extends('layouts.admin')

@section('admin-content')
<div class="admin-dashboard-container">
    <div class="dashboard-header">
        <div class="header-text">
            <h1>Dashboard Overview</h1>
            <p>Monitoring sistem perpustakaan <strong>WillRead</strong> hari ini.</p>
        </div>
        <div class="header-right-group">
            <div class="header-date">
                <span>{{ date('d F Y') }}</span>
            </div>
            @if(auth()->user()->role === 'staff')
                <form action="{{ route('logout') }}" method="POST" class="logout-form-staff">
                    @csrf
                    <button type="submit" class="btn-logout-minimal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        Logout
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="dashboard-stats">
        <div class="glass-card stat-box">
            <div class="stat-icon blue">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-data">
                <h3>Total Books</h3>
                <p>{{ $totalBooks }}</p>
            </div>
        </div>

        <div class="glass-card stat-box">
            <div class="stat-icon gold">
                <i class="bi bi-journal-text"></i>
            </div>
            <div class="stat-data">
                <h3>Active Borrowings</h3>
                <p>{{ $totalBorrowings }}</p>
            </div>
        </div>

        <div class="glass-card stat-box red-theme">
            <div class="stat-icon red">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="stat-data">
                <h3>Books Overdue</h3>
                <p>{{ $totalOverdue }}</p>
            </div>
        </div>
    </div>

    <div class="glass-card table-wrapper">
        <div class="card-title-flex">
            <h2>Recent Borrowings</h2>
            <a href="{{ route('admin.borrowings') }}" class="btn-action-primary">View All</a>
        </div>
        <table class="willread-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Book Title</th>
                    <th>Borrowed</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBorrowings as $borrow)
                <tr>
                    <td><strong>{{ $borrow->user->name }}</strong></td>
                    <td>{{ $borrow->book->title }}</td>
                    <td>{{ date('d M', strtotime($borrow->borrowed_at)) }}</td>
                    <td>{{ date('d M', strtotime($borrow->due_at)) }}</td>
                    <td>
                        @if($borrow->status == 'returned')
                            <span class="status-pill returned">Returned</span>
                        @elseif($borrow->status == 'waiting')
                            <form action="{{ route('borrow.return', $borrow->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="status-pill waiting" style="cursor: pointer; border: none;">
                                    Waiting
                                </button>
                            </form>
                        @else
                            <span class="status-pill borrowed">Borrowed</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="dashboard-grid-equal">
        <div class="glass-card table-wrapper">
            <div class="card-title-flex">
                <h2>Books Inventory</h2>
                <a href="{{ route('admin.books.create') }}" class="btn-action-primary">+ Add Book</a>
            </div>
            <div class="table-responsive">
                <table class="willread-table">
                    <thead>
                        <tr>
                            <th width="60">Cover</th>
                            <th>Title</th>
                            <th>Stock</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBooks as $book)
                        <tr>
                            <td>
                                <div class="img-container">
                                    @if($book->cover_image)
                                        <img src="{{ asset('images/' . $book->cover_image) }}" alt="{{ $book->title }}" class="table-img-fixed">
                                    @else
                                        <div class="no-img-box">No Image</div>
                                    @endif
                                </div>
                            </td>
                            <td class="text-truncate"><strong>{{ $book->title }}</strong></td>
                            <td><span class="stock-badge">{{ $book->stock }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="btn-icon edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.books.delete', $book->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-icon delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass-card table-wrapper">
            <div class="card-title-flex">
                <h2>Genres</h2>
                <button class="btn-action-primary" id="btn-add-genre">+ Add Genre</button>
            </div>
            <div class="table-responsive">
                <table class="willread-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Books</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="row-input-genre" style="display: none;">
                            <td colspan="3">
                                <form action="{{ route('admin.genres.store') }}" method="POST">
                                    @csrf
                                    <div class="simple-inline-wrapper">
                                        <div class="inline-input-wrapper">
                                            <input type="text" name="name" class="willread-input-small" placeholder="Genre name..." required>
                                            <button type="submit" class="btn-save-small">Save</button>
                                            <button type="button" id="btn-cancel-genre" class="btn-cancel-small">✕</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @foreach($categories as $category)
                        <tr id="row-genre-{{ $category->id }}">
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><span class="stock-badge">{{ $category->books_count }}</span></td>
                            <td class="text-center">
                                <div class="table-actions">
                                    <button type="button" class="btn-icon edit btn-trigger-edit" data-id="{{ $category->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.genres.delete', $category->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-icon delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="row-edit-{{ $category->id }}" style="display: none;">
                            <td colspan="3">
                                <form action="{{ route('admin.genres.update', $category->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="simple-inline-wrapper">
                                        <div class="inline-input-wrapper edit-theme">
                                            <input type="text" name="name" class="willread-input-small" value="{{ $category->name }}" required>
                                            <button type="submit" class="btn-save-small">Update</button>
                                            <button type="button" class="btn-cancel-small btn-cancel-edit" data-id="{{ $category->id }}">✕</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="glass-card table-wrapper full-width">
        <div class="card-title-flex">
            <h2>Authors</h2>
            <button class="btn-action-primary" id="btn-add-author">+ Add Author</button>
        </div>
        <div class="table-responsive">
            <table class="willread-table">
                <thead>
                    <tr>
                        <th>Author Name</th>
                        <th>Books Published</th>
                        <th class="text-center" width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr id="row-input-author" style="display: none;">
                        <td colspan="3">
                            <form action="{{ route('admin.authors.store') }}" method="POST">
                                @csrf
                                <div class="inline-input-wrapper">
                                    <input type="text" name="name" class="willread-input-small" placeholder="Enter author name..." required>
                                    <button type="submit" class="btn-save-small">Save</button>
                                    <button type="button" id="btn-cancel-author" class="btn-cancel-small">✕</button>
                                </div>
                            </form>
                        </td>
                    </tr>

                    @foreach($authors as $author)
                    <tr id="row-author-{{ $author->id }}">
                        <td>
                            <div class="author-info">
                                <strong>{{ $author->name }}</strong>
                                @php
                                    if($author->verified == 'verified') {
                                        echo '<i class="bi bi-patch-check-fill verified-icon" title="Verified Author"></i>';
                                    }
                                @endphp
                            </div>
                        </td>
                        <td><span class="stock-badge">{{ $author->books_count }}</span></td>
                        <td class="text-center">
                            <div class="table-actions">
                                <button type="button" class="btn-icon edit btn-trigger-edit-author" data-id="{{ $author->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.authors.delete', $author->id) }}" method="POST" onsubmit="return confirm('Hapus penulis?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-edit-author-{{ $author->id }}" style="display: none;">
                        <td colspan="3">
                            <form action="{{ route('admin.authors.update', $author->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="inline-input-wrapper edit-theme">
                                    <input type="text" name="name" class="willread-input-small" value="{{ $author->name }}" required>

                                    <input type="hidden" name="verified" id="input-verify-{{ $author->id }}" value="{{ $author->verified }}">

                                    <button type="button"
                                            class="btn-toggle-status {{ $author->verified == 'verified' ? 'is-verified' : 'is-unverified' }}"
                                            onclick="toggleVerified({{ $author->id }})"
                                            id="btn-status-{{ $author->id }}">
                                        <i class="bi {{ $author->verified == 'verified' ? 'bi-patch-check-fill' : 'bi-patch-exclamation' }}"></i>
                                        <span class="label-text">{{ ucfirst($author->verified) }}</span>
                                    </button>

                                    <button type="submit" class="btn-save-small">Update</button>
                                    <button type="button" class="btn-cancel-small btn-cancel-edit-author" data-id="{{ $author->id }}">✕</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
function toggleVerified(id) {
    const btn = document.getElementById('btn-status-' + id);
    const input = document.getElementById('input-verify-' + id);
    const label = btn.querySelector('.label-text');
    const icon = btn.querySelector('i');

    if (input.value === 'verified') {
        input.value = 'unverified';
        label.innerText = 'Unverified';
        btn.className = 'btn-toggle-status is-unverified';
        icon.className = 'bi bi-patch-exclamation';
    } else {
        input.value = 'verified';
        label.innerText = 'Verified';
        btn.className = 'btn-toggle-status is-verified';
        icon.className = 'bi bi-patch-check-fill';
    }
}

document.addEventListener('DOMContentLoaded', function() {

    const btnAddGenre = document.getElementById('btn-add-genre');
    const rowInputGenre = document.getElementById('row-input-genre');
    const btnCancelGenre = document.getElementById('btn-cancel-genre');

    btnAddGenre?.addEventListener('click', () => {
        rowInputGenre.style.display = 'table-row';
        rowInputGenre.querySelector('input').focus();
    });

    btnCancelGenre?.addEventListener('click', () => {
        rowInputGenre.style.display = 'none';
    });

    document.querySelectorAll('.btn-trigger-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById(`row-genre-${id}`).style.display = 'none';
            const editRow = document.getElementById(`row-edit-${id}`);
            editRow.style.display = 'table-row';
            editRow.querySelector('input').focus();
        });
    });

    document.querySelectorAll('.btn-cancel-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById(`row-genre-${id}`).style.display = 'table-row';
            document.getElementById(`row-edit-${id}`).style.display = 'none';
        });
    });

    const btnAddAuthor = document.getElementById('btn-add-author');
    const rowInputAuthor = document.getElementById('row-input-author');
    const btnCancelAddAuthor = document.getElementById('btn-cancel-author');

    btnAddAuthor?.addEventListener('click', () => {
        rowInputAuthor.style.display = 'table-row';
        rowInputAuthor.querySelector('input').focus();
    });

    btnCancelAddAuthor?.addEventListener('click', () => {
        rowInputAuthor.style.display = 'none';
    });

    document.querySelectorAll('.btn-trigger-edit-author').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById(`row-author-${id}`).style.display = 'none';
            const editRow = document.getElementById(`row-edit-author-${id}`);
            editRow.style.display = 'table-row';
            editRow.querySelector('input').focus();
        });
    });

    document.querySelectorAll('.btn-cancel-edit-author').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById(`row-author-${id}`).style.display = 'table-row';
            document.getElementById(`row-edit-author-${id}`).style.display = 'none';
        });
    });
});
</script>
@endpush

@push('css')
<style>
    .header-right-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .header-date {
        background-color: #4a3f35;
        color: #d2c1b0;
        padding: 8px 15px;
        border-radius: 12px;
        font-weight: bold;
        display: flex;
        align-items: center;
        white-space: nowrap;
    }

    .btn-logout-minimal {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        background: white;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    .logout-form-staff {
        margin: 0;
    }

    .btn-toggle-status {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 8px;
        border: none;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s ease;
        text-transform: uppercase;
        min-width: 110px;
        justify-content: center;
    }

    .is-verified {
        background: #E8F0FE;
        color: #0D6EFD;
        border: 1px solid #0D6EFD;
    }

    .is-unverified {
        background: #F8F9FA;
        color: #6C757D;
        border: 1px solid #DEE2E6;
    }

    .btn-toggle-status:hover {
        opacity: 0.8;
        transform: translateY(-1px);
    }

    .text-center { text-align: center !important; }

    .table-actions {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
        width: 100%;
    }

    .table-actions form {
        margin: 0;
        display: flex;
    }

    .inline-input-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        background: #F4F0E8;
        padding: 8px 15px;
        border-radius: 12px;
        border: 1px solid rgba(75, 61, 45, 0.1);
    }

    .edit-theme { border: 1.5px solid #8B5B29; background: #FFF; }

    .dashboard-grid-equal {
        display: flex !important;
        flex-direction: row;
        gap: 25px;
        align-items: stretch !important;
        margin-top: 20px;
        margin-bottom: 30px;
        width: 100%;
    }

    .dashboard-grid-equal .glass-card {
        flex: 1;
        display: flex;
        flex-direction: column;
        margin-bottom: 0 !important;
        padding: 20px;
        min-width: 0;
    }

    .table-responsive {
        flex-grow: 1;
        margin-top: 10px;
    }

    .card-title-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(75, 61, 45, 0.05);
    }

    .glass-card h2 {
        margin: 0;
        font-size: 18px;
        color: #4B3D2D;
    }

    .willread-table td {
        padding: 15px 12px;
    }

    @media (max-width: 1024px) {
        .dashboard-grid-equal {
            flex-direction: column;
        }
    }

    .table-responsive {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .btn-save-small {
        background: #4B3D2D !important;
        color: #E3D4B9 !important;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
        font-size: 12px;
        transition: all 0.2s ease;
    }

    .btn-save-small:hover {
        background: #2E7D32 !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .btn-cancel-small {
        background: #FDEDEC !important;
        color: #E74C3C !important;
        border: 1px solid rgba(231, 76, 60, 0.2);
        width: 28px;
        height: 28px;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .btn-cancel-small:hover {
        background: #E74C3C !important;
        color: white !important;
    }

    .willread-table {
        width: 100%;
        border-collapse: collapse;
    }

    .willread-table tr {
        transition: all 0.3s ease;
    }

    .willread-table tr:last-child td {
        border-bottom: none;
    }

    .willread-table th {
        text-align: left;
        padding: 12px;
        font-size: 11px;
        color: #8B5B29;
        text-transform: uppercase;
        border-bottom: 2px solid rgba(75, 61, 45, 0.1);
    }

    .willread-table td {
        padding: 12px;
        font-size: 13px;
        color: #4B3D2D;
        border-bottom: 1px solid rgba(75, 61, 45, 0.05);
        vertical-align: middle;
    }

    .inline-input-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        background: white;
        padding: 6px 10px;
        border-radius: 10px;
        border: 1px solid #DDD;
    }

    .edit-theme {
        border: 1.5px solid #8B5B29;
    }

    .willread-input-small {
        flex: 1;
        border: none;
        outline: none;
        font-size: 13px;
        font-weight: 600;
        color: #4B3D2D;
    }

    .admin-dashboard-container {
        padding: 20px;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        font-size: 28px;
        color: #4B3D2D;
        font-weight: 800;
        margin: 0;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-box {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .blue { background: #E3D4B9; }
    .gold { background: #D9CBA0; }
    .red { background: #FFEBEE; color: #E74C3C; }

    .stat-data h3 {
        font-size: 11px;
        color: #8B5B29;
        text-transform: uppercase;
        margin: 0;
    }

    .stat-data p {
        font-size: 24px;
        font-weight: 800;
        margin: 0;
        color: #4B3D2D;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 20px;
        border: 1px solid white;
        box-shadow: 0 8px 32px rgba(75, 61, 45, 0.05);
    }

    .card-title-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        min-height: 40px;
    }

    .card-title-flex h2 {
        font-size: 18px;
        color: #4B3D2D;
        font-weight: 800;
        margin: 0;
    }

    .btn-action-primary {
        background: #4B3D2D;
        color: #E3D4B9;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        font-size: 12px;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }

    .text-truncate {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .img-container {
        width: 45px;
        height: 60px;
        overflow: hidden;
        border-radius: 6px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .table-img-fixed {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .table-actions {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }

    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-icon.edit {
        background: #F4F0E8;
        color: #8B5B29;
    }

    .btn-icon.edit:hover {
        background: #4B3D2D;
        color: #E3D4B9;
    }

    .btn-icon.delete {
        background: #FDEDEC;
        color: #E74C3C;
    }

    .btn-icon.delete:hover {
        background: #E74C3C;
        color: white;
    }

    .status-pill {
        padding: 4px 0;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        display: inline-block;
        min-width: 80px;
        text-align: center;
        text-transform: uppercase;
    }

    .status-pill.borrowed {
        background: #FFF4E5;
        color: #D35400;
    }

    .status-pill.waiting {
        background: #ebfbff;
        color: #335275;
    }

    .status-pill.returned {
        background: #E8F5E9;
        color: #2E7D32;
    }

    .stock-badge {
        background: #4B3D2D;
        color: white;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }

    .header-date span {
        background: #4B3D2D;
        color: #E3D4B9;
        padding: 8px 15px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
    }

    .btn-logout-minimal {
        background: white;
        border: 1px solid #DDD;
        padding: 8px 15px;
        border-radius: 10px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 13px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .simple-inline-wrapper {
        animation: fadeIn 0.3s ease-out;
    }

    .willread-table tr[style*="display: table-row"] {
        animation: fadeIn 0.3s ease-out;
    }

    @media (max-width: 1024px) {
        .dashboard-grid-equal { flex-direction: column; }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideDownIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush
