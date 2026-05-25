@extends('layouts.app')

@section('title', 'WillRead - My Collection')
@section('body-class', 'collection-page')

@section('content')
<div class="mesh-background"></div>

<div class="dashboard-container">
    <div class="section-header">
        <h2>My Personal Collection</h2>
        <p style="color: #4B3D2D; opacity: 0.8; font-weight: 600;">You have {{ $collection->count() }} books in your library.</p>
    </div>

    @if($collection->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3>Your collection is empty.</h3>
            <p>Go find some books to add to your personal library.</p>
            <a href="{{ route('dashboard') }}" class="btn-primary">Explore Books</a>
        </div>
    @else
        <div class="collection-grid">
            @foreach ($collection as $book)
                @php
                    $authorName = $book->author->name ?? 'Unknown Author';
                @endphp
                <div class="book-card-large">
                    <div class="book-cover-large">
                        <img src="{{ asset('images/' . ($book->cover_image ?? 'default.jpg')) }}" alt="{{ $book->title }}">
                    </div>
                    <div class="book-info-large">
                        <div class="book-title-large" title="{{ $book->title }}">{{ $book->title }}</div>
                        <div class="book-author-large">{{ $authorName }}</div>
                    </div>

                    <div class="card-actions-large">
                        <button
                            onclick="openModal({{ json_encode($book) }}, '{{ $book->genre->name ?? 'Uncategorized' }}', '{{ $authorName }}')"
                            class="btn-borrow-card">
                            Borrow Now
                        </button>

                        <form action="{{ route('collection.remove', $book->id) }}" method="POST" onsubmit="return confirm('Remove from collection?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-remove-large" title="Remove from Collection">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18"></path>
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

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
                    <p id="modalAuthor"></p>
                    <p class="modal-genre" id="modalGenre"></p>
                    <div class="modal-description">
                        <h3>Description</h3>
                        <p id="modalDesc"></p>
                    </div>
                </div>
                <div class="modal-actions">
                    <a href="#" id="borrowLink" class="btn-borrow">Borrow Book Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .mesh-background {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: -2;
        background:
            radial-gradient(at 0% 0%, rgba(217, 203, 160, 0.4) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(75, 61, 45, 0.2) 0px, transparent 50%),
            radial-gradient(at 50% 50%, rgba(166, 124, 77, 0.1) 0px, transparent 50%);
        filter: blur(60px);
        animation: meshFlow 20s infinite alternate;
    }

    @keyframes meshFlow {
        from { transform: scale(1); }
        to { transform: scale(1.1) rotate(2deg); }
    }

    .collection-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .book-card-large {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 25px;
        padding: 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .book-card-large:hover {
        transform: translateY(-10px);
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 20px 35px rgba(75, 61, 45, 0.15);
    }

    .book-cover-large {
        width: 100%;
        height: 330px;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .book-cover-large img {
        width: 100%; height: 100%; object-fit: cover; transition: 0.5s;
    }

    .book-card-large:hover .book-cover-large img { transform: scale(1.1); }

    .book-info-large { margin-bottom: 15px; flex-grow: 1; text-align: left; }
    .book-title-large {
        font-weight: 800;
        font-size: 17px;
        color: #2D241E;
        margin-bottom: 5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .book-author-large { font-size: 14px; color: #8B5B29; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }

    .card-actions-large {
        display: flex;
        gap: 12px;
        align-items: center;
        width: 100%;
        margin-top: auto;
    }

    .btn-borrow-card {
        flex: 1;
        background: #4B3D2D;
        color: #E3D4B9;
        border: none;
        padding: 16px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 800;
        font-size: 14px;
        transition: 0.3s;
    }
    .btn-borrow-card:hover { background: #2D241E; transform: translateY(-2px); }

    .btn-remove-large {
        background: #e74c3c;
        color: white;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 12px;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .btn-remove-large:hover { background: #c0392b; transform: scale(1.1); }

    .empty-state { text-align: center; padding: 100px 20px; }
    .empty-icon { font-size: 60px; margin-bottom: 20px; }
    .btn-primary { display: inline-block; background: #4B3D2D; color: #E3D4B9; padding: 15px 30px; border-radius: 12px; text-decoration: none; font-weight: 800; margin-top: 20px; }
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(75, 61, 45, 0.85); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(10px); }
    .modal-content { background: rgba(249, 244, 232, 0.95); backdrop-filter: blur(20px); padding: 40px; border-radius: 30px; width: 90%; max-width: 850px; border: 1px solid rgba(255,255,255,0.5); box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
    .modal-body { display: flex; gap: 40px; }
    .modal-image img { width: 280px; height: 400px; object-fit: cover; border-radius: 20px; }
    .modal-details h2 { font-size: 32px; color: #2D241E; font-weight: 800; }
    #modalAuthor { color: #A69076; font-weight: 800; margin: 5px 0 15px; font-size: 18px; }
    .modal-genre { display: inline-block; background: #E3D4B9; color: #4B3D2D; padding: 6px 18px; border-radius: 50px; font-weight: 800; text-transform: uppercase; font-size: 12px; margin-bottom: 25px; }
    .btn-borrow { display: block; background: #4B3D2D; color: #E3D4B9; padding: 20px; border-radius: 15px; font-weight: 800; text-align: center; text-decoration: none; font-size: 16px; }
    .close-btn { position: absolute; top: 25px; right: 30px; font-size: 35px; cursor: pointer; color: #A69076; }

    @media (max-width: 768px) {
        .modal-body { flex-direction: column; align-items: center; }
        .modal-image img { width: 200px; height: auto; }
        .collection-grid { grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; }
        .btn-remove-large { width: 45px; height: 45px; }
    }
</style>
@endpush

@push('js')
<script>
function openModal(book, genreName, authorName) {
    if(!book) return;

    const modal = document.getElementById('bookModal');
    const borrowLink = document.getElementById('borrowLink');

    document.getElementById('modalCover').src = `/images/${book.cover_image || 'default.jpg'}`;
    document.getElementById('modalTitle').innerText = book.title;
    document.getElementById('modalAuthor').innerText = "By " + authorName;
    document.getElementById('modalGenre').innerText = genreName;
    document.getElementById('modalDesc').innerText = book.description || 'No description available.';

    borrowLink.href = `/borrow/${book.id}`;
    modal.style.display = 'flex';
}

function closeModal(event) {
    if (event.target.classList.contains('modal-overlay')) {
        document.getElementById('bookModal').style.display = 'none';
    }
}
</script>
@endpush
