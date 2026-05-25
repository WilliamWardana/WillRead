@extends('layouts.app')

@section('title', 'WillRead - Borrow Book')

@section('content')
<div style="min-height: calc(100vh - 80px); display: flex; align-items: center; justify-content: center; padding: 20px;">

    <div style="max-width: 900px; width: 100%; background: #FFFFFF; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); display: flex; overflow: hidden;">

        <div style="background: #4B3D2D; padding: 40px; width: 35%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #E3D4B9;">
            <img src="{{ asset('images/' . $book->cover_image) }}" style="width: 100%; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.3);">
            <h2 style="margin-top: 20px; text-align: center; font-size: 20px;">{{ $book->title }}</h2>
            <p style="opacity: 0.8; font-size: 14px;">{{ $book->author }}</p>
        </div>

        <div style="padding: 40px; width: 65%;">
            <h1 style="color: #4B3D2D; margin-bottom: 10px;">Borrow Confirmation</h1>
            <p style="color: #A69076; margin-bottom: 30px;">Please confirm your borrowing details below.</p>

            <form action="{{ route('borrow.store') }}" method="POST">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #4B3D2D;">Borrower Name</label>
                    <input type="text" value="{{ Auth::user()->name }}" disabled style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #D9CBA0; background: #F9F4E8; color: #4B3D2D;">
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                    <div style="flex: 1;">
                        <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #4B3D2D;">Borrow Date</label>
                        <input type="date" name="borrow_date" value="{{ $borrowDate }}" readonly style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #D9CBA0; background: #F9F4E8;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; font-weight: bold; margin-bottom: 8px; color: #4B3D2D;">Return Date (Max 7 Days)</label>
                        <input type="date"
                            name="return_date"
                            value=""
                            min="{{ $borrowDate }}"
                            max="{{ $maxReturnDate }}"
                            required
                            style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #D9CBA0; background: #FFFFFF; color: #4B3D2D;">
                    </div>
                </div>

                <div style="display: flex; gap: 15px;">
                    <a href="{{ route('dashboard') }}" style="flex: 1; text-align: center; padding: 15px; border-radius: 10px; border: 2px solid #4B3D2D; color: #4B3D2D; text-decoration: none; font-weight: bold;">Cancel</a>
                    <button type="submit" style="flex: 2; padding: 15px; border-radius: 10px; background: #4B3D2D; color: #E3D4B9; border: none; font-weight: bold; cursor: pointer; transition: 0.3s;">Confirm Borrowing</button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
