<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
{{-- Card pages stay noindex: they are personal setup/redirect endpoints and
     thin duplicates in search. Only the home page overrides this. --}}
<meta name="robots" content="@yield('robots', 'noindex, nofollow')">
<meta name="color-scheme" content="light">
<title>@yield('title', 'Card Setup') — ViteSEO NFC Cards</title>
@include('partials.exo2')
@yield('head')
<style>
/* =====================================================================
   ViteSEO NFC Cards — Public Owner Journey Layout
   Light, calm, mobile-first, accessible (WCAG 2.2 AA), zero JS libraries.
   Shared by setup, profile editor, done, insights, manage, QR, and
   add-card screens so every owner page inherits one cohesive system.
   ===================================================================== */
:root{
  --bg:#fafafe; --surface:#ffffff; --surface-soft:#f8fafc;
  --text:#111827; --text-soft:#334155; --muted:#596270;
  --line:#e5e8ee; --line-strong:#cfd5df;
  --accent:#4fdbd7; --on-accent:#0a2e34; --accent-ink:#0c6e6b;
  --accent-soft:#eafbfa; --accent-line:#b6eeec; --accent-press:#3ccfcb;
  --ok-ink:#0f6b2e; --ok-soft:#e4f8ec; --ok-line:#a3e3ba;
  --danger:#dc2626; --danger-ink:#b91c1c; --danger-soft:#fef2f2; --danger-line:#f6bcbc;
  --radius:20px; --radius-ctl:12px;
  --shadow-card:0 1px 2px rgba(12,26,29,.04),0 10px 28px -8px rgba(12,26,29,.08),0 24px 48px -20px rgba(12,26,29,.09);
  --shadow-press:0 1px 2px rgba(12,26,29,.10);
  --ring:0 0 0 3.5px rgba(12,110,107,.24);
  --ease:cubic-bezier(.22,1,.36,1);

  /* Type scale */
  --t-h1:2.3125rem; --t-h2:1.6875rem; --t-h3:1.3125rem;
  --t-body:1.1875rem; --t-table:1rem; --t-caption:.9375rem; --t-label:.8125rem;
}
*{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
a{color:var(--accent-ink);text-decoration:none;font-weight:600}
a:hover{text-decoration:underline}
a:focus-visible,button:focus-visible,summary:focus-visible{outline:2px solid var(--accent-ink);outline-offset:2px;border-radius:6px}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

body{
  margin:0; color:var(--text);
  background:
    radial-gradient(1100px 440px at 50% -180px,#dff7f6 0%,rgba(223,247,246,0) 70%),
    radial-gradient(640px 320px at 85% 105%,rgba(79,219,215,.08) 0%,rgba(79,219,215,0) 70%),
    var(--bg);
  font:var(--t-table)/1.55 "Exo 2",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  -webkit-font-smoothing:antialiased;
  text-rendering:optimizeLegibility;
  padding:24px 16px calc(44px + env(safe-area-inset-bottom));
  min-height:100dvh; display:flex;
}

.wrap{width:100%;max-width:448px;margin:auto}

/* ---------- Skip link ---------- */
.skip-link{
  position:absolute;left:-9999px;top:12px;z-index:100;
  padding:10px 16px;border-radius:10px;background:var(--on-accent);color:#fff;font-weight:650;font-size:.9rem;
}
.skip-link:focus{left:12px;outline:3px solid var(--accent);outline-offset:2px;text-decoration:none}

/* ---------- Top bar navigation ---------- */
.topbar{
  display:flex;align-items:center;justify-content:center;gap:12px;
  margin:0 0 18px;min-height:44px;
  animation:vsFadeDown .34s var(--ease) backwards;
}
.topbar.has-back{justify-content:space-between}
.brandbar{
  display:inline-flex;align-items:center;gap:9px;min-height:44px;padding:4px 2px;
  color:var(--text);font-weight:700;font-size:.96rem;letter-spacing:-.015em;text-decoration:none;
}
.brandbar:hover{text-decoration:none;color:var(--accent-ink)}
.brandbar svg{width:28px;height:28px;border-radius:8px;flex:0 0 auto;box-shadow:0 2px 6px rgba(10,46,52,.14)}
.brandbar small{
  font-weight:650;color:var(--muted);font-size:.76rem;letter-spacing:.02em;
  padding:2px 9px;border:1px solid var(--line);border-radius:999px;background:var(--surface);
}
.topbar-back{
  display:inline-flex;align-items:center;gap:6px;min-height:40px;padding:7px 13px;
  border-radius:999px;border:1px solid var(--line-strong);background:var(--surface);
  color:var(--text-soft);font-size:.84rem;font-weight:650;text-decoration:none;
  box-shadow:0 1px 2px rgba(12,26,29,.04);
  transition:border-color .16s var(--ease),background .16s var(--ease),color .16s var(--ease),transform .12s var(--ease);
}
.topbar-back:hover{border-color:var(--accent-ink);background:var(--accent-soft);color:var(--accent-ink);text-decoration:none}
.topbar-back:active{transform:scale(.97)}
.topbar-back svg{width:15px;height:15px;flex:0 0 auto;transition:transform .16s var(--ease)}
.topbar-back:hover svg{transform:translateX(-2px)}

/* ---------- Surface card & page-enter motion ---------- */
.card{
  background:var(--surface); border:1px solid #eaedf2; border-radius:var(--radius);
  padding:30px 24px 26px; box-shadow:var(--shadow-card);
  animation:vsCardEnter .42s var(--ease) backwards;
}
.fade-in{animation:vsCardEnter .42s var(--ease) backwards}

/* Staggered child reveal: fast and crisp (capped at ~220ms) */
.stagger > *,.choice,.next li,.tile,.form-section{
  animation:vsItemEnter .38s var(--ease) backwards;
}
.choice:nth-of-type(1),.next li:nth-child(1),.tile:nth-child(1),.form-section:nth-of-type(1),.stagger > :nth-child(1){animation-delay:40ms}
.choice:nth-of-type(2),.next li:nth-child(2),.tile:nth-child(2),.form-section:nth-of-type(2),.stagger > :nth-child(2){animation-delay:85ms}
.choice:nth-of-type(3),.next li:nth-child(3),.tile:nth-child(3),.form-section:nth-of-type(3),.stagger > :nth-child(3){animation-delay:130ms}
.choice:nth-of-type(4),.next li:nth-child(4),.tile:nth-child(4),.form-section:nth-of-type(4),.stagger > :nth-child(4){animation-delay:175ms}
.form-section:nth-of-type(5),.stagger > :nth-child(5){animation-delay:215ms}
.form-section:nth-of-type(6),.stagger > :nth-child(6){animation-delay:250ms}

@keyframes vsFadeDown{
  from{opacity:0;transform:translateY(-6px)}
  to{opacity:1;transform:translateY(0)}
}
@keyframes vsCardEnter{
  from{opacity:0;transform:translateY(12px) scale(.992)}
  to{opacity:1;transform:translateY(0) scale(1)}
}
@keyframes vsItemEnter{
  from{opacity:0;transform:translateY(8px)}
  to{opacity:1;transform:translateY(0)}
}

/* ---------- Typography ---------- */
h1{font-size:1.54rem;line-height:1.2;font-weight:700;margin:0 0 8px;letter-spacing:-.022em;color:var(--text)}
.sub{color:var(--muted);font-size:.95rem;margin:0 0 20px;line-height:1.52}
.card > h1,.card > .sub{text-align:center}

/* ---------- Step progress & story kicker ---------- */
.step-kicker{
  display:inline-flex;align-items:center;justify-content:center;gap:6px;
  margin:0 auto 12px;padding:4px 12px;border-radius:999px;
  background:var(--accent-soft);border:1px solid var(--accent-line);
  color:var(--accent-ink);font-size:.76rem;font-weight:700;letter-spacing:.02em;
}
.step-kicker-wrap{text-align:center}
.step-kicker.is-done{background:var(--ok-soft);border-color:var(--ok-line);color:var(--ok-ink)}
.step-kicker svg{width:13px;height:13px;flex:0 0 auto}

.steps{
  display:flex;gap:8px;list-style:none;margin:0 0 22px;padding:0;
  font-size:.76rem;line-height:1.3;font-weight:650;color:var(--muted);
}
.steps li{flex:1;min-width:0;display:flex;flex-direction:column;gap:6px;line-height:1.3}
.steps .bar{height:5px;border-radius:999px;background:#e6e9ef;overflow:hidden;position:relative}
.steps .bar::after{
  content:"";position:absolute;inset:0;border-radius:inherit;
  background:linear-gradient(90deg,var(--accent-ink),var(--accent));
  transform:scaleX(0);transform-origin:left;
}
.steps .done .bar::after{transform:scaleX(1);background:var(--accent-ink)}
.steps .now .bar::after{
  transform:scaleX(1);
  animation:vsBarFill .55s .1s var(--ease) both;
}
@keyframes vsBarFill{
  from{transform:scaleX(.08)}
  to{transform:scaleX(1)}
}
.steps .done{color:var(--text-soft)}
.steps .done > span:last-child::before{
  content:"";display:inline-block;width:12px;height:12px;margin-right:4px;vertical-align:-1.5px;
  background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230c6e6b' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12.5l4.5 4.5L19 7.5'/%3E%3C/svg%3E") no-repeat center/contain;
}
.steps .now{color:var(--accent-ink)}

/* ---------- Form fields ---------- */
label{display:block;font-weight:600;font-size:.875rem;margin:18px 0 7px;color:var(--text-soft)}
label .opt{font-weight:450;color:var(--muted)}
.hint{display:block;margin:7px 0 0;color:var(--muted);font-size:.83rem;line-height:1.45}
.field-err{display:flex;gap:6px;align-items:flex-start;margin:7px 0 0;color:var(--danger-ink);font-size:.84rem;font-weight:600;line-height:1.4}
.field-err[hidden]{display:none}
input[type=text],input[type=url],input[type=tel],input[type=email],
input[type=search],input[type=number],input[type=password],select,textarea{
  width:100%;min-height:50px;padding:13px 14px;font-size:1rem;
  border:1px solid var(--line-strong);border-radius:var(--radius-ctl);
  background:var(--surface);color:var(--text);font-family:inherit;
  transition:border-color .15s var(--ease),box-shadow .15s var(--ease),background .15s var(--ease);
}
input[type=text]:hover,input[type=url]:hover,input[type=tel]:hover,input[type=email]:hover,
input[type=password]:hover,select:hover,textarea:hover{border-color:#aeb6c4}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--accent-ink);box-shadow:var(--ring)}
input::placeholder,textarea::placeholder{color:#767f8d}
input[aria-invalid=true],select[aria-invalid=true],textarea[aria-invalid=true]{
  border-color:var(--danger-ink);box-shadow:0 0 0 3.5px rgba(185,28,28,.14);
}
select{
  appearance:none;-webkit-appearance:none;padding-right:42px;cursor:pointer;
  background:var(--surface) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5 6 6.5 11 1.5' fill='none' stroke='%23596270' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") no-repeat right 16px center;
}

/* ---------- PIN input & group ---------- */
.pin{
  letter-spacing:.5em;text-indent:.5em;text-align:center;font-size:1.42rem;font-weight:650;
  min-height:58px;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;
  font-variant-numeric:tabular-nums;background:#fbfcfd;
}
.pin::placeholder{
  letter-spacing:.05em;text-indent:0;font-size:1rem;font-weight:500;
  font-family:"Exo 2",-apple-system,BlinkMacSystemFont,sans-serif;
}
.pin-group{
  margin-top:14px;padding:16px;border:1px solid var(--line);border-radius:14px;background:var(--surface-soft);
}
.pin-group > label:first-child{margin-top:0}
.pin-group .pin{background:var(--surface)}
.pin-group-title{display:flex;align-items:center;gap:8px;margin:0 0 3px;font-weight:700;font-size:.94rem;color:var(--text)}
.pin-group-title svg{width:17px;height:17px;color:var(--accent-ink)}
.pin-group .hint{margin-top:3px}

/* ---------- Buttons & actions ---------- */
button.primary,a.primary{
  display:inline-flex;align-items:center;justify-content:center;gap:8px;box-sizing:border-box;
  width:100%;margin-top:22px;padding:13px 18px;min-height:52px;
  font-size:1rem;font-weight:650;letter-spacing:.005em;font-family:inherit;text-decoration:none;
  border:0;border-radius:14px;background:var(--accent);color:var(--on-accent);cursor:pointer;
  box-shadow:0 1px 0 rgba(255,255,255,.4) inset,0 8px 18px -10px rgba(12,110,107,.55);
  transition:background .15s var(--ease),transform .12s var(--ease),box-shadow .15s var(--ease);
}
button.primary:hover,a.primary:hover{
  background:var(--accent-press);text-decoration:none;
  transform:translateY(-1px);
  box-shadow:0 1px 0 rgba(255,255,255,.4) inset,0 10px 22px -10px rgba(12,110,107,.65);
}
button.primary:active,a.primary:active{transform:translateY(0) scale(.982);box-shadow:var(--shadow-press)}
button.primary:focus-visible,a.primary:focus-visible{outline:none;box-shadow:var(--ring)}
button.primary[disabled]{opacity:.68;cursor:progress}

.is-busy{position:relative;pointer-events:none}
.is-busy::after{
  content:"";width:18px;height:18px;margin-left:8px;border-radius:50%;
  border:2.5px solid currentColor;border-right-color:transparent;animation:spin .7s linear infinite;
}
@keyframes spin{to{transform:rotate(360deg)}}

.actions{display:flex;gap:10px;align-items:stretch;margin-top:26px}
.actions .primary{margin-top:0;flex:1;width:auto}
.btn-2{
  flex:0 0 auto;display:inline-flex;align-items:center;justify-content:center;gap:7px;
  min-height:52px;padding:13px 16px;border:1px solid var(--line-strong);border-radius:14px;
  background:var(--surface);color:var(--text-soft);
  font:inherit;font-size:.92rem;font-weight:650;text-decoration:none;cursor:pointer;
  transition:background .15s var(--ease),border-color .15s var(--ease),color .15s var(--ease),transform .12s var(--ease);
}
.btn-2:hover{background:var(--accent-soft);border-color:var(--accent-ink);color:var(--accent-ink);text-decoration:none}
.btn-2:active{transform:scale(.982)}
.btn-2:focus-visible{outline:none;box-shadow:var(--ring)}
.btn-2 svg{width:16px;height:16px;flex:0 0 auto}
@media (max-width:380px){.btn-2 span{display:none}}

.head{position:relative;text-align:center;margin-bottom:16px}
.head h1{margin:0 0 6px}
.head .sub{margin:0}
.head .btn-2{position:absolute;left:0;top:-4px;width:44px;height:44px;min-height:0;padding:0;border-radius:50%}

.ghost{
  width:100%;margin-top:10px;padding:11px 14px;min-height:46px;font-size:.92rem;font-weight:650;
  background:transparent;color:var(--accent-ink);border:1.5px dashed var(--line-strong);
  border-radius:12px;cursor:pointer;font-family:inherit;
  display:inline-flex;align-items:center;justify-content:center;gap:6px;
  transition:border-color .15s var(--ease),background .15s var(--ease),transform .12s var(--ease);
}
.ghost:hover{border-color:var(--accent-ink);background:var(--accent-soft)}
.ghost:active{transform:scale(.985)}

/* ---------- Alerts & callouts ---------- */
.err{
  background:var(--danger-soft);border:1px solid var(--danger-line);color:var(--danger-ink);
  padding:12px 14px 12px 42px;border-radius:12px;margin-bottom:18px;font-size:.9rem;line-height:1.45;
  position:relative;animation:vsShake .32s var(--ease) both;
}
.err::before{
  content:"";position:absolute;left:14px;top:13px;width:18px;height:18px;
  background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23b91c1c' stroke-width='2.2' stroke-linecap='round'%3E%3Ccircle cx='12' cy='12' r='9.5'/%3E%3Cpath d='M12 7.5v5.5M12 16.5v.01'/%3E%3C/svg%3E") no-repeat center/contain;
}
.err ul{margin:0;padding-left:0;list-style:none}
.err li + li{margin-top:4px}
.err:focus{outline:2px solid var(--danger-ink);outline-offset:2px}
@keyframes vsShake{
  0%{opacity:0;transform:translateY(-4px)}
  40%{opacity:1;transform:translateX(-3px)}
  70%{transform:translateX(2px)}
  100%{transform:translateX(0)}
}

.status{
  background:var(--ok-soft);border:1px solid var(--ok-line);color:var(--ok-ink);
  padding:12px 14px;border-radius:12px;margin-bottom:18px;font-size:.9rem;font-weight:600;line-height:1.45;
}
.callout{
  margin-top:16px;padding:12px 14px;border-radius:12px;
  background:var(--surface-soft);border:1px solid var(--line);
  color:var(--text-soft);font-size:.86rem;line-height:1.5;text-align:center;
}

/* ---------- Card-type choices ---------- */
.choice{
  display:flex;align-items:stretch;margin-top:12px;overflow:hidden;
  border:1px solid #dfe3ea;border-radius:16px;background:var(--surface);
  transition:border-color .16s var(--ease),box-shadow .16s var(--ease),transform .14s var(--ease);
}
.choice:hover,.choice.now{border-color:var(--accent-ink);box-shadow:0 10px 22px -14px rgba(12,26,29,.22)}
.choice:has(.choice-go:active){transform:scale(.988)}
.choice-go{
  flex:1;min-width:0;display:flex;align-items:center;gap:14px;padding:16px;min-height:78px;
  color:var(--text);text-decoration:none;font-weight:500;
}
.choice-go:hover{text-decoration:none;background:rgba(234,251,250,.45)}
.choice-go:focus-visible{outline:2px solid var(--accent-ink);outline-offset:-2px;border-radius:15px}
.choice-ico{
  flex:0 0 auto;width:46px;height:46px;border-radius:13px;display:grid;place-items:center;
  background:var(--accent-soft);color:var(--accent-ink);box-shadow:inset 0 0 0 1px rgba(12,110,107,.14);
  transition:transform .16s var(--ease),background .16s var(--ease);
}
.choice:hover .choice-ico{transform:scale(1.04)}
.choice-ico svg{width:23px;height:23px}
.choice .ct{display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-weight:700;font-size:1.02rem;margin-bottom:3px;color:var(--text)}
.choice .cd{display:block;color:var(--muted);font-size:.88rem;line-height:1.45;font-weight:450}
.choice .arrow{margin-left:auto;color:var(--muted);flex:0 0 auto;transition:transform .16s var(--ease),color .16s var(--ease)}
.choice:hover .arrow{transform:translateX(3px);color:var(--accent-ink)}
.badge{
  display:inline-flex;align-items:center;font-size:.68rem;font-weight:750;letter-spacing:.04em;text-transform:uppercase;
  color:var(--on-accent);background:var(--accent);border-radius:999px;padding:3px 8px;line-height:1.2;
}
.now-badge{
  margin-left:auto;flex:0 0 auto;font-size:.72rem;font-weight:700;color:var(--accent-ink);
  background:var(--accent-soft);border:1px solid var(--accent-line);border-radius:999px;padding:3px 10px;
}
.eye{
  flex:0 0 auto;width:72px;min-height:44px;display:flex;flex-direction:column;align-items:center;
  justify-content:center;gap:4px;border:0;border-left:1px solid #eceef2;
  background:var(--surface);color:var(--accent-ink);cursor:pointer;
  font:inherit;font-size:.75rem;font-weight:650;
  transition:background .15s var(--ease),color .15s var(--ease);
}
.eye:hover{background:var(--accent-soft)}
.eye:focus-visible{outline:2px solid var(--accent-ink);outline-offset:-2px}
.eye svg{width:19px;height:19px}

/* ---------- Celebration / Success emblem ---------- */
.celebrate{
  position:relative;width:84px;height:84px;margin:2px auto 16px;display:grid;place-items:center;
}
.celebrate::before{
  content:"";position:absolute;inset:0;border-radius:50%;
  border:2px solid rgba(15,107,46,.22);
  animation:vsHalo 1.1s .2s var(--ease) both;
}
.ok{
  position:relative;z-index:1;width:68px;height:68px;margin:0 auto;border-radius:50%;
  display:grid;place-items:center;background:var(--ok-soft);color:var(--ok-ink);font-size:0;
  box-shadow:0 0 0 8px rgba(228,248,236,.65);
  animation:vsOkPop .48s var(--ease) both;
}
.card > .ok{margin:2px auto 16px}
.ok svg{width:34px;height:34px}
.ok svg path{stroke-dasharray:34;stroke-dashoffset:34;animation:draw .48s .22s var(--ease) forwards}
.sparks{position:absolute;inset:0;pointer-events:none}
.sparks i{
  position:absolute;left:50%;top:50%;width:7px;height:7px;margin:-3.5px;border-radius:50%;
  opacity:0;animation:vsSpark .85s .24s var(--ease) both;
}
.sparks i:nth-child(1){background:#4fdbd7;--tx:0px;--ty:-48px}
.sparks i:nth-child(2){background:#0f6b2e;--tx:36px;--ty:-34px;width:6px;height:6px;animation-delay:.28s}
.sparks i:nth-child(3){background:#f59e0b;--tx:48px;--ty:2px;border-radius:2px;animation-delay:.3s}
.sparks i:nth-child(4){background:#0c6e6b;--tx:32px;--ty:38px;width:6px;height:6px;animation-delay:.33s}
.sparks i:nth-child(5){background:#4fdbd7;--tx:-36px;--ty:-32px;border-radius:2px;animation-delay:.27s}
.sparks i:nth-child(6){background:#16a34a;--tx:-48px;--ty:4px;width:6px;height:6px;animation-delay:.31s}
.sparks i:nth-child(7){background:#f59e0b;--tx:-32px;--ty:38px;animation-delay:.34s}
.sparks i:nth-child(8){background:#0c6e6b;--tx:0px;--ty:48px;width:5px;height:5px;animation-delay:.36s}

@keyframes draw{to{stroke-dashoffset:0}}
@keyframes vsOkPop{
  0%{opacity:0;transform:scale(.68)}
  70%{opacity:1;transform:scale(1.06)}
  100%{opacity:1;transform:scale(1)}
}
@keyframes vsHalo{
  0%{opacity:.9;transform:scale(.75)}
  100%{opacity:0;transform:scale(1.45)}
}
@keyframes vsSpark{
  0%{opacity:0;transform:translate(0,0) scale(.4)}
  25%{opacity:1}
  100%{opacity:0;transform:translate(var(--tx),var(--ty)) scale(1.05)}
}

/* ---------- Utility icon circle (phone, email, not-ready, 404) ---------- */
.hero-icon{
  width:56px;height:56px;margin:0 auto 14px;border-radius:16px;
  display:grid;place-items:center;background:var(--accent-soft);color:var(--accent-ink);
  border:1px solid var(--accent-line);
}
.hero-icon svg{width:26px;height:26px}
.hero-icon--muted{background:var(--surface-soft);color:var(--muted);border-color:var(--line)}

/* ---------- Live URL bar ---------- */
.live-url{
  display:flex;align-items:center;gap:8px;padding:6px 6px 6px 14px;
  border:1px solid var(--line);border-radius:12px;background:var(--surface-soft);
}
.live-url .dot{
  width:8px;height:8px;border-radius:50%;background:#16a34a;
  box-shadow:0 0 0 3px rgba(22,163,74,.2);flex:0 0 auto;
  animation:vsPulse 2.4s ease-in-out infinite;
}
@keyframes vsPulse{
  0%,100%{box-shadow:0 0 0 3px rgba(22,163,74,.2)}
  50%{box-shadow:0 0 0 6px rgba(22,163,74,.08)}
}
.live-url span{
  flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  font-size:.9rem;font-weight:550;color:var(--text-soft);font-variant-numeric:tabular-nums;
}
.live-url button{
  flex:0 0 auto;min-height:38px;padding:6px 13px;border:1px solid var(--line-strong);border-radius:9px;
  background:var(--surface);font:inherit;font-size:.82rem;font-weight:650;color:var(--text);cursor:pointer;
  transition:border-color .15s var(--ease),color .15s var(--ease),background .15s var(--ease);
}
.live-url button:hover{border-color:var(--accent-ink);color:var(--accent-ink);background:var(--accent-soft)}

/* ---------- Card ID & footer ---------- */
.cardid{
  display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;
  margin:22px 0 0;color:var(--muted);font-size:.82rem;line-height:1.4;text-align:center;
}
code{
  background:#f3f5f8;border:1px solid var(--line);padding:3px 8px;border-radius:6px;
  font-size:.86em;word-break:break-all;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;color:var(--text);
}
.cardid code{font-size:.85rem;letter-spacing:.05em;padding:4px 9px;border-radius:7px}
.copy-id{
  display:inline-flex;align-items:center;gap:5px;min-height:34px;padding:4px 10px;border-radius:8px;
  border:1px solid var(--line-strong);background:var(--surface);color:var(--text-soft);
  font:inherit;font-size:.78rem;font-weight:650;cursor:pointer;
  transition:border-color .15s var(--ease),color .15s var(--ease),background .15s var(--ease);
}
.copy-id:hover{border-color:var(--accent-ink);color:var(--accent-ink);background:var(--accent-soft)}
.copy-id svg{width:13px;height:13px}

.foot{text-align:center;color:var(--muted);font-size:.8rem;margin-top:20px}
.site-foot{
  display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:6px 12px;
  margin-top:22px;color:var(--muted);font-size:.8rem;text-align:center;
}
.site-foot-badge{display:inline-flex;align-items:center;gap:5px}
.site-foot svg{width:13px;height:13px;flex:0 0 auto;color:var(--accent-ink)}
.site-foot a{color:var(--muted);font-weight:600}
.site-foot a:hover{color:var(--accent-ink)}

/* ---------- Link rows ---------- */
.linkrow{
  display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;
  border:1px solid var(--line);border-radius:12px;padding:11px;background:var(--surface);
  transition:border-color .15s var(--ease);
}
.linkrow:focus-within{border-color:var(--accent-line)}
.linkrow .t{flex:1 1 32%;min-width:120px}
.linkrow input{flex:1 1 52%;min-width:0}
.linkrow select{flex:1 1 100%;font-size:.95rem;padding:10px 38px 10px 12px;color:var(--text-soft)}
.remove-link{
  flex:0 0 auto;width:46px;align-self:stretch;min-height:46px;
  display:inline-flex;align-items:center;justify-content:center;
  border:1px solid var(--danger-line);border-radius:10px;cursor:pointer;
  background:var(--surface);color:var(--danger-ink);font-size:1.15rem;line-height:1;
  font-family:inherit;transition:background .12s ease,border-color .12s ease;
}
.remove-link:hover{background:var(--danger-soft);border-color:var(--danger-ink)}
.remove-link:focus-visible{outline:2px solid var(--danger-ink);outline-offset:2px}
@media (max-width:560px){.linkrow .t{flex-basis:100%}}

/* ---------- Form sections ---------- */
.form-section{margin-top:26px;padding-top:22px;border-top:1px solid #eef0f4}
.form-section:first-child{margin-top:4px;padding-top:0;border-top:0}
.form-section > h2{font-size:1rem;font-weight:700;margin:0;letter-spacing:-.01em;color:var(--text)}
.form-section > .section-sub{color:var(--muted);font-size:.86rem;margin:4px 0 0;line-height:1.48}

/* ---------- Phone preview ---------- */
.pv-modal{border:0;background:transparent;padding:0;max-width:94vw;overflow:visible}
.pv-modal::backdrop{background:rgba(12,26,29,.62);backdrop-filter:blur(4px)}
.pv-box{background:var(--surface);border-radius:18px;padding:18px;box-shadow:0 24px 54px rgba(12,26,29,.32);animation:vsCardEnter .24s var(--ease) both}
.pv-title{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:0 0 13px;font-size:.92rem;font-weight:700}
.pv-close,.pv-hide{
  min-height:36px;padding:7px 13px;border:1px solid var(--line-strong);background:var(--surface);
  border-radius:10px;font:inherit;font-size:.82rem;font-weight:650;cursor:pointer;color:var(--text-soft);
  transition:background .15s var(--ease),border-color .15s var(--ease),color .15s var(--ease);
}
.pv-close:hover,.pv-hide:hover{background:var(--accent-soft);border-color:var(--accent-ink);color:var(--accent-ink)}
.pv-note{color:var(--muted);font-size:.78rem;text-align:center;margin:12px 0 0;line-height:1.45}
.pv-phone{
  width:250px;max-width:100%;margin:0 auto;overflow:hidden;background:var(--bg);
  border:8px solid #1a222c;border-radius:34px;
  box-shadow:0 22px 44px -18px rgba(12,26,29,.34),0 2px 6px rgba(12,26,29,.08);
}
.pv-bezel{height:17px;background:#1a222c;position:relative}
.pv-bezel::after{content:"";position:absolute;left:50%;top:5px;transform:translateX(-50%);
  width:44px;height:5px;border-radius:999px;background:#394350}
.pv-screen{height:355px;overflow-y:auto;padding:14px 12px;background:var(--bg);color:var(--text);font-size:12px;line-height:1.45}
.pv-head{text-align:center;margin-bottom:12px}
.pv-ava{width:52px;height:52px;border-radius:50%;background:var(--line) center/cover no-repeat;
  border:1px solid var(--line);display:block;margin:0 auto 8px}
.pv-name{font-size:13px;font-weight:650;margin:0;overflow-wrap:anywhere}
.pv-sub{color:#596270;font-size:11px;margin:3px 0 0;overflow-wrap:anywhere}
.pv-eyebrow{font-size:9.5px;letter-spacing:.09em;text-transform:uppercase;color:#596270;text-align:center;margin:0 0 3px}
.pv-big{font-size:16px;font-weight:650;text-align:center;margin:0 0 14px;overflow-wrap:anywhere}
.pv-link{
  display:flex;align-items:center;justify-content:center;gap:7px;min-height:36px;
  padding:8px 10px;margin-bottom:7px;background:#fff;border:1px solid #d7dbe0;
  border-radius:10px;font-weight:550;font-size:11.5px;text-align:center;overflow-wrap:anywhere;
}
.pv-link .pv-ic{display:inline-flex;flex:0 0 auto;color:#20262e}
.pv-link .pv-ic svg{width:14px;height:14px;fill:currentColor;display:block}
.pv-link .pv-ic svg[fill="none"]{fill:none}
.pv-primary{background:var(--accent);border-color:var(--accent);color:var(--on-accent)}
.pv-primary .pv-ic{color:var(--on-accent)}
.pv-row{display:flex;gap:7px}
.pv-row .pv-link{flex:1}
.pv-panel{background:#fff;border:1px solid var(--line);border-radius:10px;padding:0 10px;margin-bottom:8px}
.pv-f{display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px solid var(--line);font-size:11px}
.pv-panel .pv-f:last-child{border-bottom:0}
.pv-f .pv-k{color:#596270;flex:0 0 auto}
.pv-f .pv-v{text-align:right;overflow-wrap:anywhere}
.pv-empty{color:#6b7280;text-align:center;font-size:11px;padding:26px 10px;line-height:1.6}
.pv-cover{height:54px;margin:-14px -12px 10px;background:#cbd5e1 center/cover no-repeat;filter:blur(7px) saturate(1.15);opacity:.9}
.pv-cover-photo{filter:none;opacity:1;height:auto;aspect-ratio:4/1}
.pv-screen.pv-paged{background:var(--pv-page);transition:background-color .2s ease}
.pv-paged .pv-name{color:var(--pv-ink)}
.pv-paged .pv-sub{color:var(--pv-ink-dim)}
.pv-paged .pv-ava{border-color:rgba(255,255,255,.5)}

/* ---------- Setup two-column layout with live preview ---------- */
.setup{display:grid;gap:14px}
.pv-bar{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px}
.pv-lbl{font-size:.82rem;font-weight:650;color:var(--text-soft)}
.pv-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#16a34a;margin-right:7px;vertical-align:1px;box-shadow:0 0 0 3px rgba(22,163,74,.18)}
.pv-side[data-collapsed="1"] .pv-phone{display:none}

@media (max-width:899px){
  .setup{grid-template-columns:minmax(0,1fr)}
  .setup-main{min-width:0}
  .pv-side{
    position:sticky;top:0;z-index:20;margin:0 -16px 12px;padding:8px 16px;
    background:rgba(250,250,254,.9);backdrop-filter:saturate(1.6) blur(14px);-webkit-backdrop-filter:saturate(1.6) blur(14px);
    box-shadow:0 1px 0 rgba(12,26,29,.07);
  }
  .pv-side .pv-bar{margin:0;min-height:44px}
  .pv-lbl{font-size:.9rem;font-weight:650;color:var(--text)}
  .pv-lbl-long{display:none}
  .pv-hide{min-height:40px;padding:8px 16px;border-radius:999px;background:var(--on-accent);color:#fff;border-color:var(--on-accent);font-size:.85rem}
  .pv-hide:hover{background:#12444d;border-color:#12444d;color:#fff}
  .pv-side[data-collapsed="0"]{
    position:fixed;inset:0;margin:0;z-index:60;display:flex;flex-direction:column;
    padding:calc(10px + env(safe-area-inset-top)) 16px calc(18px + env(safe-area-inset-bottom));
    background:rgba(12,26,29,.58);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);animation:pvIn .22s var(--ease);
  }
  .pv-side[data-collapsed="0"] .pv-bar{background:var(--surface);border-radius:16px;padding:6px 6px 6px 14px;margin-bottom:14px}
  .pv-side[data-collapsed="0"] .pv-lbl-long{display:inline}
  .pv-side[data-collapsed="0"] .pv-phone{flex:1;display:flex;flex-direction:column;width:min(330px,100%);max-height:720px;margin:0 auto;border-width:9px;border-radius:40px}
  .pv-side[data-collapsed="0"] .pv-screen{flex:1;height:auto;padding:16px 14px;font-size:13px}
  html.pv-open,html.pv-open body{overflow:hidden}
  @keyframes pvIn{from{opacity:0}to{opacity:1}}
}

@media (min-width:900px){
  .wrap.wide{max-width:920px}
  .setup{grid-template-columns:minmax(0,1fr) 296px;align-items:start;gap:24px}
  .setup .setup-main{order:1;min-width:0}
  .setup .pv-side{
    order:2;position:sticky;top:24px;
    background:var(--surface);border:1px solid #eaedf2;border-radius:var(--radius);
    padding:16px 15px 18px;box-shadow:var(--shadow-card);
    animation:vsFadeIn .42s .08s var(--ease) backwards;
  }
}
@keyframes vsFadeIn{from{opacity:0}to{opacity:1}}

/* ---------- Photo pickers ---------- */
.picker{
  position:relative;display:flex;align-items:center;gap:14px;padding:12px 14px;
  border:1.5px dashed #c8cfd9;border-radius:14px;background:var(--surface-soft);
  transition:border-color .15s var(--ease),background .15s var(--ease);
}
.picker:hover,.picker:focus-within{border-color:var(--accent-ink);background:var(--accent-soft)}
.picker:focus-within{box-shadow:var(--ring)}
.picker input[type=file]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;margin:0;padding:0;border:0}
.picker-thumb{
  flex:0 0 auto;width:56px;height:56px;border-radius:50%;background:#e9edf2 center/cover no-repeat;
  display:grid;place-items:center;color:var(--muted);box-shadow:inset 0 0 0 1px rgba(12,26,29,.08);
}
.picker--wide .picker-thumb{width:84px;height:48px;border-radius:10px}
.picker-thumb svg{width:22px;height:22px}
.picker-thumb.has-img svg{display:none}
.picker-text{flex:1;min-width:0}
.picker-title{display:block;font-weight:650;font-size:.95rem;color:var(--text)}
.picker-sub{display:block;font-size:.81rem;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.picker-btn{
  flex:0 0 auto;padding:8px 14px;border-radius:999px;background:var(--surface);
  border:1px solid var(--line-strong);font-size:.82rem;font-weight:650;color:var(--text);
}

/* ---------- Mobile polish (<= 599px) ---------- */
@media (max-width:599px){
  body{padding:14px 12px calc(28px + env(safe-area-inset-bottom))}
  .pv-side{margin:0 -12px 12px;padding:8px 12px}
  .topbar{margin-bottom:12px}
  .brandbar small{display:none}
  .card{padding:22px 16px 18px;border-radius:18px}
  .wrap.wide .card{padding-top:20px}
  h1{font-size:1.38rem}
  .sub{font-size:.92rem}
  .steps{gap:6px;margin-bottom:20px;font-size:.71rem}
  .steps li > span:last-child{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .steps .done > span:last-child::before{width:10px;height:10px;margin-right:3px}
  .setup .actions{
    position:sticky;bottom:0;z-index:15;margin:22px -16px -18px;padding:12px 16px calc(12px + env(safe-area-inset-bottom));
    background:rgba(255,255,255,.92);backdrop-filter:saturate(1.6) blur(14px);-webkit-backdrop-filter:saturate(1.6) blur(14px);
    border-top:1px solid #eef0f3;border-radius:0 0 18px 18px;
  }
  .setup .actions + .cardid,.setup form + .cardid{margin-top:26px}
  .choice-go{padding:14px 12px;gap:12px}
  .choice-ico{width:42px;height:42px;border-radius:12px}
  .choice .ct{font-size:.98rem;gap:6px}
  .badge{font-size:.62rem;padding:2px 7px}
  .eye{width:62px;font-size:.72rem}
  .linkrow{padding:10px;gap:8px;border-radius:14px;background:var(--surface-soft)}
  .linkrow .t{order:1;flex:1 1 0;min-width:0}
  .linkrow .remove-link{order:2;width:50px;min-height:50px;align-self:auto;border-radius:12px}
  .linkrow input[type=url]{order:3;flex:1 1 100%}
  .linkrow select{order:4;flex:1 1 100%;min-height:46px;padding-top:10px;padding-bottom:10px;color:var(--text-soft)}
  .linkrow:not(:has(.remove-link)) .t{flex-basis:100%}
  label{margin-top:16px}
  .form-section{margin-top:22px;padding-top:20px}
  .picker{gap:12px;padding:10px 12px}
  .picker-thumb{width:48px;height:48px}
  .picker--wide .picker-thumb{width:64px;height:40px}
  .picker-btn{padding:7px 11px;font-size:.78rem}
}

/* ---------- Desktop polish (>= 1000px) ---------- */
@media (min-width:1000px){
  body{padding:44px 24px}
  .wrap{max-width:480px}
  .wrap.wide{max-width:1040px}
  .card{padding:36px 34px 30px}
  h1{font-size:1.62rem}
  .sub{font-size:.96rem}
  .choice-go{padding:18px}
  .choice .ct{font-size:1.03rem}
  .choice .cd{font-size:.89rem}
  .setup{grid-template-columns:minmax(0,1fr) 326px;gap:30px}
  .pv-phone{width:280px}
  .pv-screen{height:420px}
  .linkrow{flex-wrap:nowrap}
  .linkrow .t{flex:0 0 165px;min-width:0}
  .linkrow input[type=url]{flex:1 1 auto;min-width:0}
  .linkrow select{flex:0 0 175px;order:2}
  .linkrow .remove-link{order:3}
}

/* ---------- Reduced motion ---------- */
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{
    animation-duration:.01ms!important;animation-iteration-count:1!important;
    animation-delay:0ms!important;transition-duration:.01ms!important;
  }
  .ok svg path{stroke-dashoffset:0}
  .sparks,.celebrate::before{display:none}
  .steps .now .bar::after{transform:scaleX(1)}
}
</style>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<div class="wrap @yield('wrapclass')">
  <header class="topbar @hasSection('topbar_back') has-back @endif">
    <a class="brandbar" href="{{ url('/') }}" aria-label="ViteSEO NFC Cards home">
      <svg viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="#4fdbd7"/><path d="M12 13l8 15 8-15" fill="none" stroke="#0a2e34" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <span>ViteSEO</span><small>NFC Cards</small>
    </a>
    @yield('topbar_back')
  </header>

  <main id="main-content" tabindex="-1">
    @yield('body')
  </main>

  <footer class="site-foot">
    <span class="site-foot-badge">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/></svg>
      Secured by ViteSEO
    </span>
    <span aria-hidden="true">·</span>
    <a href="{{ url('/') }}">Home</a>
  </footer>
</div>
<span class="sr-only" id="vs-live" aria-live="polite" aria-atomic="true"></span>
@include('partials.setup-behaviour')
</body>
</html>
