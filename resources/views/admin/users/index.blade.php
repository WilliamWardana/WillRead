@extends('layouts.admin')

@section('admin-content')
<div class="admin-wrapper">
    <div class="page-header">
        <div class="header-info">
            <h1>Registered Users</h1>
            <p>Kelola data anggota dan pantau aktivitas akun mereka.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.users.export') }}" class="btn-export" style="text-decoration: none;">Export PDF</a>
            <a href="{{ route('admin.users.create') }}" class="btn-primary" style="text-decoration: none;">+ Add New User</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="glass-card stat-item">
            <span class="stat-label">Total Users</span>
            <span class="stat-value">{{ $users->total() }}</span>
        </div>
    </div>

    <div class="glass-card table-container">
        <table class="willread-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th>Joined At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td>
                        <div class="user-info">
                            <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            <strong>{{ $user->name }}</strong>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="role-pill {{ $user->role == 'admin' ? 'admin' : 'member' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td class="action-cell">
                        <button class="btn-icon" title="Edit User">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn-icon danger" title="Delete User">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .btn-icon.danger {
        background: #FDEDEC;
        color: #E74C3C;
        border: none;
    }

    .btn-icon.danger:hover {
        background: #E74C3C;
        color: white;
        transform: translateY(-2px);
        transition: 0.2s;
    }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .header-info h1 { font-size: 32px; font-weight: 800; color: #4B3D2D; }
    .header-info p { color: #8B5B29; font-weight: 600; font-size: 14px; }

    .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border-radius: 25px; border: 1px solid white; box-shadow: 0 10px 30px rgba(75, 61, 45, 0.05); padding: 25px; margin-bottom: 25px; }

    .user-info { display: flex; align-items: center; gap: 12px; }
    .user-avatar { width: 35px; height: 35px; background: #E3D4B9; color: #4B3D2D; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: 800; font-size: 14px; }

    .willread-table { width: 100%; border-collapse: collapse; }
    .willread-table th { text-align: left; padding: 15px; font-size: 12px; color: #8B5B29; text-transform: uppercase; border-bottom: 2px solid rgba(75, 61, 45, 0.1); }
    .willread-table td { padding: 18px 15px; font-size: 14px; color: #4B3D2D; border-bottom: 1px solid rgba(75, 61, 45, 0.05); }

    .role-pill { padding: 5px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; }
    .role-pill.admin { background: #E3F2FD; color: #1976D2; }
    .role-pill.member { background: #F5F5F5; color: #616161; }

    .btn-primary { background: #4B3D2D; color: #E3D4B9; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; cursor: pointer; text-decoration: none; font-size: 14px; }
    .btn-export { background: transparent; border: 2px solid #4B3D2D; color: #4B3D2D; padding: 10px 20px; border-radius: 12px; font-weight: 700; margin-right: 10px; cursor: pointer; }
    .btn-icon { background: rgba(255, 255, 255, 0.5); border: 1px solid rgba(0,0,0,0.05); padding: 8px; border-radius: 8px; cursor: pointer; }
    .btn-icon.danger:hover { background: #FFEBEE; }

    .pagination-wrapper { margin-top: 25px; display: flex; justify-content: center; }
</style>
@endpush
