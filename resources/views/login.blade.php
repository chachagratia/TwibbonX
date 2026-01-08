@extends('layouts.main')

@section('content')

<div style="max-width: 380px; background:white; padding:25px; border-radius:15px; margin:auto; box-shadow:0px 5px 15px rgba(0,0,0,0.05); margin-top:50px;">
    
    <h2 style="text-align:center; color:#1E2D2F;">Login</h2>

    {{-- Success message from registration --}}
    @if(session('success'))
        <p style="color: green; text-align:center; margin-top:10px;">{{ session('success') }}</p>
    @endif

    {{-- Error message --}}
    @if($errors->any())
        <p style="color: red; text-align:center; margin-top:10px;">
            {{ $errors->first() }}
        </p>
    @endif

    <form action="/login" method="POST" style="display:flex; flex-direction:column; align-items:center; gap:16px; margin-top:25px;">
        @csrf

        <input 
            name="email"
            type="email" 
            placeholder="Email"
            style="width:90%; max-width:300px; padding:14px; border-radius:12px; border:1px solid #BEEDE4; font-size:15px;"
        >

        <input 
            name="password"
            type="password" 
            placeholder="Password"
            style="width:90%; max-width:300px; padding:14px; border-radius:12px; border:1px solid #BEEDE4; font-size:15px;"
        >

        <button 
            style="width:90%; max-width:300px; margin-top:10px; background:#53E0C2; border:none; padding:14px; border-radius:12px; cursor:pointer; font-size:17px; color:white; font-weight:600; transition:0.2s; box-shadow:0 4px 10px rgba(83,224,194,0.4);"
            onmouseover="this.style.transform='scale(1.04)'"
            onmouseout="this.style.transform='scale(1)'"
        >
            Login
        </button>

    </form>

    <p style="text-align:center; font-size:14px; margin-top:10px;">
        Don't have an account? <a href="/register">Register</a>
    </p>
</div>

@endsection
