@extends('layouts.admin')

@section('admin-content')
@if ($errors->any())
    <div style="background: #ffdbdb; color: #a94442; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="admin-dashboard-container">
    <div class="dashboard-header">
        <div class="header-text">
            <h1>Add New Book</h1>
            <p>Input data buku ke sistem <strong>WillRead</strong> secara detail.</p>
        </div>
    </div>

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-main-grid">
            <div class="form-column">
                <div class="glass-card inner-form">
                    <h2 class="section-title">Identitas Buku</h2>
                    <div class="input-grid">
                        <div class="form-group full-width">
                            <label>Judul Buku</label>
                            <input type="text" name="title" class="willread-input" placeholder="Masukkan judul lengkap..." required>
                        </div>
                        <div class="form-group">
                            <label>ISBN</label>
                            <input type="text" name="isbn" class="willread-input" placeholder="Contoh: 978-602-..." required>
                        </div>
                        <div class="form-group">
                            <label>Tahun Terbit</label>
                            <input type="number" name="published_year" class="willread-input" placeholder="YYYY">
                        </div>
                        <div class="form-group">
                            <label>Penulis</label>
                            <select name="author_id" class="willread-input">
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Genre</label>
                            <select name="genre_id" class="willread-input">
                                @foreach($genres as $genre)
                                    <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Penerbit</label>
                            <input type="text" name="publisher" class="willread-input" placeholder="Nama perusahaan penerbit">
                        </div>
                    </div>
                </div>

                <div class="glass-card inner-form" style="margin-top: 20px;">
                    <h2 class="section-title">Sinopsis</h2>
                    <textarea name="description" class="willread-input" rows="5" placeholder="Tulis deskripsi singkat buku..."></textarea>
                </div>
            </div>

            <div class="form-column">
                <div class="glass-card inner-form">
                    <h2 class="section-title">Manajemen Stok</h2>
                    <div class="input-grid">
                        <div class="form-group">
                            <label>Total Stok</label>
                            <input type="number" name="stock" class="willread-input" placeholder="0" required>
                        </div>
                        <div class="form-group">
                            <label>Tersedia</label>
                            <input type="number" name="available_stock" class="willread-input" placeholder="0" required>
                        </div>
                        <div class="form-group full-width">
                            <label>Lokasi Rak</label>
                            <input type="text" name="location" class="willread-input" placeholder="Contoh: Lantai 1, Rak A-2">
                        </div>
                    </div>
                </div>

                <div class="glass-card inner-form" style="margin-top: 20px;">
                    <h2 class="section-title">Cover Buku</h2>
                    <div class="file-upload-box">
                        <input type="file" name="cover_image" id="cover_image" class="file-hidden" onchange="previewImage(this)">
                        <label for="cover_image" class="file-dropzone">
                            <div id="preview-container">
                                <span class="upload-icon">📸</span>
                                <p>Klik untuk upload cover</p>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-save-full">Simpan ke Database</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('css')
<style>
    .form-main-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 25px; margin-top: 20px; }
    .inner-form { padding: 30px; border-radius: 20px; background: rgba(255, 255, 255, 0.6); }
    .section-title { font-size: 16px; font-weight: 800; color: #8B5B29; margin-bottom: 20px; text-transform: uppercase; border-left: 4px solid #4B3D2D; padding-left: 15px; }

    .input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .full-width { grid-column: span 2; }

    .willread-input {
        width: 100%;
        background: white;
        border: 1px solid rgba(75, 61, 45, 0.15);
        padding: 12px 15px;
        border-radius: 10px;
        color: #4B3D2D;
        font-weight: 600;
    }

    .file-dropzone {
        display: block;
        border: 2px dashed rgba(75, 61, 45, 0.3);
        padding: 40px 20px;
        text-align: center;
        border-radius: 15px;
        cursor: pointer;
        transition: 0.3s;
    }
    .file-dropzone:hover { background: rgba(75, 61, 45, 0.05); border-color: #4B3D2D; }
    .file-hidden { display: none; }

    .btn-save-full {
        width: 100%;
        margin-top: 25px;
        background: #4B3D2D;
        color: #E3D4B9;
        padding: 18px;
        border: none;
        border-radius: 15px;
        font-weight: 800;
        font-size: 16px;
        cursor: pointer;
        box-shadow: 0 10px 20px rgba(75, 61, 45, 0.2);
        transition: 0.3s;
    }
    .btn-save-full:hover { transform: translateY(-3px); background: #362c21; }
</style>
@endpush

@push('js')
<script>
function previewImage(input) {
    const container = document.getElementById('preview-container');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            container.innerHTML = `
                <img src="${e.target.result}"
                     style="max-width: 100%; max-height: 180px; border-radius: 10px; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                <p style="margin-top: 10px; font-size: 12px; color: #8B5B29; font-weight: bold;">Klik untuk ganti foto</p>
            `;
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
