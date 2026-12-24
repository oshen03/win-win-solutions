<style>
    /* Win Win Solutions Admin — Light & Dark Theme Unified Utility Tokens */
    :root {
        --ww-surface: #ffffff;
        --ww-surface-muted: #f8fafc;
        --ww-border: #e2e8f0;
        --ww-text: #0f172a;
        --ww-text-muted: #475569;
        --ww-success-bg: #ecfdf5;
        --ww-success-border: #6ee7b7;
        --ww-success-text: #065f46;
        --ww-success-solid: #059669;
        --ww-warning-bg: #fffbeb;
        --ww-warning-border: #fcd34d;
        --ww-warning-text: #92400e;
        --ww-danger-bg: #fef2f2;
        --ww-danger-border: #fca5a5;
        --ww-danger-text: #991b1b;
        --ww-primary-bg: #fef2f2;
        --ww-primary-border: #ef4444;
        --ww-primary-text: #b91c1c;
        --ww-info-bg: #eff6ff;
        --ww-info-border: #93c5fd;
        --ww-info-text: #1e40af;
    }

    .dark {
        --ww-surface: rgba(255, 255, 255, 0.04);
        --ww-surface-muted: rgba(255, 255, 255, 0.06);
        --ww-border: rgba(255, 255, 255, 0.12);
        --ww-text: #f8fafc;
        --ww-text-muted: #94a3b8;
        --ww-success-bg: rgba(16, 185, 129, 0.14);
        --ww-success-border: rgba(52, 211, 153, 0.35);
        --ww-success-text: #6ee7b7;
        --ww-success-solid: #059669;
        --ww-warning-bg: rgba(245, 158, 11, 0.14);
        --ww-warning-border: rgba(251, 191, 36, 0.35);
        --ww-warning-text: #fcd34d;
        --ww-danger-bg: rgba(239, 68, 68, 0.14);
        --ww-danger-border: rgba(248, 113, 113, 0.35);
        --ww-danger-text: #fca5a5;
        --ww-primary-bg: rgba(229, 57, 53, 0.16);
        --ww-primary-border: rgba(229, 57, 53, 0.55);
        --ww-primary-text: #fca5a5;
        --ww-info-bg: rgba(59, 130, 246, 0.14);
        --ww-info-border: rgba(96, 165, 250, 0.35);
        --ww-info-text: #93c5fd;
    }

    .ww-card {
        background-color: var(--ww-surface);
        border: 1px solid var(--ww-border);
        color: var(--ww-text);
        border-radius: 0.75rem;
    }

    .ww-card-muted {
        background-color: var(--ww-surface-muted);
        border: 1px solid var(--ww-border);
        color: var(--ww-text);
        border-radius: 0.75rem;
    }

    .ww-text { color: var(--ww-text); }
    .ww-text-muted { color: var(--ww-text-muted); }
    .ww-text-success { color: var(--ww-success-text); }
    .ww-text-warning { color: var(--ww-warning-text); }
    .ww-text-danger { color: var(--ww-danger-text); }
    .ww-text-info { color: var(--ww-info-text); }

    .ww-state-success {
        background-color: var(--ww-success-bg);
        border: 1px solid var(--ww-success-border);
        color: var(--ww-text);
    }

    .ww-state-warning {
        background-color: var(--ww-warning-bg);
        border: 1px solid var(--ww-warning-border);
        color: var(--ww-text);
    }

    .ww-state-danger {
        background-color: var(--ww-danger-bg);
        border: 1px solid var(--ww-danger-border);
        color: var(--ww-text);
    }

    .ww-state-primary {
        background-color: var(--ww-primary-bg);
        border: 1px solid var(--ww-primary-border);
        color: var(--ww-text);
    }

    .ww-state-info {
        background-color: var(--ww-info-bg);
        border: 1px solid var(--ww-info-border);
        color: var(--ww-text);
    }

    .ww-btn-emerald {
        background-color: #059669;
        color: #ffffff !important;
        border: 1px solid transparent;
    }
    .ww-btn-emerald:hover { background-color: #10b981; }

    .ww-btn-outline {
        background-color: var(--ww-surface);
        border: 1px solid var(--ww-border);
        color: var(--ww-text);
    }
    .ww-btn-outline:hover { background-color: var(--ww-surface-muted); }

    .ww-pill-success {
        background-color: var(--ww-success-bg);
        color: var(--ww-success-text);
        border: 1px solid var(--ww-success-border);
    }
    .ww-pill-warning {
        background-color: var(--ww-warning-bg);
        color: var(--ww-warning-text);
        border: 1px solid var(--ww-warning-border);
    }
    .ww-pill-danger {
        background-color: var(--ww-danger-bg);
        color: var(--ww-danger-text);
        border: 1px solid var(--ww-danger-border);
    }
    .ww-pill-muted {
        background-color: var(--ww-surface-muted);
        color: var(--ww-text-muted);
        border: 1px solid var(--ww-border);
    }

    .ww-grid-5 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }
    @media (min-width: 768px) {
        .ww-grid-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    }

    .ww-grid-6 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
    }
    @media (min-width: 1024px) {
        .ww-grid-6 { grid-template-columns: repeat(6, minmax(0, 1fr)); }
    }

    .ww-grid-7 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
    }
    @media (min-width: 640px) {
        .ww-grid-7 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    @media (min-width: 1024px) {
        .ww-grid-7 { grid-template-columns: repeat(7, minmax(0, 1fr)); }
    }

    .ww-table th {
        color: var(--ww-text-muted);
        border-bottom: 1px solid var(--ww-border);
    }
    .ww-table td {
        color: var(--ww-text);
        border-bottom: 1px solid var(--ww-border);
    }
</style>
