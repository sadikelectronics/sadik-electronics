<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700&display=swap"
    rel="stylesheet">
<style>
    :root {
        --primary: #0f766e;
        --secondary: #134e4a;
        --text: #1f2937;
        --border: #d6e3e0;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: Inter, sans-serif;
        color: var(--text);
        margin: 0;
        padding: 24px;
        font-size: 13px;
        background: #fff;
    }

    .wrap {
        max-width: 820px;
        margin: 0 auto;
    }

    .wrap+.wrap {
        margin-top: 48px;
        padding-top: 48px;
        border-top: 2px dashed #cbd5e1;
    }

    .top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 18px;
        border-bottom: 2px solid var(--secondary);
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 20px;
        color: var(--secondary);
    }

    .brand img {
        width: 40px;
        height: 40px;
    }

    .meta {
        text-align: right;
        line-height: 1.7;
    }

    .meta strong.code {
        font-family: "Plus Jakarta Sans", sans-serif;
        font-size: 18px;
        color: var(--secondary);
    }

    .parties {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin: 22px 0;
        line-height: 1.55;
    }

    .parties h4 {
        margin: 0 0 6px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #6b7280;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        font-size: 12px;
        padding: 8px 6px;
        border-bottom: 1px solid var(--border);
        color: var(--secondary);
    }

    td {
        padding: 10px 6px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .num {
        text-align: right;
        white-space: nowrap;
    }

    .thumb {
        width: 48px;
        height: 48px;
        border: 1px solid var(--border);
        border-radius: 6px;
        object-fit: contain;
        background: #fff;
    }

    .thumb-empty {
        width: 48px;
        height: 48px;
        border: 1px solid var(--border);
        border-radius: 6px;
    }

    .small {
        font-size: 12px;
        color: #6b7280;
    }

    .totals {
        width: 340px;
        margin: 14px 0 0 auto;
    }

    .totals td {
        border: 0;
        padding: 5px 6px;
    }

    .totals td:first-child {
        white-space: nowrap;
    }

    .totals .ship-note td {
        white-space: normal;
        padding-top: 0;
        font-size: 12px;
        color: #6b7280;
        text-align: left;
    }

    .totals .grand td {
        border-top: 1px solid var(--border);
        font-weight: 700;
        font-size: 16px;
        padding-top: 10px;
    }

    .green {
        color: #16a34a;
        font-weight: 700;
    }

    .red {
        color: #dc2626;
        font-weight: 700;
    }

    .notes {
        margin-top: 26px;
    }

    .notes ul {
        margin: 6px 0 0;
        padding-left: 18px;
        line-height: 1.7;
        color: #4b5563;
    }

    .actions {
        text-align: center;
        margin-bottom: 18px;
    }

    .actions button {
        background: var(--primary);
        color: #fff;
        border: 0;
        border-radius: 6px;
        padding: 9px 20px;
        font-size: 14px;
        cursor: pointer;
    }

    @media print {
        .actions {
            display: none;
        }

        body {
            padding: 0;
        }

        .wrap+.wrap {
            margin-top: 0;
            padding-top: 0;
            border-top: 0;
            break-before: page;
            page-break-before: always;
        }
    }
</style>