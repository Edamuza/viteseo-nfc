<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="index, follow">
<title>ViteSEO NFC Cards — Tap to share, change it any time</title>
<meta name="description" content="ViteSEO NFC cards pair a printed card with a permanent NFC tag and QR code. Tap to share a profile, link list or contact card — and change what it shows any time, without reprinting.">
<link rel="canonical" href="{{ url('/') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="ViteSEO NFC Cards">
<meta property="og:title" content="ViteSEO NFC Cards — Tap to share, change it any time">
<meta property="og:description" content="One printed card, a permanent tag, and a page you can change forever. Tap or scan to share a profile, links or a contact card.">
<meta property="og:url" content="{{ url('/') }}">
<meta name="twitter:card" content="summary_large_image">
@include('partials.exo2')
<style>
:root{
  --bg:#fafafe; --surface:#ffffff; --ink:#0c1a1d; --text:#111827; --soft:#374151;
  --muted:#6b7280; --line:#e5e7ea; --line-2:#eef0f3;
  --accent:#4fdbd7; --accent-ink:#0e7d79; --accent-deep:#0b5f5c;
  --accent-soft:#eafbfa; --on-accent:#0a2e34;
  --ink-soft:#8fb4b4; --ink-line:rgba(255,255,255,.12); --ink-2:#12282c;
  --r:16px; --r-lg:22px;
}
*{box-sizing:border-box;min-width:0}
html{-webkit-text-size-adjust:100%;scroll-behavior:smooth}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
body{
  margin:0;background:var(--bg);color:var(--text);
  font:1.0625rem/1.6 "Exo 2",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  -webkit-font-smoothing:antialiased;overflow-x:clip;
}
a{color:var(--accent-ink);text-decoration:none}
h1,h2,h3,p{margin:0}
img,svg{max-width:100%;display:block}
.wrap{max-width:1140px;margin:0 auto;padding:0 clamp(18px,5vw,40px)}
:focus-visible{outline:2px solid var(--accent);outline-offset:3px;border-radius:6px}
.eyebrow{font-size:.8125rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--accent-ink)}
.ink .eyebrow{color:var(--accent)}

/* Buttons */
.btn{display:inline-flex;align-items:center;gap:9px;min-height:52px;padding:0 24px;border-radius:999px;
  font-weight:600;font-size:1.0625rem;cursor:pointer;border:1px solid transparent;transition:transform .12s ease,background .12s ease}
