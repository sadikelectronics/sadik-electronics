@extends('account.layout')
@section('title', 'Referral — Sadik Electronics')

@push('styles')
    <style>
        .rf-title {
            margin: 0 0 18px;
            font-size: 22px;
            color: var(--primary);
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .rf-hero {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 22px 24px;
            margin-bottom: 20px;
        }

        .rf-hero h3 {
            margin: 0 0 6px;
            font: 700 20px 'Plus Jakarta Sans', sans-serif;
            color: var(--secondary);
        }

        .rf-hero p {
            margin: 0 0 16px;
            color: #4B5563;
            line-height: 1.6;
        }

        .rf-row {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }

        .rf-row .box {
            flex: 1;
            min-width: 0;
            border: 1px dashed var(--primary);
            background: #fff;
            border-radius: 8px;
            padding: 12px 16px;
            font: 600 16px Inter, sans-serif;
            color: var(--text);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .rf-row .box.code {
            font: 800 22px 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 2px;
            color: var(--primary);
        }

        .rf-copy {
            border: 0;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            padding: 0 22px;
            font: 600 14px Inter, sans-serif;
            cursor: pointer;
            min-width: 96px;
        }

        .rf-copy:hover {
            background: var(--secondary);
        }

        .rf-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .rf-stat {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px 18px;
        }

        .rf-stat small {
            display: block;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 4px;
        }

        .rf-stat b {
            font: 800 26px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .rf-h {
            margin: 0 0 12px;
            font: 700 18px 'Plus Jakarta Sans', sans-serif;
        }

        .rf-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rf-table th {
            text-align: left;
            font: 600 13px Inter, sans-serif;
            color: var(--muted);
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
        }

        .rf-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            font-size: 14.5px;
        }

        .rf-table td.pts {
            color: var(--primary);
            font-weight: 700;
            text-align: right;
        }

        .rf-table th.pts {
            text-align: right;
        }

        .rf-empty {
            color: var(--muted);
            padding: 22px 4px;
        }

        .rf-toast {
            position: fixed;
            left: 50%;
            bottom: 28px;
            transform: translate(-50%, 20px);
            background: #111827;
            color: #fff;
            padding: 11px 20px;
            border-radius: 8px;
            font: 500 14.5px Inter, sans-serif;
            opacity: 0;
            pointer-events: none;
            transition: .2s;
            z-index: 80;
        }

        .rf-toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .rf-title {
                font-size: 19px;
                margin: 0 0 12px;
                padding-bottom: 10px;
            }

            .rf-hero {
                padding: 14px;
                margin-bottom: 14px;
                border-radius: 8px;
            }

            .rf-hero h3 {
                font-size: 17px;
                line-height: 1.3;
                margin-bottom: 4px;
            }

            .rf-hero p {
                font-size: 13.5px;
                line-height: 1.55;
                margin-bottom: 12px;
            }

            /* box + copy button stay side by side */
            .rf-row {
                flex-direction: row;
                align-items: stretch;
                gap: 8px;
                margin-bottom: 10px;
            }

            .rf-row .box {
                padding: 10px 12px;
                font-size: 13.5px;
                border-radius: 6px;
                display: flex;
                align-items: center;
            }

            .rf-row .box.code {
                font-size: 17px;
                letter-spacing: 1.5px;
            }

            .rf-copy {
                height: auto;
                min-width: 0;
                padding: 0 14px;
                font-size: 13px;
                border-radius: 6px;
                white-space: nowrap;
            }

            /* three stats in one row */
            .rf-stats {
                gap: 8px;
                margin-bottom: 18px;
            }

            .rf-stat {
                padding: 10px 8px;
                border-radius: 8px;
                text-align: center;
            }

            .rf-stat small {
                font-size: 11.5px;
                line-height: 1.3;
                margin-bottom: 2px;
            }

            .rf-stat b {
                font-size: 20px;
            }

            .rf-h {
                font-size: 16px;
                margin-bottom: 8px;
            }

            .rf-table th {
                font-size: 12px;
                padding: 8px 6px;
            }

            .rf-table td {
                font-size: 13px;
                padding: 10px 6px;
            }

            .rf-table th:first-child,
            .rf-table td:first-child {
                width: 28px;
            }

            .rf-empty {
                padding: 16px 2px;
                font-size: 14px;
            }

            .rf-toast {
                bottom: 90px;
            }
        }
    </style>
@endpush

@section('account')
    <h2 class="rf-title">Referral</h2>

    <div class="rf-hero">
        <h3>Invite friends and earn reward points</h3>
        <p>Share your referral code or link. When a friend registers with it, you get
            <strong>{{ number_format($perReferral) }} reward points</strong> added to your account.
        </p>

        <div class="rf-row">
            <div class="box code" id="rf-code">{{ $code }}</div>
            <button type="button" class="rf-copy" data-copy="{{ $code }}">Copy code</button>
        </div>

        <div class="rf-row" style="margin-bottom:0">
            <div class="box" id="rf-link">{{ $link }}</div>
            <button type="button" class="rf-copy" data-copy="{{ $link }}">Copy link</button>
        </div>
    </div>

    <div class="rf-stats">
        <div class="rf-stat"><small>Friends joined</small><b>{{ number_format($referrals->count()) }}</b></div>
        <div class="rf-stat"><small>Points earned</small><b>{{ number_format($earned) }}</b></div>
        <div class="rf-stat"><small>Points per friend</small><b>{{ number_format($perReferral) }}</b></div>
    </div>

    <h3 class="rf-h">Your referrals</h3>

    @if ($referrals->count())
        <table class="rf-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Friend</th>
                    <th>Joined</th>
                    <th class="pts">Points</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($referrals as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->referred?->name ?? 'Customer' }}</td>
                        <td>{{ $row->created_at->format('d/m/Y') }}</td>
                        <td class="pts">+{{ number_format($row->points) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="rf-empty">No friends have joined with your code yet.</div>
    @endif

    <div class="rf-toast" id="rf-toast"></div>

    <script>
        (function () {
            var toast = document.getElementById('rf-toast'), timer;

            function say(msg) {
                toast.textContent = msg;
                toast.classList.add('show');
                clearTimeout(timer);
                timer = setTimeout(function () { toast.classList.remove('show'); }, 1800);
            }

            function copy(text) {
                if (navigator.clipboard && window.isSecureContext) {
                    return navigator.clipboard.writeText(text);
                }

                return new Promise(function (resolve) {
                    var t = document.createElement('textarea');
                    t.value = text;
                    document.body.appendChild(t);
                    t.select();
                    document.execCommand('copy');
                    document.body.removeChild(t);
                    resolve();
                });
            }

            document.querySelectorAll('.rf-copy').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    copy(btn.dataset.copy).then(function () { say('Copied'); });
                });
            });
        })();
    </script>
@endsection