<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="index, follow">
<title>ViteSEO NFC Cards — Tap to share, update any time</title>
<meta name="description" content="One NFC card and QR code linked to a page you can edit any time. Tap a ViteSEO card or add an NFC card you already own.">
<link rel="canonical" href="{{ url('/') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="ViteSEO NFC Cards">
<meta property="og:title" content="ViteSEO NFC Cards — Tap to share, update any time">
<meta property="og:description" content="One card, one permanent link, and a page you can edit any time. Tap or scan to share a profile, link list, or contact card.">
<meta property="og:url" content="{{ url('/') }}">
<meta name="twitter:card" content="summary_large_image">
@include('partials.exo2')
<script>document.documentElement.classList.add('js');</script>
<style>
:root{
  --bg:#fafafe; --surface:#ffffff; --ink:#0c1a1d; --text:#111827; --soft:#374151;
  --muted:#525d6b; --line:#e3e7ec; --line-2:#edf0f4;
  --accent:#4fdbd7; --accent-ink:#0e7d79; --accent-deep:#0b5f5c;
  --accent-soft:#eafbfa; --accent-border:#b7eae6; --on-accent:#0a2e34;
  --ink-soft:#96bcbd; --ink-line:rgba(255,255,255,.12); --ink-2:#12282c;
  --nav-h:72px;
  --r:16px; --r-lg:22px;
  --ease:cubic-bezier(.22,1,.36,1);
}
*{box-sizing:border-box;min-width:0}
html{-webkit-text-size-adjust:100%;scroll-behavior:smooth;scroll-padding-top:calc(var(--nav-h) + 16px)}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
body{
  margin:0;background:var(--bg);color:var(--text);
  font:1.0625rem/1.6 "Exo 2",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  -webkit-font-smoothing:antialiased;overflow-x:clip;
}
body.menu-open{overflow:hidden}
a{color:var(--accent-deep);text-decoration:none}
h1,h2,h3,p,ul,ol{margin:0}
img,svg{max-width:100%;display:block}
.wrap{max-width:1140px;margin:0 auto;padding:0 clamp(16px,5vw,40px)}

/* Focus rings */
:focus-visible{outline:2.5px solid var(--accent-deep);outline-offset:3px;border-radius:6px}
.hero :focus-visible,
.themes :focus-visible,
footer :focus-visible,
.site-nav:not(.is-stuck) :focus-visible,
.mobile-panel :focus-visible{outline-color:var(--accent)}

/* Skip link */
.skip-link{
  position:fixed;top:-100px;left:16px;z-index:120;
  background:var(--accent);color:var(--on-accent);font-weight:700;font-size:.9375rem;
  padding:10px 18px;border-radius:999px;box-shadow:0 8px 24px rgba(12,26,29,.28);
  transition:top .15s ease;
}
.skip-link:focus{top:14px}

.eyebrow{font-size:.8125rem;font-weight:700;letter-spacing:.11em;text-transform:uppercase;color:var(--accent-deep)}
.ink .eyebrow,.themes .eyebrow{color:var(--accent)}

