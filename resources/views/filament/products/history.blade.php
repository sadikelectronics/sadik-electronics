<div>
    <style>
        .ph-list { list-style: none; margin: 0; padding: 0 0 0 4px; }
        .ph-item { position: relative; padding: 0 0 16px 22px; border-left: 2px solid rgba(128, 128, 128, .35); margin-left: 5px; }
        .ph-item:last-child { border-left-color: transparent; padding-bottom: 0; }
        .ph-dot { position: absolute; left: -7px; top: 3px; width: 12px; height: 12px; border-radius: 50%; background: #14B8A6; box-shadow: 0 0 0 3px rgba(20, 184, 166, .25); }
        .ph-act { font-weight: 600; font-size: 14px; line-height: 1.35; color: inherit; }
        .ph-line { font-size: 13px; line-height: 1.4; color: inherit; opacity: .8; margin-top: 2px; word-break: break-word; }
        .ph-meta { font-size: 12px; color: inherit; opacity: .6; margin-top: 3px; }
        .ph-empty { font-size: 13px; color: inherit; opacity: .7; }
    </style>

    @if (count($rows))
        <ol class="ph-list">
            @foreach ($rows as $r)
                <li class="ph-item">
                    <span class="ph-dot"></span>
                    <div class="ph-act">{{ $r['action'] }}</div>
                    @foreach ($r['lines'] as $line)
                        <div class="ph-line">{{ $line }}</div>
                    @endforeach
                    <div class="ph-meta">{{ $r['by'] }} · {{ $r['at'] }}</div>
                </li>
            @endforeach
        </ol>
    @else
        <div class="ph-empty">No history yet.</div>
    @endif
</div>