.btn:active{transform:translateY(1px)}
.btn-primary{background:var(--accent);color:var(--on-accent)}
.btn-primary:hover{background:#43cfcb}
.btn-ghost{background:transparent;color:inherit;border-color:currentColor;opacity:.92}
.btn-ghost:hover{opacity:1}
.btn svg{width:19px;height:19px}

/* ---------- Hero ---------- */
.hero{background:var(--ink);color:#eef7f6;position:relative;overflow:hidden}
.hero::before{content:"";position:absolute;inset:0;pointer-events:none;
  background:radial-gradient(60% 55% at 82% 18%,rgba(79,219,215,.16),transparent 60%),
             radial-gradient(50% 50% at 8% 95%,rgba(79,219,215,.09),transparent 60%)}
.topbar{position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;padding:22px 0}
.brand{display:flex;align-items:center;gap:11px;color:#fff;font-weight:700;font-size:1.0625rem;letter-spacing:-.01em}
.brand .mark{width:34px;height:34px;flex:none}
.topbar nav{display:flex;align-items:center;gap:28px}
.topbar nav a{color:var(--ink-soft);font-size:.9375rem;font-weight:500}
.topbar nav a:hover{color:#fff}
@media(max-width:720px){.topbar nav a:not(.navcta){display:none}}
.navcta{color:var(--on-accent)!important;background:var(--accent);padding:9px 16px;border-radius:999px;font-weight:600}

.hero-grid{position:relative;z-index:1;display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(28px,5vw,64px);
  align-items:center;padding:clamp(28px,6vw,76px) 0 clamp(44px,7vw,92px)}
@media(max-width:860px){.hero-grid{grid-template-columns:1fr;gap:34px;padding-bottom:48px}}
.hero h1{font-size:clamp(2.1rem,6vw,3.5rem);line-height:1.04;letter-spacing:-.025em;font-weight:700;color:#fff;max-width:14ch}
.hero .lead{margin-top:18px;font-size:clamp(1.0625rem,2.4vw,1.25rem);line-height:1.55;color:#cfe6e4;max-width:34ch}
.hero .cta{margin-top:30px;display:flex;flex-wrap:wrap;gap:12px}
.hero .note{margin-top:20px;font-size:.9375rem;color:var(--ink-soft);display:flex;align-items:center;gap:9px}
.hero .note svg{width:17px;height:17px;flex:none;color:var(--accent)}
.hero-art{position:relative;min-height:340px}

/* ---------- Device + card illustration ---------- */
.stage{position:relative;width:100%;max-width:440px;margin:0 auto;aspect-ratio:1/1}
.phone{position:absolute;right:4%;top:0;width:58%;aspect-ratio:200/410;border-radius:30px;background:#fff;
  box-shadow:0 30px 60px -24px rgba(0,0,0,.55),0 0 0 9px #0a1417,0 0 0 10px #1c3338;overflow:hidden}
.phone .scr{position:absolute;inset:0;background:linear-gradient(180deg,#0e7d79,#0b5f5c 42%,#f4fbfb 42%)}
.phone .pcover{position:absolute;left:0;right:0;top:0;height:42%}
.phone .pav{position:absolute;left:50%;top:30%;transform:translateX(-50%);width:34%;aspect-ratio:1;border-radius:50%;
  background:#fff;box-shadow:0 6px 16px -6px rgba(0,0,0,.4);padding:5%}
.phone .pav i{display:block;width:100%;height:100%;border-radius:50%;
  background:radial-gradient(120% 120% at 30% 25%,#cdeeec,#4fdbd7 60%,#0e7d79)}
.phone .pbody{position:absolute;left:11%;right:11%;top:52%;display:grid;gap:7px}
.phone .nm{height:11px;width:62%;margin:0 auto;border-radius:3px;background:#17313a}
.phone .rl{height:7px;width:46%;margin:0 auto;border-radius:3px;background:#9fb2b6}
.phone .pbtns{display:flex;gap:6px;margin-top:4px}
.phone .pbtns b{flex:1;height:22px;border-radius:999px;background:#eef2f3;border:1px solid #e2e7e8}
.phone .pbtns b.on{background:#4fdbd7;border-color:#4fdbd7}
.phone .row{height:26px;border-radius:9px;background:#fff;border:1px solid #e9edee;box-shadow:0 2px 6px -4px rgba(0,0,0,.18)}

.nfccard{position:absolute;left:0;bottom:8%;width:60%;aspect-ratio:1.585/1;border-radius:16px;
  background:linear-gradient(145deg,#0f6d69,#0b4a47);color:#eafbfa;
  box-shadow:0 26px 48px -20px rgba(8,40,40,.7);padding:13px 15px;transform:rotate(-7deg)}
.nfccard .cmark{display:flex;align-items:center;gap:8px;font-weight:700;letter-spacing:-.01em;font-size:.95rem}
.nfccard .cmark svg{width:22px;height:22px}
.nfccard .wave{position:absolute;right:13px;top:13px;width:26px;height:26px;color:var(--accent)}
.nfccard .chip{position:absolute;left:15px;bottom:14px;width:30px;height:23px;border-radius:5px;
  background:linear-gradient(135deg,#ffe29a,#e8b84b);box-shadow:inset 0 0 0 1px rgba(0,0,0,.15)}
.nfccard .cid{position:absolute;right:14px;bottom:14px;font-size:.72rem;letter-spacing:.14em;color:#9bd9d4;font-weight:600}
.taps{position:absolute;left:52%;top:46%;width:64px;height:64px;color:var(--accent);opacity:.9}

/* ---------- Sections ---------- */
section{padding:clamp(52px,8vw,104px) 0}
.sec-head{max-width:720px;margin:0 auto 46px;text-align:center}
.sec-head h2{font-size:clamp(1.75rem,4.4vw,2.6rem);line-height:1.08;letter-spacing:-.02em;font-weight:700;margin-top:12px}
.sec-head p{margin-top:14px;font-size:1.125rem;color:var(--soft)}

/* Idea band */
.idea{background:var(--surface);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.idea-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,5vw,64px);align-items:center}
@media(max-width:860px){.idea-grid{grid-template-columns:1fr;gap:34px}}
.idea h2{font-size:clamp(1.6rem,4vw,2.3rem);line-height:1.1;letter-spacing:-.02em;font-weight:700}
.idea p{margin-top:16px;font-size:1.125rem;color:var(--soft);max-width:46ch}
.flowcard{background:var(--bg);border:1px solid var(--line);border-radius:var(--r-lg);padding:26px}
.flow-tag{display:flex;align-items:center;gap:12px;padding:14px 16px;background:var(--ink);color:#eafbfa;border-radius:14px;font-weight:600}
.flow-tag svg{width:22px;height:22px;color:var(--accent);flex:none}
.flow-tag code{font:inherit;font-size:.95rem;color:var(--accent);background:none}
.flow-arrow{display:flex;justify-content:center;color:var(--muted);padding:10px 0}
.flow-arrow svg{width:22px;height:22px}
.flow-outs{display:grid;grid-template-columns:1fr 1fr 1fr;gap:9px}
.flow-outs span{text-align:center;font-size:.875rem;font-weight:600;color:var(--on-accent);background:var(--accent-soft);
  border:1px solid #cdeeec;border-radius:11px;padding:11px 6px}
.flow-note{margin-top:16px;font-size:.9375rem;color:var(--muted);text-align:center}

/* Card types */
.types{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
@media(max-width:820px){.types{grid-template-columns:1fr}}
.type{background:var(--surface);border:1px solid var(--line);border-radius:var(--r-lg);padding:26px;display:flex;flex-direction:column}
.type .mock{height:150px;border-radius:14px;background:var(--bg);border:1px solid var(--line-2);margin-bottom:20px;
  position:relative;overflow:hidden;flex:none}
.type h3{font-size:1.25rem;font-weight:700;letter-spacing:-.01em}
.type p{margin-top:8px;color:var(--soft);font-size:1rem}
/* mock: profile */
.m-prof .h{position:absolute;inset:0 0 58% 0;background:linear-gradient(135deg,#0e7d79,#0b5f5c)}
.m-prof .a{position:absolute;left:50%;top:26%;transform:translateX(-50%);width:46px;height:46px;border-radius:50%;background:#fff;padding:4px}
.m-prof .a i{display:block;width:100%;height:100%;border-radius:50%;background:radial-gradient(120% 120% at 30% 25%,#cdeeec,#4fdbd7 60%,#0e7d79)}
.m-prof .b{position:absolute;left:18%;right:18%;top:62%;display:grid;gap:6px}
.m-prof .b span{height:7px;border-radius:3px;background:#d4dadc}
.m-prof .b span:first-child{width:60%;margin:0 auto;background:#17313a;height:9px}
.m-prof .b .btn2{height:18px;border-radius:999px;background:#4fdbd7;margin-top:4px}
/* mock: links */
.m-link{display:grid;gap:9px;padding:20px 22px;align-content:center}
.m-link span{height:26px;border-radius:9px;background:#fff;border:1px solid #e6eaeb;box-shadow:0 2px 5px -4px rgba(0,0,0,.2)}
.m-link span:nth-child(2){border-color:#bfeae7}
/* mock: contact */
.m-ct{display:grid;place-items:center}
.m-ct .card{width:72%;background:#fff;border:1px solid #e6eaeb;border-radius:12px;padding:12px;box-shadow:0 6px 16px -10px rgba(0,0,0,.25)}
.m-ct .l{display:flex;align-items:center;gap:8px}
.m-ct .l i{width:26px;height:26px;border-radius:50%;background:#4fdbd7;flex:none}
.m-ct .l em{display:block;height:7px;border-radius:3px;background:#17313a;width:70%}
.m-ct .l em+em{margin-top:4px;width:48%;background:#aeb9bc}
.m-ct .save{margin-top:10px;height:20px;border-radius:7px;background:#eafbfa;border:1px solid #bfeae7}

/* Themes */
.themes{background:var(--ink);color:#eef7f6}
.themes .sec-head h2{color:#fff}.themes .sec-head p{color:#bcd6d4}
.theme-grid{display:grid;grid-template-columns:1fr 1fr;gap:22px;max-width:760px;margin:0 auto}
@media(max-width:640px){.theme-grid{grid-template-columns:1fr;max-width:340px}}
.theme-card{background:var(--ink-2);border:1px solid var(--ink-line);border-radius:var(--r-lg);padding:22px;text-align:center}
.theme-card .screen{height:210px;border-radius:16px;overflow:hidden;position:relative;margin-bottom:16px}
.theme-card h3{font-size:1.125rem;color:#fff;font-weight:700}
.theme-card p{font-size:.9375rem;color:#a9c6c4;margin-top:4px}
.tag-pill{display:inline-block;margin-top:2px;font-size:.75rem;font-weight:600;color:var(--on-accent);background:var(--accent);border-radius:999px;padding:3px 10px}
/* classic screen */
.scr-classic{background:#0e7d79}
.scr-classic .top{position:absolute;inset:0 0 54% 0;background:#0b5f5c}
.scr-classic .av{position:absolute;left:50%;top:22%;transform:translateX(-50%);width:54px;height:54px;border-radius:50%;background:#fff;padding:5px}
.scr-classic .av i{display:block;width:100%;height:100%;border-radius:50%;background:radial-gradient(120% 120% at 30% 25%,#cdeeec,#4fdbd7 60%,#0e7d79)}
.scr-classic .ct{position:absolute;left:14%;right:14%;top:56%;display:grid;gap:7px}
.scr-classic .ct b{height:9px;width:56%;margin:0 auto;border-radius:3px;background:#fff}
.scr-classic .ct span{height:22px;border-radius:9px;background:#fff}
/* liquid glass screen */
.scr-glass{background:radial-gradient(70% 60% at 25% 15%,#3a2d5e,#241a3f 60%,#161029)}
.scr-glass::after{content:"";position:absolute;right:-20%;top:-10%;width:60%;height:60%;border-radius:50%;background:radial-gradient(circle,rgba(79,219,215,.5),transparent 65%)}
.scr-glass .pane{position:absolute;left:12%;right:12%;top:16%;bottom:16%;border-radius:18px;
  background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.3);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
  box-shadow:inset 0 1px 1px rgba(255,255,255,.5)}
.scr-glass .av{position:absolute;left:50%;top:14%;transform:translateX(-50%);width:50px;height:50px;border-radius:50%;background:rgba(255,255,255,.25);padding:5px}
.scr-glass .av i{display:block;width:100%;height:100%;border-radius:50%;background:radial-gradient(120% 120% at 30% 25%,#e7f0ee,#4fdbd7 60%,#0e7d79)}
.scr-glass .ct{position:absolute;left:22%;right:22%;top:44%;display:grid;gap:8px}
.scr-glass .ct b{height:8px;width:62%;margin:0 auto;border-radius:3px;background:rgba(255,255,255,.85)}
.scr-glass .ct span{height:20px;border-radius:999px;background:rgba(255,255,255,.22);border:1px solid rgba(255,255,255,.35)}
.scr-glass .ct span.solid{background:#fff}

/* Steps */
.steps{counter-reset:s;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px;max-width:980px;margin:0 auto}
@media(max-width:820px){.steps{grid-template-columns:1fr;max-width:460px}}
.step{position:relative;padding-top:8px}
.step .n{width:46px;height:46px;border-radius:50%;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;font-weight:700;font-size:1.25rem;border:1px solid #cdeeec}
.step h3{margin-top:16px;font-size:1.1875rem;font-weight:700}
.step p{margin-top:7px;color:var(--soft);font-size:1rem}

/* Feature strip */
.feat{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1px;background:var(--line);
  border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden}
@media(max-width:820px){.feat{grid-template-columns:1fr}}
.feat .f{background:var(--surface);padding:28px 26px}
.feat .f svg{width:26px;height:26px;color:var(--accent-ink)}
.feat .f h3{margin-top:14px;font-size:1.0625rem;font-weight:700}
.feat .f p{margin-top:6px;color:var(--soft);font-size:.9875rem}

/* Final CTA */
.final{background:var(--accent);color:var(--on-accent);text-align:center}
.final h2{font-size:clamp(1.8rem,4.6vw,2.7rem);line-height:1.08;letter-spacing:-.02em;font-weight:700;max-width:18ch;margin:0 auto}
.final p{margin:14px auto 0;font-size:1.125rem;color:#0a3b40;max-width:44ch}
.final .cta{margin-top:28px;display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
.final .btn-dark{background:var(--ink);color:#eafbfa}
.final .btn-dark:hover{background:#0a1417}
.final .btn-line{background:transparent;color:var(--on-accent);border-color:rgba(10,46,52,.4)}

/* Footer */
footer{background:var(--ink);color:var(--ink-soft);padding:40px 0}
.foot{display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between}
.foot .brand{color:#fff}
.foot nav{display:flex;flex-wrap:wrap;gap:22px}
.foot nav a{color:var(--ink-soft);font-size:.9375rem}
.foot nav a:hover{color:#fff}
.foot .fine{width:100%;border-top:1px solid var(--ink-line);margin-top:24px;padding-top:20px;font-size:.875rem}
</style>
</head>
<body>

@php
  // One place for the mark, reused in the top bar, the card art and the footer.
  $mark = '<svg class="mark" viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="2" y="2" width="36" height="36" rx="10" fill="#4fdbd7"/><path d="M12 13l8 15 8-15" stroke="#0a2e34" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
@endphp

<header class="hero">
  <div class="wrap">
    <div class="topbar">
      <a class="brand" href="{{ url('/') }}">{!! $mark !!} ViteSEO NFC</a>
      <nav>
        <a href="#how-it-works">How it works</a>
        <a href="#card-types">Card types</a>
        <a href="#themes">Themes</a>
        <a class="navcta" href="#setup">Set up a card</a>
      </nav>
    </div>

    <div class="hero-grid">
      <div class="ink">
        <p class="eyebrow">Smart NFC &amp; QR cards</p>
        <h1>One tap. Your whole card.</h1>
        <p class="lead">A printed card with a permanent tag and QR code. Tap it on a phone to open your page — and change what it shows any time, without reprinting a thing.</p>
        <div class="cta">
          <a class="btn btn-primary" href="#how-it-works">See how it works
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
          <a class="btn btn-ghost" href="#card-types">Card types</a>
        </div>
        <p class="note">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 18.5a6.5 6.5 0 0 0 0-13M8.5 15a3 3 0 0 0 0-6M5 12h.01"/></svg>
          Already have a card? Tap it on your phone, or scan its QR, to begin.
        </p>
      </div>

      <div class="hero-art" aria-hidden="true">
        <div class="stage">
          <div class="nfccard">
            <div class="cmark">{!! str_replace('class="mark"','',$mark) !!} ViteSEO</div>
            <svg class="wave" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 19a9 9 0 0 0 0-14M8 16a5 5 0 0 0 0-8M4.5 13a1.5 1.5 0 0 0 0-2"/></svg>
            <span class="chip"></span>
            <span class="cid">NFC · QR</span>
          </div>
          <svg class="taps" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 12a9 9 0 0 1 9-9M8.5 12a6 6 0 0 1 6-6M11 12a3 3 0 0 1 3-3"/></svg>
          <div class="phone">
            <div class="scr"></div>
            <div class="pcover"></div>
            <div class="pav"><i></i></div>
            <div class="pbody">
              <div class="nm"></div>
              <div class="rl"></div>
              <div class="pbtns"><b class="on"></b><b></b></div>
              <div class="row"></div>
              <div class="row"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- The core idea -->
<section class="idea" id="how-it-works">
  <div class="wrap idea-grid">
    <div>
      <p class="eyebrow">The idea</p>
      <h2>Print the card once. Change the page forever.</h2>
      <p>Every ViteSEO card holds one permanent web address on its NFC tag and QR code. That address never changes — but you decide what it opens. Swap your number, your links, or your whole page, and the card in someone's wallet updates with it.</p>
      <p>No app to download for the person who taps it. It just opens in their browser.</p>
    </div>
    <div class="flowcard">
      <div class="flow-tag">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M7 15a3 3 0 0 0 0-6"/></svg>
        <span>The tag always holds <code>/n/your-card</code></span>
      </div>
      <div class="flow-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
      </div>
      <div class="flow-outs">
        <span>Profile page</span><span>Link list</span><span>Contact card</span>
      </div>
      <p class="flow-note">Change what it shows any time — the printed card never has to change.</p>
    </div>
  </div>
</section>

<!-- Card types -->
<section id="card-types">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Choose what your card does</p>
      <h2>Three kinds of card, one tap each</h2>
      <p>Pick the one that fits, and switch between them whenever you like.</p>
    </div>
    <div class="types">
      <div class="type">
        <div class="mock m-prof"><span class="h"></span><span class="a"><i></i></span><div class="b"><span></span><span></span><span class="btn2"></span></div></div>
        <h3>Profile page</h3>
        <p>Your photo, a short bio, your contact details and every link — one page that looks like a real product. Dress it in the Classic or Liquid Glass theme.</p>
      </div>
      <div class="type">
        <div class="mock m-link"><span></span><span></span><span></span><span></span></div>
        <h3>Link list</h3>
        <p>A clean stack of buttons that send people straight to your socials, your site, your booking page — wherever matters most.</p>
      </div>
      <div class="type">
        <div class="mock m-ct"><div class="card"><div class="l"><i></i><div><em></em><em></em></div></div><div class="save"></div></div></div>
        <h3>Contact card</h3>
        <p>Your details save straight into their phone. The contact card is built fresh on every tap, so it is always up to date.</p>
      </div>
    </div>
  </div>
</section>

<!-- Themes -->
<section class="themes" id="themes">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Make the profile yours</p>
      <h2>Two looks for your Profile page</h2>
      <p>The same details, your choice of style. Switch in one tap from the editor — no redesign, no reprint.</p>
    </div>
    <div class="theme-grid">
      <div class="theme-card">
        <div class="screen scr-classic"><span class="top"></span><span class="av"><i></i></span><div class="ct"><b></b><span></span><span></span></div></div>
        <h3>Classic</h3>
        <p>Clean cards on a colour drawn from your photo.</p>
      </div>
      <div class="theme-card">
        <div class="screen scr-glass"><span class="pane"></span><span class="av"><i></i></span><div class="ct"><b></b><span class="solid"></span><span></span></div></div>
        <h3>Liquid Glass <span class="tag-pill">New</span></h3>
        <p>Apple-style frosted panels over soft light.</p>
      </div>
    </div>
  </div>
</section>

<!-- Setup -->
<section id="setup">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Set up in minutes</p>
      <h2>From tap to live in three steps</h2>
      <p>No account to create. Everything happens on the card's own page.</p>
    </div>
    <div class="steps">
      <div class="step">
        <div class="n">1</div>
        <h3>Pick a type</h3>
        <p>Tap your new card. Choose a profile page, a link list or a contact card — you can change it later.</p>
      </div>
      <div class="step">
        <div class="n">2</div>
        <h3>Unlock your card</h3>
        <p>Enter the activation PIN that came with it, then set a PIN of your own. Only you can edit from then on.</p>
      </div>
      <div class="step">
        <div class="n">3</div>
        <h3>Add your details</h3>
        <p>Fill in your name, links and photo, then save. Your card is live, and your QR code is ready to print or share.</p>
      </div>
    </div>
  </div>
</section>

<!-- Feature strip -->
<section style="padding-top:0">
  <div class="wrap">
    <div class="feat">
      <div class="f">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3M21 21v.01M17 21h.01M21 17h.01"/></svg>
        <h3>A QR code on every card</h3>
        <p>For phones without NFC, or any camera. Download it to print on anything.</p>
      </div>
      <div class="f">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
        <h3>PIN-protected editing</h3>
        <p>Your card is locked to your own PIN. Edits are rate-limited, so guesses go nowhere.</p>
      </div>
      <div class="f">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v18M5 8l7-5 7 5M5 8v8l7 5 7-5V8"/></svg>
        <h3>No app, any phone</h3>
        <p>Whoever taps or scans just gets a web page. Nothing to install, on either side.</p>
      </div>
    </div>
  </div>
</section>

<!-- Final CTA -->
<section class="final">
  <div class="wrap">
    <p class="eyebrow" style="color:#0a3b40">Ready when you are</p>
    <h2>Your next handshake starts with a tap.</h2>
    <p>Have a ViteSEO card already? Set it up now. New to it? See exactly how it works.</p>
    <div class="cta">
      <a class="btn btn-dark" href="#setup">Set up my card</a>
      <a class="btn btn-line" href="#how-it-works">How it works</a>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="foot">
      <a class="brand" href="{{ url('/') }}" style="display:flex;align-items:center;gap:11px;font-weight:700">{!! $mark !!} ViteSEO NFC</a>
      <nav>
        <a href="#card-types">Card types</a>
        <a href="#themes">Themes</a>
        <a href="#setup">Set up a card</a>
      </nav>
      <div class="fine">Smart NFC &amp; QR business cards. One printed card, a permanent tag, a page you control. Powered by <a href="https://urielpapa.com" target="_blank" rel="noopener" style="color:inherit">urielpapa.com</a>.</div>
    </div>
  </div>
</footer>

</body>
</html>
