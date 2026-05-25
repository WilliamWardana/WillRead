@extends('layouts.admin')

@section('admin-content')
<div class="admin-dashboard-container">
    <div class="dashboard-header">
        <div class="header-text">
            <h1>Edit Book</h1>
            <p>Perbarui koleksi digital <strong>WillRead</strong></p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-back-minimal">
            <i class="bi bi-arrow-left-short"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="glass-card edit-card-layout">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="edit-book-form">
            @csrf
            @method('PUT')

            <div class="edit-grid-container">
                <div class="details-section">
                    <label class="section-label">Book Details</label>

                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" name="title" class="willread-input" value="{{ $book->title }}" required>
                    </div>

                    <div class="form-row-split">
                        <div class="form-group">
                            <label>Kategori/Genre</label>
                            <div class="select-wrapper">
                                <select name="category_id" class="willread-input custom-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="bi bi-chevron-down select-icon"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Stok Tersedia</label>
                            <input type="number" name="stock" class="willread-input" value="{{ $book->stock }}" required>
                        </div>
                    </div>

                    <div class="form-actions-footer">
                        <button type="submit" class="btn-save-full">
                            <i class="bi bi-check-circle-fill"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>

                <div class="image-upload-section">
                    <label class="section-label">Book Cover</label>
                    <div class="current-cover-wrapper">
                        @if($book->cover_image)
                            <img src="{{ asset('images/' . $book->cover_image) }}" id="preview-img" alt="Current Cover">
                        @else
                            <div id="no-preview" class="no-image-placeholder">No Cover</div>
                        @endif
                    </div>
                    <div class="upload-controls">
                        <input type="file" name="cover_image" id="cover_input" class="hidden-input" accept="image/*">
                        <label for="cover_input" class="btn-upload-label">
                            <i class="bi bi-camera"></i> Change Cover
                        </label>
                        <p class="upload-hint">Format: JPG, PNG. Max: 2MB</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script>
    document.getElementById('cover_input').onchange = evt => {
        const [file] = document.getElementById('cover_input').files
        if (file) {
            const preview = document.getElementById('preview-img');
            if(preview) {
                preview.src = URL.createObjectURL(file);
            } else {
                const wrapper = document.querySelector('.current-cover-wrapper');
                wrapper.innerHTML = `<img src="${URL.createObjectURL(file)}" id="preview-img">`;
            }
        }
    }
</script>
@endpush

@push('css')
<style>
    .select-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .custom-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 40px !important;
        cursor: pointer;
    }

    .select-icon {
        position: absolute;
        right: 15px;
        color: #8B5B29;
        font-size: 14px;
        pointer-events: none;
        transition: transform 0.3s ease;
    }

    .custom-select:focus + .select-icon {
        transform: rotate(180deg);
    }

    .form-row-split {
        display: grid;
        grid-template-columns: 1fr 140px;
        gap: 20px;
    }

    .willread-input {
        border: 1.5px solid rgba(139, 91, 41, 0.1);
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(5px);
    }

    .willread-input:hover {
        border-color: rgba(139, 91, 41, 0.4);
    }

    .willread-input:focus {
        border-color: #8B5B29;
        background: white;
        box-shadow: 0 4px 12px rgba(139, 91, 41, 0.1);
    }

    .edit-card-layout { max-width: 900px; margin: 0 auto; padding: 30px !important; }

    .edit-grid-container { display: grid; grid-template-columns: 1fr 280px; gap: 40px; }

    .section-label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #8B5B29; font-weight: 800; margin-bottom: 20px; border-bottom: 2px solid rgba(139, 91, 41, 0.1); padding-bottom: 5px; }

    .current-cover-wrapper { width: 100%; height: 380px; border-radius: 15px; overflow: hidden; background: #f0f0f0; box-shadow: 0 10px 20px rgba(0,0,0,0.1); margin-bottom: 15px; border: 4px solid white; }
    .current-cover-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    .no-image-placeholder { display: flex; align-items: center; justify-content: center; height: 100%; color: #999; font-weight: 700; }

    .hidden-input { display: none; }
    .btn-upload-label { display: block; background: #4B3D2D; color: #E3D4B9; text-align: center; padding: 10px; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: 13px; transition: 0.3s; }
    .btn-upload-label:hover { filter: brightness(1.2); transform: translateY(-2px); }
    .upload-hint { font-size: 11px; color: #999; text-align: center; margin-top: 8px; }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: 13px; font-weight: 700; color: #4B3D2D; margin-bottom: 8px; }
    .form-row-split { display: grid; grid-template-columns: 1fr 120px; gap: 15px; }

    .willread-input { width: 100%; background: white; border: 1px solid rgba(0,0,0,0.1); padding: 12px 15px; border-radius: 12px; font-weight: 600; color: #4B3D2D; outline: none; transition: 0.2s; }
    .willread-input:focus { border-color: #8B5B29; box-shadow: 0 0 0 3px rgba(139, 91, 41, 0.1); }

    .form-actions-footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(0,0,0,0.05); }
    .btn-save-full { width: 100%; background: #4B3D2D; color: #E3D4B9; border: none; padding: 15px; border-radius: 12px; font-size: 15px; font-weight: 800; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .btn-save-full:hover { background: #2E7D32; color: white; box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3); }

    .btn-back-minimal { text-decoration: none; color: #8B5B29; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 5px; }

    @media (max-width: 768px) {
        .edit-grid-container { grid-template-columns: 1fr; }
        .current-cover-wrapper { height: 300px; order: -1;}
        .image-upload-section { order: -1; }
    }
</style>
@endpush
