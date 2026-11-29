@extends('account.layout')
@section('title', 'My account — Sadik Electronics')

@section('account')
    <h2 class="section-title">My Account Information</h2>
    <div class="info-card">
        <button type="button" class="pill card-action" onclick="document.getElementById('profile-modal').showModal()">Edit
            Profile</button>
        <div>
            <div class="k">Full Name</div>
            <div class="v">{{ $customer->name }}</div>
        </div>
        <div>
            <div class="k">Mobile Number</div>
            <div class="v">{{ $customer->phone }}</div>
        </div>
        <div>
            <div class="k">Birthday</div>
            <div class="v">{{ $customer->birthday?->format('Y-m-d') ?? '—' }}</div>
        </div>
    </div>

    <h2 class="section-title">Account Security</h2>
    <div class="info-card">
        <button type="button" class="pill light card-action"
            onclick="document.getElementById('security-modal').showModal()">Change</button>
        <div>
            <div class="k">Email</div>
            <div class="v">{{ $customer->email ?: '—' }}</div>
        </div>
        <div>
            <div class="k">Password</div>
            <div class="v">••••••••••</div>
        </div>
    </div>

    {{-- Edit profile --}}
    <dialog class="modal" id="profile-modal">
        <form method="POST" action="{{ route('account.profile') }}" class="modal-body" novalidate>
            @csrf @method('PUT')
            <h3>Edit Profile</h3>

            <div class="field">
                <label for="p-name">Full name</label>
                <input type="text" id="p-name" name="name" value="{{ old('name', $customer->name) }}" required>
                @if ($errors->profile->has('name'))
                <div class="error">{{ $errors->profile->first('name') }}</div> @endif
            </div>

            <div class="field">
                <label for="p-phone">Mobile number</label>
                <input type="tel" id="p-phone" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                @if ($errors->profile->has('phone'))
                <div class="error">{{ $errors->profile->first('phone') }}</div> @endif
            </div>

            <div class="field">
                <label for="p-birthday">Birthday</label>
                <input type="date" id="p-birthday" name="birthday"
                    value="{{ old('birthday', $customer->birthday?->format('Y-m-d')) }}"
                    max="{{ now()->subDay()->format('Y-m-d') }}"
                    style="width:100%;padding:11px 12px;border:1px solid var(--border);border-radius:var(--radius);font:15px Inter,sans-serif">
                @if ($errors->profile->has('birthday'))
                <div class="error">{{ $errors->profile->first('birthday') }}</div> @endif
            </div>

            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Cancel</button>
                <button type="submit" class="btn">Save</button>
            </div>
        </form>
    </dialog>

    {{-- Change email / password --}}
    <dialog class="modal" id="security-modal">
        <form method="POST" action="{{ route('account.security') }}" class="modal-body" novalidate>
            @csrf @method('PUT')
            <h3>Account Security</h3>

            <div class="field">
                <label for="s-email">Email</label>
                <input type="email" id="s-email" name="email" value="{{ old('email', $customer->email) }}">
                @if ($errors->security->has('email'))
                <div class="error">{{ $errors->security->first('email') }}</div> @endif
            </div>

            <div class="field">
                <label for="s-new">New password <span style="font-weight:400;color:var(--muted)">(leave blank to keep
                        current)</span></label>
                <input type="password" id="s-new" name="password" autocomplete="new-password">
                @if ($errors->security->has('password'))
                <div class="error">{{ $errors->security->first('password') }}</div> @endif
            </div>

            <div class="field">
                <label for="s-confirm">Confirm new password</label>
                <input type="password" id="s-confirm" name="password_confirmation" autocomplete="new-password">
            </div>

            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Cancel</button>
                <button type="submit" class="btn">Save</button>
            </div>
        </form>
    </dialog>

    @if ($errors->profile->any())
        <script>document.getElementById('profile-modal').showModal();</script>
    @endif
    @if ($errors->security->any())
        <script>document.getElementById('security-modal').showModal();</script>
    @endif
@endsection