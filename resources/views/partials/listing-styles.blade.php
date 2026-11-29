<style>
    .pc {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        padding: 16px;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .pc-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 34px;
    }

    .pc-badge {
        background: var(--primary);
        color: #fff;
        border-radius: 999px;
        padding: 5px 12px;
        font: 700 14px Inter, sans-serif;
    }

    .pc-icons {
        display: flex;
        gap: 8px;
    }

    .pc-ic {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 0;
        background: #F1F5F4;
        color: #374151;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
    }

    .pc-ic:hover {
        background: var(--primary);
        color: #fff;
    }

    .pc-ic.on {
        color: #e11d48;
    }

    .pc-ic:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .pc-img {
        display: block;
        margin: 6px 0 12px;
        aspect-ratio: 1 / 1;
    }

    .pc-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .pc-name {
        color: var(--text);
        text-decoration: none;
        font: 400 16px/1.7 Inter, sans-serif;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 54px;
    }

    .pc-name:hover {
        color: var(--primary);
    }

    .pc-price {
        margin-top: 6px;
        display: flex;
        align-items: baseline;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pc-price b {
        font: 700 24px 'Plus Jakarta Sans', sans-serif;
        color: var(--primary);
    }

    .pc-price s {
        color: var(--muted);
        font-size: 16px;
    }

    .pc-rate {
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        font-size: 15px;
    }

    .stars {
        position: relative;
        display: inline-block;
        letter-spacing: 2px;
        color: #D1D5DB;
        font-size: 17px;
        line-height: 1;
    }

    .stars::before {
        content: '★★★★★';
        position: absolute;
        left: 0;
        top: 0;
        width: calc(var(--v) / 5 * 100%);
        overflow: hidden;
        white-space: nowrap;
        color: #F59E0B;
    }

    .pc-out {
        margin-left: auto;
        font-style: normal;
        font-size: 12px;
        color: #b91c1c;
        background: #FEE2E2;
        border-radius: 999px;
        padding: 2px 8px;
    }

    .od-pager {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .od-pager a,
    .od-pager span {
        min-width: 48px;
        height: 48px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        background: #fff;
        color: var(--text);
        text-decoration: none;
        font: 500 14px Inter, sans-serif;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
    }

    .od-pager a:hover {
        background: #E5F2EF;
    }

    .od-pager .cur {
        background: var(--primary);
        color: #fff;
    }

    .od-pager .dis {
        opacity: .5;
        box-shadow: none;
    }

    .od-pager .dots {
        background: transparent;
        box-shadow: none;
        min-width: 30px;
        padding: 0;
    }

    .od-toast {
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
        z-index: 90;
        max-width: 90vw;
        text-align: center;
    }

    .od-toast.show {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    /* ---------- Tablet ---------- */
    @media (max-width: 1100px) {
        .pc-price b {
            font-size: 21px;
        }
    }

    /* ---------- Mobile ---------- */
    @media (max-width: 780px) {
        .pc {
            padding: 10px;
            border-radius: 10px;
        }

        .pc-top {
            min-height: 30px;
        }

        .pc-badge {
            padding: 3px 9px;
            font-size: 12px;
        }

        .pc-icons {
            gap: 6px;
        }

        .pc-ic {
            width: 30px;
            height: 30px;
        }

        .pc-ic svg {
            width: 14px;
            height: 14px;
        }

        .pc-img {
            margin: 4px 0 8px;
        }

        .pc-name {
            font-size: 13.5px;
            line-height: 1.45;
            min-height: 39px;
        }

        .pc-price {
            margin-top: 4px;
            gap: 6px;
        }

        .pc-price b {
            font-size: 16px;
        }

        .pc-price s {
            font-size: 12.5px;
        }

        .pc-rate {
            margin-top: 4px;
            gap: 4px;
            font-size: 12px;
        }

        .stars {
            font-size: 13px;
            letter-spacing: 1px;
        }

        .pc-out {
            font-size: 10.5px;
            padding: 2px 7px;
        }

        .od-pager {
            gap: 6px;
            margin-top: 24px;
        }

        .od-pager a,
        .od-pager span {
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            font-size: 13px;
        }

        .od-toast {
            bottom: 90px;
        }

    /* links inside category description must be underlined, not color-only */
    .cp-about a {
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    }
</style>
