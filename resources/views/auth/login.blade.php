@extends('layouts.store')
@section('title', 'Login — Sadik Electronics')

@section('content')
    <div class="auth-wrap">
        <div class="card">
            <h1>Welcome back</h1>
            <p class="sub">Log in with your mobile number or email.</p>

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="login">Mobile number or email</label>
                    <input type="text" id="login" name="login" value="{{ old('login') }}" autocomplete="username" required
                        autofocus>
                    @error('login')
                    <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                    @error('password')
                    <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <label style="margin:0;font-weight:400"><input type="checkbox" name="remember" value="1"> Remember
                        me</label>
                </div>

                <button type="submit" class="btn">Log in</button>
            </form>

            <div class="foot">New here? <a href="{{ route('register') }}">Create an account</a></div>
        </div>
    </div>
@endsection