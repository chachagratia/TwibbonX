@extends('layouts.main')

@section('content')
<div style="text-align:center; margin-top:40px; max-width:420px; margin-left:auto; margin-right:auto;">

    <h2 style="color:#1E2D2F;">Welcome to TwibbonX 💚</h2>
    <p style="color:#6B8580; margin-bottom:25px; font-size:14px;">
        Hi {{ Auth::user()->name }}, ready to make your twibbon? 😎
    </p>

    <!-- Tombol Start Create Twibbon -->
    <a href="{{ route('capture') }}" 
       style="display:block; background:#53E0C2; color:white; padding:14px 30px; border-radius:12px; 
       font-weight:bold; text-decoration:none; font-size:18px; margin-bottom:15px;
       box-shadow:0 5px 15px rgba(83,224,194,0.3); transition:0.2s;">
        📸 Start Create Twibbon
    </a>

    <!-- Tombol Lihat Gallery Foto -->
    <a href="{{ route('photos.index') }}" 
       style="display:block; background:#8670F5; color:white; padding:14px 30px; border-radius:12px; 
       font-weight:bold; text-decoration:none; font-size:18px; margin-bottom:15px;
       box-shadow:0 5px 15px rgba(134,112,245,0.3); transition:0.2s;">
        🖼️ Lihat Gallery Foto
    </a>

    <!-- Info Jumlah Foto -->
    @php
        use App\Models\Photo;
        $photoCount = Photo::where('user_id', Auth::id())->count();
    @endphp
    <p style="color:#6B8580; margin-top:20px; font-size:14px;">
        Kamu sudah punya <strong>{{ $photoCount }}</strong> foto tersimpan 💾
    </p>

</div>
@endsection
