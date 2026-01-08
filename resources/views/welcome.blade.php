@extends('layouts.main')

@section('content')

<div style="
    background:linear-gradient(135deg, #22C9B8, #1FB3A6);
    min-height:100vh;
    padding:80px 60px;
    box-sizing:border-box;
">

    <div style="
        max-width:1100px;
        margin:auto;
        background:#ffffff;
        border-radius:28px;
        padding:60px;
        display:flex;
        align-items:center;
        gap:60px;
        box-shadow:0 15px 40px rgba(0,0,0,0.12);
    ">

        {{-- LEFT CONTENT --}}
        <div style="flex:1;">
            <h1 style="
                font-size:44px;
                line-height:1.2;
                margin-bottom:18px;
                color:#0E3A36;
                font-weight:700;
            ">
                Platform Twibbon <br> untuk Kebutuhan Perusahaan
            </h1>

            <p style="
                font-size:15.5px;
                color:#555;
                max-width:420px;
                line-height:1.7;
                margin-bottom:30px;
            ">
                Kelola dan gunakan Twibbon secara profesional
                untuk mendukung kegiatan kampanye, event,
                dan komunikasi brand perusahaan.
            </p>

            <ul style="
                padding-left:18px;
                font-size:14.5px;
                color:#444;
                line-height:1.8;
            ">
                <li>Mendukung branding perusahaan</li>
                <li>Mudah digunakan oleh karyawan</li>
                <li>Hasil siap dibagikan ke media sosial</li>
            </ul>
        </div>

        {{-- RIGHT CONTENT --}}
        <div style="flex:1; text-align:center;">

            {{-- PREVIEW CARD --}}
            <div style="
                background:#F5FFFD;
                border-radius:18px;
                padding:22px;
                margin-bottom:26px;
                box-shadow:0 6px 18px rgba(0,0,0,0.08);
            ">
                <p style="
                    font-size:14px;
                    color:#666;
                    margin-bottom:12px;
                ">
                    Contoh Tampilan Twibbon
                </p>

                <img 
    src="{{ asset('images/sample-twibbon.jpg') }}"
    alt="Contoh Twibbon Perusahaan"
    style="border-radius:14px; width:100%; max-width:260px;"
>

            </div>

            {{-- ACTION BUTTON --}}
            <div style="display:flex; justify-content:center; gap:16px;">
                <a href="/login">
                    <button style="
                        background:#22C9B8;
                        border:none;
                        padding:13px 26px;
                        border-radius:10px;
                        font-size:15px;
                        font-weight:600;
                        color:white;
                        cursor:pointer;
                    ">
                        Login
                    </button>
                </a>

                <a href="/register">
                    <button style="
                        background:white;
                        border:2px solid #22C9B8;
                        padding:13px 26px;
                        border-radius:10px;
                        font-size:15px;
                        font-weight:600;
                        color:#22C9B8;
                        cursor:pointer;
                    ">
                        Register
                    </button>
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
