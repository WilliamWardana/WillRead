@extends('layouts.app')

@section('title', 'WillRead - Dashboard')
@section('body-class', 'dashboard-page')

@if(session('success'))
    <script>alert("{{ session('success') }}");</script>
@endif

@section('content')

<div class="dashboard-container">
    <div class="hero">
        <h1 style="font-size: 36px; margin-bottom: 10px; font-weight: 800; color: white;">Hello {{ Auth::user()->name }}, Welcome!</h1>
        <p style="opacity: 0.9; font-size: 17px; max-width: 600px; color: white;">Explore thousands of digital books from various genres and renowned authors. Find your favorite read today.</p>
    </div>

    <div class="section-header">
        <h2>Popular Authors</h2>
    </div>

    <div class="authors-scroll">
        @foreach ($authors as $author)
            <a href="{{ route('author.books', $author->id) }}">
                <div class="author-item">
                    <div class="author-photo">{{ substr($author->name, 0, 1) }}</div>
                    <p class="author-name" title="{{ $author->name }}">{{ $author->name }}</p>
                </div>
            </a>
        @endforeach
    </div>

    @foreach ($genres as $genre)
        <div class="section-header">
            <h2>{{ $genre->name }}</h2>
        </div>
        <div class="horizontal-scroll">
           @foreach ($genre->books as $book)
                @php
                    $authorName = $book->author->name ?? 'Unknown Author';
                @endphp

                <div class="book-card" onclick="openModal({{ json_encode($book) }}, '{{ $genre->name }}', '{{ $authorName }}')">
                    <div class="book-cover">
                        <img src="{{ asset('images/' . $book->cover_image) }}" alt="{{ $book->title }}">
                    </div>
                    <div class="book-info">
                        <div class="book-title">{{ $book->title }}</div>
                        <div class="book-author">{{ $authorName }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

</div>
@endsection

<div id="bookModal" class="modal-overlay" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <span class="close-btn" onclick="document.getElementById('bookModal').style.display='none'">&times;</span>

        <div class="modal-body">
            <div class="modal-image">
                <img id="modalCover" src="" alt="Book Cover">
            </div>

            <div class="modal-details">
                <div class="modal-text-content">
                    <h2 id="modalTitle"></h2>
                    <p class="modal-genre" id="modalGenre"></p>
                    <div class="modal-description">
                        <h3>Description</h3>
                        <p id="modalDesc"></p>
                    </div>
                </div>

                <div class="modal-actions">
                    <a href="#" id="borrowLink" class="btn-borrow" style="text-decoration: none;">Borrow</a>

                    <form id="collectionForm" method="POST" style="flex: 1; display: flex;">
                        @csrf
                        <button type="submit" class="btn-collect">Save to Collection</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('css')
<style>
.authors-scroll {
    display: flex;
    overflow-x: auto;
    padding-top: 20px;
    padding-bottom: 20px;
}

.author-item {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    margin: 10px
}

.author-item:hover {
    transform: translateY(-5px);
}

.author-item:hover .author-photo {
    background-color: #4B3D2D;
    color: #E3D4B9;
}

.modal-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(75, 61, 45, 0.7);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(4px);
}

.modal-content {
    background: #E3D4B9;
    color: #4B3D2D;
    padding: 30px;
    border-radius: 20px;
    width: 90%;
    max-width: 800px;
    position: relative;
    display: flex;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

.close-btn {
    position: absolute;
    top: 15px; right: 20px;
    font-size: 30px;
    cursor: pointer;
    color: #A69076;
    transition: 0.2s;
}

.close-btn:hover {
    color: #4B3D2D;
}

.modal-body {
    display: flex;
    gap: 30px;
}

.modal-image img {
    width: 250px;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

.modal-details {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: auto;
    min-height: 350px;
}

.modal-text-content {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.modal-details h2 {
    font-size: 28px;
    margin: 0;
    color: #2D241E;
}

.modal-genre {
    color: #4B3D2D;
    font-weight: bold;
    margin-bottom: 20px;
    text-transform: uppercase;
    font-size: 14px;
}

.modal-description h3 {
    font-size: 20px;
    margin-bottom: 5px;
    color: #4B3D2D;
}

.modal-description p {
    color: #5D4D3B;
    line-height: 1.4;
    font-size: 16px;
    font-weight: 600;
    margin: 0;
}

.modal-actions {
    margin-top: 30px;
    display: flex;
    flex-direction: row;
    gap: 15px;
    width: 100%;
}

.btn-borrow,
.btn-collect {
    flex: 1;
    padding: 15px;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    text-align: center;
    font-size: 16px;
}

.btn-borrow {
    background: #4B3D2D;
    color: #E3D4B9;
    border: none;
}

.btn-borrow:hover {
    background: #362c21;
}

.btn-collect {
    background: transparent;
    border: 2px solid #4B3D2D;
    color: #4B3D2D;
}

.btn-collect:hover {
    background: #fcfaf7;
}
</style>
@endpush

@push('js')
<script>
function openModal(book, genreName) {
    const modal = document.getElementById('bookModal');
    const borrowLink = document.getElementById('borrowLink');
    const collectionForm = document.getElementById('collectionForm');

    document.getElementById('modalCover').src = `/images/${book.cover_image}`;
    document.getElementById('modalTitle').innerText = book.title;
    document.getElementById('modalGenre').innerText = genreName;
    document.getElementById('modalDesc').innerText = book.description || 'No description available.';

    borrowLink.href = `/borrow/${book.id}`;

    collectionForm.action = `/add-collection/${book.id}`;

    modal.style.display = 'flex';
}


function closeModal(event) {
    if (event.target.classList.contains('modal-overlay')) {
        document.getElementById('bookModal').style.display = 'none';
    }
}
</script>
@endpush
