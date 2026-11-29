<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div wire:ignore x-data="{
            state: $wire.$entangle('{{ $getStatePath() }}'),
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
                    altInputClass: 'oc-range',
                    locale: { rangeSeparator: ' → ' },
                    defaultDate: this.state || null,
                    onChange: (dates, str) => { this.state = str; },
                });

                this.fp.altInput.placeholder = 'Start date → End date';

                this.$watch('state', (v) => { if (! v) { this.fp.clear(); } });
            },
        }">
        <input x-ref="input" type="text" />
    </div>

    <style>
        .oc-range {
            width: 100%;
            height: 2.5rem;
            padding: 0 .75rem;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: .5rem;
            background: transparent;
            color: inherit;
            font-size: .9rem;
        }

        .oc-range:focus {
            outline: 2px solid #f97316;
            outline-offset: -1px;
        }

        .flatpickr-calendar {
            z-index: 99999 !important;
        }

        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange {
            background: #f97316;
            border-color: #f97316;
        }
    </style>
</x-dynamic-component>