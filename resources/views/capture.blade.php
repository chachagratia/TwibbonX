@extends('layouts.main')

@section('content')

<div style="
    max-width:420px;
    margin:40px auto;
    background:white;
    padding:28px;
    border-radius:24px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    text-align:center;
">

    <h2 style="margin-bottom:6px;">📸 Capture Twibbon</h2>
    <p style="font-size:14px;color:#64748b;">
        Halo {{ Auth::user()->name }}, pilih mode dulu ya 
    </p>

    {{-- MODE FOTO (PALING ATAS) --}}
    <div style="margin:20px 0;">
        <button id="singleMode" class="btn btn-primary">📸 1 Foto</button>
        <button id="collageMode" class="btn btn-warning">🧩 Kolase</button>
        <p style="font-size:14px;color:#64748b;">
        {{ Auth::user()->name }}, ayo senyum dulu 😚
    </p>
    </div>

    {{-- CAMERA --}}
    <video id="camera" autoplay playsinline width="300" height="300"
        style="
            border-radius:22px;
            background:black;
            object-fit:cover;
        ">
    </video>

    {{-- CAMERA CONTROL --}}
    <div style="margin-top:14px;">
        <button id="rotateBtn" class="btn btn-outline">🔁 Rotate</button>
        <button id="takePhoto" class="btn btn-secondary">📸 Take</button>
        <button id="flipBtn" class="btn btn-outline">🔍 Mirror</button>
    </div>

    {{-- RESULT --}}
    <p style="margin-top:22px;font-weight:600;">Hasil Foto</p>
    <canvas id="preview" width="300" height="300"
        style="
            border:2px solid #67C9A9;
            border-radius:22px;
        ">
    </canvas>

    {{-- TWIBBON --}}
    <div style="margin-top:22px;">
        <p style="font-weight:600;">Pilih Twibbon </p>

        <div class="twibbon-carousel" style="justify-content:center;">
            <img src="/twibbon/twibbon1.png" class="twibbon-option" data-src="/twibbon/twibbon1.png">
            <img src="/twibbon/twibbon2.png" class="twibbon-option" data-src="/twibbon/twibbon2.png">
            <img src="/twibbon/twibbon3.png" class="twibbon-option" data-src="/twibbon/twibbon3.png">
        </div>

        <button id="applyTwibbon" class="btn btn-secondary" style="margin-top:10px;">
            Pakai Twibbon
        </button>
    </div>

    {{-- TEXT --}}
    <p style="font-weight:600;">Tambah Teks</p>

<input id="textInput" type="text" placeholder="Tulis teks"
    style="width:100%;padding:10px;border-radius:12px;border:1px solid #cbd5f5;margin-bottom:8px;">

<div style="display:flex;gap:8px;align-items:center;justify-content:center;margin-bottom:8px;">

    <input type="color" id="textColor"
        style="width:36px;height:36px;border-radius:8px;border:none;cursor:pointer;">

    <select id="textSize"
        style="padding:6px;border-radius:8px;border:1px solid #cbd5f5;">
        <option value="16">16px</option>
        <option value="20">20px</option>
        <option value="24" selected>24px</option>
        <option value="30">30px</option>
    </select>

    <button id="boldBtn" class="btn btn-outline">B</button>
    <button id="italicBtn" class="btn btn-outline">I</button>
    <button id="underlineBtn" class="btn btn-outline">U</button>

</div>

<button id="addTextBtn" class="btn btn-primary" style="width:100%;">
    ➕ Terapkan Teks
</button>
<button id="removeTextBtn" class="btn btn-outline" style="width:100%; margin-top:8px;">
    ❌ Hapus Teks
</button>


    {{-- SAVE --}}
    <div style="margin-top:24px;">
        <button id="savePhoto" class="btn btn-dark">💾 Simpan</button>
        <button id="downloadPhoto" class="btn btn-primary">⬇️ Download</button>
    </div>

    {{-- GALLERY --}}
    <a href="{{ route('photos.index') }}"
       style="
            display:block;
            margin-top:22px;
            background:#53E0C2;
            color:white;
            padding:14px;
            border-radius:14px;
            text-decoration:none;
            font-weight:600;
       ">
        🖼️ Lihat Gallery
    </a>

</div>

@vite(['resources/css/app.css', 'resources/js/capture.js'])
@endsection
