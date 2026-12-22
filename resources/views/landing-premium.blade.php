<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Portfolio Studio') }}</title>
    <meta name="description" content="A beautiful professional portfolio in one shareable link.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&family=instrument-serif:400,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --ink:#17221a; --cream:#f4efe3; --paper:#fffdf7; --green:#315c48; --coral:#d95f42; --gold:#d7a94f; --line:rgba(23,34,26,.12); }
        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { margin:0; color:var(--ink); background:var(--cream); font-family:"DM Sans",sans-serif; }
        a { color:inherit; }
        .landing { min-height:100vh; overflow:hidden; }
        .nav { width:min(1180px,calc(100% - 40px)); height:76px; margin:auto; display:flex; align-items:center; justify-content:space-between; }
        .brand { display:flex; align-items:center; gap:10px; font-weight:700; text-decoration:none; }
        .brand-mark { width:38px; height:38px; display:grid; place-items:center; border-radius:50%; background:var(--ink); color:var(--paper); font-family:"Instrument Serif",serif; font-size:20px; }
        .nav-actions { display:flex; align-items:center; gap:8px; }
        .nav-actions a, .cta a { min-height:44px; display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--line); border-radius:6px; padding:0 16px; text-decoration:none; font-size:14px; font-weight:700; }
        .nav-actions .primary, .cta .primary { background:var(--ink); border-color:var(--ink); color:white; }

        .hero { width:min(1180px,calc(100% - 40px)); min-height:610px; margin:auto; display:grid; grid-template-columns:minmax(0,.94fr) minmax(420px,1.06fr); align-items:center; gap:54px; padding:42px 0 72px; }
        .hero-copy { position:relative; z-index:2; }
        .eyebrow { display:inline-flex; align-items:center; gap:9px; margin-bottom:18px; color:#62705f; font-size:12px; font-weight:800; letter-spacing:.14em; text-transform:uppercase; }
        .eyebrow i { width:9px; height:9px; border-radius:50%; background:var(--coral); }
        h1 { max-width:680px; margin:0; font-family:"Instrument Serif",serif; font-size:clamp(58px,7.4vw,92px); font-weight:600; line-height:.88; letter-spacing:-.035em; }
        .hero-copy > p { max-width:530px; margin:24px 0 0; color:#657067; font-size:18px; line-height:1.7; }
        .cta { display:flex; gap:10px; margin-top:30px; }
        .cta a { min-height:50px; padding:0 20px; }
        .proof { display:flex; flex-wrap:wrap; gap:18px; margin-top:24px; color:#697267; font-size:13px; font-weight:700; }
        .proof span { display:flex; align-items:center; gap:7px; }
        .proof i { width:6px; height:6px; border-radius:50%; background:var(--coral); }

        .stage { height:510px; position:relative; border-radius:8px; background:#dce3d5; border:1px solid var(--line); overflow:hidden; }
        .stage:before { content:""; position:absolute; width:270px; height:270px; right:-70px; top:-90px; border-radius:50%; background:rgba(217,95,66,.28); }
        .stage:after { content:""; position:absolute; width:330px; height:330px; left:-170px; bottom:-210px; border-radius:50%; background:rgba(49,92,72,.18); }
        .browser { position:absolute; z-index:2; width:82%; right:38px; top:48px; overflow:hidden; border:1px solid var(--line); border-radius:8px; background:var(--paper); box-shadow:0 32px 70px rgba(23,34,26,.16); }
        .browser-bar { height:46px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--line); padding:0 14px; }
        .dots { display:flex; gap:6px; }
        .dots i { width:8px; height:8px; border-radius:50%; }
        .dots i:nth-child(1){background:var(--coral)} .dots i:nth-child(2){background:var(--gold)} .dots i:nth-child(3){background:#77907d}
        .address { border:1px solid var(--line); border-radius:20px; padding:5px 12px; color:#7b847b; font-size:10px; }
        .profile { display:grid; grid-template-columns:92px 1fr; gap:18px; padding:24px; }
        .portrait { height:92px; border-radius:6px; display:grid; place-items:center; background:var(--green); color:white; font-family:"Instrument Serif",serif; font-size:42px; }
        .profile-kicker { color:var(--green); font-size:9px; font-weight:800; letter-spacing:.16em; text-transform:uppercase; }
        .profile h2 { margin:4px 0 7px; font-family:"Instrument Serif",serif; font-size:31px; line-height:1; }
        .profile p { margin:0; color:#70796f; font-size:12px; line-height:1.55; }
        .project-label { display:flex; justify-content:space-between; margin:0 24px 10px; font-size:10px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
        .project-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; padding:0 24px 24px; }
        .project { height:142px; overflow:hidden; border:1px solid var(--line); border-radius:6px; background:#f1ecdf; }
        .project-art { height:92px; background:linear-gradient(135deg,var(--green) 0 58%,var(--gold) 58% 100%); }
        .project:nth-child(2) .project-art { background:linear-gradient(150deg,var(--coral) 0 48%,var(--ink) 48% 100%); }
        .project-meta { padding:9px 10px 0; }
        .project-meta b { display:block; font-size:11px; } .project-meta span { color:#7b847b; font-size:9px; }
        .live-card { position:absolute; z-index:3; left:10px; bottom:28px; display:flex; align-items:center; gap:10px; min-width:170px; border:1px solid var(--line); border-radius:6px; background:white; padding:10px 12px; box-shadow:0 14px 34px rgba(23,34,26,.12); }
        .live-card i { width:34px; height:34px; display:grid; place-items:center; border-radius:50%; background:var(--ink); color:white; font-style:normal; }
        .live-card b { display:block; font-size:11px; }.live-card span { color:#7b847b; font-size:9px; }

        .proof-band { border-top:1px solid var(--line); border-bottom:1px solid var(--line); background:rgba(255,253,247,.72); }
        .proof-grid { width:min(1180px,calc(100% - 40px)); margin:auto; display:grid; grid-template-columns:repeat(3,1fr); }
        .proof-grid article { min-height:132px; display:flex; flex-direction:column; justify-content:center; padding:24px 34px; border-left:1px solid var(--line); }
        .proof-grid article:first-child { border-left:0; padding-left:0; }
        .proof-grid h2 { margin:0; font-family:"Instrument Serif",serif; font-size:28px; }.proof-grid p { margin:7px 0 0; color:#697267; font-size:14px; }

        @media (max-width:900px) {
            .hero { grid-template-columns:1fr; min-height:auto; padding-top:36px; }
            .stage { max-width:620px; width:100%; margin:auto; }
        }
        @media (max-width:560px) {
            .nav, .hero, .proof-grid { width:min(100% - 32px,1180px); }
            .nav { height:68px; }.brand > span:last-child { display:none; }
            .nav-actions a { padding:0 12px; }.nav-actions .sign-in { display:none; }
            .hero { gap:34px; padding:32px 0 44px; }.eyebrow { margin-bottom:14px; }
            h1 { font-size:52px; }.hero-copy > p { margin-top:18px; font-size:16px; line-height:1.65; }
            .cta { display:grid; }.cta a { width:100%; }.proof { gap:10px 14px; }
            .stage { height:390px; }.browser { width:calc(100% - 28px); right:14px; top:36px; }
            .profile { grid-template-columns:68px 1fr; gap:12px; padding:16px; }.portrait { height:68px; font-size:32px; }.profile h2 { font-size:24px; }
            .project-label { margin:0 16px 8px; }.project-grid { gap:8px; padding:0 16px 16px; }.project { height:112px; }.project-art { height:68px; }
            .live-card { left:8px; bottom:14px; }.proof-grid { grid-template-columns:1fr; }.proof-grid article { min-height:104px; padding:18px 0; border-left:0; border-top:1px solid var(--line); }.proof-grid article:first-child { border-top:0; }
        }
        @media (prefers-reduced-motion:no-preference) {
            .hero-copy { animation:rise .7s cubic-bezier(.22,1,.36,1) both; }.stage { animation:rise .8s .12s cubic-bezier(.22,1,.36,1) both; }
            @keyframes rise { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }
        }
    </style>
</head>
<body>
    <div class="landing">
        <header>
            <nav class="nav" aria-label="Primary navigation">
                <a class="brand" href="{{ url('/') }}"><span class="brand-mark">P</span><span>Portfolio Studio</span></a>
                <div class="nav-actions">
                    @auth
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    @else
                        <a class="sign-in" href="{{ route('login') }}">Sign in</a>
                        <a class="primary" href="{{ route('register') }}">Create portfolio</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main>
            <section class="hero">
                <div class="hero-copy">
                    <div class="eyebrow"><i></i> Built for independent work</div>
                    <h1>Make your work impossible to overlook.</h1>
                    <p>Turn projects, skills, and experience into one polished public profile that feels unmistakably yours.</p>
                    <div class="cta">
                        @auth
                            <a class="primary" href="{{ route('portfolio.manage') }}">Manage portfolio</a>
                            @if (auth()->user()->username)<a href="{{ route('portfolio.show', auth()->user()->username) }}">View public page</a>@endif
                        @else
                            <a class="primary" href="{{ route('register') }}">Create your portfolio</a>
                            <a href="{{ route('login') }}">Sign in</a>
                        @endauth
                    </div>
                    <div class="proof"><span><i></i> Free to start</span><span><i></i> Your own public link</span><span><i></i> Works on mobile</span></div>
                </div>

                <div class="stage" aria-label="Example portfolio preview">
                    <div class="browser">
                        <div class="browser-bar"><div class="dots"><i></i><i></i><i></i></div><div class="address">portfolio / jmo</div></div>
                        <div class="profile"><div class="portrait">J</div><div><div class="profile-kicker">Designer and developer</div><h2>Jmo Portfolio</h2><p>Thoughtful digital work, clear systems, and experiences built with purpose.</p></div></div>
                        <div class="project-label"><span>Selected work</span><span>01 / 03</span></div>
                        <div class="project-grid"><article class="project"><div class="project-art"></div><div class="project-meta"><b>Commerce system</b><span>Laravel + Vue</span></div></article><article class="project"><div class="project-art"></div><div class="project-meta"><b>Creative platform</b><span>Design + API</span></div></article></div>
                    </div>
                    <div class="live-card"><i>✓</i><div><b>Profile is live</b><span>Ready to share</span></div></div>
                </div>
            </section>

            <section class="proof-band"><div class="proof-grid"><article><h2>One memorable link</h2><p>Projects, skills, and experience in one place.</p></article><article><h2>Easy to keep current</h2><p>Update your work without touching code.</p></article><article><h2>Made for every screen</h2><p>Clear and usable from Android to laptop.</p></article></div></section>
        </main>
    </div>
</body>
</html>
