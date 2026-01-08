@extends('layouts.main')

@section('content')

<div style="
    background:linear-gradient(135deg, #22C9B8, #1FB3A6);
    min-height:100vh;
    padding:60px 40px;
    box-sizing:border-box;
">

    <div style="
        max-width:1100px;
        margin:auto;
        background:#ffffff;
        border-radius:28px;
        padding:50px;
        box-shadow:0 15px 40px rgba(0,0,0,0.12);
    ">

        <h2 style="color:#0E3A36; font-size:28px; font-weight:700; margin-bottom:25px; text-align:center;">
            🖼️ Gallery Foto Twibbon Kamu
        </h2>

        {{-- Tombol Back --}}
        <div style="text-align:center; margin-bottom:25px;">
            <a href="{{ route('dashboard') }}" 
               style="display:inline-block; background:#8670F5; color:white; padding:10px 20px; 
               border-radius:12px; text-decoration:none; font-weight:bold; margin-bottom:15px;">
               ⬅️ Kembali ke Dashboard
            </a>
        </div>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('photos.index') }}" style="text-align:center; margin-bottom:25px;">
            <input type="text" name="search" placeholder="Cari foto..." value="{{ request('search') }}"
                style="padding:8px 12px; border-radius:8px; border:1px solid #ccc; width:220px;">
            <button type="submit" style="padding:8px 12px; border:none; border-radius:8px; background:#22C9B8; color:white; cursor:pointer;">
                🔍 Cari
            </button>
        </form>

        {{-- PHOTO GRID --}}
        <div style="display:flex; flex-wrap:wrap; gap:16px; justify-content:center;">
            @foreach($photos as $photo)
                <div style="position:relative; width:200px; border-radius:12px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.08);">
                    <img src="{{ asset($photo->image_path) }}" alt="Foto Twibbon" style="width:100%; height:200px; object-fit:cover;">
                    
                    <form action="{{ route('photos.destroy', $photo->id) }}" method="POST"
                          style="position:absolute; top:8px; right:8px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin mau hapus foto ini? 🗑️')"
                                style="background:red; color:white; border:none; padding:4px 8px; border-radius:6px; font-size:12px; cursor:pointer;">
                            Hapus
                        </button>
                    </form>

                    <p style="text-align:center; font-size:12px; margin:6px 0; color:#555;">
                        {{ $photo->created_at->format('d M Y H:i') }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div style="text-align:center; margin-top:25px;">
            {{ $photos->links() }}
        </div>

    </div>

</div>

@endsection
