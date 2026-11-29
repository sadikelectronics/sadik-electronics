@extends('layouts.store')
@section('title', 'Create account — Sadik Electronics')

@section('content')
    <div class="auth-wrap">
        <div class="card">
            <h1>Create account</h1>
            <p class="sub">Register to track orders and check out faster.</p>

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                    @error('name')
                    <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="phone">Mobile number</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX"
                        autocomplete="tel" required>
                    @error('phone')
                    <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="email">Email <span style="font-weight:400;color:var(--muted)">(optional)</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email">
                    @error('email')
                    <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required>
                    @error('password')
                    <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" required>
                </div>

                <div class="field">
                    <label for="referral_code">Referral code <span
                            style="font-weight:400;color:var(--muted)">(optional)</span></label>
                    <input type="text" id="referral_code" name="referral_code"
                        value="{{ old('referral_code', $referralCode ?? '') }}" placeholder="e.g. AB12CD34"
                        autocomplete="off" style="text-transform:uppercase">
                    @error('referral_code')
                    <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn">Create account</button>
            </form>

            <div class="foot">Already have an account? <a href="{{ route('login') }}">Log in</a></div>
        </div>
    </div>
@endsection