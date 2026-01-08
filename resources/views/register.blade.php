@extends('layouts.main')

@section('content')

<div style="max-width: 380px; background:white; padding:25px; border-radius:15px; margin:auto; box-shadow:0px 5px 15px rgba(0,0,0,0.05);">
    <h2 style="text-align:center; color:#1E2D2F; font-weight:600; margin-bottom: 10px;">
        Create Account
    </h2>

    <form action="/register" method="POST" style="display:flex; flex-direction:column; align-items:center; gap:16px; margin-top:25px;">
        @csrf

        <input 
            type="text" 
            name="name"
            placeholder="Full Name"
            style="width:100%; padding:14px; border-radius:12px; border:1px solid #BEEDE4; font-size:15px;"
        >

        <input 
            type="email" 
            name="email"
            placeholder="Email"
            style="width:100%; padding:14px; border-radius:12px; border:1px solid #BEEDE4; font-size:15px;"
        >

        <input 
            type="password" 
            name="password"
            placeholder="Password"
            style="width:100%; padding:14px; border-radius:12px; border:1px solid #BEEDE4; font-size:15px;"
        >

        <button 
            type="submit"
            style="width:100%; margin-top:10px; background:#53E0C2; border:none; padding:14px; border-radius:12px; cursor:pointer; font-size:17px; color:white; font-weight:600; transition:0.2s; box-shadow:0 4px 10px rgba(83,224,194,0.4);"
            onmouseover="this.style.transform='scale(1.04)'"
            onmouseout="this.style.transform='scale(1)'"
        >
            Register
        </button>

    </form>

    <p style="text-align:center; font-size:14px; margin-top:10px;">
        Already have an account? <a href="/login" style="color:#1E60FF;">Login</a>
    </p>
</div>

@endsection
