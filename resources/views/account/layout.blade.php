@extends('layouts.store')

@push('styles')
    <style>
        .account-grid {
            display: grid;
            grid-template-columns: 340px minmax(0, 1fr);
            gap: 16px;
            margin-top: 24px;
            align-items: start;
        }

        .side,
        .panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            min-width: 0;
        }

        .side {
            padding: 20px;
        }

        .panel {
            padding: 28px;
            min-height: 520px;
        }

        .profile-head {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 14px;
        }

        .avatar-wrap {
            position: relative;
            flex-shrink: 0;
            margin: 0;
        }

        .avatar {
            position: relative;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: grid;
            place-items: center;
            font: 800 26px 'Plus Jakarta Sans', sans-serif;
            flex-shrink: 0;
            cursor: pointer;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            display: block;
        }

        .avatar-cam {
            position: absolute;
            right: -2px;
            bottom: -2px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid var(--border);
            color: var(--primary);
            display: grid;
            place-items: center;
            transition: background .2s, color .2s;
        }

        .avatar:hover .avatar-cam {
            background: var(--primary);
            color: #fff;
        }

        .avatar-rm {
            display: block;
            margin-top: 2px;
            padding: 0;
            border: 0;
            background: none;
            color: #b91c1c;
            font-size: 12.5px;
            cursor: pointer;
        }

        .avatar-rm:hover {
            text-decoration: underline;
        }

        .profile-head h2 {
            margin: 0;
            font-size: 19px;
            color: var(--primary);
            line-height: 1.25;
        }

        .profile-head small {
            color: var(--muted);
            font-size: 13.5px;
        }

        .menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .menu li a,
        .menu li button.menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 13px 14px;
            border-radius: var(--radius);
            color: var(--text);
            font: 500 14.5px Inter, sans-serif;
            background: none;
            border: 0;
            cursor: pointer;
            text-align: left;
        }

        .menu li a:hover,
        .menu li button.menu-link:hover {
            background: var(--bg);
        }

        .menu li a.active {
            background: var(--primary);
            color: #fff;
        }

        .menu svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .menu .label {
            flex: 1;
        }

        .menu .chev {
            width: 16px;
            height: 16px;
            opacity: .55;
        }

        .menu .soon {
            opacity: .55;
            cursor: not-allowed;
        }

        .menu .soon-tag {
            font-size: 10.5px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 99px;
            padding: 1px 7px;
            color: var(--muted);
        }

        .section-title {
            font-size: 22px;
            color: var(--primary);
            margin: 0 0 14px;
        }

        .info-card {
            position: relative;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 26px 28px;
            margin-bottom: 28px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px 32px;
        }

        .info-card .k {
            font-size: 13.5px;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .info-card .v {
            font: 600 16px 'Plus Jakarta Sans', sans-serif;
            min-height: 22px;
        }

        .card-action {
            position: absolute;
            top: 16px;
            right: 16px;
        }

        .pill {
            border: 0;
            border-radius: 99px;
            padding: 8px 18px;
            font: 600 13px Inter, sans-serif;
            cursor: pointer;
            background: var(--primary);
            color: #fff;
        }

        .pill.light {
            background: #fff;
            color: #DC2626;
            border: 1px solid var(--border);
        }

        .flash {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
            padding: 10px 14px;
            border-radius: var(--radius);
            margin-bottom: 18px;
            font-size: 14px;
        }

        dialog.modal {
            border: 0;
            border-radius: 10px;
            padding: 0;
            width: min(460px, 92vw);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
        }

        dialog.modal::backdrop {
            background: rgba(19, 78, 74, .45);
        }

        .modal-body {
            padding: 26px;
        }

        .modal-body h3 {
            margin: 0 0 18px;
            font-size: 20px;
            color: var(--secondary);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }

        .modal-actions .btn {
            width: auto;
            flex: 1;
        }

        .btn.ghost {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn.ghost:hover {
            background: var(--bg);
        }

        /* ---------- Tablet ---------- */
        @media (max-width: 900px) {
            .account-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
                margin-top: 12px;
            }
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .side {
                padding: 14px;
            }

            .panel {
                padding: 16px 14px;
                min-height: 0;
                overflow-x: auto;
            }

            .profile-head {
                gap: 12px;
                padding-bottom: 12px;
                margin-bottom: 8px;
            }

            .profile-head h2 {
                font-size: 17px;
                overflow-wrap: anywhere;
            }

            .profile-head small {
                font-size: 13px;
            }

            .menu li a,
            .menu li button.menu-link {
                padding: 10px 12px;
                font-size: 14px;
                gap: 10px;
            }

            .menu svg {
                width: 18px;
                height: 18px;
            }

            .menu .chev {
                width: 14px;
                height: 14px;
            }

            .section-title {
                font-size: 18px;
                margin: 0 0 10px;
            }

            .info-card {
                grid-template-columns: minmax(0, 1fr);
                gap: 14px;
                padding: 16px 14px;
                margin-bottom: 20px;
            }

            .info-card .k {
                font-size: 12.5px;
                margin-bottom: 2px;
            }

            .info-card .v {
                font-size: 15px;
                min-height: 0;
                overflow-wrap: anywhere;
            }

            /* Edit / Change buttons no longer float over the fields */
            .card-action {
                position: static;
                order: 99;
                justify-self: start;
            }

            .pill {
                padding: 8px 18px;
                font-size: 13px;
            }

            .flash {
                padding: 9px 12px;
                font-size: 13.5px;
                margin-bottom: 14px;
            }

            .modal-body {
                padding: 18px;
            }

            .modal-body h3 {
                font-size: 18px;
                margin-bottom: 14px;
            }
        }
    </style>
@endpush

@section('content')
        @php
    $customer = auth('customer')->user();
    $items = [
        ['Account Details', 'account', '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
        ['Order', 'account.orders', '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>'],
        ['Reward points', 'account.rewards', '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>'],
        ['My Wishlist', 'account.wishlist', '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>'],
        ['Addresses', 'account.addresses', '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>'],
        ['My Reviews', 'account.reviews', '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>'],
        ['Referral', 'account.referral', '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['Privacy Policy', 'page.privacy', '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/>'],
        ['Terms & Conditions', 'page.terms', '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/>'],
    ];
    $chev = '<svg class="chev" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>';
        @endphp

        <div class="account-grid">
            <aside class="side">
                <div class="profile-head">
                    <form method="POST" action="{{ route('account.avatar') }}" enctype="multipart/form-data"
                        class="avatar-wrap">
                        @csrf
                        <label class="avatar" for="avatar-input" title="Change photo">
                            @if ($customer->avatar)
                                <img src="{{ asset('storage/' . $customer->avatar) }}" alt="{{ $customer->name }}">
                            @else
                                {{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}
                            @endif
                            <span class="avatar-cam">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                    <circle cx="12" cy="13" r="4" />
                                </svg>
                            </span>
                        </label>
                        <input type="file" id="avatar-input" name="avatar" accept="image/png,image/jpeg,image/webp" hidden
                            onchange="if (this.files[0] && this.files[0].size > 1 * 1024 * 1024) { alert('Photo must be under 1 MB.'); this.value = ''; return; }this.form.submit();">
                    </form>
                    <div>
                        <h2>{{ $customer->name }}</h2>
                        <small>Points: {{ $customer->points }}</small>
                        @if ($customer->avatar)
                            <form method="POST" action="{{ route('account.avatar.remove') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="avatar-rm">Remove photo</button>
                            </form>
                        @endif
                    </div>
                </div>

                <ul class="menu">
                    @foreach ($items as [$label, $route, $icon])
                        <li>
                            @if ($route)
                                @php
                                    $isActive = $route === 'account'
                                        ? request()->routeIs('account')
                                        : request()->routeIs($route, $route . '.*');
                                @endphp
                                <a href="{{ route($route) }}" class="{{ $isActive ? 'active' : '' }}">
                                    <svg viewBox="0 0 24 24">{!! $icon !!}</svg>
                                    <span class="label">{{ $label }}</span>
                                    {!! $chev !!}
                                </a>
                            @else
                                <a href="#" class="soon" onclick="return false" title="Coming soon">
                                    <svg viewBox="0 0 24 24">{!! $icon !!}</svg>
                                    <span class="label">{{ $label }}</span>
                                    <span class="soon-tag">Soon</span>
                                </a>
                            @endif
                        </li>
                    @endforeach
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="menu-link">
                                <svg viewBox="0 0 24 24">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" x2="9" y1="12" y2="12" />
                                </svg>
                                <span class="label">Log Out</span>
                                {!! $chev !!}
                            </button>
                        </form>
                    </li>
                </ul>
            </aside>

            <section class="panel">
                @if (session('status'))
                    <div class="flash">{{ session('status') }}</div>
                @endif
                @if ($errors->avatar->any())
                    <div class="flash" style="background:#FEE2E2;color:#b91c1c">{{ $errors->avatar->first() }}</div>
                @endif
                @yield('account')
            </section>
        </div>
@endsection
