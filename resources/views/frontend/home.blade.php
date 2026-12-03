@extends('frontend.layouts.app')

@section('title', 'Home')
@section('meta_description', 'PersonalCareStore - Premium personal care and home care products. Quality you can trust, delivered to your door.')

@push('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Literata:ital,opsz,wght@0,7..72,300..800;1,7..72,300..800&display=swap">
@endpush

@push('styles')
<style>
    /* ═══════════════════════════════════════════════════════════
       HOME — pinned scroll scenes
       paper #FFEDD7 · ink #100904 · orange #DC5000
       Mechanics mirror the reference: sticky scene frames, a
       lerp-damped scroll loop, and scroll-linked CSS variables.
       ═══════════════════════════════════════════════════════════ */
    .hm {
        --paper: #FFEDD7;
        --ink: #100904;
        --muted: #4A3D30;
        --grey: #6C5F51;
        --olive: #445231;
        --peach: #F6E0C6;
        --orange: #DC5000;
        --line: rgba(16, 9, 4, 0.16);
        --line-strong: rgba(16, 9, 4, 0.42);
        --mono: 'DM Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        --serif: 'Literata', Georgia, 'Times New Roman', serif;
        --ease: cubic-bezier(0.22, 1, 0.36, 1);
        --wrap: 1320px;
        --pad: clamp(1.25rem, 4vw, 3.5rem);
        --nav: 66px;

        position: relative;
        background: var(--paper);
        color: var(--ink);
        font-family: var(--mono);
    }
    .hm::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 5;
        pointer-events: none;
        opacity: 0.13;
        mix-blend-mode: multiply;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='180' height='180' filter='url(%23n)' opacity='0.42'/%3E%3C/svg%3E");
    }
    .hm-wrap {
        max-width: var(--wrap);
        margin: 0 auto;
        padding: 0 var(--pad);
    }

    /* Global scroll progress */
    .hm-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        z-index: 1200;
        pointer-events: none;
        background: rgba(255, 237, 215, 0.14);
    }
    .hm-progress span {
        display: block;
        height: 100%;
        background: var(--orange);
        transform: scaleX(0);
        transform-origin: left center;
        will-change: transform;
    }

    /* ─────────── HERO — pinned scene ─────────── */
    .hm-hero {
        position: relative;
        height: 172svh;
        background: var(--paper);
    }
    .hero-pin {
        position: sticky;
        top: var(--nav);
        height: calc(100svh - var(--nav));
        overflow: hidden;
        isolation: isolate;
        background:
            radial-gradient(880px 520px at 84% 4%, rgba(220, 80, 0, 0.12), transparent 62%),
            radial-gradient(720px 460px at 2% 96%, rgba(68, 82, 49, 0.12), transparent 66%),
            var(--paper);
    }
    .hero-pin::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 0;
        background-image: radial-gradient(rgba(16, 9, 4, 0.17) 1px, transparent 1px);
        background-size: 24px 24px;
        -webkit-mask-image: radial-gradient(ellipse at 50% 40%, #000 0%, transparent 72%);
        mask-image: radial-gradient(ellipse at 50% 40%, #000 0%, transparent 72%);
        pointer-events: none;
    }
    .hero-spot {
        position: absolute;
        left: 0;
        top: 0;
        width: 560px;
        height: 560px;
        margin: -280px 0 0 -280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(220, 80, 0, 0.16), transparent 66%);
        filter: blur(16px);
        transform: translate3d(var(--mx, 0px), var(--my, 0px), 0);
        opacity: 0;
        transition: opacity 0.6s ease;
        pointer-events: none;
        z-index: 0;
    }
    .hero-spot.is-on { opacity: 1; }

    .hero-shell {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: var(--wrap);
        height: 100%;
        margin: 0 auto;
        padding: clamp(0.75rem, 2vh, 1.5rem) var(--pad);
        display: grid;
        grid-template-rows: auto 1fr auto;
        gap: 0.75rem;
    }

    .hero-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 0.7rem 0;
        border-top: 1px solid var(--line-strong);
        border-bottom: 1px dashed var(--line);
        font-size: 0.625rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--grey);
    }
    .hero-meta span { display: inline-flex; align-items: center; gap: 0.5rem; }
    .hero-meta .dot {
        width: 0.375rem;
        height: 0.375rem;
        border-radius: 50%;
        background: var(--orange);
        animation: hmPulse 2.4s ease-out infinite;
    }
    .hero-meta .live { color: var(--ink); }

    .hero-main {
        display: grid;
        grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
        gap: clamp(1.5rem, 4vw, 4rem);
        align-items: center;
        min-height: 0;
    }

    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.625rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--grey);
        opacity: 0;
        animation: hmFade 0.7s var(--ease) 0.05s forwards;
    }
    .hero-kicker::before { content: '['; color: var(--orange); }
    .hero-kicker::after { content: ']'; color: var(--orange); }

    .hero-title {
        font-family: var(--serif);
        font-weight: 400;
        font-size: clamp(2.4rem, 7vw, 6rem);
        line-height: 0.92;
        letter-spacing: -0.045em;
        margin: 0.85rem 0 1.1rem;
    }
    .hero-title .line {
        display: block;
        overflow: hidden;
        padding-bottom: 0.045em;
    }
    .hero-title .line > span {
        display: block;
        transform: translateY(112%);
        animation: hmLine 1s var(--ease) forwards;
    }
    .hero-title .line:nth-child(1) > span { animation-delay: 0.12s; }
    .hero-title .line:nth-child(2) > span { animation-delay: 0.22s; }
    .hero-title .line:nth-child(3) > span { animation-delay: 0.32s; }
    .hero-title em { font-style: italic; color: var(--orange); }

    .hero-foot {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        opacity: 0;
        animation: hmFade 0.9s var(--ease) 0.5s forwards;
    }
    .hero-lede {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.9375rem;
        line-height: 1.65;
        color: var(--muted);
        max-width: 31rem;
    }
    .hero-cta {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }
    .hm-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.9rem 1.55rem;
        border-radius: 3em;
        border: 1px solid var(--ink);
        font-family: var(--mono);
        font-size: 0.6875rem;
        font-weight: 500;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.3s var(--ease), color 0.3s var(--ease),
                    border-color 0.3s var(--ease), transform 0.3s var(--ease),
                    box-shadow 0.3s var(--ease);
    }
    .hm-btn svg { transition: transform 0.35s var(--ease); }
    .hm-btn:hover svg.arrow { transform: translateX(4px); }
    .hm-btn--solid {
        background: var(--ink);
        color: var(--paper);
        box-shadow: 0 16px 30px -20px rgba(16, 9, 4, 0.9);
    }
    .hm-btn--solid:hover {
        background: var(--orange);
        border-color: var(--orange);
        color: #fff;
        transform: translateY(-2px);
    }
    .hm-btn--ghost { background: transparent; color: var(--ink); }
    .hm-btn--ghost:hover { background: var(--ink); color: var(--paper); transform: translateY(-2px); }
    .hm-btn--paper { background: var(--paper); border-color: var(--paper); color: var(--ink); }
    .hm-btn--paper:hover { background: var(--ink); border-color: var(--ink); color: var(--paper); transform: translateY(-2px); }
    .hm-btn--onfill { background: #FFF8EE; border-color: #FFF8EE; color: var(--ink); }
    .hm-btn--onfill:hover { background: var(--ink); border-color: var(--ink); color: #FFF8EE; transform: translateY(-2px); }
    .hm-btn--onfill-ghost { background: transparent; border-color: rgba(255, 248, 238, 0.55); color: #FFF8EE; }
    .hm-btn--onfill-ghost:hover { background: rgba(255, 248, 238, 0.14); border-color: #FFF8EE; transform: translateY(-2px); }

    .hero-facts {
        display: flex;
        align-items: center;
        gap: 1.15rem;
        flex-wrap: wrap;
        padding-top: 0.9rem;
        border-top: 1px dashed var(--line);
        list-style: none;
        font-size: 0.5625rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--grey);
    }
    .hero-facts li { display: inline-flex; align-items: center; gap: 0.4rem; }
    .hero-facts svg { color: var(--orange); flex-shrink: 0; }

    /* Hero stage */
    .hero-stage {
        position: relative;
        width: 100%;
        max-width: 480px;
        margin-left: auto;
        aspect-ratio: 1 / 1.02;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hero-stage [data-depth] { transition: translate 0.4s var(--ease); }
    .stage-inner {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        animation: hmStage 1s var(--ease) 0.3s forwards;
    }
    .stage-orbit {
        position: absolute;
        inset: 4%;
        border-radius: 50%;
        border: 1px dashed var(--line-strong);
        animation: hmSpin 46s linear infinite;
    }
    .stage-orbit--inner {
        inset: 16%;
        border-style: solid;
        border-color: rgba(16, 9, 4, 0.1);
        animation: hmSpin 32s linear infinite reverse;
    }
    .stage-glow {
        position: absolute;
        width: 70%;
        aspect-ratio: 1;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(220, 80, 0, 0.22), rgba(220, 80, 0, 0) 66%);
        filter: blur(10px);
        animation: hmFloat 9s ease-in-out infinite;
    }

    .spec-card {
        position: relative;
        z-index: 3;
        width: min(80%, 290px);
        padding: 0.8rem;
        border-radius: 1.35rem;
        background: var(--peach);
        border: 1px solid var(--line-strong);
        box-shadow: 0 34px 60px -34px rgba(56, 36, 22, 0.55);
        rotate: -2deg;
        animation: hmFloat 8s ease-in-out infinite;
    }
    .spec-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0 0.125rem 0.55rem;
        font-size: 0.5625rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }
    .spec-top .tag {
        background: var(--ink);
        color: var(--paper);
        padding: 0.1875rem 0.4375rem;
        border-radius: 0.25rem;
        letter-spacing: 0.1em;
    }
    .spec-top .rate { display: inline-flex; align-items: center; gap: 0.2rem; font-weight: 500; }
    .spec-top .rate svg { color: var(--orange); }
    .spec-shot {
        position: relative;
        aspect-ratio: 1 / 1;
        border-radius: 0.95rem;
        overflow: hidden;
        background: radial-gradient(circle at 50% 22%, #FFFDF6 0%, #FBEFDD 52%, #F1DCBE 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(16, 9, 4, 0.1);
    }
    .spec-shot::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(112deg, transparent 40%, rgba(255, 255, 255, 0.65) 50%, transparent 60%);
        transform: translateX(-120%);
        animation: hmShine 6.5s ease-in-out 1.4s infinite;
        pointer-events: none;
    }
    .spec-shot img { width: 100%; height: 100%; object-fit: cover; }
    .spec-shot .bottle {
        position: relative;
        z-index: 1;
        height: 86%;
        width: auto;
        filter: drop-shadow(0 16px 20px rgba(56, 36, 22, 0.22));
        animation: hmBob 8s ease-in-out infinite;
    }
    .spec-name {
        font-family: var(--serif);
        font-size: 1rem;
        letter-spacing: -0.02em;
        line-height: 1.25;
        margin-top: 0.7rem;
    }
    .spec-price { font-size: 0.625rem; letter-spacing: 0.1em; color: var(--grey); margin-top: 0.125rem; }
    .spec-rows { margin: 0.55rem 0 0; border-top: 1px dashed rgba(16, 9, 4, 0.28); }
    .spec-rows > div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.3rem 0;
        border-bottom: 1px dashed rgba(16, 9, 4, 0.12);
        font-size: 0.5625rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }
    .spec-rows > div:last-child { border-bottom: none; }
    .spec-rows dt { color: var(--grey); }
    .spec-rows dd { margin: 0; color: var(--ink); }

    .stage-seal {
        position: absolute;
        top: 2%;
        left: -4%;
        width: 6rem;
        height: 6rem;
        z-index: 4;
        animation: hmFloat 9s ease-in-out infinite;
    }
    .stage-seal svg { width: 100%; height: 100%; animation: hmSpin 26s linear infinite; }
    .stage-seal-core {
        position: absolute;
        inset: 35%;
        border-radius: 50%;
        background: var(--orange);
        color: var(--paper);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 18px -8px rgba(220, 80, 0, 0.85);
    }
    .stage-chip {
        position: absolute;
        z-index: 4;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.42rem 0.7rem;
        border-radius: 3em;
        background: var(--paper);
        border: 1px solid var(--line-strong);
        font-size: 0.5625rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--ink);
        box-shadow: 0 12px 24px -18px rgba(16, 9, 4, 0.9);
    }
    .stage-chip svg { color: var(--orange); }
    .stage-chip--a { top: 11%; right: 0; animation: hmFloat 7s ease-in-out infinite; }
    .stage-chip--b { bottom: 14%; left: -2%; animation: hmFloat 8.5s ease-in-out 0.9s infinite; }
    .stage-chip--c { bottom: 1%; right: 3%; animation: hmFloat 6.5s ease-in-out 1.4s infinite; }

    .hero-cue {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.5625rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: var(--grey);
    }
    .cue-line {
        display: block;
        width: 1px;
        height: 1.6rem;
        background: linear-gradient(180deg, var(--line-strong), transparent);
        transform-origin: top center;
        animation: cueDrop 2.2s var(--ease) infinite;
    }

    /* Scroll-driven hero (desktop pinned) */
    @media (min-width: 900px) {
        .hero-title {
            transform: translate3d(0, calc(var(--hp, 0) * -4vh), 0) scale(calc(1 - var(--hp, 0) * 0.07));
            transform-origin: left center;
            opacity: calc(1 - var(--hp, 0) * 0.9);
            will-change: transform, opacity;
        }
        .hero-meta {
            opacity: calc(1 - var(--hp, 0) * 1.8);
            transform: translate3d(0, calc(var(--hp, 0) * -2.5vh), 0);
        }
        .hero-foot { transform: translate3d(0, calc(var(--hp, 0) * 3vh), 0); }
        .hero-stage {
            transform: translate3d(calc(var(--hp, 0) * 2vw), calc(var(--hp, 0) * 5vh), 0)
                       scale(calc(1 + var(--hp, 0) * 0.16))
                       rotate(calc(var(--hp, 0) * 3deg));
            opacity: calc(1 - var(--hp, 0) * 0.45);
            will-change: transform;
        }
        .hero-cue { opacity: calc(1 - var(--hp, 0) * 3); }
        .hero-pin::before {
            transform: translate3d(0, calc(var(--hp, 0) * 8vh), 0) scale(calc(1 + var(--hp, 0) * 0.12));
        }
    }
    @media (max-width: 899px) {
        .hm-hero { height: auto; }
        .hero-pin {
            position: relative;
            top: auto;
            height: auto;
            padding: 1.25rem 0 2.25rem;
        }
        .hero-main { grid-template-columns: minmax(0, 1fr); gap: 2rem; text-align: center; justify-items: center; }
        .hero-foot { align-items: center; }
        .hero-lede { margin: 0 auto; }
        .hero-cta, .hero-facts { justify-content: center; }
        .hero-stage { display: none; }
        .hero-cue { display: none; }
        .hero-meta span:nth-child(2) { display: none; }
        .hero-meta { justify-content: center; }
    }

    /* ─────────── TICKER ─────────── */
    .hm-ticker {
        --skew: 0deg;
        overflow: hidden;
        padding: 0.9rem 0;
        background: var(--ink);
        color: var(--paper);
        border-block: 1px solid var(--ink);
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
    }
    .ticker-skew { transform: skewX(var(--skew)); will-change: transform; }
    .ticker-track {
        display: flex;
        align-items: center;
        width: max-content;
        animation: hmMarquee 34s linear infinite;
    }
    .ticker-set { display: flex; align-items: center; gap: 2.25rem; padding-right: 2.25rem; }
    .ticker-set span {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.6875rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .ticker-set svg { color: var(--orange); flex-shrink: 0; }
    .hm-ticker:hover .ticker-track { animation-play-state: paused; }

    /* ─────────── INTRO STATEMENT ─────────── */
    .hm-intro {
        position: relative;
        padding: clamp(3rem, 7vw, 6rem) 0 clamp(2.5rem, 5vw, 4rem);
        background: var(--paper);
    }
    .intro-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.625rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--grey);
    }
    .intro-label::before { content: '['; color: var(--orange); }
    .intro-label::after { content: ']'; color: var(--orange); }
    .intro-title {
        font-family: var(--serif);
        font-weight: 300;
        font-size: clamp(2rem, 6vw, 4.6rem);
        line-height: 1.02;
        letter-spacing: -0.04em;
        max-width: 18ch;
        margin: 1.1rem 0 0;
    }
    .intro-title .w {
        display: inline-block;
        opacity: 0;
        transform: translate3d(0, 40%, 0) rotate(2deg);
        transition: opacity 0.8s var(--ease), transform 0.9s var(--ease);
        transition-delay: calc(var(--i) * 70ms);
    }
    .intro-title .w--em { font-style: italic; color: var(--orange); }
    .intro-title.is-in .w { opacity: 1; transform: none; }
    .intro-rule {
        height: 1px;
        background: var(--line-strong);
        margin: clamp(1.5rem, 3vw, 2.5rem) 0 1.25rem;
        transform: scaleX(0);
        transform-origin: left center;
        transition: transform 1.4s var(--ease) 0.15s;
    }
    .hm-intro.is-in .intro-rule { transform: scaleX(1); }
    .intro-foot {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 2rem;
        flex-wrap: wrap;
    }
    .intro-foot p {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.9375rem;
        line-height: 1.75;
        color: var(--muted);
        max-width: 34rem;
    }

    /* ─────────── STATS ─────────── */
    .hm-stats { padding: clamp(1rem, 2vw, 2rem) 0 clamp(2.5rem, 4vw, 3.5rem); background: var(--paper); }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        border-top: 1px solid var(--line-strong);
        border-bottom: 1px solid var(--line-strong);
    }
    .stat {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        padding: 1.5rem 1.15rem;
        border-left: 1px dashed var(--line);
    }
    .stat:first-child { border-left: none; }
    .stat-num {
        display: flex;
        align-items: baseline;
        gap: 0.05rem;
        font-family: var(--serif);
        font-size: clamp(1.85rem, 3.2vw, 2.75rem);
        line-height: 1;
        letter-spacing: -0.035em;
    }
    .stat-num .suffix { color: var(--orange); font-size: 0.72em; }
    .stat-label { font-size: 0.5625rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--grey); }

    /* ─────────── SHARED SECTION FURNITURE ─────────── */
    .hm-sec { padding: clamp(2.75rem, 5.5vw, 5rem) 0; background: var(--paper); }
    .sec-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
        margin-bottom: clamp(1.75rem, 3vw, 2.5rem);
    }
    .sec-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.625rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--grey);
    }
    .sec-label::before { content: ''; width: 0.4rem; height: 0.4rem; border-radius: 50%; background: var(--orange); }
    .sec-title {
        font-family: var(--serif);
        font-weight: 400;
        font-size: clamp(1.85rem, 3.9vw, 3rem);
        line-height: 1.03;
        letter-spacing: -0.035em;
        margin-top: 0.65rem;
    }
    .sec-title em { font-style: italic; color: var(--orange); }
    .hm-link {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.625rem;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--ink);
        text-decoration: none;
        padding-bottom: 0.25rem;
        border-bottom: 1px solid var(--line-strong);
        transition: color 0.25s ease, border-color 0.25s ease, gap 0.25s var(--ease);
    }
    .hm-link svg { transition: transform 0.3s var(--ease); }
    .hm-link:hover { color: var(--orange); border-color: var(--orange); gap: 0.7rem; }
    .hm-link:hover svg { transform: translateX(2px); }

    /* ─────────── WHY / FEATURES ─────────── */
    .why-list { border-top: 1px solid var(--line-strong); }
    .why-row {
        position: relative;
        isolation: isolate;
        display: grid;
        grid-template-columns: 3.5rem minmax(0, 1fr) minmax(0, 1.15fr) 2.5rem;
        align-items: center;
        gap: clamp(1rem, 2.5vw, 2.25rem);
        padding: 1.5rem clamp(0.75rem, 2vw, 1.5rem);
        border-bottom: 1px dashed var(--line);
        text-decoration: none;
        color: inherit;
        overflow: hidden;
        transition: color 0.35s var(--ease), padding 0.45s var(--ease);
    }
    .why-row::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--ink);
        transform: scaleY(0);
        transform-origin: bottom center;
        transition: transform 0.45s var(--ease);
        z-index: -1;
    }
    .why-row:hover { color: var(--paper); padding-left: clamp(1.1rem, 2.6vw, 2rem); }
    .why-row:hover::before { transform: scaleY(1); }
    .why-num { font-size: 0.625rem; letter-spacing: 0.14em; color: var(--orange); }
    .why-name {
        font-family: var(--serif);
        font-size: clamp(1.15rem, 2.1vw, 1.55rem);
        letter-spacing: -0.025em;
        line-height: 1.15;
    }
    .why-desc {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.875rem;
        line-height: 1.65;
        color: var(--muted);
        transition: color 0.35s var(--ease);
    }
    .why-row:hover .why-desc { color: rgba(255, 237, 215, 0.72); }
    .why-go {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        border: 1px solid currentColor;
        color: var(--grey);
        justify-self: end;
        transition: background 0.3s ease, color 0.3s ease, border-color 0.3s ease, transform 0.35s var(--ease);
    }
    .why-row:hover .why-go { background: var(--orange); border-color: var(--orange); color: #fff; transform: rotate(-45deg); }

    /* ─────────── CATEGORIES — pinned horizontal scene ─────────── */
    .hm-hpin {
        position: relative;
        background: var(--paper);
    }
    .hpin-sticky {
        position: sticky;
        top: var(--nav);
        height: calc(100svh - var(--nav));
        display: grid;
        grid-template-rows: auto 1fr auto;
        gap: clamp(0.75rem, 2vh, 1.5rem);
        padding: clamp(1rem, 2.5vh, 2rem) 0 clamp(0.75rem, 2vh, 1.5rem);
        overflow: hidden;
        background: var(--paper);
    }
    .hpin-viewport { overflow: hidden; width: 100%; align-self: center; }
    .hpin-track {
        display: flex;
        align-items: stretch;
        gap: 1rem;
        width: max-content;
        padding: 0 var(--pad);
        will-change: transform;
    }
    .cat-card {
        position: relative;
        flex: 0 0 clamp(258px, 25vw, 336px);
        min-height: min(52svh, 430px);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: flex-start;
        gap: 0.2rem;
        padding: 1.5rem;
        border-radius: 1.5rem;
        overflow: hidden;
        background: var(--peach);
        border: 1px solid var(--line);
        color: var(--ink);
        text-decoration: none;
        transition: transform 0.5s var(--ease), box-shadow 0.5s ease, border-color 0.35s ease;
    }
    .cat-card:nth-child(3n + 2) { background: var(--ink); color: var(--paper); border-color: var(--ink); }
    .cat-card:nth-child(3n + 3) { background: var(--olive); color: var(--paper); border-color: var(--olive); }
    .cat-card:hover { transform: translateY(-6px); box-shadow: 0 26px 44px -30px rgba(16, 9, 4, 0.85); }
    .cat-glyph {
        position: absolute;
        top: -2.5rem;
        right: 0.5rem;
        font-family: var(--serif);
        font-style: italic;
        font-size: clamp(7rem, 11vw, 10rem);
        line-height: 1;
        opacity: 0.1;
        pointer-events: none;
        transition: transform 0.7s var(--ease), opacity 0.4s ease;
    }
    .cat-card:hover .cat-glyph { transform: translateY(8px) rotate(-4deg); opacity: 0.17; }
    .cat-count { font-size: 0.5625rem; letter-spacing: 0.16em; text-transform: uppercase; opacity: 0.62; margin-bottom: 0.3rem; }
    .cat-name {
        font-family: var(--serif);
        font-size: clamp(1.4rem, 2vw, 1.75rem);
        line-height: 1.1;
        letter-spacing: -0.03em;
    }
    .cat-go {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        margin-top: 1rem;
        border-radius: 50%;
        border: 1px solid currentColor;
        transition: background 0.3s ease, border-color 0.3s ease, color 0.3s ease, transform 0.35s var(--ease);
    }
    .cat-card:hover .cat-go { background: var(--orange); border-color: var(--orange); color: #fff; transform: translateX(3px); }
    .cat-card--all { background: transparent !important; border: 1px dashed var(--line-strong) !important; color: var(--ink) !important; }
    .cat-card--all .cat-glyph { opacity: 0.08; }
    .hpin-foot {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-top: 0.75rem;
        border-top: 1px dashed var(--line);
        font-size: 0.5625rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--grey);
    }
    .hpin-bar {
        position: relative;
        flex: 1;
        height: 1px;
        background: rgba(16, 9, 4, 0.16);
        overflow: hidden;
    }
    .hpin-bar span {
        position: absolute;
        inset: 0;
        background: var(--orange);
        transform: scaleX(var(--pp, 0));
        transform-origin: left center;
        will-change: transform;
    }
    .hpin-foot .hm-link { margin-left: auto; }

    @media (max-width: 899px) {
        .hm-hpin { height: auto !important; }
        .hpin-sticky {
            position: static;
            top: auto;
            height: auto;
            overflow: visible;
            display: block;
            padding: 0;
        }
        .hpin-track { transform: none !important; }
        .hpin-viewport {
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 0.85rem;
        }
        .hpin-viewport::-webkit-scrollbar { height: 4px; }
        .hpin-viewport::-webkit-scrollbar-thumb { background: var(--line-strong); border-radius: 999px; }
        .cat-card { flex: 0 0 226px; min-height: 200px; padding: 1.15rem; scroll-snap-align: start; }
        .cat-name { font-size: 1.2rem; }
        .hpin-foot { display: none; }
    }

    /* ─────────── FEATURED PRODUCTS ─────────── */
    .prod-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }
    .prod-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        border-radius: 1.35rem;
        background: rgba(255, 255, 255, 0.34);
        border: 1px solid var(--line);
        transform-style: preserve-3d;
        transform: perspective(1000px)
                   rotateX(calc(var(--rx, 0) * 1deg))
                   rotateY(calc(var(--ry, 0) * 1deg))
                   translateY(var(--lift, 0px));
        transition: transform 0.2s ease-out, border-color 0.35s ease, box-shadow 0.45s ease;
    }
    .prod-card:hover {
        --lift: -6px;
        border-color: var(--line-strong);
        box-shadow: 0 30px 50px -36px rgba(16, 9, 4, 0.8);
    }
    .prod-media {
        position: relative;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        background: var(--peach);
        border-bottom: 1px solid var(--line);
        transform: translate3d(0, calc(var(--par, 0) * 7px), 0);
    }
    .prod-shot { display: block; width: 100%; height: 100%; }
    .prod-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s var(--ease);
    }
    .prod-card:hover .prod-media img { transform: scale(1.06); }
    .prod-noimg {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(16, 9, 4, 0.28);
    }
    .prod-save {
        position: absolute;
        top: 0.7rem;
        left: 0.7rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.3rem;
        background: var(--orange);
        color: #fff;
        font-size: 0.5625rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }
    .prod-quick-form { position: absolute; top: 0.6rem; right: 0.6rem; }
    .prod-quick {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        padding: 0;
        border: 1px solid var(--ink);
        border-radius: 50%;
        cursor: pointer;
        background: var(--paper);
        color: var(--ink);
        opacity: 0;
        transform: translateY(-6px);
        transition: opacity 0.3s ease, transform 0.35s var(--ease),
                    background 0.25s ease, color 0.25s ease;
    }
    .prod-card:hover .prod-quick { opacity: 1; transform: none; }
    .prod-quick:hover { background: var(--ink); color: var(--paper); }
    .prod-quick:focus-visible { opacity: 1; transform: none; }
    @media (hover: none) {
        .prod-quick { opacity: 1; transform: none; }
    }
    .prod-body { display: flex; flex-direction: column; gap: 0.3rem; padding: 0.9rem 1rem 1rem; }
    .prod-cat { font-size: 0.5625rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--grey); }
    .prod-name {
        font-family: var(--serif);
        font-size: 1.0625rem;
        line-height: 1.3;
        letter-spacing: -0.02em;
        color: var(--ink);
        text-decoration: none;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.6em;
    }
    .prod-name:hover { color: var(--orange); }
    .prod-price { display: flex; align-items: baseline; gap: 0.4rem; margin-top: 0.15rem; font-size: 0.75rem; letter-spacing: 0.04em; }
    .prod-price .now { font-weight: 500; }
    .prod-price .was { color: var(--grey); text-decoration: line-through; font-size: 0.6875rem; }
    .prod-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-top: 0.7rem;
        padding-top: 0.65rem;
        border-top: 1px dashed var(--line);
        font-size: 0.5625rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }
    .prod-stock { display: inline-flex; align-items: center; gap: 0.35rem; color: var(--grey); }
    .prod-stock::before { content: ''; width: 0.3rem; height: 0.3rem; border-radius: 50%; background: var(--olive); }
    .prod-stock.is-out { color: #9C4A4A; }
    .prod-stock.is-out::before { background: var(--orange); }
    .prod-view { display: inline-flex; align-items: center; gap: 0.25rem; color: var(--ink); text-decoration: none; }
    .prod-view svg { transition: transform 0.3s var(--ease); }
    .prod-card:hover .prod-view svg { transform: translateX(3px); }

    @media (max-width: 1100px) { .prod-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 760px) { .prod-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.75rem; } }
    @media (max-width: 460px) {
        .prod-grid { grid-template-columns: 1fr; }
        .prod-name { min-height: 0; }
    }

    /* ─────────── STATEMENT (dark) ─────────── */
    .hm-statement {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: clamp(3.5rem, 7vw, 6.5rem) 0;
        background: var(--ink);
        color: var(--paper);
    }
    .hm-statement .hm-wrap { position: relative; z-index: 2; }
    .hm-statement::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 0;
        background:
            radial-gradient(720px 420px at 88% 0%, rgba(220, 80, 0, 0.3), transparent 64%),
            radial-gradient(620px 380px at 2% 100%, rgba(68, 82, 49, 0.5), transparent 70%);
        pointer-events: none;
    }
    .stmt-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.625rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: rgba(255, 237, 215, 0.6);
    }
    .stmt-label::before { content: '['; color: var(--orange); }
    .stmt-label::after { content: ']'; color: var(--orange); }
    .stmt-quote {
        font-family: var(--serif);
        font-weight: 300;
        font-size: clamp(1.9rem, 4.6vw, 3.5rem);
        line-height: 1.08;
        letter-spacing: -0.035em;
        max-width: 22ch;
        margin: 1.1rem 0 0;
    }
    .stmt-quote em { font-style: italic; color: #FFB37A; }
    .stmt-steps {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: clamp(1rem, 3vw, 2.5rem);
        margin-top: clamp(2rem, 4vw, 3.25rem);
        padding-top: clamp(1.25rem, 2.5vw, 2rem);
        border-top: 1px solid rgba(255, 237, 215, 0.18);
    }
    .stmt-step { display: flex; flex-direction: column; gap: 0.5rem; }
    .stmt-step-num { font-size: 0.625rem; letter-spacing: 0.18em; color: var(--orange); }
    .stmt-step h3 {
        font-family: var(--serif);
        font-weight: 400;
        font-size: 1.2rem;
        letter-spacing: -0.02em;
    }
    .stmt-step p {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.875rem;
        line-height: 1.65;
        color: rgba(255, 237, 215, 0.6);
    }
    .stmt-ast {
        position: absolute;
        right: -6%;
        top: -18%;
        width: min(46vw, 520px);
        z-index: 1;
        opacity: 0.18;
        pointer-events: none;
        transform: rotate(calc(var(--sp, 0) * 70deg)) translate3d(0, calc(var(--sp, 0) * -70px), 0);
    }
    @media (max-width: 760px) {
        .stmt-steps { grid-template-columns: 1fr; gap: 1.15rem; }
        .stmt-step { padding-bottom: 1.1rem; border-bottom: 1px dashed rgba(255, 237, 215, 0.16); }
        .stmt-step:last-child { border-bottom: none; padding-bottom: 0; }
    }

    /* ─────────── CTA ─────────── */
    .hm-cta { padding: clamp(2.5rem, 5vw, 4rem) 0 0; background: var(--paper); }
    .cta-panel {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border-radius: clamp(1.25rem, 3vw, 2.25rem);
        padding: clamp(2.5rem, 6vw, 5rem) clamp(1.5rem, 4vw, 3.5rem);
        background: var(--orange);
        color: #FFF4E6;
        text-align: center;
    }
    .cta-panel::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: -1;
        background:
            radial-gradient(560px 340px at 50% -10%, rgba(255, 220, 180, 0.35), transparent 66%),
            radial-gradient(420px 300px at 96% 110%, rgba(56, 36, 22, 0.45), transparent 70%);
    }
    .cta-ring { position: absolute; border-radius: 50%; border: 1px dashed rgba(255, 244, 230, 0.4); pointer-events: none; }
    .cta-ring--a { inset: -22% 52% 40% -18%; animation: hmSpin 40s linear infinite; }
    .cta-ring--b { inset: 48% -14% -30% 58%; animation: hmSpin 52s linear infinite reverse; }
    .cta-inner { position: relative; z-index: 2; max-width: 44rem; margin: 0 auto; }
    .cta-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.625rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: rgba(255, 244, 230, 0.85);
    }
    .cta-eyebrow::before { content: '['; }
    .cta-eyebrow::after { content: ']'; }
    .cta-title {
        font-family: var(--serif);
        font-weight: 300;
        font-size: clamp(1.9rem, 4.4vw, 3.1rem);
        line-height: 1.05;
        letter-spacing: -0.035em;
        margin: 0.9rem 0 0.85rem;
        color: #FFF8EE;
    }
    .cta-title em { font-style: italic; }
    .cta-copy {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.9375rem;
        line-height: 1.7;
        color: rgba(255, 244, 230, 0.82);
        max-width: 32rem;
        margin: 0 auto 1.75rem;
    }
    .cta-actions { display: flex; align-items: center; justify-content: center; gap: 0.6rem; flex-wrap: wrap; }

    /* ─────────── NEWSLETTER ─────────── */
    .hm-news { padding: clamp(2.25rem, 4vw, 3.25rem) 0 clamp(3rem, 6vw, 5rem); background: var(--paper); }
    .news-panel {
        display: grid;
        grid-template-columns: 1fr 0.9fr;
        gap: clamp(1.5rem, 3vw, 2.5rem);
        align-items: center;
        padding: clamp(1.75rem, 4vw, 3rem);
        border: 1px dashed var(--line-strong);
        border-radius: 1.75rem;
        background: rgba(255, 255, 255, 0.26);
    }
    .news-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.625rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--grey);
        margin-bottom: 0.7rem;
    }
    .news-eyebrow::before { content: '['; color: var(--orange); }
    .news-eyebrow::after { content: ']'; color: var(--orange); }
    .news-title {
        font-family: var(--serif);
        font-weight: 400;
        font-size: clamp(1.4rem, 2.6vw, 1.9rem);
        line-height: 1.15;
        letter-spacing: -0.03em;
        margin-bottom: 0.5rem;
    }
    .news-copy {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.9375rem;
        line-height: 1.65;
        color: var(--muted);
        max-width: 26rem;
    }
    .news-form {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem;
        border: 1px solid var(--line-strong);
        border-radius: 3em;
        background: var(--paper);
        transition: border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .news-form:focus-within { border-color: var(--ink); box-shadow: 0 0 0 3px rgba(220, 80, 0, 0.18); }
    .news-form input {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        padding: 0.7rem 0.9rem;
        font-family: var(--mono);
        font-size: 0.8125rem;
        color: var(--ink);
    }
    .news-form input::placeholder { color: var(--grey); letter-spacing: 0.04em; }
    .news-form button {
        flex-shrink: 0;
        cursor: pointer;
        white-space: nowrap;
        padding: 0.7rem 1.25rem;
        border: 1px solid var(--ink);
        border-radius: 3em;
        background: var(--ink);
        color: var(--paper);
        font-family: var(--mono);
        font-size: 0.6875rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        transition: background 0.28s ease, border-color 0.28s ease, transform 0.28s var(--ease);
    }
    .news-form button:hover { background: var(--orange); border-color: var(--orange); color: #fff; transform: translateY(-1px); }
    .news-note {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-top: 0.7rem;
        padding-left: 0.6rem;
        font-size: 0.5625rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--grey);
    }
    .news-note svg { color: var(--orange); }

    /* ─────────── REVEAL ─────────── */
    .hm [data-reveal] {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.8s var(--ease), transform 0.8s var(--ease);
        transition-delay: var(--reveal-delay, 0s);
    }
    .hm [data-reveal].is-visible { opacity: 1; transform: none; }

    /* ─────────── KEYFRAMES ─────────── */
    @keyframes hmLine { to { transform: translateY(0); } }
    @keyframes hmFade {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes hmStage {
        from { opacity: 0; transform: translateY(24px) scale(0.97); }
        to { opacity: 1; transform: none; }
    }
    @keyframes hmSpin { to { transform: rotate(360deg); } }
    @keyframes hmFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-9px); }
    }
    @keyframes hmBob {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-5px) rotate(-1deg); }
    }
    @keyframes hmPulse {
        0% { box-shadow: 0 0 0 0 rgba(220, 80, 0, 0.55); }
        70%, 100% { box-shadow: 0 0 0 7px rgba(220, 80, 0, 0); }
    }
    @keyframes hmShine {
        0%, 62% { transform: translateX(-120%); }
        88%, 100% { transform: translateX(120%); }
    }
    @keyframes hmMarquee {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }
    @keyframes cueDrop {
        0% { transform: scaleY(0.2); opacity: 0.2; }
        50% { transform: scaleY(1); opacity: 1; }
        100% { transform: scaleY(0.2); opacity: 0.2; }
    }

    /* ─────────── RESPONSIVE ─────────── */
    @media (max-width: 1100px) {
        .hero-stage { max-width: 400px; }
        .stage-seal { width: 5rem; height: 5rem; }
    }
    @media (max-width: 980px) {
        .why-row { grid-template-columns: 2.5rem minmax(0, 1fr); row-gap: 0.35rem; align-items: start; }
        .why-desc { grid-column: 2; }
        .why-go { display: none; }
        .news-panel { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .stat { border-left: none; border-top: 1px dashed var(--line); }
        .stat:nth-child(-n + 3) { border-top: none; }
        .stat:nth-child(3n + 2), .stat:nth-child(3n + 3) { border-left: 1px dashed var(--line); }
    }
    @media (max-width: 640px) {
        .hero-pin { padding-top: 0.75rem; }
        .hero-title { font-size: clamp(2.05rem, 9.6vw, 2.9rem); margin-top: 0.7rem; }
        .hero-lede { font-size: 0.875rem; }
        .hero-cta { width: 100%; max-width: 20rem; }
        .hero-cta .hm-btn { flex: 1; justify-content: center; }
        .hero-facts { gap: 0.65rem 0.9rem; }
        .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .stat { padding: 1.15rem 0.85rem; }
        .stat:nth-child(3n + 2), .stat:nth-child(3n + 3) { border-left: none; }
        .stat:nth-child(even) { border-left: 1px dashed var(--line); }
        .stat:nth-child(-n + 2) { border-top: none; }
        .stat:last-child { grid-column: span 2; }
        .news-form { flex-direction: column; align-items: stretch; border-radius: 1.25rem; }
        .news-form input { text-align: center; padding: 0.8rem; }
        .news-form button { width: 100%; }
        .news-note { justify-content: center; padding-left: 0; }
        .cta-actions { flex-direction: column; align-items: stretch; }
        .cta-actions .hm-btn { width: 100%; justify-content: center; }
        .intro-foot { gap: 1.25rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .hero-kicker, .hero-title .line > span, .hero-foot, .stage-inner {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
        .stage-orbit, .stage-glow, .spec-card, .spec-shot::after, .spec-shot .bottle,
        .stage-seal, .stage-seal svg, .stage-chip, .hero-meta .dot, .cue-line,
        .ticker-track, .cta-ring {
            animation: none !important;
        }
        .hm [data-reveal] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .intro-title .w {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .intro-rule { transform: none !important; }
        .hero-title, .hero-meta, .hero-foot, .hero-stage, .hero-cue, .stmt-ast, .prod-media {
            transform: none !important;
            opacity: 1 !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $heroProduct = $featuredProducts->first();
    $heroImage = $heroProduct?->image_urls[0] ?? null;
    $catTotal = $navCategories->count();
@endphp
<div class="hm">
    <div class="hm-progress" aria-hidden="true"><span></span></div>

    <!-- ════════ HERO — pinned scene ════════ -->
    <section class="hm-hero" id="hmHero">
        <div class="hero-pin" id="heroPin">
            <span class="hero-spot" aria-hidden="true"></span>

            <div class="hero-shell">
                <div class="hero-meta">
                    <span><span class="dot"></span> PersonalCareStore — Est. 2024</span>
                    <span>Issue No. 001 · {{ now()->format('M Y') }}</span>
                    <span class="live">Khulna, BD · Delivering daily</span>
                </div>

                <div class="hero-main">
                    <div class="hero-copy">
                        <span class="hero-kicker">Personal care, re-considered</span>

                        <h1 class="hero-title">
                            <span class="line"><span>Personal care,</span></span>
                            <span class="line"><span>beautifully</span></span>
                            <span class="line"><span><em>elevated</em>.</span></span>
                        </h1>

                        <div class="hero-foot">
                            <p class="hero-lede">
                                Clean, effective formulas for skin, hair and home — handpicked with care
                                and delivered to your doorstep. Turn the everyday into a ritual worth
                                looking forward to.
                            </p>

                            <div class="hero-cta">
                                <a href="{{ route('products.index') }}" class="hm-btn hm-btn--solid">
                                    Shop the collection
                                    <svg class="arrow" width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                                    </svg>
                                </a>
                                <a href="{{ route('track-order.index') }}" class="hm-btn hm-btn--ghost">
                                    Track your order
                                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </a>
                            </div>

                            <ul class="hero-facts">
                                <li>
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.2 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8z"/></svg>
                                    4.9 / 5 · 1,200+ customers
                                </li>
                                <li>
                                    <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
                                    100% authentic
                                </li>
                                <li>
                                    <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/></svg>
                                    Express in Khulna
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="hero-stage" id="heroStage" aria-hidden="true">
                        <div class="stage-inner" data-depth="10">
                            <span class="stage-glow"></span>
                            <span class="stage-orbit"></span>
                            <span class="stage-orbit stage-orbit--inner"></span>

                            <div class="stage-seal">
                                <svg viewBox="0 0 100 100">
                                    <defs>
                                        <path id="hmSealPath" d="M50,50 m-36,0 a36,36 0 1,1 72,0 a36,36 0 1,1 -72,0"/>
                                    </defs>
                                    <circle cx="50" cy="50" r="47" fill="none" stroke="rgba(16,9,4,0.32)" stroke-dasharray="1 4"/>
                                    <text fill="#DC5000" font-size="8" letter-spacing="2.1" font-weight="500" font-family="'DM Mono', monospace">
                                        <textPath href="#hmSealPath" startOffset="0">PREMIUM QUALITY · SINCE 2024 · </textPath>
                                    </text>
                                </svg>
                                <span class="stage-seal-core">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
                                </span>
                            </div>

                            <div class="spec-card" data-depth="16">
                                <div class="spec-top">
                                    <span class="tag">Bestseller</span>
                                    <span class="rate">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.2 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8z"/></svg>
                                        4.9
                                    </span>
                                </div>

                                <div class="spec-shot">
                                    @if($heroImage)
                                        <img src="{{ $heroImage }}" alt="" loading="eager" decoding="async">
                                    @else
                                        <svg class="bottle" viewBox="0 0 160 220" xmlns="http://www.w3.org/2000/svg">
                                            <defs>
                                                <linearGradient id="hmGlass" x1="18" y1="10" x2="140" y2="210" gradientUnits="userSpaceOnUse">
                                                    <stop offset="0" stop-color="#F5FFF9"/>
                                                    <stop offset="0.38" stop-color="#CDF3DE"/>
                                                    <stop offset="0.72" stop-color="#93DFB6"/>
                                                    <stop offset="1" stop-color="#4DB984"/>
                                                </linearGradient>
                                                <linearGradient id="hmPump" x1="64" y1="24" x2="110" y2="56" gradientUnits="userSpaceOnUse">
                                                    <stop offset="0" stop-color="#445231"/>
                                                    <stop offset="1" stop-color="#100904"/>
                                                </linearGradient>
                                            </defs>
                                            <ellipse cx="80" cy="207" rx="44" ry="8" fill="#382416" opacity="0.14"/>
                                            <rect x="70" y="24" width="20" height="14" rx="4" fill="#2A1B10"/>
                                            <rect x="94" y="41" width="16" height="6" rx="3" fill="#2A1B10"/>
                                            <rect x="66" y="36" width="28" height="16" rx="4" fill="url(#hmPump)"/>
                                            <rect x="58" y="50" width="44" height="8" rx="4" fill="#382416" opacity=".35"/>
                                            <path d="M44 84c0-14 10-18 10-28h52c0 10 10 14 10 28v96c0 15-11 26-26 26H70c-15 0-26-11-26-26z" fill="url(#hmGlass)"/>
                                            <path d="M55 92c0-10 3-15 7-21v96c0 6-2 10-7 12z" fill="#FFFFFF" opacity=".42"/>
                                            <path d="M44 148h92v32c0 15-11 26-26 26H70c-15 0-26-11-26-26z" fill="#445231" opacity=".22"/>
                                            <rect x="56" y="112" width="48" height="66" rx="9" fill="#FFF9EC" opacity=".96"/>
                                            <text x="80" y="135" text-anchor="middle" font-family="'DM Mono', monospace" font-size="9" letter-spacing="2.2" fill="#DC5000">PCS</text>
                                            <text x="80" y="153" text-anchor="middle" font-family="Georgia, serif" font-style="italic" font-size="12" fill="#100904">Hydra</text>
                                            <text x="80" y="168" text-anchor="middle" font-family="'DM Mono', monospace" font-size="6.5" letter-spacing="1.4" fill="#6C5F51">SERUM · 30 ML</text>
                                        </svg>
                                    @endif
                                </div>

                                <div class="spec-name">{{ $heroProduct->name ?? 'Hydra Glow Serum' }}</div>
                                <div class="spec-price">{{ $heroProduct ? currencyFormat($heroProduct->final_price) : 'BDT 1,450' }}</div>

                                <dl class="spec-rows">
                                    <div><dt>Format</dt><dd>30 ml</dd></div>
                                    <div><dt>Ritual</dt><dd>Daily AM / PM</dd></div>
                                    <div><dt>Dispatch</dt><dd>24 hrs</dd></div>
                                </dl>
                            </div>

                            <span class="stage-chip stage-chip--a" data-depth="26">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.2 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8z"/></svg>
                                4.9 · 2,300 reviews
                            </span>
                            <span class="stage-chip stage-chip--b" data-depth="22">
                                <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
                                100% authentic
                            </span>
                            <span class="stage-chip stage-chip--c" data-depth="34">
                                <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/></svg>
                                Inside Khulna · 24 h
                            </span>
                        </div>
                    </div>
                </div>

                <div class="hero-cue" aria-hidden="true">
                    <span>Scroll</span>
                    <span class="cue-line"></span>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════ TICKER ════════ -->
    <div class="hm-ticker" aria-hidden="true">
        <div class="ticker-skew">
            <div class="ticker-track">
                @for($i = 0; $i < 2; $i++)
                    <div class="ticker-set">
                        <span>
                            <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
                            100% authentic products
                        </span>
                        <span>
                            <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
                            Cruelty-free &amp; vegan
                        </span>
                        <span>
                            <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
                            Trusted by 1,200+ customers
                        </span>
                        <span>
                            <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
                            Delivered across Bangladesh
                        </span>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- ════════ INTRO STATEMENT ════════ -->
    <section class="hm-intro" id="hmIntro">
        <div class="hm-wrap">
            <span class="intro-label">The idea</span>

            <h2 class="intro-title" id="introTitle">
                <span class="w" style="--i:0">One</span>
                <span class="w" style="--i:1">store.</span>
                <span class="w" style="--i:2">One</span>
                <span class="w" style="--i:3">job.</span>
                <span class="w w--em" style="--i:4">Done</span>
                <span class="w w--em" style="--i:5">beautifully.</span>
            </h2>

            <div class="intro-rule"></div>

            <div class="intro-foot">
                <p>
                    We sweat the small stuff — the ingredients, the packaging, the delivery — so every
                    order feels considered from click to doorstep.
                </p>
                <a href="{{ route('products.index') }}" class="hm-link">
                    Browse the collection
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ════════ STATS ════════ -->
    <section class="hm-stats">
        <div class="hm-wrap">
            <div class="stats-grid" data-reveal>
                <div class="stat">
                    <div class="stat-num"><span data-count="1000">0</span><span class="suffix">+</span></div>
                    <div class="stat-label">Happy customers</div>
                </div>
                <div class="stat">
                    <div class="stat-num"><span data-count="500">0</span><span class="suffix">+</span></div>
                    <div class="stat-label">Products</div>
                </div>
                <div class="stat">
                    <div class="stat-num"><span data-count="50">0</span><span class="suffix">+</span></div>
                    <div class="stat-label">Brands</div>
                </div>
                <div class="stat">
                    <div class="stat-num"><span data-count="99">0</span><span class="suffix">%</span></div>
                    <div class="stat-label">Satisfaction</div>
                </div>
                <div class="stat">
                    <div class="stat-num">24/7</div>
                    <div class="stat-label">Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════ WHY ════════ -->
    <section class="hm-sec">
        <div class="hm-wrap">
            <div class="sec-head" data-reveal>
                <div>
                    <span class="sec-label">The difference</span>
                    <h2 class="sec-title">Care that goes<br>the <em>extra mile</em>.</h2>
                </div>
                <a href="{{ route('products.index') }}" class="hm-link">
                    Browse the collection
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </a>
            </div>

            <div class="why-list">
                <a href="{{ route('products.index') }}" class="why-row" data-reveal>
                    <span class="why-num">01</span>
                    <span class="why-name">Premium quality</span>
                    <span class="why-desc">Handpicked from trusted brands — every formula vetted for ingredients, safety and real results.</span>
                    <span class="why-go">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/></svg>
                    </span>
                </a>
                <a href="{{ route('track-order.index') }}" class="why-row" data-reveal style="--reveal-delay: 0.05s">
                    <span class="why-num">02</span>
                    <span class="why-name">Lightning-fast delivery</span>
                    <span class="why-desc">Quick, reliable shipping right to your door — packed with care and tracked all the way.</span>
                    <span class="why-go">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/></svg>
                    </span>
                </a>
                <a href="{{ route('cart.index') }}" class="why-row" data-reveal style="--reveal-delay: 0.1s">
                    <span class="why-num">03</span>
                    <span class="why-name">Secure payments</span>
                    <span class="why-desc">Your privacy comes first. Checkout is encrypted and your details never leave our store.</span>
                    <span class="why-go">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/></svg>
                    </span>
                </a>
                <a href="mailto:{{ settings()?->contact_email ?? 'support@personalcarestore.com' }}" class="why-row" data-reveal style="--reveal-delay: 0.15s">
                    <span class="why-num">04</span>
                    <span class="why-name">24/7 support, real humans</span>
                    <span class="why-desc">Our team is always a message away — quick answers before you order and help long after it arrives.</span>
                    <span class="why-go">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/></svg>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- ════════ CATEGORIES — pinned horizontal scene ════════ -->
    @if($navCategories->isNotEmpty())
    <section class="hm-hpin" id="hmCats">
        <div class="hpin-sticky">
            <div class="hm-wrap sec-head" style="margin-bottom: 0;">
                <div>
                    <span class="sec-label">Browse</span>
                    <h2 class="sec-title">Shop by <em>category</em>.</h2>
                </div>
                <a href="{{ route('products.index') }}" class="hm-link">
                    All products
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </a>
            </div>

            <div class="hpin-viewport">
                <div class="hpin-track" id="hmCatTrack">
                    @foreach($navCategories as $category)
                        <a href="{{ route('products.byCategory', $category->id) }}" class="cat-card">
                            <span class="cat-glyph" aria-hidden="true">{{ strtoupper(mb_substr($category->name, 0, 1)) }}</span>
                            <span class="cat-count">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</span>
                            <span class="cat-name">{{ $category->name }}</span>
                            <span class="cat-go" aria-hidden="true">
                                <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                                </svg>
                            </span>
                        </a>
                    @endforeach

                    <a href="{{ route('products.index') }}" class="cat-card cat-card--all">
                        <span class="cat-glyph" aria-hidden="true">&rarr;</span>
                        <span class="cat-count">The full shelf</span>
                        <span class="cat-name">View all products</span>
                        <span class="cat-go" aria-hidden="true">
                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                            </svg>
                        </span>
                    </a>
                </div>
            </div>

            <div class="hm-wrap hpin-foot" aria-hidden="true">
                <span class="hpin-count" id="hmCatCount">01 / {{ str_pad((string) ($catTotal + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="hpin-bar"><span></span></span>
                <span>Scroll to pan &rarr;</span>
            </div>
        </div>
    </section>
    @endif

    <!-- ════════ FEATURED ════════ -->
    @if($featuredProducts->isNotEmpty())
    <section class="hm-sec">
        <div class="hm-wrap">
            <div class="sec-head" data-reveal>
                <div>
                    <span class="sec-label">The edit</span>
                    <h2 class="sec-title">Featured <em>this week</em>.</h2>
                </div>
                <a href="{{ route('products.index') }}" class="hm-link">
                    View all products
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </a>
            </div>

            <div class="prod-grid">
                @foreach($featuredProducts as $product)
                    @php $productImage = $product->image_urls[0] ?? null; @endphp
                    <div class="prod-item" data-reveal style="--reveal-delay: {{ ($loop->index % 4) * 0.05 }}s">
                        <article class="prod-card">
                            <div class="prod-media">
                                <a href="{{ route('products.show', $product->id) }}" class="prod-shot" aria-label="View {{ $product->name }}">
                                    @if($productImage)
                                        <img src="{{ $productImage }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
                                    @else
                                        <span class="prod-noimg">
                                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.4">
                                                <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </span>
                                    @endif
                                </a>
                                @if($product->discount_percent)
                                    <span class="prod-save">-{{ $product->discount_percent }}%</span>
                                @endif
                                @if($product->stock_quantity > 0)
                                    <form class="prod-quick-form" method="POST" action="{{ route('cart.add', $product->id) }}">
                                        @csrf
                                        <button type="submit" class="prod-quick" aria-label="Add {{ $product->name }} to cart">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path d="M9 20a1 1 0 100 2 1 1 0 000-2zM20 20a1 1 0 100 2 1 1 0 000-2z"/>
                                                <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="prod-body">
                                <span class="prod-cat">{{ $product->category->name ?? 'Care' }}</span>
                                <a href="{{ route('products.show', $product->id) }}" class="prod-name">{{ $product->name }}</a>
                                <div class="prod-price">
                                    @if($product->sale_price)
                                        <span class="now">{{ currencyFormat($product->final_price) }}</span>
                                        <span class="was">{{ currencyFormat($product->sale_price) }}</span>
                                    @else
                                        <span class="now">{{ currencyFormat($product->price) }}</span>
                                    @endif
                                </div>
                                <div class="prod-foot">
                                    @if($product->stock_quantity > 0)
                                        <span class="prod-stock">In stock</span>
                                    @else
                                        <span class="prod-stock is-out">Sold out</span>
                                    @endif
                                    <a href="{{ route('products.show', $product->id) }}" class="prod-view">
                                        View
                                        <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ════════ STATEMENT ════════ -->
    <section class="hm-statement">
        <svg class="stmt-ast" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <path d="M100 8v184M8 100h184M35 35l130 130M165 35L35 165" stroke="#FFEDD7" stroke-width="1"/>
        </svg>
        <div class="hm-wrap">
            <span class="stmt-label">How it works</span>
            <h2 class="stmt-quote">A ritual, delivered in <em>three steps</em>.</h2>

            <div class="stmt-steps">
                <div class="stmt-step">
                    <span class="stmt-step-num">01 —</span>
                    <h3>Browse</h3>
                    <p>Sort by category, filter by need, and read the honest notes before you commit.</p>
                </div>
                <div class="stmt-step">
                    <span class="stmt-step-num">02 —</span>
                    <h3>Order</h3>
                    <p>Checkout in under a minute — encrypted, simple, and confirmed the moment you pay.</p>
                </div>
                <div class="stmt-step">
                    <span class="stmt-step-num">03 —</span>
                    <h3>Delivered</h3>
                    <p>Packed with care, tracked end to end, and at your door in 24 hours inside Khulna.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════ CTA ════════ -->
    <section class="hm-cta">
        <div class="hm-wrap">
            <div class="cta-panel" data-reveal>
                <span class="cta-ring cta-ring--a" aria-hidden="true"></span>
                <span class="cta-ring cta-ring--b" aria-hidden="true"></span>
                <div class="cta-inner">
                    <span class="cta-eyebrow">Start today</span>
                    <h2 class="cta-title">Ready to elevate your <em>self-care</em>?</h2>
                    <p class="cta-copy">
                        Browse our collection and discover the products that will transform your daily
                        routine — delivered to your door, loved every day.
                    </p>
                    <div class="cta-actions">
                        <a href="{{ route('products.index') }}" class="hm-btn hm-btn--onfill">
                            Start shopping
                            <svg class="arrow" width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m0 0l-6-6m6 6l-6 6"/>
                            </svg>
                        </a>
                        <a href="{{ route('track-order.index') }}" class="hm-btn hm-btn--onfill-ghost">
                            Track your order
                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════ NEWSLETTER ════════ -->
    @php $s = settings(); @endphp
    @if($s && $s->newsletter_enabled)
    <section class="hm-news">
        <div class="hm-wrap">
            <div class="news-panel" data-reveal>
                <div>
                    <span class="news-eyebrow">Newsletter</span>
                    <h2 class="news-title">{{ $s->newsletter_heading ?? 'Stay in the loop' }}</h2>
                    <p class="news-copy">{{ $s->newsletter_text ?? 'Subscribe to get notified about new products, exclusive offers, and care tips delivered to your inbox.' }}</p>
                </div>
                <div>
                    <form class="news-form" id="newsletterForm">
                        <input type="email" id="newsletterEmail" placeholder="{{ $s->newsletter_placeholder ?? 'Enter your email address' }}" required aria-label="Email address">
                        <button type="submit">{{ $s->newsletter_button_text ?? 'Subscribe' }}</button>
                    </form>
                    <div class="news-note">
                        <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/>
                        </svg>
                        No spam — just new drops and care tips.
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

</div>
@endsection

@push('scripts')
<script>
    /* ──────────────────────────────────────────────────────────
       Scroll engine: lerp-damped native scroll + pinned scenes.
       Mirrors the reference: sticky scene frames, scroll-linked
       CSS variables, horizontal pan driven by vertical scroll.
       ────────────────────────────────────────────────────────── */
    (function () {
        'use strict';

        var hm = document.querySelector('.hm');
        if (!hm) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
        var fine = window.matchMedia('(pointer: fine)');

        var hero = document.getElementById('hmHero');
        var heroPin = document.getElementById('heroPin');
        var ticker = document.querySelector('.hm-ticker');
        var catSection = document.getElementById('hmCats');
        var catSticky = catSection ? catSection.querySelector('.hpin-sticky') : null;
        var catViewport = catSection ? catSection.querySelector('.hpin-viewport') : null;
        var catTrack = document.getElementById('hmCatTrack');
        var catCount = document.getElementById('hmCatCount');
        var catBar = catSection ? catSection.querySelector('.hpin-bar span') : null;
        var progressFill = document.querySelector('.hm-progress span');

        var smoothEnabled = fine.matches && window.innerWidth >= 900 && !reduce.matches;
        var current = window.scrollY;
        var target = window.scrollY;
        var last = current;
        var vel = 0;
        var running = false;
        var lastInput = 0;
        var maxScroll = 1;

        function clamp(v, a, b) { return Math.min(b, Math.max(a, v)); }
        function nowTime() { return performance.now(); }
        function maxY() { return Math.max(1, document.documentElement.scrollHeight - window.innerHeight); }
        function pad(n) { return (n < 10 ? '0' : '') + n; }

        function measure() {
            maxScroll = maxY();
            if (!catSection || !catTrack || !catViewport) return;

            if (window.innerWidth >= 900) {
                var dist = Math.max(0, catTrack.scrollWidth - catViewport.clientWidth);
                catSection.dataset.dist = String(dist);
                catSection.style.height = (catSticky.offsetHeight + dist) + 'px';
                catSection.classList.add('is-pinned');
                maxScroll = maxY();
            } else {
                catSection.style.height = '';
                catSection.classList.remove('is-pinned');
                catSection.dataset.dist = '0';
                catTrack.style.transform = '';
            }
        }

        function sceneProgress(section, sticky) {
            if (!section || !sticky) return 0;
            var stickyTop = parseFloat(getComputedStyle(sticky).top) || 0;
            var travel = section.offsetHeight - sticky.offsetHeight;
            if (travel <= 0) return 0;
            return clamp((stickyTop - section.getBoundingClientRect().top) / travel, 0, 1);
        }

        function update(y, v) {
            var sp = clamp(y / maxScroll, 0, 1);
            hm.style.setProperty('--sp', sp.toFixed(4));
            if (progressFill) progressFill.style.transform = 'scaleX(' + sp.toFixed(4) + ')';

            if (ticker) {
                var skew = clamp(v / 35, -1, 1) * 4.5;
                ticker.style.setProperty('--skew', skew.toFixed(2) + 'deg');
            }

            if (hero && heroPin && window.innerWidth >= 900) {
                hero.style.setProperty('--hp', sceneProgress(hero, heroPin).toFixed(4));
            }

            if (catSection && catTrack && catSection.classList.contains('is-pinned')) {
                var p = sceneProgress(catSection, catSticky);
                var dist = parseFloat(catSection.dataset.dist || '0');
                catTrack.style.transform = 'translate3d(' + (-p * dist).toFixed(2) + 'px,0,0)';
                if (catBar) catBar.style.setProperty('--pp', p.toFixed(4));
                if (catCount) {
                    var total = catTrack.children.length;
                    catCount.textContent = pad(Math.min(total, Math.round(p * (total - 1)) + 1)) + ' / ' + pad(total);
                }
            }

            // Product media parallax
            for (var i = 0; i < mediaEls.length; i++) {
                var el = mediaEls[i];
                var r = el.getBoundingClientRect();
                if (r.bottom < -80 || r.top > window.innerHeight + 80) continue;
                var d = (r.top + r.height / 2 - window.innerHeight / 2) / window.innerHeight;
                el.style.setProperty('--par', d.toFixed(3));
            }
        }

        var mediaEls = Array.prototype.slice.call(document.querySelectorAll('.prod-media'));

        function loop(t) {
            if (smoothEnabled) {
                current += (target - current) * 0.11;
                if (Math.abs(target - current) < 0.5) current = target;
                window.scrollTo(0, current);
            } else {
                current = window.scrollY;
            }

            var d = current - last;
            last = current;
            vel += (d - vel) * 0.16;
            update(current, vel);

            var settled = Math.abs(target - current) < 0.6 && Math.abs(vel) < 0.2;
            if (settled && t - lastInput > 220) {
                running = false;
                update(window.scrollY, 0);
                return;
            }
            requestAnimationFrame(loop);
        }

        function start() {
            if (running) return;
            running = true;
            last = window.scrollY;
            requestAnimationFrame(loop);
        }

        window.addEventListener('wheel', function (e) {
            if (!smoothEnabled || e.ctrlKey || e.metaKey) return;
            if (document.querySelector('.swal2-container')) return;
            if (e.target instanceof Element && e.target.closest('input, textarea, select, [data-native]')) return;

            e.preventDefault();
            var dy = e.deltaY;
            if (e.deltaMode === 1) dy *= 16;
            else if (e.deltaMode === 2) dy *= window.innerHeight;

            target = clamp(target + dy * 1.05, 0, maxY());
            lastInput = nowTime();
            start();
        }, { passive: false });

        window.addEventListener('scroll', function () {
            if (smoothEnabled && running) {
                if (Math.abs(window.scrollY - current) > 4) {
                    target = current = window.scrollY;
                    lastInput = nowTime();
                }
                return;
            }
            current = target = window.scrollY;
            last = current;
            lastInput = nowTime();
            if (!running) start();
        }, { passive: true });

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                measure();
                update(window.scrollY, 0);
            }, 140);
        });

        /* Cursor spotlight on the pinned hero */
        if (heroPin && fine.matches && !reduce.matches) {
            var spot = heroPin.querySelector('.hero-spot');
            var mx = 0, my = 0, cx = 0, cy = 0, spotRunning = false;

            heroPin.addEventListener('mousemove', function (e) {
                var rect = heroPin.getBoundingClientRect();
                mx = e.clientX - rect.left;
                my = e.clientY - rect.top;
                if (!spot.classList.contains('is-on')) spot.classList.add('is-on');
                if (!spotRunning) { spotRunning = true; requestAnimationFrame(spotLoop); }
            });

            heroPin.addEventListener('mouseleave', function () {
                spot.classList.remove('is-on');
            });

            function spotLoop() {
                cx += (mx - cx) * 0.12;
                cy += (my - cy) * 0.12;
                heroPin.style.setProperty('--mx', cx.toFixed(1) + 'px');
                heroPin.style.setProperty('--my', cy.toFixed(1) + 'px');
                if (Math.abs(mx - cx) > 0.6 || Math.abs(my - cy) > 0.6) {
                    requestAnimationFrame(spotLoop);
                } else {
                    spotRunning = false;
                }
            }
        }

        /* Hero stage mouse parallax */
        if (heroPin && fine.matches && !reduce.matches) {
            var stage = document.getElementById('heroStage');
            var layers = stage ? stage.querySelectorAll('[data-depth]') : [];
            var frame = null;

            if (layers.length) {
                heroPin.addEventListener('mousemove', function (e) {
                    var rect = heroPin.getBoundingClientRect();
                    var nx = (e.clientX - rect.left) / rect.width - 0.5;
                    var ny = (e.clientY - rect.top) / rect.height - 0.5;
                    if (frame) cancelAnimationFrame(frame);
                    frame = requestAnimationFrame(function () {
                        for (var i = 0; i < layers.length; i++) {
                            var depth = parseFloat(layers[i].dataset.depth) || 12;
                            layers[i].style.translate = (nx * depth).toFixed(1) + 'px ' + (ny * depth).toFixed(1) + 'px';
                        }
                    });
                });
                heroPin.addEventListener('mouseleave', function () {
                    for (var i = 0; i < layers.length; i++) layers[i].style.translate = '0px 0px';
                });
            }
        }

        /* 3D tilt on product cards */
        if (fine.matches && !reduce.matches) {
            var cards = document.querySelectorAll('.prod-card');
            Array.prototype.forEach.call(cards, function (card) {
                var raf = null;
                card.addEventListener('mousemove', function (e) {
                    var r = card.getBoundingClientRect();
                    var px = (e.clientX - r.left) / r.width - 0.5;
                    var py = (e.clientY - r.top) / r.height - 0.5;
                    if (raf) cancelAnimationFrame(raf);
                    raf = requestAnimationFrame(function () {
                        card.style.setProperty('--ry', (px * 7).toFixed(2));
                        card.style.setProperty('--rx', (-py * 7).toFixed(2));
                    });
                });
                card.addEventListener('mouseleave', function () {
                    card.style.setProperty('--ry', '0');
                    card.style.setProperty('--rx', '0');
                });
            });
        }

        measure();
        update(window.scrollY, 0);
        window.addEventListener('load', measure);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(measure);
    })();
</script>
<script>
    (function () {
        var revealEls = document.querySelectorAll('.hm [data-reveal]');
        var counters = document.querySelectorAll('.hm [data-count]');
        var intro = document.getElementById('hmIntro');
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var setFinalCounts = function () {
            counters.forEach(function (el) {
                el.textContent = Number(el.dataset.count).toLocaleString('en-US');
            });
        };

        if (reduceMotion || !('IntersectionObserver' in window)) {
            revealEls.forEach(function (el) { el.classList.add('is-visible'); });
            if (intro) intro.classList.add('is-in');
            setFinalCounts();
            return;
        }

        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });
        revealEls.forEach(function (el) { revealObserver.observe(el); });

        if (intro) {
            var introObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-in');
                    introObserver.unobserve(entry.target);
                });
            }, { threshold: 0.35 });
            introObserver.observe(intro);
        }

        var countObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                countObserver.unobserve(el);
                var target = Number(el.dataset.count) || 0;
                var duration = 1400;
                var start = performance.now();
                var tick = function (now) {
                    var progress = Math.min((now - start) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(target * eased).toLocaleString('en-US');
                    if (progress < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) { countObserver.observe(el); });
    })();
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('newsletterForm')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const email = document.getElementById('newsletterEmail').value.trim();
        if (!email) return;

        Swal.fire({
            title: 'Subscribed! 🎉',
            text: 'Thanks for subscribing! We\'ll keep you posted with the latest updates and offers.',
            icon: 'success',
            confirmButtonColor: '#DC5000',
            confirmButtonText: 'Awesome!',
            background: '#FFEDD7',
            color: '#100904',
            backdrop: 'rgba(16,9,4,0.55)',
            timer: 4000,
            timerProgressBar: true,
        });

        this.reset();
    });
</script>
@endpush
