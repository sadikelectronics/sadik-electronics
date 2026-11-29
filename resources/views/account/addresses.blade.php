@extends('account.layout')
@section('title', 'Address Book — Sadik Electronics')

@push('styles')
    <style>
        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 22px;
        }

        .panel-head .section-title {
            margin: 0;
        }

        .addr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(300px, 100%), 1fr));
            gap: 16px;
        }

        .addr-card {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .addr-tag {
            align-self: flex-start;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--primary);
            border-radius: 99px;
            padding: 2px 10px;
            margin-bottom: 10px;
        }

        .addr-card h3 {
            margin: 0 0 6px;
            font-size: 17px;
        }

        .addr-phone {
            font: 600 15px 'Plus Jakarta Sans', sans-serif;
            margin-bottom: 8px;
        }

        .addr-text {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
            flex: 1;
            margin-bottom: 16px;
            overflow-wrap: anywhere;
        }

        .addr-actions {
            display: flex;
            gap: 10px;
        }

        .addr-actions form {
            flex: 1;
            display: flex;
        }

        .abtn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 0;
            border-radius: 99px;
            padding: 10px 14px;
            font: 500 14px Inter, sans-serif;
            cursor: pointer;
        }

        .abtn svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .abtn.del {
            background: #FDE8E8;
            color: #DC2626;
        }

        .abtn.edit {
            background: #E3F0EE;
            color: var(--primary);
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 60px 0;
        }

        dialog.modal.wide {
            width: min(720px, 94vw);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 18px;
        }

        select.input,
        input.input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font: 15px Inter, sans-serif;
            background: #fff;
            color: var(--text);
        }

        select.input:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        .req {
            color: #DC2626;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 4px 0 20px;
        }

        .chip input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .chip span {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 99px;
            background: var(--bg);
            border: 1px solid var(--border);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .chip input:checked+span {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .chip input:focus-visible+span {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .panel-head {
                padding-bottom: 12px;
                margin-bottom: 14px;
            }

            .panel-head .pill {
                padding: 8px 14px;
                font-size: 12.5px;
                white-space: nowrap;
            }

            .addr-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
            }

            .addr-card {
                padding: 14px;
            }

            .addr-tag {
                font-size: 10.5px;
                padding: 2px 9px;
                margin-bottom: 8px;
            }

            .addr-card h3 {
                font-size: 15.5px;
                margin-bottom: 4px;
            }

            .addr-phone {
                font-size: 14px;
                margin-bottom: 6px;
            }

            .addr-text {
                font-size: 13.5px;
                margin-bottom: 12px;
            }

            .addr-actions {
                gap: 8px;
                padding-top: 12px;
                border-top: 1px dashed var(--border);
            }

            .abtn {
                padding: 8px 10px;
                font-size: 13px;
                gap: 6px;
            }

            .abtn svg {
                width: 15px;
                height: 15px;
            }

            .empty {
                padding: 36px 10px;
                font-size: 14px;
            }

            /* add / edit popup */
            dialog.modal.wide {
                width: 94vw;
                max-height: 92vh;
                overflow-y: auto;
            }

            .form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            select.input,
            input.input {
                padding: 10px 12px;
                font-size: 14.5px;
            }

            .chips {
                gap: 8px;
                margin: 2px 0 16px;
            }

            .chip span {
                padding: 8px 16px;
                font-size: 13px;
            }
        }
    </style>
@endpush

@section('account')
    <div class="panel-head">
        <h2 class="section-title">Address Book</h2>
        <button type="button" class="pill" onclick="openAddress()">+ Add address</button>
    </div>

    @if ($addresses->isEmpty())
        <div class="empty">No saved addresses yet. Add one to check out faster.</div>
    @else
        <div class="addr-grid">
            @foreach ($addresses as $a)
                <div class="addr-card">
                    <span class="addr-tag">{{ \App\Models\CustomerAddress::LABELS[$a->label] ?? ucfirst($a->label) }}</span>
                    <h3>{{ $a->name }}</h3>
                    <div class="addr-phone">{{ $a->phone }}</div>
                    <div class="addr-text">
                        {{ $a->address }}
                        @if ($a->area || $a->city || $a->division)
                            <br>{{ collect([$a->area?->name, $a->city?->name, $a->division?->name])->filter()->implode(', ') }}
                        @endif
                    </div>
                    <div class="addr-actions">
                        <form method="POST" action="{{ route('account.addresses.destroy', $a->id) }}"
                            onsubmit="return confirm('Delete this address?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="abtn del">
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                </svg>
                                Delete
                            </button>
                        </form>
                        <button type="button" class="abtn edit" data-address="{{ json_encode([
                        'id' => $a->id,
                        'label' => $a->label,
                        'name' => $a->name,
                        'phone' => $a->phone,
                        'address' => $a->address,
                        'division_id' => $a->division_id,
                        'city_id' => $a->city_id,
                        'area_id' => $a->area_id,
                    ]) }}" onclick="openAddress(JSON.parse(this.dataset.address))">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.4 2.6a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4Z" />
                            </svg>
                            Edit
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <dialog class="modal wide" id="address-modal">
        <form method="POST" id="address-form" action="{{ route('account.addresses.store') }}" class="modal-body" novalidate>
            @csrf
            <input type="hidden" name="_method" id="f-method" value="PUT" disabled>
            <input type="hidden" name="_address_id" id="f-id" value="">

            <h3>Address Book</h3>

            <div class="form-grid">
                <div class="field">
                    <label for="f-name">Full Name <span class="req">*</span></label>
                    <input type="text" class="input" id="f-name" name="name" placeholder="Enter full name">
                    @if ($errors->address->has('name'))
                    <div class="error">{{ $errors->address->first('name') }}</div> @endif
                </div>

                <div class="field">
                    <label for="f-phone">Mobile Number <span class="req">*</span></label>
                    <input type="tel" class="input" id="f-phone" name="phone" placeholder="01XXXXXXXXX">
                    @if ($errors->address->has('phone'))
                    <div class="error">{{ $errors->address->first('phone') }}</div> @endif
                </div>

                <div class="field">
                    <label for="f-address">Street Address <span class="req">*</span></label>
                    <input type="text" class="input" id="f-address" name="address" placeholder="House, road, landmark">
                    @if ($errors->address->has('address'))
                    <div class="error">{{ $errors->address->first('address') }}</div> @endif
                </div>

                <div class="field">
                    <label for="f-division">Division <span class="req">*</span></label>
                    <select class="input" id="f-division" name="division_id">
                        <option value="">Select division</option>
                        @foreach ($divisions as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @if ($errors->address->has('division_id'))
                    <div class="error">{{ $errors->address->first('division_id') }}</div> @endif
                </div>

                <div class="field">
                    <label for="f-city">City <span class="req">*</span></label>
                    <select class="input" id="f-city" name="city_id">
                        <option value="">Select city</option>
                    </select>
                    @if ($errors->address->has('city_id'))
                    <div class="error">{{ $errors->address->first('city_id') }}</div> @endif
                </div>

                <div class="field">
                    <label for="f-area">Area <span class="req">*</span></label>
                    <select class="input" id="f-area" name="area_id">
                        <option value="">Select area</option>
                    </select>
                    @if ($errors->address->has('area_id'))
                    <div class="error">{{ $errors->address->first('area_id') }}</div> @endif
                </div>
            </div>

            <div class="chips">
                @foreach (\App\Models\CustomerAddress::LABELS as $key => $text)
                    <label class="chip">
                        <input type="radio" name="label" value="{{ $key }}" {{ $key === 'home' ? 'checked' : '' }}>
                        <span>{{ $text }}</span>
                    </label>
                @endforeach
            </div>

            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Cancel</button>
                <button type="submit" class="btn">Save Address</button>
            </div>
        </form>
    </dialog>

    <script>
        const addressModal = document.getElementById('address-modal');
        const addressForm = document.getElementById('address-form');
        const storeUrl = @json(route('account.addresses.store'));
        const citiesUrl = @json(route('locations.cities'));
        const areasUrl = @json(route('locations.areas'));
        const customer = @json(['name' => $customer->name, 'phone' => $customer->phone]);

        const fDivision = document.getElementById('f-division');
        const fCity = document.getElementById('f-city');
        const fArea = document.getElementById('f-area');

        async function loadOptions(select, url, placeholder, selected) {
            select.innerHTML = '<option value="">' + placeholder + '</option>';
            if (!url) return;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const rows = await res.json();
            rows.forEach(r => {
                const o = document.createElement('option');
                o.value = r.id;
                o.textContent = r.name;
                select.appendChild(o);
            });
            if (selected) select.value = String(selected);
        }

        fDivision.addEventListener('change', async () => {
            await loadOptions(fCity, fDivision.value ? citiesUrl + '?division_id=' + fDivision.value : null, 'Select city');
            await loadOptions(fArea, null, 'Select area');
        });

        fCity.addEventListener('change', () => {
            loadOptions(fArea, fCity.value ? areasUrl + '?city_id=' + fCity.value : null, 'Select area');
        });

        async function openAddress(d) {
            const editing = !!(d && d.id);
            d = d || {};

            addressForm.action = editing ? storeUrl + '/' + d.id : storeUrl;
            document.getElementById('f-method').disabled = !editing;
            document.getElementById('f-id').value = editing ? d.id : '';

            document.getElementById('f-name').value = d.name ?? (editing ? '' : customer.name);
            document.getElementById('f-phone').value = d.phone ?? (editing ? '' : customer.phone);
            document.getElementById('f-address').value = d.address ?? '';

            const label = d.label || 'home';
            addressForm.querySelectorAll('input[name=label]').forEach(r => r.checked = (r.value === label));

            fDivision.value = d.division_id ? String(d.division_id) : '';
            await loadOptions(fCity, d.division_id ? citiesUrl + '?division_id=' + d.division_id : null, 'Select city', d.city_id);
            await loadOptions(fArea, d.city_id ? areasUrl + '?city_id=' + d.city_id : null, 'Select area', d.area_id);

            addressModal.showModal();
        }
    </script>

    @if ($errors->address->any())
        <script>
            openAddress({
                id: @json(old('_address_id') ?: null),
                label: @json(old('label')),
                name: @json(old('name')),
                phone: @json(old('phone')),
                address: @json(old('address')),
                division_id: @json(old('division_id')),
                city_id: @json(old('city_id')),
                area_id: @json(old('area_id')),
            });
        </script>
    @endif
@endsection