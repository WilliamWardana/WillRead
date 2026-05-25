@extends('layouts.admin')

@section('admin-content')
<div class="admin-wrapper">
    <div class="page-header">
        <div class="header-info">
            <h1>Add New User</h1>
            <p>Daftarkan anggota baru untuk akses perpustakaan <strong>WillRead</strong>.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.users') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="glass-card form-container">
        @if ($errors->any())
            <div class="glass-card" style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; margin-bottom: 20px; color: #d32f2f; padding: 15px; border-radius: 12px;">
                <ul style="margin: 0; padding-left: 20px; font-weight: 600; font-size: 14px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="input-field @error('name') is-invalid @enderror"
                           placeholder="e.g. William Wardana" value="{{ old('name') }}" required>
                    @error('name') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="input-field @error('email') is-invalid @enderror"
                           placeholder="example@mail.com" value="{{ old('email') }}" required>
                    @error('email') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="input-field @error('password') is-invalid @enderror"
                           placeholder="Min. 8 characters" required>
                    @error('password') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="role">User Role</label>
                    <select id="role" name="role" class="input-field">
                        <option value="member" {{ old('role') == 'member' ? 'selected' : '' }}>Member</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>
            </div>

            <div class="form-footer">
                <button type="reset" class="btn-reset">Reset Form</button>
                <button type="submit" class="btn-primary">Save User Data</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('css')
<style>
    .admin-wrapper { padding: 20px; }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .header-info h1 { font-size: 28px; color: #4B3D2D; margin: 0; }
    .header-info p { color: #8B5B29; margin: 5px 0 0; }

    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .form-container { max-width: 900px; margin: 0 auto; }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .form-group { display: flex; flex-direction: column; gap: 10px; }
    .form-group label {
        font-weight: 700;
        color: #4B3D2D;
        font-size: 0.9rem;
        padding-left: 5px;
    }

    .input-field {
        padding: 14px 18px;
        border-radius: 12px;
        border: 1.5px solid rgba(75, 61, 45, 0.15);
        background: white;
        color: #4B3D2D;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .input-field:focus {
        outline: none;
        border-color: #8B5B29;
        box-shadow: 0 0 0 4px rgba(139, 91, 41, 0.1);
        transform: translateY(-2px);
    }

    .input-field.is-invalid { border-color: #d32f2f; }

    .form-footer {
        margin-top: 40px;
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        padding-top: 25px;
        border-top: 1px solid rgba(75, 61, 45, 0.1);
    }

    .btn-primary {
        background: #4B3D2D;
        color: #E3D4B9;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: #362c21;
        box-shadow: 0 5px 15px rgba(75, 61, 45, 0.3);
    }

    .btn-reset {
        background: #f1f1f1;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        color: #616161;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-secondary {
        text-decoration: none;
        color: #4B3D2D;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .error-text {
        color: #d32f2f;
        font-size: 12px;
        font-weight: 600;
        padding-left: 5px;
    }

    /* Tablet/Mobile Adjustments */
    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
        .form-footer { flex-direction: column-reverse; }
        .btn-primary, .btn-reset { width: 100%; }
    }
</style>
@endpush
