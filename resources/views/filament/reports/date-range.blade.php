<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div wire:ignore x-data="{
            state: $wire.$entangle('{{ $getStatePath() }}').live,
            fp: null,
            async init() {
                const base = 'https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist';

                if (! window.flatpickr) {
                    ['/flatpickr.min.css', '/themes/dark.css'].forEach(path => {
                        const l = document.createElement('link');
                        l.rel = 'stylesheet';
                        l.href = base + path;
                        document.head.appendChild(l);
                    });

                    await new Promise((resolve, reject) => {
                        const s = document.createElement('script');
                        s.src = base + '/flatpickr.min.js';
                        s.onload = resolve;
                        s.onerror = reject;
                        document.head.appendChild(s);
                    });
                }

                this.fp = flatpickr(this.$refs.input, {
                    mode: 'range',
                    showMonths: 2,
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'd/m/Y',
                    altInputClass: 'sr-rp',
                    locale: { rangeSeparator: ' → ' },
                    defaultDate: this.state || null,
                    onChange: (dates, str) => {
                        // update only when a full range (or nothing) is chosen
                        if (dates.length === 2 || dates.length === 0) { this.state = str; }
                    },
                });

                this.fp.altInput.placeholder = 'Start date → End date';

                // quick-select buttons change the state from the server
                this.$watch('state', (v) => {
                    if (! v) { this.fp.clear(false); return; }
                    if (v !== this.fp.input.value) { this.fp.setDate(v.split(' → '), false); }
                });
            },
        }">
        <input x-ref="input" type="text" />
    </div>

    <style>
        .sr-rp {
            width: 100%;
            height: 2.5rem;
            padding: 0 .75rem;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: .5rem;
            background: transparent;
            color: inherit;
            font-size: .9rem;
        }

        .sr-rp:focus {
            outline: 2px solid #0F766E;
            outline-offset: -1px;
        }

        .flatpickr-calendar {
            z-index: 99999 !important;
        }

        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange {
            background: #0F766E;
            border-color: #0F766E;
        }
    </style>
</x-dynamic-component>