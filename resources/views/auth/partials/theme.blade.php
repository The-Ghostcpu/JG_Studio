<style>
    @import url('https://fonts.bunny.net/css?family=playfair-display:500,600,700|poppins:300,400,500,600,700');

    :root {
        --beige: #e7dfcf;
        --beige-dark: #d8cdb8;
        --cream: #f5f1e8;
        --charcoal: #1c1b19;
        --charcoal-soft: #242321;
        --ink: #2b2a28;
        --muted: #6b6459;
        --accent: #c3925b;
        --accent-strong: #a97741;
        --white: #ffffff;
        --danger: #9f2d2d;
        --ok-bg: #e8f1ea;
        --ok-text: #2d5b3f;
    }

    body {
        margin: 0;
        font-family: "Poppins", "Segoe UI", sans-serif;
        background: radial-gradient(circle at top, #faf6ee 0%, #f2eadc 44%, #e7dfcf 100%);
        color: var(--ink);
        transition: background 0.28s ease, color 0.28s ease;
    }

    .auth-shell {
        min-height: calc(100vh - 64px);
        display: grid;
        place-items: center;
        padding: 28px 16px 48px;
        animation: fade-in 0.45s ease-out both;
    }

    .auth-card {
        width: min(980px, 95vw);
        display: grid;
        grid-template-columns: minmax(280px, 0.95fr) minmax(320px, 1.05fr);
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e7dcc7;
        box-shadow: 0 18px 48px rgba(28, 27, 25, 0.18);
        background: var(--white);
        transform: translateY(8px);
        opacity: 0;
        animation: card-enter 0.58s cubic-bezier(0.2, 0.75, 0.26, 1) 0.08s forwards;
    }

    .auth-visual {
        padding: 42px 36px;
        background:
            linear-gradient(145deg, rgba(195, 146, 91, 0.2), transparent 52%),
            linear-gradient(175deg, #f3eadc 0%, #eadfcf 100%);
        color: #2b2a28;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;
        position: relative;
        overflow: hidden;
    }

    .auth-visual::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(231, 223, 207, 0.22), transparent 65%);
        top: -60px;
        right: -30px;
        pointer-events: none;
    }

    .auth-kicker {
        font-size: 0.78rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #82623a;
        font-weight: 600;
    }

    .auth-visual h1 {
        margin: 8px 0 0;
        font-family: "Playfair Display", "Times New Roman", serif;
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.06;
        letter-spacing: 0.02em;
    }

    .auth-visual p {
        margin: 0;
        max-width: 320px;
        line-height: 1.65;
        color: #4d463c;
    }

    .auth-panel {
        padding: 42px 38px;
        display: grid;
        gap: 20px;
        align-content: start;
    }

    .auth-panel > * {
        opacity: 0;
        transform: translateY(8px);
        animation: item-rise 0.42s ease-out forwards;
    }

    .auth-panel > :nth-child(1) { animation-delay: 0.16s; }
    .auth-panel > :nth-child(2) { animation-delay: 0.22s; }
    .auth-panel > :nth-child(3) { animation-delay: 0.28s; }
    .auth-panel > :nth-child(4) { animation-delay: 0.34s; }
    .auth-panel > :nth-child(5) { animation-delay: 0.40s; }

    .auth-title {
        margin: 0;
        font-family: "Playfair Display", "Times New Roman", serif;
        font-size: 2rem;
        letter-spacing: 0.01em;
        color: var(--charcoal);
    }

    .auth-subtitle {
        margin: 0;
        color: var(--muted);
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .field {
        display: grid;
        gap: 8px;
    }

    .field label {
        font-size: 0.9rem;
        color: var(--muted);
    }

    .field input {
        width: 100%;
        border: 1px solid #d8cdb8;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.98rem;
        color: var(--ink);
        background: #fffdf9;
        outline: none;
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }

    .field input:focus {
        border-color: var(--accent-strong);
        box-shadow: 0 0 0 3px rgba(169, 119, 65, 0.16);
    }

    .auth-inline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .auth-check {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--muted);
        font-size: 0.9rem;
    }

    .auth-btn {
        border: 0;
        border-radius: 999px;
        padding: 12px 22px;
        color: var(--white);
        background: linear-gradient(120deg, var(--accent), var(--accent-strong));
        font-weight: 700;
        letter-spacing: 0.02em;
        cursor: pointer;
        transition: transform 0.18s ease, filter 0.18s ease, box-shadow 0.18s ease;
        box-shadow: 0 10px 20px rgba(169, 119, 65, 0.24);
    }

    .auth-btn:hover {
        transform: translateY(-2px);
        filter: brightness(0.98);
        box-shadow: 0 14px 24px rgba(169, 119, 65, 0.3);
    }

    .auth-link {
        color: var(--accent-strong);
        font-weight: 600;
        text-decoration: none;
    }

    .auth-link:hover {
        color: var(--accent);
    }

    .auth-meta {
        color: var(--muted);
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .alert-success {
        border: 1px solid #c6decf;
        background: var(--ok-bg);
        color: var(--ok-text);
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 0.92rem;
    }

    .error-text {
        color: var(--danger);
        font-size: 0.84rem;
    }

    html[data-theme="dark"] body {
        background: radial-gradient(circle at top, #0f1013 0%, #14161c 46%, #0b0d11 100%);
        color: #efe4d2;
    }

    html[data-theme="dark"] .auth-card {
        background: #181a20;
        border-color: #2d313a;
        box-shadow: 0 18px 48px rgba(0, 0, 0, 0.48);
    }

    html[data-theme="dark"] .auth-title,
    html[data-theme="dark"] .auth-subtitle,
    html[data-theme="dark"] .auth-meta,
    html[data-theme="dark"] .field label {
        color: #efe4d2;
    }

    html[data-theme="dark"] .field input {
        background: #101217;
        border-color: #343944;
        color: #f3e8d7;
    }

    html[data-theme="dark"] .field input:focus {
        border-color: #d7a34d;
        box-shadow: 0 0 0 3px rgba(215, 163, 77, 0.18);
    }

    .auth-shell--login .auth-visual {
        background:
            linear-gradient(145deg, rgba(195, 146, 91, 0.2), transparent 52%),
            linear-gradient(175deg, #f3eadc 0%, #eadfcf 100%);
    }

    .auth-shell--register .auth-visual {
        background:
            linear-gradient(145deg, rgba(169, 119, 65, 0.2), transparent 52%),
            linear-gradient(175deg, #efe4d2 0%, #e6d8c3 100%);
    }

    .auth-shell--recover .auth-visual {
        background:
            linear-gradient(145deg, rgba(195, 146, 91, 0.2), transparent 52%),
            linear-gradient(175deg, #efe8d9 0%, #e4dbc9 100%);
    }

    html[data-theme="dark"] .auth-visual {
        color: #f2e8d7;
    }

    html[data-theme="dark"] .auth-kicker {
        color: #d8cdb8;
    }

    html[data-theme="dark"] .auth-visual p {
        color: #d9ceb9;
    }

    html[data-theme="dark"] .auth-shell--login .auth-visual {
        background:
            linear-gradient(145deg, rgba(195, 146, 91, 0.18), transparent 48%),
            linear-gradient(175deg, #1f1d1a 0%, #2a2723 100%);
    }

    html[data-theme="dark"] .auth-shell--register .auth-visual {
        background:
            linear-gradient(145deg, rgba(169, 119, 65, 0.2), transparent 50%),
            linear-gradient(175deg, #2a241d 0%, #1f1c18 100%);
    }

    html[data-theme="dark"] .auth-shell--recover .auth-visual {
        background:
            linear-gradient(145deg, rgba(195, 146, 91, 0.24), transparent 50%),
            linear-gradient(175deg, #212a25 0%, #1b211d 100%);
    }

    html[data-theme="dark"] .auth-shell--recover .auth-btn {
        background: linear-gradient(120deg, #ad8457, #8e6a44);
    }

    @keyframes fade-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes card-enter {
        from {
            opacity: 0;
            transform: translateY(14px) scale(0.985);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes item-rise {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 920px) {
        .auth-card {
            grid-template-columns: 1fr;
        }

        .auth-visual,
        .auth-panel {
            padding: 30px 22px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .auth-shell,
        .auth-card,
        .auth-panel > * {
            animation: none !important;
            transform: none !important;
            opacity: 1 !important;
        }
    }
</style>





