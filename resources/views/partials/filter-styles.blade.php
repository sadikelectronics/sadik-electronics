<style>
    .cp-wrap {
        padding: 36px 8px 48px;
    }

    .cp-banner {
        display: block;
        width: 100%;
        height: auto;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .cp-crumb {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        font: 500 16px Inter, sans-serif;
    }

    .cp-crumb a {
        color: var(--text);
        text-decoration: none;
    }

    .cp-crumb a:hover {
        color: var(--primary);
    }

    .cp-crumb span {
        color: var(--muted);
    }

    .cp-h1 {
        margin: 10px 0 6px;
        font: 700 26px 'Plus Jakarta Sans', sans-serif;
        color: var(--primary);
    }

    .cp-intro {
        margin: 0 0 22px;
        color: var(--text);
        font-size: 14.5px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .cp-layout {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }

    .cp-layout>section {
        min-width: 0;
    }

    .cp-side {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 6px rgba(0, 0, 0, .05);
    }

    .cp-side-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 16px;
        border-bottom: 1px solid var(--border);
    }

    .cp-side-head b {
        font: 700 22px 'Plus Jakarta Sans', sans-serif;
    }

    .cp-side-head a {
        font-size: 13px;
        color: var(--accent);
        text-decoration: none;
    }

    .cp-group {
        border-bottom: 1px solid var(--border);
    }

    .cp-group:last-child {
        border-bottom: 0;
    }

    .cp-group summary {
        list-style: none;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 16px;
        font: 500 18px 'Plus Jakarta Sans', sans-serif;
    }

    .cp-group summary::-webkit-details-marker {
        display: none;
    }

    .cp-group summary svg {
        transition: transform .2s;
    }

    .cp-group:not([open]) summary svg {
        transform: rotate(180deg);
    }

    .cp-body {
        padding: 0 16px 18px;
    }

    .pf-inputs {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pf-inputs input {
        width: 100%;
        min-width: 0;
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 10px 12px;
        font: 400 15px Inter, sans-serif;
    }

    .pf-inputs i {
        color: var(--muted);
        font-style: normal;
    }

    .pf-slider {
        position: relative;
        height: 26px;
        margin: 14px 4px 4px;
    }

    .pf-track {
        position: absolute;
        top: 11px;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--border);
        border-radius: 4px;
    }

    .pf-fill {
        position: absolute;
        top: 0;
        height: 4px;
        background: var(--primary);
        border-radius: 4px;
    }

    .pf-slider input[type=range] {
        position: absolute;
        left: 0;
        top: 3px;
        width: 100%;
        margin: 0;
        background: none;
        pointer-events: none;
        -webkit-appearance: none;
        appearance: none;
        height: 20px;
    }

    .pf-slider input[type=range]::-webkit-slider-thumb {
        -webkit-appearance: none;
        pointer-events: auto;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #fff;
        border: 3px solid var(--primary);
        cursor: pointer;
    }

    .pf-slider input[type=range]::-moz-range-thumb {
        pointer-events: auto;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #fff;
        border: 3px solid var(--primary);
        cursor: pointer;
    }

    .pf-label {
        margin-top: 10px;
        font-size: 15px;
        color: var(--text);
    }

    .pf-find {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 11px 14px;
        margin-bottom: 8px;
        font: 400 15px Inter, sans-serif;
    }

    .pf-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 5px 0;
        cursor: pointer;
        font-size: 15px;
    }

    .pf-brand input {
        width: 18px;
        height: 18px;
        accent-color: var(--primary);
        flex: none;
    }

    .cp-main-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }

    .cp-main-head h2 {
        margin: 0;
        font: 700 22px 'Plus Jakarta Sans', sans-serif;
    }

    .cp-main-head p {
        margin: 2px 0 0;
        font-size: 14px;
        color: var(--text);
    }

    .cp-sort {
        appearance: none;
        -webkit-appearance: none;
        border: 1px solid var(--border);
        border-radius: 999px;
        padding: 10px 46px 10px 22px;
        font: 500 14px Inter, sans-serif;
        color: var(--text);
        cursor: pointer;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%231F2937' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 20px center;
    }

    .cp-filter-btn {
        display: none;
        border: 1px solid var(--border);
        background: #fff;
        border-radius: 999px;
        padding: 9px 16px;
        font: 500 14px Inter, sans-serif;
        cursor: pointer;
    }

    .cp-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .cp-empty {
        background: #fff;
        border-radius: 12px;
        padding: 48px 20px;
        text-align: center;
        color: var(--muted);
    }

    .cp-about {
        margin-top: 36px;
        background: #fff;
        border-radius: 12px;
        padding: 22px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .cp-about h1,
    .cp-about h2,
    .cp-about h3,
    .cp-about h4 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--primary);
        line-height: 1.3;
        margin: 0 0 14px;
    }

    .cp-about h1 {
        font-size: 36px;
    }

    .cp-about h2 {
        font-size: 28px;
    }

    .cp-about h3 {
        font-size: 20px;
    }

    .cp-about h4 {
        font-size: 18px;
    }

    .cp-about p {
        margin: 0 0 14px;
    }

    .cp-about a {
        color: var(--primary);
    }

    .cp-about img,
    .cp-about table,
    .cp-about iframe {
        max-width: 100%;
    }

    .cp-about table {
        display: block;
        overflow-x: auto;
    }

    @media (max-width: 1280px) {
        .cp-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 960px) {
        .cp-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .cp-filter-btn {
            display: inline-block;
        }

        .cp-side {
            display: none;
            position: fixed;
            z-index: 80;
            inset: 0 22% 0 0;
            max-width: 340px;
            overflow-y: auto;
            border-radius: 0;
        }

        .cp-side.open {
            display: block;
        }

        .cp-veil {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            z-index: 70;
        }

        .cp-veil.open {
            display: block;
        }

        .cp-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .cp-h1 {
            font-size: 22px;
        }
    }

    /* ---------- Mobile ---------- */
    @media (max-width: 760px) {
        .cp-wrap {
            padding: 14px 8px 32px;
        }

        .cp-banner {
            border-radius: 5px;
            margin-bottom: 12px;
        }

        .cp-crumb {
            font-size: 13.5px;
        }

        .cp-crumb svg {
            width: 15px;
            height: 15px;
        }

        .cp-h1 {
            margin: 8px 0 4px;
            font-size: 20px;
            line-height: 1.3;
        }

        .cp-intro {
            margin: 0 0 14px;
            font-size: 13.5px;
            line-height: 1.55;
        }

        /* title / count on top, Filters + Sort underneath */
        .cp-main-head {
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .cp-main-head>div:first-child {
            flex: 1 1 100%;
            min-width: 0;
        }

        .cp-main-head>div:last-child {
            flex: 1 1 100%;
            min-width: 0;
            gap: 8px !important;
        }

        .cp-main-head h2 {
            font-size: 18px;
        }

        .cp-main-head p {
            font-size: 12.5px;
        }

        .cp-filter-btn {
            height: 38px;
            padding: 0 16px;
            font-size: 13.5px;
            flex: 0 0 auto;
        }

        .cp-sort {
            height: 38px;
            padding: 0 36px 0 14px;
            font-size: 13.5px;
            flex: 1 1 auto;
            min-width: 0;
            width: 100%;
            background-position: right 14px center;
        }

        /* filter drawer */
        .cp-side {
            padding-bottom: 90px;
        }

        .cp-side-head {
            padding: 14px;
        }

        .cp-side-head b {
            font-size: 18px;
        }

        .cp-group summary {
            padding: 14px;
            font-size: 15.5px;
        }

        .cp-body {
            padding: 0 14px 14px;
        }

        .pf-inputs input {
            padding: 9px 10px;
            font-size: 14px;
        }

        .pf-label,
        .pf-brand {
            font-size: 14px;
        }

        .cp-empty {
            padding: 32px 16px;
            font-size: 14px;
        }

        /* long SEO description under the products */
        .cp-about {
            margin-top: 24px;
            padding: 16px 14px;
            line-height: 1.65;
        }

        .cp-about h1 {
            font-size: 21px !important;
        }

        .cp-about h2 {
            font-size: 19px !important;
        }

        .cp-about h3 {
            font-size: 17px !important;
        }

        .cp-about h4 {
            font-size: 16px !important;
        }

        .cp-about h1,
        .cp-about h2,
        .cp-about h3,
        .cp-about h4 {
            margin: 0 0 10px;
            line-height: 1.3 !important;
            text-align: left !important;
        }

        .cp-about p,
        .cp-about li {
            font-size: 14.5px !important;
            line-height: 1.65 !important;
            text-align: left !important;
        }

        .cp-about p span,
        .cp-about li span,
        .cp-about h1 span,
        .cp-about h2 span,
        .cp-about h3 span,
        .cp-about h4 span {
            font-size: inherit !important;
            line-height: inherit !important;
        }

        .cp-about p {
            margin: 0 0 12px;
        }

        .cp-about ul,
        .cp-about ol {
            padding-left: 20px;
        }
    }
</style>