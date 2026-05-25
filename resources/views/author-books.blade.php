@extends('layouts.app')

@section('title', 'WillRead - Books by ' . $author->name)

@section('content')
<div class="dashboard-container" style="padding: 40px 20px;">
    <div style="background: #F9F4E8; padding: 40px; border-radius: 20px; margin-bottom: 40px; border: 1px solid #E3D4B9;">
        <h1 style="color: #4B3D2D; margin: 0; font-size: 36px;">{{ $author->name }}</h1>
        <p style="color: #A69076; font-size: 18px; margin-top: 10px;">Total Books: {{ $author->books->count() }}</p>
        <p style="color: #5D4D3B; line-height: 1.6; max-width: 800px; margin-top: 20px;">
            {{ $author->bio ?? 'No biography available for this author.' }}
        </p>
    </div>

    <h2 style="color: #4B3D2D; margin-bottom: 25px;">Works by this Author</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 30px;">
        @forelse ($author->books as $book)
            <div class="book-card" style="background: white; padding: 15px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                <div class="book-cover">
                    <img src="{{ asset('images/' . $book->cover_image) }}" alt="{{ $book->title }}" style="width: 100%; border-radius: 10px;">
                </div>
                <div class="book-info" style="margin-top: 15px;">
                    <div style="font-weight: bold; color: #4B3D2D; font-size: 16px;">{{ $book->title }}</div>
                    <div style="color: #A69076; font-size: 13px;">{{ $book->genre->name ?? 'Uncategorized' }}</div>
                </div>
                <button
                    onclick="openModal({{ json_encode($book) }}, '{{ $book->genre->name ?? 'Uncategorized' }}')"
                    style="width: 100%; margin-top: 15px; background: #4B3D2D; color: #E3D4B9; border: none; padding: 10px; border-radius: 8px; cursor: pointer; font-weight: bold;">
                    View Details
                </button>
            </div>
        @empty
            <p style="color: #A69076;">This author hasn't published any books yet.</p>
        @endforelse
    </div>
</div>

@endsection
