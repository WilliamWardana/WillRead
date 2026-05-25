@extends('layouts.app')

@section('title', 'WillRead - My Borrowings')

@section('content')
<div style="max-width: 1100px; margin: 50px auto; padding: 0 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="color: #4B3D2D; font-size: 28px;">My Borrowing History</h1>
        <a href="{{ route('dashboard') }}" style="background: #4B3D2D; color: #E3D4B9; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: bold; font-size: 14px;">+ Borrow More</a>
    </div>

    <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #F9F4E8; color: #4B3D2D; border-bottom: 2px solid #E3D4B9;">
                    <th style="padding: 20px;">Book</th>
                    <th style="padding: 20px;">Borrow Date</th>
                    <th style="padding: 20px;">Return Deadline</th>
                    <th style="padding: 20px;">Status</th>
                    <th style="padding: 20px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $borrowing)
                <tr style="border-bottom: 1px solid #F0E6D2; transition: 0.3s;" onmouseover="this.style.background='#FCFAF7'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 15px 20px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <img src="{{ asset('images/' . $borrowing->book->cover_image) }}" style="width: 45px; height: 65px; object-fit: cover; border-radius: 5px;">
                            <div>
                                <div style="font-weight: bold; color: #4B3D2D;">{{ $borrowing->book->title }}</div>
                                <div style="font-size: 12px; color: #A69076;">{{ $borrowing->book->author->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 20px; color: #5D4D3B;">{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d M Y') }}</td>
                    <td style="padding: 20px; color: #5D4D3B;">{{ \Carbon\Carbon::parse($borrowing->due_at)->format('d M Y') }}</td>
                    <td style="padding: 20px;">
                        @if($borrowing->status == 'borrowed')
                            <span style="background: #E8F5E9; color: #2E7D32; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">Borrowed</span>
                        @elseif($borrowing->status == 'waiting')
                            <span style="background: #ebfbff; color: #335275; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">Waiting</span>
                        @elseif($borrowing->status == 'returned')
                            <span style="background: #E3F2FD; color: #1565C0; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">Returned</span>
                        @else
                            <span style="background: #FFEBEE; color: #C62828; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">{{ ucfirst($borrowing->status) }}</span>
                        @endif
                    </td>
                    <td style="padding: 20px;">
                        @if($borrowing->status == 'borrowed')
                            <form action="{{ route('borrow.return', $borrowing->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    onclick="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')"
                                    style="background: transparent; border: 1px solid #4B3D2D; color: #4B3D2D; padding: 5px 15px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: bold; transition: 0.3s;"
                                    onmouseover="this.style.background='#4B3D2D'; this.style.color='#E3D4B9'"
                                    onmouseout="this.style.background='transparent'; this.style.color='#4B3D2D'">
                                    Return Book
                                </button>
                            </form>
                        @elseif ($borrowing->status == 'waiting')
                            <button type="submit" style="background: transparent; border: 1px solid #335275; color: #335275; padding: 5px 15px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: bold; transition: 0.3s;">
                                Confirm to Admin
                            </button>
                        @else
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <span style="color: #A69076; font-size: 13px;">Returned on:</span>
                                <span style="color: #4B3D2D; font-size: 13px; font-weight: bold;">
                                    {{ \Carbon\Carbon::parse($borrowing->returned_at)->format('d M Y') }}
                                </span>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 50px; text-align: center; color: #A69076;">
                        No borrowing history found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