/* Buttons */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:9px;
  min-height:50px;padding:0 24px;border-radius:999px;
  font-weight:650;font-size:1.02rem;line-height:1.1;cursor:pointer;
  border:1.5px solid transparent;white-space:nowrap;
  transition:transform .16s var(--ease),background-color .16s ease,border-color .16s ease,box-shadow .2s ease,color .16s ease;
}
.btn:hover{transform:translateY(-1px)}
.btn:active{transform:translateY(1px) scale(.985)}
.btn svg{width:18px;height:18px;flex:none;transition:transform .2s var(--ease)}
.btn:hover svg.ico-go{transform:translateX(3px)}
.btn-primary{background:var(--accent);color:var(--on-accent);box-shadow:0 10px 24px -14px rgba(14,125,121,.55)}
.btn-primary:hover{background:#40d0cc;box-shadow:0 14px 28px -14px rgba(14,125,121,.68)}
.btn-dark{background:var(--ink);color:#eef7f6;box-shadow:0 10px 24px -14px rgba(12,26,29,.55)}
.btn-dark:hover{background:#152d32}
.btn-ghost{background:transparent;color:inherit;border-color:rgba(238,247,246,.36)}
.btn-ghost:hover{background:rgba(255,255,255,.08);border-color:rgba(238,247,246,.7)}
.btn-outline{background:var(--surface);color:var(--ink);border-color:var(--line)}
.btn-outline:hover{border-color:var(--accent-deep);color:var(--accent-deep);background:var(--accent-soft)}
.btn-line{background:transparent;color:var(--on-accent);border-color:rgba(10,46,52,.42)}
.btn-line:hover{background:rgba(10,46,52,.08);border-color:var(--on-accent)}

/* ---------- Sticky Top Navigation ---------- */
.site-nav{
  position:sticky;top:0;z-index:60;height:var(--nav-h);margin-bottom:calc(var(--nav-h) * -1);
  display:flex;align-items:center;
  background:rgba(12,26,29,.92);border-bottom:1px solid rgba(79,219,215,.12);
  -webkit-backdrop-filter:blur(14px) saturate(140%);backdrop-filter:blur(14px) saturate(140%);
  transition:background-color .28s var(--ease),border-color .28s var(--ease),box-shadow .28s var(--ease);
}
html.js .site-nav:not(.is-stuck){
  background:transparent;border-bottom-color:transparent;
  -webkit-backdrop-filter:none;backdrop-filter:none;box-shadow:none;
}
.site-nav.is-stuck{
  background:rgba(250,250,254,.88);
  border-bottom-color:rgba(12,26,29,.08);
  box-shadow:0 8px 28px -18px rgba(12,26,29,.22);
}
.site-nav > .wrap{width:100%}
.topbar{display:flex;align-items:center;justify-content:space-between;gap:16px}
.brand{
  display:inline-flex;align-items:center;gap:10px;
  color:#fff;font-weight:700;font-size:1.0625rem;letter-spacing:-.015em;white-space:nowrap;
  transition:color .22s ease;
}
.site-nav.is-stuck .brand{color:var(--ink)}
.brand .mark{width:34px;height:34px;flex:none}
.nav-links{display:flex;align-items:center;gap:4px}
.nav-links a{
  position:relative;display:inline-flex;align-items:center;
  padding:8px 13px;border-radius:999px;
  color:var(--ink-soft);font-size:.9375rem;font-weight:550;white-space:nowrap;
  transition:color .18s ease,background-color .18s ease;
}
.nav-links a:hover{color:#fff;background:rgba(255,255,255,.07)}
.site-nav.is-stuck .nav-links a{color:var(--soft)}
.site-nav.is-stuck .nav-links a:hover{color:var(--ink);background:rgba(12,26,29,.05)}
.nav-links a.is-active{color:#fff;background:rgba(79,219,215,.16);font-weight:650}
.site-nav.is-stuck .nav-links a.is-active{
  color:var(--accent-deep);background:var(--accent-soft);font-weight:650;
}
.nav-actions{display:flex;align-items:center;gap:10px}
.navcta{
  display:inline-flex;align-items:center;justify-content:center;gap:7px;
  min-height:40px;padding:0 18px;border-radius:999px;
  background:var(--accent);color:var(--on-accent);
  font-size:.9375rem;font-weight:650;white-space:nowrap;
  transition:transform .15s var(--ease),background-color .16s ease,box-shadow .16s ease;
}
.navcta:hover{background:#40d0cc;transform:translateY(-1px);box-shadow:0 8px 18px -10px rgba(14,125,121,.55)}
.navcta:active{transform:translateY(1px) scale(.98)}
.nav-toggle{
  display:none;align-items:center;justify-content:center;
  width:44px;height:44px;padding:0;border-radius:12px;cursor:pointer;
  background:rgba(255,255,255,.08);color:#eef7f6;border:1px solid rgba(255,255,255,.16);
  transition:background-color .16s ease,border-color .16s ease,color .16s ease;
}
.nav-toggle:hover{background:rgba(255,255,255,.14)}
.site-nav.is-stuck .nav-toggle{
  background:var(--surface);color:var(--ink);border-color:var(--line);
}
.site-nav.is-stuck .nav-toggle:hover{background:var(--accent-soft);border-color:var(--accent-border)}
.nav-toggle svg{width:22px;height:22px}

@media(max-width:920px){
  .nav-links{display:none}
  .nav-toggle{display:inline-flex}
}
@media(max-width:860px){
  :root{--nav-h:64px}
}
@media(max-width:380px){
  .nav-actions .navcta{display:none}
}

/* Mobile drawer */
.mobile-menu{
  position:fixed;inset:0;z-index:100;display:flex;justify-content:flex-end;
  pointer-events:none;visibility:hidden;
}
.mobile-menu.is-open{pointer-events:auto;visibility:visible}
.mobile-backdrop{
  position:absolute;inset:0;background:rgba(8,18,20,.64);
  -webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px);
  opacity:0;transition:opacity .24s ease;
}
.mobile-menu.is-open .mobile-backdrop{opacity:1}
.mobile-panel{
  position:relative;z-index:1;width:min(340px,100%);height:100%;
  background:var(--ink);color:#eef7f6;border-left:1px solid var(--ink-line);
  padding:16px 20px calc(24px + env(safe-area-inset-bottom));
  display:flex;flex-direction:column;gap:20px;overflow-y:auto;
  transform:translateX(100%);transition:transform .28s var(--ease);
}
.mobile-menu.is-open .mobile-panel{transform:translateX(0)}
.mobile-head{display:flex;align-items:center;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid var(--ink-line)}
.mobile-close{
  display:inline-flex;align-items:center;justify-content:center;
  width:44px;height:44px;border-radius:12px;cursor:pointer;
  background:rgba(255,255,255,.08);color:#eef7f6;border:1px solid rgba(255,255,255,.16);
}
.mobile-close:hover{background:rgba(255,255,255,.16)}
.mobile-close svg{width:22px;height:22px}
.mobile-nav{display:grid;gap:6px}
.mobile-nav a{
  display:flex;align-items:center;justify-content:space-between;
  min-height:48px;padding:10px 14px;border-radius:12px;
  color:#d9eceb;font-size:1.0625rem;font-weight:600;
  transition:background-color .15s ease,color .15s ease;
}
.mobile-nav a:hover{background:rgba(255,255,255,.08);color:#fff}
.mobile-nav a.is-active{background:rgba(79,219,215,.16);color:var(--accent)}
.mobile-nav a svg{width:17px;height:17px;opacity:.55}
.mobile-ctas{margin-top:auto;display:grid;gap:10px;padding-top:16px;border-top:1px solid var(--ink-line)}
.mobile-ctas .btn{width:100%}

/* ---------- Hero (scroll-scrubbed video contract preserved) ---------- */
.hero{background:var(--ink);color:#eef7f6;position:relative;overflow:clip;border-bottom:1px solid rgba(79,219,215,.12)}
.hero-pin{position:relative;background:var(--ink);padding-top:var(--nav-h)}
.hero-pin > .wrap{width:100%}
.hero-pin::before{content:"";position:absolute;inset:0;pointer-events:none;
  background:radial-gradient(44% 50% at 68% 52%,rgba(79,219,215,.07),transparent 70%),
             radial-gradient(48% 48% at 10% 92%,rgba(79,219,215,.07),transparent 65%)}

.hero-stage{position:relative;display:flex;align-items:center}
.hero-stage > .wrap{width:100%}
.hero-grid{position:relative;z-index:1;display:grid;grid-template-columns:minmax(0,1fr);
  align-items:center;min-height:clamp(460px,66vh,620px);padding:clamp(28px,5vw,56px) 0}
.hero-grid > .ink{max-width:clamp(400px,44vw,540px)}
.hero h1{margin-top:12px;font-size:clamp(2.15rem,5.2vw,3.6rem);line-height:1.04;letter-spacing:-.025em;font-weight:700;color:#fff;max-width:14ch}
.hero .lead{margin-top:18px;font-size:clamp(1.0625rem,2.2vw,1.25rem);line-height:1.55;color:#cfe6e4;max-width:34ch}
.hero .cta{margin-top:30px;display:flex;flex-wrap:wrap;gap:12px}
.hero .note{margin-top:20px;font-size:.9375rem;line-height:1.5;color:var(--ink-soft);display:flex;align-items:flex-start;gap:9px}
.hero .note svg{width:17px;height:17px;flex:none;color:var(--accent);margin-top:.2em}
.hero .note a{color:var(--accent);font-weight:600;text-decoration:underline;text-underline-offset:3px}
.hero .note a:hover{color:#fff}

/* Scroll cue: only shown when JS scroll-scrub is active, never with reduced motion */
.hero-cue-wrap{display:none;position:relative;z-index:2}
.hero.scrub .hero-cue-wrap{display:flex;justify-content:center;padding:0 0 24px}
.hero-cue{appearance:none;background:none;border:0;padding:8px 14px;border-radius:999px;
  display:inline-flex;align-items:center;gap:10px;cursor:pointer;
  font:600 .78rem/1 "Exo 2",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  letter-spacing:.12em;text-transform:uppercase;color:var(--ink-soft);
  transition:opacity .35s ease,transform .35s ease,color .18s ease}
.hero-cue:hover{color:#eef7f6}
.hero-cue .cue-track{width:16px;height:24px;border-radius:999px;border:1.5px solid rgba(79,219,215,.55);
  display:flex;justify-content:center;padding-top:4px;flex:none}
.hero-cue .cue-dot{width:3px;height:6px;border-radius:999px;background:var(--accent);
  animation:hero-cue-bob 2s ease-in-out infinite}
.hero-cue svg{width:14px;height:14px;color:var(--accent);flex:none;opacity:.85}
.hero.is-scrubbing .hero-cue{opacity:0;transform:translateY(6px);pointer-events:none}
@keyframes hero-cue-bob{0%,100%{transform:translateY(0);opacity:1}55%{transform:translateY(7px);opacity:.35}}
@media(prefers-reduced-motion:reduce){.hero-cue-wrap,.hero.scrub .hero-cue-wrap{display:none!important}.hero-cue .cue-dot{animation:none}}

/* ---------- Hero video ---------- */
.hero-media{position:absolute;z-index:0;will-change:transform;
  right:0;top:50%;translate:0 -50%;
  height:clamp(380px,min(72svh,46vw),640px);aspect-ratio:16/9;width:auto;
  overflow:hidden;pointer-events:none;
  -webkit-mask-image:linear-gradient(90deg,transparent 0%,transparent 28%,rgba(0,0,0,.08) 33%,rgba(0,0,0,.32) 38%,rgba(0,0,0,.68) 42%,rgba(0,0,0,.92) 45%,#000 48%,#000 97.5%,transparent 100%),
                     linear-gradient(180deg,transparent 0%,rgba(0,0,0,.12) 3%,rgba(0,0,0,.48) 6%,rgba(0,0,0,.86) 9%,#000 12%,#000 86%,rgba(0,0,0,.62) 91%,rgba(0,0,0,.2) 96%,transparent 100%);
  -webkit-mask-composite:source-in;
  mask-image:linear-gradient(90deg,transparent 0%,transparent 28%,rgba(0,0,0,.08) 33%,rgba(0,0,0,.32) 38%,rgba(0,0,0,.68) 42%,rgba(0,0,0,.92) 45%,#000 48%,#000 97.5%,transparent 100%),
             linear-gradient(180deg,transparent 0%,rgba(0,0,0,.12) 3%,rgba(0,0,0,.48) 6%,rgba(0,0,0,.86) 9%,#000 12%,#000 86%,rgba(0,0,0,.62) 91%,rgba(0,0,0,.2) 96%,transparent 100%);
  mask-composite:intersect}
.hero-media::after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;
  background:radial-gradient(42% 48% at 98% 88%,var(--ink) 18%,transparent 78%),
             radial-gradient(30% 24% at 96% 4%,var(--ink) 10%,transparent 75%),
             linear-gradient(180deg,var(--ink) 0%,transparent 11%,transparent 86%,var(--ink) 100%)}
.hero-film{position:absolute;inset:0;will-change:transform}
.hero-film video{width:100%;height:100%;object-fit:cover;object-position:right center;display:block}
.hero-runway{display:none}
@media(min-width:861px) and (min-height:640px){
  .hero.scrub .hero-pin{position:sticky;top:0;min-height:100svh;display:flex;flex-direction:column;overflow:clip}
  .hero.scrub .hero-stage{flex:1}
  .hero.scrub .hero-grid{min-height:0;padding:24px 0}
  .hero.scrub .hero-runway{display:block;height:100vh}
}
@media(max-width:860px){
  .hero-pin{padding-bottom:clamp(28px,7vw,44px)}
  .hero-stage{display:block}
  .hero-grid{min-height:0;padding:clamp(14px,3vw,24px) 0 8px}
  .hero-grid > .ink{max-width:560px}
  .hero .lead{margin-top:12px}
  .hero .note{margin-top:14px}
  .hero-media{position:relative;right:auto;top:auto;translate:none;
    width:min(100%,540px);height:auto;max-height:405px;aspect-ratio:4/3;margin:0 auto;
    -webkit-mask-image:linear-gradient(180deg,transparent 0%,rgba(0,0,0,.55) 5%,#000 10%,#000 90%,rgba(0,0,0,.45) 96%,transparent 100%);
    -webkit-mask-composite:source-over;
    mask-image:linear-gradient(180deg,transparent 0%,rgba(0,0,0,.55) 5%,#000 10%,#000 90%,rgba(0,0,0,.45) 96%,transparent 100%);
    mask-composite:add}
  .hero-film{top:-6%;bottom:auto;height:112%}
  .hero.scrub .hero-cue-wrap{padding:2px 0 0}
}
@media(max-width:520px){
  .hero .cta{display:grid;grid-template-columns:1fr;gap:10px;margin-top:20px}
  .hero .cta .btn{width:100%;min-height:48px}
}

/* ---------- Sections ---------- */
section{padding:clamp(56px,8vw,104px) 0}
.sec-head{max-width:680px;margin:0 auto clamp(34px,5vw,52px);text-align:center}
.sec-head h2{font-size:clamp(1.75rem,4.2vw,2.55rem);line-height:1.1;letter-spacing:-.022em;font-weight:700;margin-top:10px;color:var(--ink)}
.sec-head p{margin-top:14px;font-size:1.09rem;color:var(--soft)}

/* Section 1: Problem -> Idea */
.idea{background:var(--surface);border-bottom:1px solid var(--line)}
.idea-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(28px,5vw,64px);align-items:center}
@media(max-width:860px){.idea-grid{grid-template-columns:1fr;gap:34px}}
.idea h2{margin-top:10px;font-size:clamp(1.65rem,4vw,2.35rem);line-height:1.1;letter-spacing:-.022em;font-weight:700;color:var(--ink)}
.idea p{margin-top:16px;font-size:1.0625rem;color:var(--soft);max-width:46ch}
.idea-points{list-style:none;padding:0;margin:22px 0 0;display:grid;gap:10px}
.idea-points li{display:flex;align-items:flex-start;gap:10px;color:var(--text);font-weight:550;font-size:1rem}
.idea-points svg{width:20px;height:20px;color:var(--accent-deep);flex:none;margin-top:2px}

.story-stack{display:grid;gap:14px}
.paper-card{
  background:#f7f8fa;border:1px dashed #cfd6de;border-radius:var(--r);padding:16px 18px;
  display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
}
.paper-card .pc-meta{display:grid;gap:3px}
.paper-card .pc-label{font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.paper-card .pc-old{font-size:.95rem;color:var(--muted);text-decoration:line-through;text-decoration-thickness:1.5px}
.paper-card .pc-badge{
  font-size:.75rem;font-weight:700;color:#8a2c2c;background:#fdecec;border:1px solid #f5caca;
  padding:4px 10px;border-radius:999px;white-space:nowrap;
}
.flowcard{
  background:var(--bg);border:1px solid var(--line);border-radius:var(--r-lg);padding:24px;
  box-shadow:0 14px 36px -26px rgba(12,26,29,.22);
}
.flow-tag{display:flex;align-items:center;gap:12px;padding:14px 16px;background:var(--ink);color:#eef7f6;border-radius:14px;font-weight:600;font-size:.95rem}
.flow-tag svg{width:22px;height:22px;color:var(--accent);flex:none}
.flow-tag code{font:inherit;color:var(--accent);background:none;word-break:break-word}
.flow-arrow{display:flex;justify-content:center;color:var(--accent-deep);padding:10px 0}
.flow-arrow svg{width:20px;height:20px}
.flow-outs{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
.flow-outs span{
  text-align:center;font-size:.875rem;font-weight:650;color:var(--on-accent);
  background:var(--accent-soft);border:1px solid var(--accent-border);border-radius:11px;padding:10px 6px;
}
.flow-note{margin-top:14px;font-size:.9rem;color:var(--muted);text-align:center}

/* Section 2: How it works (3 steps with illustrative CSS motion) */
.how-band{background:var(--bg)}
.steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
@media(max-width:860px){.steps{grid-template-columns:1fr;max-width:500px;margin:0 auto}}
.step-card{
  background:var(--surface);border:1px solid var(--line);border-radius:var(--r-lg);
  padding:24px;display:flex;flex-direction:column;
  transition:transform .22s var(--ease),box-shadow .22s var(--ease),border-color .22s ease;
}
.step-card:hover{transform:translateY(-3px);border-color:var(--accent-border);box-shadow:0 16px 36px -24px rgba(12,26,29,.22)}
.step-art{
  height:132px;border-radius:14px;background:linear-gradient(180deg,#f5fbfb,#eef6f7);
  border:1px solid #d9ecec;margin-bottom:20px;position:relative;overflow:hidden;
  display:grid;place-items:center;
}
.step-meta{display:flex;align-items:center;gap:10px}
.step-num{
  width:30px;height:30px;border-radius:50%;background:var(--accent-soft);color:var(--accent-deep);
  border:1px solid var(--accent-border);display:grid;place-items:center;font-weight:700;font-size:.9rem;flex:none;
}
.step-card h3{font-size:1.1875rem;font-weight:700;letter-spacing:-.01em;color:var(--ink)}
.step-card p{margin-top:10px;color:var(--soft);font-size:.9875rem;line-height:1.58}

/* Step 1 art: card tapping phone with NFC wave ripples */
.art-tap{position:relative;width:184px;height:96px}
.art-tap .phone{
  position:absolute;right:18px;top:6px;width:54px;height:84px;border-radius:12px;
  background:var(--ink);border:2px solid #284b50;box-shadow:0 8px 18px -10px rgba(12,26,29,.55);
}
.art-tap .phone::before{content:"";position:absolute;left:50%;top:6px;transform:translateX(-50%);width:16px;height:3px;border-radius:3px;background:rgba(255,255,255,.28)}
.art-tap .phone::after{content:"";position:absolute;inset:16px 6px 8px;border-radius:7px;background:linear-gradient(180deg,rgba(79,219,215,.35),rgba(79,219,215,.08))}
.art-tap .nfc-card{
  position:absolute;left:16px;top:24px;width:72px;height:46px;border-radius:8px;
  background:linear-gradient(135deg,#0f2a2f,#163e45);border:1px solid rgba(79,219,215,.45);
  box-shadow:0 8px 16px -10px rgba(12,26,29,.5);
}
.art-tap .nfc-card::before{content:"";position:absolute;left:9px;top:10px;width:12px;height:9px;border-radius:2px;background:var(--accent)}
.art-tap .nfc-card::after{content:"";position:absolute;left:9px;bottom:9px;width:30px;height:4px;border-radius:2px;background:rgba(255,255,255,.45)}
.art-tap .wave{
  position:absolute;left:94px;top:50%;width:22px;height:22px;margin-top:-11px;
  border-radius:50%;border:2px solid var(--accent-ink);opacity:.65;
}
.art-tap .wave.w2{width:34px;height:34px;margin-top:-17px;left:88px;opacity:.3}

/* Step 2 art: phone screen filling in blocks */
.art-build{
  width:118px;height:98px;border-radius:14px;background:var(--surface);border:1.5px solid #cde4e4;
  padding:11px;display:grid;gap:7px;align-content:center;
  box-shadow:0 8px 20px -14px rgba(12,26,29,.28);
}
.art-build .b-top{display:flex;align-items:center;gap:8px}
.art-build .b-av{width:24px;height:24px;border-radius:50%;background:radial-gradient(120% 120% at 30% 25%,#cdeeec,#4fdbd7 65%,#0e7d79);flex:none}
.art-build .b-lines{flex:1;display:grid;gap:4px}
.art-build .b-lines i{display:block;height:5px;border-radius:3px;background:#17313a}
.art-build .b-lines i+i{width:65%;background:#b8c7ca}
.art-build .b-row{height:13px;border-radius:6px;background:var(--accent-soft);border:1px solid var(--accent-border)}
.art-build .b-row.b-cta{background:var(--accent);border-color:var(--accent)}

/* Step 3 art: live card with instant update sync */
.art-live{
  width:154px;background:var(--surface);border:1.5px solid #cde4e4;border-radius:14px;
  padding:12px 14px;display:grid;gap:9px;box-shadow:0 8px 20px -14px rgba(12,26,29,.28);
}
.art-live .live-top{display:flex;align-items:center;justify-content:space-between;font-size:.75rem;font-weight:700;color:var(--ink)}
.art-live .live-pill{display:inline-flex;align-items:center;gap:6px;color:#11643d}
.art-live .live-dot{width:8px;height:8px;border-radius:50%;background:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.2)}
.art-live .sync-ico{width:16px;height:16px;color:var(--accent-deep)}
.art-live .live-bars{display:grid;gap:5px}
.art-live .live-bars span{height:7px;border-radius:4px;background:#e4ecee;display:block}
.art-live .live-bars span:first-child{width:76%;background:var(--accent)}
.art-live .live-bars span:last-child{width:54%}

@media(prefers-reduced-motion:no-preference){
  .art-tap .nfc-card{animation:step-tap 3.2s var(--ease) infinite}
  .art-tap .wave{animation:step-wave 3.2s ease-out infinite}
  .art-tap .wave.w2{animation:step-wave 3.2s ease-out .22s infinite}
  .art-build .b-row{animation:step-pulse 3.4s ease-in-out infinite}
  .art-build .b-row.b-cta{animation-delay:.45s}
  .art-live .live-dot{animation:step-dot 2.4s ease-in-out infinite}
  .art-live .sync-ico{animation:step-spin 5.5s var(--ease) infinite}
}
@keyframes step-tap{
  0%,16%,100%{transform:translateX(0) rotate(-3deg)}
  44%,58%{transform:translateX(20px) rotate(0deg)}
}
@keyframes step-wave{
  0%,38%{transform:scale(.6);opacity:0}
  52%{opacity:.7}
  84%,100%{transform:scale(1.55);opacity:0}
}
@keyframes step-pulse{
  0%,100%{opacity:.78;transform:scaleX(1)}
  50%{opacity:1;transform:scaleX(1.03)}
}
@keyframes step-dot{
  0%,100%{box-shadow:0 0 0 2px rgba(22,163,74,.22)}
  50%{box-shadow:0 0 0 6px rgba(22,163,74,.06)}
}
@keyframes step-spin{
  0%,55%{transform:rotate(0deg)}
  82%,100%{transform:rotate(180deg)}
}

/* Section 3: Card types */
.types-band{background:var(--surface);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.types{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
@media(max-width:860px){.types{grid-template-columns:1fr;max-width:500px;margin:0 auto}}
.type{
  background:var(--bg);border:1px solid var(--line);border-radius:var(--r-lg);
  padding:24px;display:flex;flex-direction:column;
  transition:transform .22s var(--ease),box-shadow .22s var(--ease),border-color .22s ease;
}
.type:hover{transform:translateY(-3px);border-color:var(--accent-border);box-shadow:0 16px 36px -24px rgba(12,26,29,.22)}
.type .mock{
  height:152px;border-radius:14px;background:var(--surface);border:1px solid var(--line-2);
  margin-bottom:20px;position:relative;overflow:hidden;flex:none;
}
.type-head{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}
.type h3{font-size:1.25rem;font-weight:700;letter-spacing:-.01em;color:var(--ink)}
.pill-pop{
  font-size:.75rem;font-weight:700;color:var(--on-accent);background:var(--accent);
  border-radius:999px;padding:3px 10px;
}
.type p{margin-top:9px;color:var(--soft);font-size:.9875rem}

/* mock: profile */
.m-prof .h{position:absolute;inset:0 0 58% 0;background:linear-gradient(135deg,#0e7d79,#0b5f5c)}
.m-prof .a{position:absolute;left:50%;top:25%;transform:translateX(-50%);width:46px;height:46px;border-radius:50%;background:#fff;padding:4px;box-shadow:0 4px 12px rgba(12,26,29,.16)}
.m-prof .a i{display:block;width:100%;height:100%;border-radius:50%;background:radial-gradient(120% 120% at 30% 25%,#cdeeec,#4fdbd7 60%,#0e7d79)}
.m-prof .b{position:absolute;left:18%;right:18%;top:62%;display:grid;gap:6px}
.m-prof .b span{height:7px;border-radius:3px;background:#d4dadc}
.m-prof .b span:first-child{width:60%;margin:0 auto;background:#17313a;height:9px}
.m-prof .b .btn2{height:18px;border-radius:999px;background:#4fdbd7;margin-top:4px}
/* mock: links */
.m-link{display:grid;gap:9px;padding:20px 22px;align-content:center;background:var(--bg)}
.m-link span{height:26px;border-radius:9px;background:#fff;border:1px solid #dfe5e8;box-shadow:0 2px 5px -4px rgba(0,0,0,.2);transition:transform .2s var(--ease),border-color .2s ease}
.m-link span:nth-child(2){border-color:#97dfda}
.type:hover .m-link span:nth-child(2){transform:translateX(3px);border-color:var(--accent-ink)}
/* mock: contact */
.m-ct{display:grid;place-items:center;background:var(--bg)}
.m-ct .card{width:76%;background:#fff;border:1px solid #dfe5e8;border-radius:12px;padding:12px;box-shadow:0 8px 18px -12px rgba(0,0,0,.22)}
.m-ct .l{display:flex;align-items:center;gap:9px}
.m-ct .l i{width:28px;height:28px;border-radius:50%;background:#4fdbd7;flex:none}
.m-ct .l em{display:block;height:7px;border-radius:3px;background:#17313a;width:72%}
.m-ct .l em+em{margin-top:5px;width:48%;background:#99a8ac}
.m-ct .save{margin-top:11px;height:22px;border-radius:7px;background:#eafbfa;border:1px solid #b7eae6}

/* Section 4: Themes */
.themes{background:var(--ink);color:#eef7f6}
.themes .sec-head h2{color:#fff}
.themes .sec-head p{color:#c0dada}
.theme-grid{display:grid;grid-template-columns:1fr 1fr;gap:22px;max-width:780px;margin:0 auto}
@media(max-width:640px){.theme-grid{grid-template-columns:1fr;max-width:360px}}
.theme-card{
  background:var(--ink-2);border:1px solid var(--ink-line);border-radius:var(--r-lg);
  padding:22px;text-align:center;
  transition:transform .22s var(--ease),border-color .22s ease,box-shadow .22s ease;
}
.theme-card:hover{transform:translateY(-3px);border-color:rgba(79,219,215,.42);box-shadow:0 18px 38px -22px rgba(0,0,0,.55)}
.theme-card .screen{height:212px;border-radius:16px;overflow:hidden;position:relative;margin-bottom:16px}
.theme-card h3{font-size:1.15rem;color:#fff;font-weight:700;display:inline-flex;align-items:center;gap:8px;justify-content:center}
.theme-card p{font-size:.95rem;color:#b4d0ce;margin-top:6px}
.tag-pill{display:inline-block;font-size:.75rem;font-weight:700;color:var(--on-accent);background:var(--accent);border-radius:999px;padding:2px 10px}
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

/* Section 5: NEW — Already have an NFC card? */
.byo-band{
  background:linear-gradient(180deg,#eefaf9 0%,var(--bg) 100%);
  border-bottom:1px solid var(--line);
}
.byo-box{
  background:var(--surface);border:1px solid var(--accent-border);border-radius:26px;
  padding:clamp(22px,4.5vw,52px);
  box-shadow:0 22px 54px -34px rgba(11,95,92,.28);
  display:grid;grid-template-columns:1.1fr .9fr;gap:clamp(26px,5vw,56px);align-items:center;
}
@media(max-width:860px){.byo-box{grid-template-columns:1fr;gap:28px}}
.byo-copy h2{margin-top:10px;font-size:clamp(1.7rem,4vw,2.4rem);line-height:1.1;letter-spacing:-.022em;font-weight:700;color:var(--ink)}
.byo-copy p{margin-top:15px;font-size:1.0625rem;color:var(--soft);max-width:44ch}
.byo-actions{margin-top:26px;display:flex;flex-wrap:wrap;align-items:center;gap:14px}
@media(max-width:520px){.byo-actions .btn{width:100%}}
.byo-hint{font-size:.9rem;color:var(--muted);display:inline-flex;align-items:center;gap:7px}
.byo-hint svg{width:17px;height:17px;color:var(--accent-deep);flex:none}

/* BYO visual illustration */
.byo-visual{
  background:linear-gradient(145deg,#f4fbfb,#edf6f7);border:1px solid #d5ebeb;border-radius:20px;
  padding:clamp(14px,3vw,28px);display:grid;gap:14px;
}
.byo-tags{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.byo-tag{
  background:var(--surface);border:1px solid var(--line);border-radius:14px;
  padding:14px 8px;text-align:center;display:grid;justify-items:center;gap:8px;
}
.byo-tag svg{width:28px;height:28px;color:var(--accent-deep)}
.byo-tag span{font-size:.82rem;font-weight:650;color:var(--ink)}
.byo-bridge{
  display:flex;align-items:center;justify-content:center;gap:10px;color:var(--accent-deep);
  font-size:.82rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;
}
.byo-bridge::before,.byo-bridge::after{content:"";flex:1;height:1.5px;background:linear-gradient(90deg,transparent,var(--accent-border),transparent)}
.byo-result{
  background:var(--ink);color:#eef7f6;border-radius:16px;padding:15px 16px;
  display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
}
.byo-res-left{display:flex;align-items:center;gap:12px;flex:1 1 180px}
.byo-res-mark{
  width:38px;height:38px;border-radius:11px;background:rgba(79,219,215,.16);border:1px solid rgba(79,219,215,.36);
  display:grid;place-items:center;color:var(--accent);flex:none;
}
.byo-res-mark svg{width:20px;height:20px}
.byo-res-title{font-weight:700;font-size:.96rem;color:#fff;display:block;line-height:1.25}
.byo-res-sub{font-size:.83rem;color:var(--ink-soft);display:block;margin-top:2px;line-height:1.35}
.byo-ready{
  flex:none;font-size:.75rem;font-weight:700;color:var(--on-accent);background:var(--accent);
  padding:4px 11px;border-radius:999px;white-space:nowrap;
}
@media(prefers-reduced-motion:no-preference){
  .byo-res-mark{animation:byo-glow 3s ease-in-out infinite}
}
@keyframes byo-glow{
  0%,100%{box-shadow:0 0 0 0 rgba(79,219,215,.3)}
  50%{box-shadow:0 0 0 8px rgba(79,219,215,0)}
}

/* Section 6: Setup / Get started + Feature strip */
.setup-band{background:var(--surface)}
.paths{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-bottom:clamp(36px,5vw,56px)}
@media(max-width:820px){.paths{grid-template-columns:1fr;max-width:540px;margin:0 auto clamp(32px,5vw,48px)}}
.path-card{
  background:var(--bg);border:1px solid var(--line);border-radius:var(--r-lg);
  padding:clamp(22px,3vw,30px);display:flex;flex-direction:column;gap:16px;
  transition:border-color .2s ease,box-shadow .2s ease;
}
.path-card:hover{border-color:var(--accent-border);box-shadow:0 16px 36px -26px rgba(12,26,29,.2)}
.path-card.is-accent{background:linear-gradient(180deg,#f3fcfb,var(--bg));border-color:var(--accent-border)}
.path-kicker{font-size:.78rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--accent-deep)}
.path-card h3{font-size:1.3rem;font-weight:700;letter-spacing:-.015em;color:var(--ink)}
.path-list{list-style:none;padding:0;display:grid;gap:11px;counter-reset:p}
.path-list li{
  counter-increment:p;display:flex;align-items:flex-start;gap:11px;
  color:var(--soft);font-size:.9875rem;line-height:1.5;
}
.path-list li::before{
  content:counter(p);width:24px;height:24px;border-radius:50%;flex:none;margin-top:1px;
  background:var(--surface);border:1px solid var(--accent-border);color:var(--accent-deep);
  display:grid;place-items:center;font-size:.8rem;font-weight:700;
}
.path-foot{margin-top:auto;padding-top:6px}
.path-tip{
  font-size:.9rem;color:var(--muted);background:var(--surface);border:1px solid var(--line);
  border-radius:12px;padding:12px 14px;display:flex;align-items:flex-start;gap:9px;
}
.path-tip svg{width:18px;height:18px;color:var(--accent-deep);flex:none;margin-top:2px}

/* Feature strip */
.feat{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1px;background:var(--line);
  border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden}
@media(max-width:820px){.feat{grid-template-columns:1fr}}
.feat .f{background:var(--bg);padding:26px 24px;transition:background-color .2s ease}
.feat .f:hover{background:var(--surface)}
.feat .f svg{width:26px;height:26px;color:var(--accent-deep)}
.feat .f h3{margin-top:14px;font-size:1.0625rem;font-weight:700;color:var(--ink)}
.feat .f p{margin-top:6px;color:var(--soft);font-size:.96875rem}

/* Section 7: Final CTA */
.final{background:var(--accent);color:var(--on-accent);text-align:center}
.final .eyebrow{color:#0a3b40}
.final h2{margin:10px auto 0;font-size:clamp(1.8rem,4.6vw,2.7rem);line-height:1.08;letter-spacing:-.02em;font-weight:700;max-width:18ch;color:var(--on-accent)}
.final p{margin:14px auto 0;font-size:1.1rem;color:#0a3b40;max-width:44ch}
.final .cta{margin-top:28px;display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
@media(max-width:520px){
  .final .cta{display:grid;grid-template-columns:1fr;max-width:340px;margin:26px auto 0}
  .final .cta .btn{width:100%}
}

/* Footer */
footer{background:var(--ink);color:var(--ink-soft);padding:44px 0}
.foot{display:flex;flex-wrap:wrap;gap:18px 24px;align-items:center;justify-content:space-between}
.foot .brand{color:#fff}
.foot nav{display:flex;flex-wrap:wrap;gap:12px 22px}
.foot nav a{color:var(--ink-soft);font-size:.9375rem;font-weight:500;transition:color .16s ease}
.foot nav a:hover{color:#fff}
.foot nav a.foot-cta{color:var(--accent);font-weight:650}
.foot .fine{width:100%;border-top:1px solid var(--ink-line);margin-top:12px;padding-top:20px;font-size:.875rem;color:var(--ink-soft)}
.foot .fine a{color:#cfe6e4;text-decoration:underline;text-underline-offset:3px}
.foot .fine a:hover{color:#fff}

/* ---------- Scroll reveal (progressive enhancement + reduced-motion safe) ---------- */
@media(prefers-reduced-motion:no-preference){
  html.js [data-reveal]{
    opacity:0;transform:translateY(22px);
    transition:opacity .62s var(--ease),transform .62s var(--ease);
    transition-delay:var(--d,0ms);
  }
  html.js [data-reveal].is-shown{opacity:1;transform:none}
}
@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.001ms!important;animation-iteration-count:1!important;transition-duration:.001ms!important}
}
</style>
</head>
<body>

@php
  // One place for the mark, reused in the top bar, mobile drawer, and footer.
  $mark = '<svg class="mark" viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="2" y="2" width="36" height="36" rx="10" fill="#4fdbd7"/><path d="M12 13l8 15 8-15" stroke="#0a2e34" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
@endphp

<a class="skip-link" href="#main-content">Skip to content</a>

<!-- Sticky top navigation -->
<div class="site-nav" id="site-nav">
  <div class="wrap">
    <div class="topbar">
      <a class="brand" href="{{ url('/') }}">{!! $mark !!} ViteSEO NFC</a>
      <nav class="nav-links" aria-label="Primary">
        <a href="#how-it-works">How it works</a>
        <a href="#card-types">Card types</a>
        <a href="#themes">Themes</a>
        <a href="#add-card">Own a card?</a>
        <a href="#setup">Set up</a>
      </nav>
      <div class="nav-actions">
        <a class="navcta" href="/add-card">Add my card</a>
        <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Accessible mobile menu drawer -->
<div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Navigation menu" aria-hidden="true" hidden>
  <div class="mobile-backdrop" data-close-menu></div>
  <div class="mobile-panel">
    <div class="mobile-head">
      <a class="brand" href="{{ url('/') }}">{!! $mark !!} ViteSEO NFC</a>
      <button type="button" class="mobile-close" id="mobile-close" aria-label="Close menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
    <nav class="mobile-nav" aria-label="Mobile">
      <a href="#how-it-works">How it works <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></a>
      <a href="#card-types">Card types <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></a>
      <a href="#themes">Themes <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></a>
      <a href="#add-card">Own an NFC card? <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></a>
      <a href="#setup">Set up a card <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></a>
    </nav>
    <div class="mobile-ctas">
      <a class="btn btn-primary" href="/add-card">Add my card
        <svg class="ico-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
      <a class="btn btn-ghost" href="#setup">Set up a ViteSEO card</a>
    </div>
  </div>
</div>

<!-- Hero (scroll-scrubbed tap video) -->
<header class="hero" id="top">
<div class="hero-pin">
  <div class="hero-stage">
    <div class="wrap">
      <div class="hero-grid">
        <div class="ink">
          <p class="eyebrow">Smart NFC &amp; QR cards</p>
          <h1>One tap. Your whole card.</h1>
          <p class="lead">One card with a built-in chip and QR code. Tap it on a phone to open your page — and change what it shows any time, without printing new cards.</p>
          <div class="cta">
            <a class="btn btn-primary" href="#how-it-works">See how it works
              <svg class="ico-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            <a class="btn btn-ghost" href="#card-types">See card types</a>
          </div>
          <p class="note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 18.5a6.5 6.5 0 0 0 0-13M8.5 15a3 3 0 0 0 0-6M5 12h.01"/></svg>
            <span>Already have an NFC card? Tap a ViteSEO card to begin, or <a href="/add-card">add your own card</a>.</span>
          </p>
        </div>
      </div>
    </div>

    <div class="hero-media" aria-hidden="true">
      <div class="hero-film">
        <video id="hero-video" muted playsinline preload="none" disablepictureinpicture
               poster="{{ asset('video/nfc-tap-end.jpg') }}" data-start-poster="{{ asset('video/nfc-tap-start.jpg') }}">
          <source src="{{ asset('video/nfc-tap-960.mp4') }}" type="video/mp4" media="(max-width: 860px)">
          <source src="{{ asset('video/nfc-tap-1920.mp4') }}" type="video/mp4">
        </video>
      </div>
    </div>
  </div>

  <div class="hero-cue-wrap">
    <button type="button" class="hero-cue" aria-label="Scroll to tap: watch the card tap the phone">
      <span class="cue-track" aria-hidden="true"><span class="cue-dot"></span></span>
      <span>Scroll to tap</span>
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>
    </button>
  </div>
</div>
  <div class="hero-runway"></div>
</header>

<main id="main-content">

<!-- 1. The problem -> The idea -->
<section class="idea" id="the-idea">
  <div class="wrap idea-grid">
    <div data-reveal>
      <p class="eyebrow">The problem &amp; the idea</p>
      <h2>Paper cards go out of date. Yours will not.</h2>
      <p>Change your phone number, job, or links, and a whole box of paper cards turns useless. Most paper cards get lost or thrown away anyway.</p>
      <p>With ViteSEO, your card holds one permanent link on its chip and QR code. Update your page from your phone, and every card you already shared shows the new details right away.</p>
      <ul class="idea-points">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
          <span>One card that stays current forever</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
          <span>No app needed — opens straight in their browser</span>
        </li>
      </ul>
    </div>

    <div class="story-stack" data-reveal style="--d:110ms">
      <div class="paper-card" aria-label="Old paper business card example">
        <div class="pc-meta">
          <span class="pc-label">Paper business card</span>
          <span class="pc-old">Old number · Old job · Old website</span>
        </div>
        <span class="pc-badge">Needs a reprint</span>
      </div>

      <div class="flowcard">
        <div class="flow-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M7 15a3 3 0 0 0 0-6"/></svg>
          <span>Your card always opens <code>/n/your-card</code></span>
        </div>
        <div class="flow-arrow" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
        </div>
        <div class="flow-outs">
          <span>Profile page</span><span>Link list</span><span>Contact card</span>
        </div>
        <p class="flow-note">Edit your page any time. The physical card never has to change.</p>
      </div>
    </div>
  </div>
</section>

<!-- 2. How it works in 3 steps -->
<section class="how-band" id="how-it-works">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="eyebrow">How it works</p>
      <h2>Ready to share in three simple steps</h2>
      <p>No app to install and no account to sign up for. Everything happens right on your phone.</p>
    </div>
    <div class="steps">
      <article class="step-card" data-reveal style="--d:0ms">
        <div class="step-art" aria-hidden="true">
          <div class="art-tap">
            <span class="nfc-card"></span>
            <span class="wave"></span>
            <span class="wave w2"></span>
            <span class="phone"></span>
          </div>
        </div>
        <div class="step-meta">
          <span class="step-num">1</span>
          <h3>Tap or scan your card</h3>
        </div>
        <p>Hold your card to the back of your phone, or scan its QR code with your camera. Your setup page opens right away.</p>
      </article>

      <article class="step-card" data-reveal style="--d:90ms">
        <div class="step-art" aria-hidden="true">
          <div class="art-build">
            <div class="b-top"><span class="b-av"></span><div class="b-lines"><i></i><i></i></div></div>
            <span class="b-row"></span>
            <span class="b-row b-cta"></span>
          </div>
        </div>
        <div class="step-meta">
          <span class="step-num">2</span>
          <h3>Add your details</h3>
        </div>
        <p>Pick a profile page, a link list, or a contact card. Type in your name, photo, and links, then lock it with your own PIN.</p>
      </article>

      <article class="step-card" data-reveal style="--d:180ms">
        <div class="step-art" aria-hidden="true">
          <div class="art-live">
            <div class="live-top">
              <span class="live-pill"><span class="live-dot"></span>Live</span>
              <svg class="sync-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
            </div>
            <div class="live-bars"><span></span><span></span></div>
          </div>
        </div>
        <div class="step-meta">
          <span class="step-num">3</span>
          <h3>Share and update any time</h3>
        </div>
        <p>Tap on anyone's phone to share. Whenever your details change, unlock with your PIN, save, and every card updates at once.</p>
      </article>
    </div>
  </div>
</section>

<!-- 3. What the card can do (Card types) -->
<section class="types-band" id="card-types">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="eyebrow">What your card can do</p>
      <h2>Three ways to share, one tap each</h2>
      <p>Choose the page that fits you best. You can switch to another one later any time.</p>
    </div>
    <div class="types">
      <article class="type" data-reveal style="--d:0ms">
        <div class="mock m-prof" aria-hidden="true"><span class="h"></span><span class="a"><i></i></span><div class="b"><span></span><span></span><span class="btn2"></span></div></div>
        <div class="type-head">
          <h3>Profile page</h3>
          <span class="pill-pop">Recommended</span>
        </div>
        <p>Your photo, a short bio, your contact details, and all your links on one clean page. Dress it in Classic or Liquid Glass.</p>
      </article>

      <article class="type" data-reveal style="--d:90ms">
        <div class="mock m-link" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
        <div class="type-head">
          <h3>Link list</h3>
        </div>
        <p>A tidy stack of buttons that send people straight to your socials, website, booking page, or anywhere else.</p>
      </article>

      <article class="type" data-reveal style="--d:180ms">
        <div class="mock m-ct" aria-hidden="true"><div class="card"><div class="l"><i></i><div><em></em><em></em></div></div><div class="save"></div></div></div>
        <div class="type-head">
          <h3>Contact card</h3>
        </div>
        <p>Saves your name, number, and details straight into their phone. Made fresh on every tap, so it is always up to date.</p>
      </article>
    </div>
  </div>
</section>

<!-- 4. Themes -->
<section class="themes" id="themes">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="eyebrow">Profile page styles</p>
      <h2>Two looks for your Profile page</h2>
      <p>Same details, your choice of look. Switch in one tap from your editor — no redesign needed.</p>
    </div>
    <div class="theme-grid">
      <article class="theme-card" data-reveal style="--d:0ms">
        <div class="screen scr-classic" aria-hidden="true"><span class="top"></span><span class="av"><i></i></span><div class="ct"><b></b><span></span><span></span></div></div>
        <h3>Classic</h3>
        <p>Clean white cards over a color picked from your photo.</p>
      </article>
      <article class="theme-card" data-reveal style="--d:100ms">
        <div class="screen scr-glass" aria-hidden="true"><span class="pane"></span><span class="av"><i></i></span><div class="ct"><b></b><span class="solid"></span><span></span></div></div>
        <h3>Liquid Glass <span class="tag-pill">New</span></h3>
        <p>Frosted glass panels floating over soft light.</p>
      </article>
    </div>
  </div>
</section>

<!-- 5. NEW: Already have an NFC card? -->
<section class="byo-band" id="add-card">
  <div class="wrap">
    <div class="byo-box" data-reveal>
      <div class="byo-copy">
        <p class="eyebrow">Bring your own card</p>
        <h2>Already have an NFC card?</h2>
        <p>Any NFC card, sticker, or keychain you already own can be added to ViteSEO. We give it its own editable page and matching QR code, locked with your own PIN. You do not need to buy a new card — just connect the one you have.</p>
        <div class="byo-actions">
          <a class="btn btn-primary" href="/add-card">Add my card
            <svg class="ico-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
          <span class="byo-hint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
            Works with NFC cards &amp; stickers
          </span>
        </div>
      </div>

      <div class="byo-visual" aria-hidden="true">
        <div class="byo-tags">
          <div class="byo-tag">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M6 12h4M15.5 14.5a3.5 3.5 0 0 0 0-5"/></svg>
            <span>NFC card</span>
          </div>
          <div class="byo-tag">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M10 15a4 4 0 0 0 0-6M13.5 17a7 7 0 0 0 0-10"/></svg>
            <span>Sticker</span>
          </div>
          <div class="byo-tag">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="14" r="6"/><path d="M12 8V4a2 2 0 1 1 4 0"/></svg>
            <span>Keychain</span>
          </div>
        </div>
        <div class="byo-bridge">Connects to ViteSEO</div>
        <div class="byo-result">
          <div class="byo-res-left">
            <span class="byo-res-mark">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
            </span>
            <div>
              <span class="byo-res-title">Your live ViteSEO page</span>
              <span class="byo-res-sub">Editable page, QR code &amp; PIN</span>
            </div>
          </div>
          <span class="byo-ready">Ready</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. Set up / Get started + Core features -->
<section class="setup-band" id="setup">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="eyebrow">Get started</p>
      <h2>Set up your card in minutes</h2>
      <p>No account to create. Follow the path that matches the card in your hand.</p>
    </div>

    <div class="paths">
      <div class="path-card" data-reveal style="--d:0ms">
        <span class="path-kicker">ViteSEO card</span>
        <h3>Got a ViteSEO card in hand?</h3>
        <ol class="path-list">
          <li>Tap the card on your phone, or scan its QR code.</li>
          <li>Enter the PIN that came with it, then choose a PIN of your own.</li>
          <li>Add your name, photo, and links, then tap Save. Your card is live.</li>
        </ol>
        <div class="path-foot">
          <p class="path-tip">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 18.5a6.5 6.5 0 0 0 0-13M8.5 15a3 3 0 0 0 0-6M5 12h.01"/></svg>
            <span>Hold your card against the back of your phone right now to open its setup page.</span>
          </p>
        </div>
      </div>

      <div class="path-card is-accent" data-reveal style="--d:100ms">
        <span class="path-kicker">Your own NFC card</span>
        <h3>Bringing your own NFC card or sticker?</h3>
        <ol class="path-list">
          <li>Click <strong>Add my card</strong> to create a ViteSEO page for it.</li>
          <li>Pick your own PIN and fill in your profile, links, or contact info.</li>
          <li>Save your new link onto your card and start tapping to share.</li>
        </ol>
        <div class="path-foot">
          <a class="btn btn-primary" href="/add-card">Add my card
            <svg class="ico-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      </div>
    </div>

    <div class="feat" data-reveal style="--d:140ms">
      <div class="f">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3M21 21v.01M17 21h.01M21 17h.01"/></svg>
        <h3>A QR code on every card</h3>
        <p>Works with any phone camera, even without NFC. Save the QR image to print anywhere.</p>
      </div>
      <div class="f">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
        <h3>Protected by your PIN</h3>
        <p>Only you can edit your card. Extra safety stops anyone from guessing your PIN.</p>
      </div>
      <div class="f">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v18M5 8l7-5 7 5M5 8v8l7 5 7-5V8"/></svg>
        <h3>No app, on any phone</h3>
        <p>Whoever taps or scans just gets a web page. Nothing to install on either phone.</p>
      </div>
    </div>
  </div>
</section>

<!-- 7. Final CTA -->
<section class="final" id="ready">
  <div class="wrap" data-reveal>
    <p class="eyebrow">Ready when you are</p>
    <h2>Your next handshake starts with a tap.</h2>
    <p>Bring an NFC card you already own, or set up your ViteSEO card in minutes.</p>
    <div class="cta">
      <a class="btn btn-dark" href="/add-card">Add my card
        <svg class="ico-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
      <a class="btn btn-line" href="#setup">Set up a ViteSEO card</a>
    </div>
  </div>
</section>

</main>

<footer>
  <div class="wrap">
    <div class="foot">
      <a class="brand" href="{{ url('/') }}">{!! $mark !!} ViteSEO NFC</a>
      <nav aria-label="Footer">
        <a href="#how-it-works">How it works</a>
        <a href="#card-types">Card types</a>
        <a href="#themes">Themes</a>
        <a href="#add-card">Own a card?</a>
        <a href="#setup">Set up</a>
        <a class="foot-cta" href="/add-card">Add my card</a>
      </nav>
      <div class="fine">Smart NFC &amp; QR cards. One card, one permanent link, a page you can edit any time. Powered by <a href="https://urielpapa.com" target="_blank" rel="noopener">urielpapa.com</a>.</div>
    </div>
  </div>
</footer>

<script>
// Hero video: scrolling plays the tap. Wide screens pin the hero for the
// length of .hero-runway and map that distance onto the clip, then let it
// leave with the video lagging the page. Narrow screens play the clip as the
// strip rises and drift the film inside it. With reduced motion none of this
// runs: the hero shows the finished frame, still.
(function () {
  var video = document.getElementById('hero-video');
  if (!video) return;
  var frame = video.closest('.hero-media');
  var film = video.parentNode;
  var hero = video.closest('.hero');
  var runway = hero.querySelector('.hero-runway');
  var cue = hero.querySelector('.hero-cue');

  // Without the script, or with reduced motion, the poster (the finished
  // frame) is all there is and the clip is never downloaded.
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !window.fetch) return;
  hero.classList.add('scrub');
  var endPoster = video.poster;
  video.poster = video.dataset.startPoster;
  function still() {
    hero.classList.remove('scrub');
    video.poster = endPoster;
  }

  // Seeking needs the whole clip in hand, and a server that ignores range
  // requests leaves a streamed video unseekable. So fetch the rendition the
  // <source> media queries pick and play it from memory.
  var sources = video.querySelectorAll('source');
  var src = sources[sources.length - 1].src;
  for (var i = 0; i < sources.length; i++) {
    var m = sources[i].getAttribute('media');
    if (!m || window.matchMedia(m).matches) { src = sources[i].src; break; }
  }
  fetch(src).then(function (res) {
    if (!res.ok) throw new Error(res.status);
    return res.blob();
  }).then(function (blob) {
    video.src = URL.createObjectURL(blob);
    video.preload = 'auto';
    // iOS Safari only paints frames of a video that has played: start it and
    // stop it at once; scrolling seeks from there.
    var primed = video.play();
    if (primed && primed.then) primed.then(function () { video.pause(); update(); }, still);
  }).catch(still);

  var wide = window.matchMedia('(min-width: 861px) and (min-height: 640px)');
  var target = 0, shown = 0, running = false;
  var clamp = function (x) { return Math.max(0, Math.min(1, x)); };

  function syncCue() {
    if (!cue) return;
    var active = target > 0.015 || window.scrollY > 24;
    hero.classList.toggle('is-scrubbing', active);
    cue.setAttribute('aria-hidden', active ? 'true' : 'false');
    cue.tabIndex = active ? -1 : 0;
  }

  if (cue) {
    cue.addEventListener('click', function () {
      var dist;
      if (wide.matches) {
        dist = Math.round(runway.offsetHeight * 0.58);
      } else {
        var r = frame.getBoundingClientRect();
        var top = r.top + window.scrollY;
        var start = Math.max(48, top + r.height - window.innerHeight * 0.92);
        var end = Math.max(start + Math.max(220, r.height * 0.8), top - window.innerHeight * 0.14);
        dist = Math.round((start + end) * 0.5);
      }
      cue.blur();
      window.scrollTo({ top: dist, behavior: 'smooth' });
    });
  }

  function measure() {
    var vh = window.innerHeight;
    if (wide.matches) {
      film.style.transform = '';
      var h = hero.getBoundingClientRect();
      var run = runway.offsetHeight;
      target = run > 0 ? clamp(-h.top / run) : 0;
      frame.style.transform = 'translate3d(0,' + (Math.max(0, -h.top - run) * 0.3).toFixed(1) + 'px,0)';
      syncCue();
      return;
    }
    frame.style.transform = '';
    var r = frame.getBoundingClientRect();
    // Wait for a small deliberate scroll before beginning so the tap does not
    // start at load, peak as the strip crosses centre, and finish while still
    // comfortably in view.
    var top = r.top + window.scrollY;
    var start = Math.max(48, top + r.height - vh * 0.92);
    var end = Math.max(start + Math.max(220, r.height * 0.8), top - vh * 0.14);
    target = clamp((window.scrollY - start) / (end - start));
    if (r.bottom >= 0 && r.top <= vh) {
      var p = Math.max(-1, Math.min(1, (vh / 2 - (r.top + r.height / 2)) / (vh / 2 + r.height / 2)));
      film.style.transform = 'translate3d(0,' + (p * 0.045 * r.height).toFixed(1) + 'px,0)';
    }
    syncCue();
  }

  // Ease the shown time toward the scroll position, so a flick of the wheel
  // plays as motion rather than a jump.
  function tick() {
    var d = video.duration;
    shown += (target - shown) * 0.18;
    if (Math.abs(target - shown) < 0.002) shown = target;
    if (d && !video.seeking) {
      var t = Math.min(shown * d, d - 0.05);
      if (Math.abs(video.currentTime - t) > 0.02) video.currentTime = t;
    }
    if (shown !== target || video.seeking) requestAnimationFrame(tick);
    else running = false;
  }
  function update() {
    measure();
    if (!running) { running = true; requestAnimationFrame(tick); }
  }
  window.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  video.addEventListener('loadedmetadata', update);
  update();
})();

// Navigation, active section highlight, accessible mobile drawer, and scroll reveal.
(function () {
  var nav = document.getElementById('site-nav');
  var hero = document.querySelector('header.hero');
  var toggle = document.getElementById('nav-toggle');
  var menu = document.getElementById('mobile-menu');
  var closeBtn = document.getElementById('mobile-close');
  var navLinks = Array.prototype.slice.call(document.querySelectorAll('.nav-links a[href^="#"], .mobile-nav a[href^="#"]'));
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function setActive(id) {
    navLinks.forEach(function (link) {
      var match = id && link.getAttribute('href') === '#' + id;
      link.classList.toggle('is-active', !!match);
      if (match) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
  }

  // Switch nav to frosted sticky bar once the hero scrolls past the bar.
  if (nav && hero && 'IntersectionObserver' in window) {
    var heroObs = new IntersectionObserver(function (entries) {
      var stuck = !entries[0].isIntersecting;
      nav.classList.toggle('is-stuck', stuck);
      if (!stuck) setActive('');
    }, { rootMargin: '-72px 0px 0px 0px', threshold: 0 });
    heroObs.observe(hero);
  }

  // Highlight the section currently in the upper reading band.
  var trackedIds = ['the-idea', 'how-it-works', 'card-types', 'themes', 'add-card', 'setup', 'ready'];
  var navIds = { 'how-it-works': true, 'card-types': true, 'themes': true, 'add-card': true, 'setup': true };
  var sections = trackedIds.map(function (id) { return document.getElementById(id); }).filter(Boolean);
  if (sections.length && 'IntersectionObserver' in window) {
    var secObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          setActive(navIds[entry.target.id] ? entry.target.id : '');
        }
      });
    }, { rootMargin: '-28% 0px -58% 0px', threshold: 0 });
    sections.forEach(function (sec) { secObs.observe(sec); });
  }

  navLinks.forEach(function (link) {
    link.addEventListener('click', function () {
      var id = (link.getAttribute('href') || '').slice(1);
      if (navIds[id]) setActive(id);
    });
  });

  // Mobile menu with focus trap, Escape close, backdrop close, and focus return.
  if (toggle && menu) {
    var lastFocused = null;
    var focusableSel = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

    function getFocusables() {
      return Array.prototype.slice.call(menu.querySelectorAll(focusableSel)).filter(function (el) {
        return el.offsetParent !== null;
      });
    }

    function openMenu() {
      lastFocused = document.activeElement;
      menu.hidden = false;
      menu.setAttribute('aria-hidden', 'false');
      toggle.setAttribute('aria-expanded', 'true');
      toggle.setAttribute('aria-label', 'Close menu');
      document.body.classList.add('menu-open');
      requestAnimationFrame(function () {
        menu.classList.add('is-open');
        if (closeBtn) closeBtn.focus();
      });
    }

    function closeMenu(returnFocus) {
      if (menu.hidden) return;
      menu.classList.remove('is-open');
      menu.setAttribute('aria-hidden', 'true');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open menu');
      document.body.classList.remove('menu-open');
      var finish = function () {
        if (!menu.classList.contains('is-open')) menu.hidden = true;
      };
      if (reduceMotion) finish();
      else setTimeout(finish, 260);
      if (returnFocus) (toggle || lastFocused).focus();
    }

    toggle.addEventListener('click', function () {
      if (toggle.getAttribute('aria-expanded') === 'true') closeMenu(true);
      else openMenu();
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function () { closeMenu(true); });
    }

    menu.addEventListener('click', function (e) {
      if (e.target.hasAttribute('data-close-menu')) closeMenu(true);
      else if (e.target.closest('a[href]')) closeMenu(false);
    });

    document.addEventListener('keydown', function (e) {
      if (menu.hidden) return;
      if (e.key === 'Escape') {
        e.preventDefault();
        closeMenu(true);
        return;
      }
      if (e.key === 'Tab') {
        var items = getFocusables();
        if (!items.length) return;
        var first = items[0];
        var last = items[items.length - 1];
        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });

    var desktopMq = window.matchMedia('(min-width: 921px)');
    var onMq = function (e) { if (e.matches && !menu.hidden) closeMenu(false); };
    if (desktopMq.addEventListener) desktopMq.addEventListener('change', onMq);
    else if (desktopMq.addListener) desktopMq.addListener(onMq);
  }

  // Scroll-reveal for sections and staggered cards.
  var reveals = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));
  if (!reveals.length) return;
  if (reduceMotion || !('IntersectionObserver' in window)) {
    reveals.forEach(function (el) { el.classList.add('is-shown'); });
    return;
  }
  var revObs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-shown');
        revObs.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -40px 0px', threshold: 0.08 });
  reveals.forEach(function (el) { revObs.observe(el); });
})();
</script>

</body>
</html>
