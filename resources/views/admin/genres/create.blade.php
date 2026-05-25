@extends('layouts.admin')

@section('admin-content')
<div class="admin-dashboard-container">
    <div class="dashboard-header">
        <div class="header-text">
            <h1>Add New Genre</h1>
            <p>Tambahkan kategori kategori buku baru untuk <strong>WillRead</strong>.</p>
        </div>
        <div class="header-right-group">
            <a href="{{ route('admin.dashboard') }}" class="btn-back">Kembali</a>
        </div>
    </div>

    <div id="genreModal" class="modal-overlay">
        <div class="glass-card modal-content card-appearance">
            <div class="modal-header">
                <div class="header-icon-title">
                    <span class="icon-circle">📂</span>
                    <h3>Add New Genre</h3>
                </div>
                <button class="btn-close-circle" onclick="toggleModal('genreModal')">&times;</button>
            </div>

            <form action="{{ route('admin.genres.store') }}" method="POST" class="modal-body-form">
                @csrf
                <div class="form-group-minimal">
                    <label>Genre / Category Name</label>
                    <input type="text" name="name" class="willread-input-alt" placeholder="e.g. Science Fiction, Biography..." required autofocus>
                    <p class="input-hint">Gunakan nama yang unik dan deskriptif.</p>
                </div>

                <div class="modal-footer-action">
                    <button type="button" class="btn-cancel" onclick="toggleModal('genreModal')">Cancel</button>
                    <button type="submit" class="btn-save-confirm">Create Genre</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(43, 34, 25, 0.5);
        backdrop-filter: blur(8px);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .modal-content {
        width: 90%;
        max-width: 450px;
        padding: 35px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid white;
        border-radius: 25px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        animation: modalSlide 0.3s ease-out;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .modal-header h3 {
        font-size: 20px;
        color: #4B3D2D;
        font-weight: 800;
        margin: 0;
    }

    .btn-close {
        background: none;
        border: none;
        font-size: 28px;
        color: #8B5B29;
        cursor: pointer;
    }

    .willread-input-alt {
        width: 100%;
        padding: 15px;
        border-radius: 12px;
        border: 1.5px solid rgba(75, 61, 45, 0.1);
        background: white;
        font-weight: 600;
        margin-top: 8px;
        transition: 0.3s;
    }

    .willread-input-alt:focus {
        outline: none;
        border-color: #8B5B29;
        box-shadow: 0 0 0 3px rgba(139, 91, 41, 0.1);
    }

    .btn-save-confirm {
        width: 100%;
        background: #4B3D2D;
        color: #E3D4B9;
        padding: 15px;
        border: none;
        border-radius: 12px;
        font-weight: 800;
        font-size: 15px;
        cursor: pointer;
        margin-top: 25px;
        transition: 0.3s;
    }

    .btn-save-confirm:hover {
        background: #362c21;
        transform: translateY(-2px);
    }

    @keyframes modalSlide {
        from { transform: translateY(-30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .error-text {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }
</style>
@endpush
