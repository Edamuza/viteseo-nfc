<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
{{-- Card pages stay noindex: they are personal setup/redirect endpoints and
     thin duplicates in search. Only the home page overrides this. --}}
<meta name="robots" content="@yield('robots', 'noindex, nofollow')">
<meta name="color-scheme" content="light">
<title>@yield('title', 'Card Setup')</title>
@include('partials.exo2')
@yield('head')
<style>
/* Public setup pages: light, mobile-first, deliberately plain.
   No admin navigation or admin actions are ever rendered here. */
/* The ViteSEO palette, same tokens as the platform and the admin. The teal is
   a fill and never text: --on-accent is the ink that goes ON it, --accent-ink
   is the same teal darkened for anything that has to BE teal and readable. */
:root{
  --bg:#fafafe; --surface:#ffffff; --text:#111827; --text-soft:#374151;
  --muted:#6b7280; --line:#e5e7ea; --line-strong:#d3d7de;
  --accent:#4fdbd7; --on-accent:#19414b; --accent-ink:#0e7d79;
  --accent-soft:#eafbfa; --accent-press:#3ccfcb;
  --ok-ink:#0f7a33; --ok-soft:#e4f8ec; --ok-line:#a9e6bf;
  --danger:#f34444; --danger-ink:#c02626; --danger-soft:#fde7e7; --danger-line:#f7b4b4;
  --radius:14px; --radius-ctl:10px;

  /* The Style Guide's type scale, same steps as the platform and the admin.
     An owner screen is a CARD, so its title takes the card-title step (h2)
     rather than the 37px page title, which would outweigh the card it sits
     in on a phone. */
  --t-h1:2.3125rem; --t-h2:1.6875rem; --t-h3:1.3125rem;
  --t-body:1.1875rem; --t-table:1rem; --t-caption:.9375rem; --t-label:.8125rem;
}
*{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
a{color:var(--accent-ink);text-decoration:none;font-weight:550}
a:hover{text-decoration:underline}
a:focus-visible{outline:2px solid var(--accent);outline-offset:2px;border-radius:4px}
body{
  margin:0; background:var(--bg); color:var(--text);
  font:var(--t-table)/1.55 "Exo 2",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  -webkit-font-smoothing:antialiased;
  padding:32px 16px calc(48px + env(safe-area-inset-bottom));
  min-height:100dvh; display:flex;
}
/* margin:auto on a flex child centres it in both directions and, unlike
   justify-content, never clips the top when the content outgrows the screen.
   Without it a short screen - the PIN, the chooser, the done page - sat
   pinned to the top of a desktop monitor with everything else empty. */
.wrap{width:100%;max-width:430px;margin:auto}
.card{
  background:var(--surface); border:1px solid var(--line); border-radius:var(--radius);
  padding:26px 22px; box-shadow:0 1px 3px rgba(16,24,40,.06);
}
h1{font-size:var(--t-h2);line-height:1.2;font-weight:700;margin:0 0 8px;letter-spacing:-.02em}
.sub{color:var(--muted);font-size:var(--t-caption);margin:0 0 20px;line-height:1.4}
label{display:block;font-weight:500;font-size:.875rem;margin:16px 0 6px;color:var(--text-soft)}
label .opt{font-weight:400;color:var(--muted)}
/* Every text-entry type this side actually renders, not a list that grew by
   accident: an input left off it falls back to the browser's own control and
   sits in the form looking like it belongs to a different site - which is
   exactly what the email field did. */
input[type=text],input[type=url],input[type=tel],input[type=email],
input[type=search],input[type=number],input[type=password],select{
  width:100%;padding:12px 13px;font-size:var(--t-table);border:1px solid var(--line-strong);
  border-radius:var(--radius-ctl);background:var(--surface);color:var(--text);font-family:inherit;
}
input::placeholder{color:#9aa1ac}
input:focus,select:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft)}
.pin{letter-spacing:.34em;text-align:center;font-size:1.15rem;font-family:ui-monospace,SFMono-Regular,Menlo,monospace}
button.primary,a.primary{
  display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;
  width:100%;margin-top:22px;padding:13px;font-size:var(--t-table);font-weight:600;
  border:0;border-radius:var(--radius-ctl);background:var(--accent);color:var(--on-accent);cursor:pointer;
  min-height:46px;font-family:inherit;text-decoration:none;
}
button.primary:hover,a.primary:hover{background:var(--accent-press)}
button.primary:focus-visible,a.primary:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
/* ---------- Actions ----------
   The way out sits BESIDE the thing you came to do. Every owner screen used
   to spend a whole line on a lone "← Back to my card" underneath its form. */
.actions{display:flex;gap:10px;align-items:stretch;margin-top:22px}
.actions .primary{margin-top:0;flex:1;width:auto}
.btn-2{
  flex:0 0 auto;display:inline-flex;align-items:center;justify-content:center;gap:7px;
  min-height:46px;padding:13px 15px;border:1px solid var(--line-strong);border-radius:9px;
  background:var(--surface);color:var(--text-soft);
  font:inherit;font-size:.875rem;font-weight:600;text-decoration:none;cursor:pointer;
}
.btn-2:hover{background:var(--accent-soft);border-color:var(--accent);color:var(--accent-ink);text-decoration:none}
.btn-2:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.btn-2 svg{width:16px;height:16px;flex:0 0 auto}
/* Narrow phones: the arrow alone, so the real action keeps the width. */
@media (max-width:380px){.btn-2 span{display:none}}

/* A page whose main action is not a form button carries its exit in the
   heading instead, where it costs no line at all. */
.head{position:relative;text-align:center;margin-bottom:16px}
.head h1{margin:0 0 6px}
.head .sub{margin:0}
.head .btn-2{position:absolute;left:0;top:-2px;width:38px;height:38px;min-height:0;padding:0;border-radius:50%}

/* Headings speak to the whole screen, so they sit in the middle of it; the
   fields below stay left-aligned, where they are read. */
.card > h1,.card > .sub{text-align:center}

.ghost{
  width:100%;margin-top:10px;padding:10px;font-size:.88rem;font-weight:550;
  background:transparent;color:var(--accent-ink);border:1px dashed var(--line-strong);
  border-radius:9px;cursor:pointer;font-family:inherit;
}
.ghost:hover{border-color:var(--accent);background:var(--accent-soft)}
.err{
  background:var(--danger-soft);border:1px solid var(--danger-line);color:var(--danger);
  padding:11px 13px;border-radius:9px;margin-bottom:18px;font-size:.87rem;
}
.err ul{margin:0;padding-left:18px}
.foot{text-align:center;color:var(--muted);font-size:var(--t-label);margin-top:20px}
.cardid{text-align:center;color:var(--muted);font-size:var(--t-caption);margin:16px 0 0;line-height:1.4}
.cardid code{font-size:.95em}
/* One link = one grouped card: label + URL (+ remove) on the first line, the
   logo dropdown on its own line below. Loose bare fields read as separate
   questions; the border is what makes the three of them one link. */
.linkrow{
  display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;
  border:1px solid var(--line);border-radius:11px;padding:11px;
  background:var(--surface);
}
.linkrow .t{flex:1 1 32%;min-width:120px}
.linkrow input{flex:1 1 52%;min-width:0}
.linkrow select{flex:1 1 100%;font-size:.9rem;padding:9px 11px;color:var(--text-soft)}
@media (max-width:560px){
  /* Narrow phones: the label takes the whole first line so the URL is never
     squeezed beside it. */
  .linkrow .t{flex-basis:100%}
}
.ok{font-size:2.2rem;text-align:center;margin:2px 0 10px;color:var(--ok-ink)}
code{background:#f9fafb;border:1px solid var(--line);padding:2px 7px;border-radius:5px;
 font-size:.85em;word-break:break-all;font-family:ui-monospace,SFMono-Regular,Menlo,monospace}

/* ---------- Setup progress ----------
   Three steps, one question per screen. Owners were abandoning a single page
   that asked for a PIN, a new PIN and every detail at once; the bar is what
   tells them how much is left. */
.steps{display:flex;gap:7px;list-style:none;margin:0 0 20px;padding:0;
 font-size:var(--t-label);line-height:1.3;font-weight:700;text-transform:uppercase;
 letter-spacing:.04em;color:var(--muted)}
.steps li{flex:1;display:flex;flex-direction:column;gap:6px;line-height:1.3}
.steps .bar{height:4px;border-radius:999px;background:var(--line)}
.steps .done .bar,.steps .now .bar{background:var(--accent)}
.steps .now{color:var(--accent-ink)}

/* ---------- Card-type choices (chooser + manage page) ---------- */
.choice{
  display:flex;align-items:stretch;margin-top:10px;overflow:hidden;
  border:1px solid var(--line-strong);border-radius:12px;background:var(--surface);
  transition:border-color .12s ease;
}
.choice:hover,.choice.now{border-color:var(--accent)}
.choice-go{
  flex:1;min-width:0;display:flex;align-items:center;gap:12px;padding:15px;
  color:var(--text);text-decoration:none;font-weight:500;
}
.choice-go:hover{text-decoration:none;background:var(--accent-soft)}
.choice .ct{display:block;font-weight:600;font-size:var(--t-table);margin-bottom:3px}
.choice .cd{display:block;color:var(--muted);font-size:var(--t-caption);line-height:1.4;font-weight:400}
.choice .arrow{margin-left:auto;color:var(--muted);flex:0 0 auto}
.now-badge{
  margin-left:auto;flex:0 0 auto;font-size:.72rem;font-weight:600;color:var(--accent-ink);
  background:var(--accent-soft);border:1px solid var(--accent);border-radius:999px;padding:3px 10px;
}
/* The eye sits BESIDE the link, never inside it: an <a> may not contain a
   <button>, and the two do different things - one previews, one commits. */
.eye{
  flex:0 0 auto;width:66px;display:flex;flex-direction:column;align-items:center;
  justify-content:center;gap:3px;border:0;border-left:1px solid var(--line);
  background:var(--surface);color:var(--accent-ink);cursor:pointer;
  font:inherit;font-size:.63rem;font-weight:600;
}
.eye:hover{background:var(--accent-soft)}
.eye:focus-visible{outline:2px solid var(--accent);outline-offset:-2px}
.eye svg{width:19px;height:19px}

/* ---------- Phone preview ----------
   A mock of the tapped page, not the page itself: it has to redraw on every
   keystroke, before anything is saved, so it is drawn from the same field
   values the form is about to submit. */
.pv-modal{border:0;background:transparent;padding:0;max-width:94vw;overflow:visible}
.pv-modal::backdrop{background:rgba(16,24,40,.6)}
.pv-box{background:var(--surface);border-radius:16px;padding:16px;box-shadow:0 20px 50px rgba(16,24,40,.3)}
.pv-title{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:0 0 13px;font-size:.9rem;font-weight:640}
.pv-close{border:1px solid var(--line-strong);background:var(--surface);border-radius:8px;
 padding:6px 11px;font:inherit;font-size:.8rem;cursor:pointer;color:var(--text-soft)}
.pv-close:hover{background:var(--accent-soft);border-color:var(--accent)}
.pv-note{color:var(--muted);font-size:.76rem;text-align:center;margin:11px 0 0;line-height:1.45}
.pv-phone{
  width:250px;max-width:100%;margin:0 auto;overflow:hidden;background:var(--bg);
  border:8px solid #1f2430;border-radius:28px;box-shadow:0 6px 18px rgba(16,24,40,.18);
}
.pv-bezel{height:17px;background:#1f2430;position:relative}
.pv-bezel::after{content:"";position:absolute;left:50%;top:5px;transform:translateX(-50%);
 width:44px;height:5px;border-radius:999px;background:#39404e}
.pv-screen{height:355px;overflow-y:auto;padding:14px 12px;background:var(--bg);color:var(--text);
 font-size:12px;line-height:1.45}
.pv-head{text-align:center;margin-bottom:12px}
/* Both the avatar and the blurred cover behind it are painted by setting
   background-image from JS, so the shorthand fixes size and position here. */
.pv-ava{width:52px;height:52px;border-radius:50%;background:var(--line) center/cover no-repeat;
 border:1px solid var(--line);display:block;margin:0 auto 8px}
.pv-name{font-size:13px;font-weight:650;margin:0;overflow-wrap:anywhere}
.pv-sub{color:#6b7280;font-size:11px;margin:3px 0 0;overflow-wrap:anywhere}
.pv-eyebrow{font-size:9.5px;letter-spacing:.09em;text-transform:uppercase;color:#6b7280;
 text-align:center;margin:0 0 3px}
.pv-big{font-size:16px;font-weight:650;text-align:center;margin:0 0 14px;overflow-wrap:anywhere}
.pv-link{
  display:flex;align-items:center;justify-content:center;gap:7px;min-height:36px;
  padding:8px 10px;margin-bottom:7px;background:#fff;border:1px solid #d7dbe0;
  border-radius:10px;font-weight:550;font-size:11.5px;text-align:center;overflow-wrap:anywhere;
}
.pv-link .pv-ic{display:inline-flex;flex:0 0 auto;color:#20262e}
.pv-link .pv-ic svg{width:14px;height:14px;fill:currentColor;display:block}
/* An outlined mark declares fill="none" and draws with its stroke; the
   blanket fill above would turn the globe and the Instagram square into
   solid blobs, so it is handed back to the attribute. */
.pv-link .pv-ic svg[fill="none"]{fill:none}
.pv-primary{background:var(--accent);border-color:var(--accent);color:var(--on-accent)}
.pv-primary .pv-ic{color:var(--on-accent)}
.pv-row{display:flex;gap:7px}
.pv-row .pv-link{flex:1}
.pv-panel{background:#fff;border:1px solid var(--line);border-radius:10px;padding:0 10px;margin-bottom:8px}
.pv-f{display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px solid var(--line);font-size:11px}
.pv-panel .pv-f:last-child{border-bottom:0}
.pv-f .pv-k{color:#6b7280;flex:0 0 auto}
.pv-f .pv-v{text-align:right;overflow-wrap:anywhere}
.pv-empty{color:#9aa1ac;text-align:center;font-size:11px;padding:26px 10px;line-height:1.6}
.pv-cover{height:54px;margin:-14px -12px 10px;background:#cbd5e1 center/cover no-repeat;
  filter:blur(7px) saturate(1.15);opacity:.9}
/* A real cover photo is its own subject, so the preview shows it clean instead
   of blurred, exactly as the live page will. */
.pv-cover-photo{filter:none;opacity:1;height:auto;aspect-ratio:4/1}
/* A profile preview painted in the page colour the owner chose. */
.pv-screen.pv-paged{background:var(--pv-page);transition:background-color .2s ease}
.pv-paged .pv-name{color:var(--pv-ink)}
.pv-paged .pv-sub{color:var(--pv-ink-dim)}
.pv-paged .pv-ava{border-color:rgba(255,255,255,.5)}

/* ---------- Details screen: form beside its live preview ---------- */
.setup{display:grid;gap:14px}
.pv-bar{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px}
.pv-lbl{font-size:.78rem;font-weight:600;color:var(--text-soft)}
.pv-hide{border:1px solid var(--line-strong);background:var(--surface);border-radius:8px;
 padding:5px 10px;font:inherit;font-size:.75rem;cursor:pointer;color:var(--text-soft)}
.pv-hide:hover{background:var(--accent-soft);border-color:var(--accent)}
.pv-side[data-collapsed="1"] .pv-phone{display:none}
@media (max-width:899px){
  /* On a phone the preview rides along at the top of the screen, small enough
     to leave room for the keyboard. */
  .pv-side{position:sticky;top:0;z-index:5;background:var(--bg);padding:8px 0 10px;
   box-shadow:0 7px 9px -9px rgba(16,24,40,.5)}
  .pv-side .pv-phone{width:180px;border-width:6px;border-radius:22px}
  .pv-side .pv-screen{height:196px;padding:11px 9px}
}
@media (min-width:900px){
  .wrap.wide{max-width:900px}
  .setup{grid-template-columns:minmax(0,1fr) 290px;align-items:start;gap:22px}
  .setup .setup-main{order:1;min-width:0}
  /* A panel of its own beside the form's panel. Bare on the page, the phone
     read as something that had come loose from the layout rather than as the
     other half of it. */
  .setup .pv-side{
    order:2;position:sticky;top:24px;
    background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);
    padding:15px 14px 18px;box-shadow:0 1px 3px rgba(16,24,40,.06);
  }
}

/* A laptop or a monitor. The column stays a column - a form 900px wide is
   harder to read, not easier - but it stops looking like a phone screenshot
   dropped onto a desktop: more padding, slightly larger type, and a preview
   big enough to actually judge. */
@media (min-width:1000px){
  body{padding:48px 24px}
  .wrap{max-width:470px}
  .wrap.wide{max-width:1020px}
  .card{padding:32px 30px}
  h1{font-size:1.34rem}
  .sub{font-size:.95rem}
  .choice-go{padding:17px}
  .choice .ct{font-size:1.02rem}
  .choice .cd{font-size:.87rem}
  .setup{grid-template-columns:minmax(0,1fr) 320px;gap:30px}
  .pv-phone{width:280px}
  .pv-screen{height:420px}
  /* Room for all three controls on one line, so a link reads as one thing
     rather than as a field with a dropdown parked underneath it. */
  .linkrow{flex-wrap:nowrap}
  .linkrow .t{flex:0 0 165px;min-width:0}
  .linkrow input[type=url]{flex:1 1 auto;min-width:0}
  .linkrow select{flex:0 0 175px;order:2}
  /* Remove goes last on one line. It sits next to the fields on a phone,
     where the dropdown is on its own line below and the end of the row is
     the end of the URL. */
  .linkrow .remove-link{order:3}
}

/* =====================================================================
   Premium layer (Dec 2026). Sits on top of everything above so every owner
   screen picks it up at once without its markup contract changing.

   What it follows, and why:
   - WCAG 2.2 AA: 4.5:1 text, visible focus, 44px targets (2.5.8), errors
     named in text and tied to their field, motion only when wanted.
   - Platform conventions people already trust (iOS / Material / Stripe-style
     onboarding): one primary action, 48-52px controls, 16px inputs so iOS
     never zooms, a pressed state, a busy state, and nothing that can be
     submitted twice.
   - The same palette: teal stays a fill, never text. "Premium" here is
     restraint, spacing and finish, not new colours.
   ===================================================================== */
:root{
  --radius:20px; --radius-ctl:12px;
  --shadow-card:0 1px 2px rgba(16,24,40,.04),0 8px 24px -6px rgba(16,24,40,.08),0 24px 48px -18px rgba(16,24,40,.10);
  --shadow-press:0 1px 2px rgba(16,24,40,.08);
  --ring:0 0 0 4px rgba(79,219,215,.28);
  --ease:cubic-bezier(.2,.7,.2,1);
}
body{background:
  radial-gradient(1200px 480px at 50% -220px,#e6f8f7 0%,rgba(230,248,247,0) 70%),
  var(--bg);
  text-rendering:optimizeLegibility}
.card{padding:30px 24px 26px;box-shadow:var(--shadow-card);border-color:#eceef1}
h1{font-size:1.5rem;line-height:1.22;letter-spacing:-.022em;margin-bottom:6px}
.sub{font-size:.95rem;line-height:1.5}

/* Brand bar: who is asking for a PIN, before anything else. */
.brandbar{display:flex;align-items:center;justify-content:center;gap:9px;margin:0 0 18px;
  color:var(--text);font-weight:700;font-size:.95rem;letter-spacing:-.01em;text-decoration:none}
.brandbar:hover{text-decoration:none}
.brandbar svg{width:26px;height:26px;border-radius:8px;flex:0 0 auto}
.brandbar small{font-weight:600;color:var(--muted);font-size:.8rem;letter-spacing:.02em;
  padding:2px 8px;border:1px solid var(--line);border-radius:999px;background:var(--surface)}
.foot{display:flex;align-items:center;justify-content:center;gap:6px;color:#6b7280;font-size:.78rem}
.foot svg{width:13px;height:13px}

/* Fields */
label{font-weight:600;font-size:.875rem;color:var(--text-soft);margin:18px 0 7px}
.hint{display:block;margin:7px 0 0;color:var(--muted);font-size:.82rem;line-height:1.45}
.field-err{display:flex;gap:6px;align-items:flex-start;margin:7px 0 0;color:var(--danger-ink);font-size:.84rem;font-weight:550;line-height:1.4}
.field-err[hidden]{display:none}
input[type=text],input[type=url],input[type=tel],input[type=email],
input[type=search],input[type=number],input[type=password],select{
  min-height:50px;padding:13px 14px;font-size:1rem;border-radius:var(--radius-ctl);
  border-color:#d5d9e0;transition:border-color .15s var(--ease),box-shadow .15s var(--ease),background .15s var(--ease)}
input[type=text]:hover,input[type=url]:hover,input[type=tel]:hover,input[type=email]:hover,select:hover{border-color:#b9bfc9}
input:focus,select:focus{border-color:var(--accent-ink);box-shadow:var(--ring)}
input::placeholder{color:#8a919c}
input[aria-invalid=true],select[aria-invalid=true]{border-color:var(--danger-ink);box-shadow:0 0 0 4px rgba(192,38,38,.12)}
/* A chevron of our own, so the control looks the same on every phone. */
select{appearance:none;-webkit-appearance:none;padding-right:42px;cursor:pointer;
  background:var(--surface) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5 6 6.5 11 1.5' fill='none' stroke='%236b7280' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") no-repeat right 16px center}
.linkrow select{font-size:1rem}

/* PIN: one field, read like a code. */
.pin{font-size:1.4rem;letter-spacing:.5em;text-indent:.5em;font-weight:600;min-height:58px;
  font-variant-numeric:tabular-nums;background:#fbfcfd}
.pin::placeholder{letter-spacing:.06em;text-indent:0;font-size:1rem;font-weight:500;
  font-family:"Exo 2",-apple-system,BlinkMacSystemFont,sans-serif}
.pin-group{margin-top:6px;padding:16px;border:1px solid var(--line);border-radius:14px;background:#fbfcfd}
.pin-group > label:first-child{margin-top:0}
.pin-group .pin{background:var(--surface)}
.pin-group-title{display:flex;align-items:center;gap:8px;margin:0 0 2px;font-weight:700;font-size:.92rem}
.pin-group-title svg{width:17px;height:17px;color:var(--accent-ink)}
.pin-group .hint{margin-top:2px}

/* Buttons */
button.primary,a.primary{min-height:52px;border-radius:14px;font-size:1rem;font-weight:650;letter-spacing:.005em;
  box-shadow:0 1px 0 rgba(255,255,255,.35) inset,0 6px 16px -8px rgba(14,125,121,.55);
  transition:background .15s var(--ease),transform .1s var(--ease),box-shadow .15s var(--ease)}
button.primary:hover,a.primary:hover{text-decoration:none}
button.primary:active,a.primary:active{transform:scale(.985);box-shadow:var(--shadow-press)}
button.primary:focus-visible,a.primary:focus-visible{outline:none;box-shadow:var(--ring)}
button.primary[disabled]{opacity:.65;cursor:progress}
/* Busy: the label stays (so the button keeps its size) and a spinner joins it. */
.is-busy{position:relative;pointer-events:none}
.is-busy::after{content:"";width:18px;height:18px;margin-left:10px;border-radius:50%;
  border:2.5px solid currentColor;border-right-color:transparent;animation:spin .7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.btn-2{min-height:52px;border-radius:14px;border-color:#d5d9e0;font-size:.92rem;transition:background .15s var(--ease),border-color .15s var(--ease)}
.btn-2:active{transform:scale(.985)}
.head .btn-2{width:44px;height:44px;top:-4px}
.actions{gap:10px;margin-top:26px}
.ghost{min-height:46px;border-radius:12px;font-size:.92rem;font-weight:600;border-style:dashed;
  display:inline-flex;align-items:center;justify-content:center;gap:6px}

/* Messages: named, readable (danger-ink is 5:1 on its tint), and announced. */
.err{color:var(--danger-ink);border-radius:12px;padding:12px 14px 12px 42px;position:relative;font-size:.9rem;line-height:1.45}
.err::before{content:"";position:absolute;left:14px;top:13px;width:18px;height:18px;
  background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23c02626' stroke-width='2.2' stroke-linecap='round'%3E%3Ccircle cx='12' cy='12' r='9.5'/%3E%3Cpath d='M12 7.5v5.5M12 16.5v.01'/%3E%3C/svg%3E") no-repeat center/contain}
.err ul{padding-left:0;list-style:none}
.err li + li{margin-top:4px}
.err:focus{outline:none}

/* Steps: a segmented bar that fills as you go, a check on what is done. */
.steps{gap:8px;margin:0 0 24px;font-size:.75rem;text-transform:none;letter-spacing:0;font-weight:600}
.steps .bar{height:5px;background:#e8eaee;overflow:hidden;position:relative}
.steps .bar::after{content:"";position:absolute;inset:0;border-radius:inherit;background:var(--accent);
  transform:scaleX(0);transform-origin:left;transition:transform .5s var(--ease)}
.steps .done .bar,.steps .now .bar{background:#e8eaee}
.steps .done .bar::after,.steps .now .bar::after{transform:scaleX(1)}
.steps .done{color:var(--text-soft)}
.steps .done > span:last-child::before{content:"";display:inline-block;width:12px;height:12px;margin-right:5px;vertical-align:-1px;
  background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230e7d79' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12.5l4.5 4.5L19 7.5'/%3E%3C/svg%3E") no-repeat center/contain}
.steps .now{color:var(--accent-ink)}

/* Card-type choices: an icon tile, a title, one line, and a clear way in. */
.choice{border-radius:16px;border-color:#e1e4e9;margin-top:12px;
  transition:border-color .15s var(--ease),box-shadow .15s var(--ease),transform .15s var(--ease)}
.choice:hover{box-shadow:0 8px 20px -12px rgba(16,24,40,.25);border-color:var(--accent)}
.choice:has(.choice-go:active){transform:scale(.992)}
.choice-go{padding:16px;gap:14px;min-height:76px}
.choice-go:hover{background:transparent}
.choice-ico{flex:0 0 auto;width:46px;height:46px;border-radius:13px;display:grid;place-items:center;
  background:var(--accent-soft);color:var(--accent-ink);box-shadow:inset 0 0 0 1px rgba(14,125,121,.12)}
.choice-ico svg{width:23px;height:23px}
.choice .ct{display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:1.02rem}
.choice .cd{font-size:.88rem;line-height:1.45}
.choice .arrow{transition:transform .15s var(--ease)}
.choice:hover .arrow{transform:translateX(3px);color:var(--accent-ink)}
.badge{display:inline-flex;align-items:center;font-size:.68rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;
  color:var(--on-accent);background:var(--accent);border-radius:999px;padding:3px 8px;line-height:1.2}
.eye{width:72px;font-size:.75rem;gap:4px;border-left-color:#eceef1;min-height:44px}

/* Card ID: a chip you can copy, because support asks for it. */
.cardid{display:flex;align-items:center;justify-content:center;gap:8px;margin:22px 0 0;font-size:.82rem}
.cardid code{font-size:.85rem;letter-spacing:.06em;padding:4px 9px;border-radius:7px;background:#f5f6f8;border-color:#e6e8ec;color:var(--text)}
.copy-id{display:inline-flex;align-items:center;gap:5px;min-height:32px;padding:4px 10px;border-radius:8px;
  border:1px solid var(--line);background:var(--surface);color:var(--text-soft);font:inherit;font-size:.78rem;font-weight:600;cursor:pointer}
.copy-id:hover{border-color:var(--accent);color:var(--accent-ink)}
.copy-id svg{width:13px;height:13px}

/* Preview controls: real targets. */
.pv-close,.pv-hide{min-height:36px;padding:7px 13px;border-radius:10px;font-weight:600}
.pv-phone{border-radius:34px;box-shadow:0 22px 44px -18px rgba(16,24,40,.35),0 2px 6px rgba(16,24,40,.08)}
.setup .pv-side{border-color:#eceef1;box-shadow:var(--shadow-card)}

/* Success */
.ok{width:68px;height:68px;margin:2px auto 16px;border-radius:50%;display:grid;place-items:center;
  background:var(--ok-soft);color:var(--ok-ink);font-size:0;box-shadow:0 0 0 8px rgba(228,248,236,.55)}
.ok svg{width:34px;height:34px}
.ok svg path{stroke-dasharray:30;stroke-dashoffset:30;animation:draw .5s .15s var(--ease) forwards}
@keyframes draw{to{stroke-dashoffset:0}}
.status{border-radius:12px}

/* Sections inside long forms: chunked, so twenty fields read as five questions. */
.form-section{margin-top:26px;padding-top:22px;border-top:1px solid #eef0f3}
.form-section:first-child{margin-top:4px;padding-top:0;border-top:0}
.form-section > h2{font-size:1rem;font-weight:700;margin:0;letter-spacing:-.01em}
.form-section > .section-sub{color:var(--muted);font-size:.86rem;margin:3px 0 0;line-height:1.45}


/* ---------- Phones: the editing experience ----------
   Measured at 360, 375 and 390px wide. The rules: the field you are typing in
   gets the width, the thing you came to do (Save) is always one thumb away,
   and nothing big sits on top of the form while you type. */
.pv-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#22c55e;margin-right:7px;vertical-align:1px;box-shadow:0 0 0 3px rgba(34,197,94,.18)}
@media (max-width:899px){
  /* One column that may shrink below its content: nothing inside may widen the page. */
  .setup{grid-template-columns:minmax(0,1fr)}
  .setup-main{min-width:0}
  /* Folded: a slim frosted bar that stays at the top. */
  .pv-side{position:sticky;top:0;z-index:20;margin:0 -16px 12px;padding:8px 16px;
    background:rgba(250,250,254,.86);backdrop-filter:saturate(1.6) blur(14px);-webkit-backdrop-filter:saturate(1.6) blur(14px);
    box-shadow:0 1px 0 rgba(16,24,40,.06)}
  .pv-side .pv-bar{margin:0;min-height:44px}
  .pv-lbl{font-size:.9rem;font-weight:650;color:var(--text)}
  .pv-lbl-long{display:none}
  .pv-hide{min-height:40px;padding:8px 16px;border-radius:999px;background:var(--text);color:#fff;border-color:var(--text);font-size:.85rem}
  .pv-hide:hover{background:#1f2937;border-color:#1f2937}
  .pv-side[data-collapsed="1"] .pv-phone{display:none}
  /* Open: a full-screen sheet over the form, like an app's preview. */
  .pv-side[data-collapsed="0"]{position:fixed;inset:0;margin:0;z-index:60;display:flex;flex-direction:column;
    padding:calc(10px + env(safe-area-inset-top)) 16px calc(18px + env(safe-area-inset-bottom));
    background:rgba(16,24,40,.55);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);animation:pvIn .22s var(--ease)}
  .pv-side[data-collapsed="0"] .pv-bar{background:var(--surface);border-radius:16px;padding:6px 6px 6px 14px;margin-bottom:14px}
  .pv-side[data-collapsed="0"] .pv-lbl-long{display:inline}
  .pv-side[data-collapsed="0"] .pv-phone{flex:1;display:flex;flex-direction:column;width:min(330px,100%);max-height:720px;margin:0 auto;border-width:9px;border-radius:40px}
  .pv-side[data-collapsed="0"] .pv-screen{flex:1;height:auto;padding:16px 14px;font-size:13px}
  html.pv-open,html.pv-open body{overflow:hidden}
  @keyframes pvIn{from{opacity:0}to{opacity:1}}
}
@media (max-width:599px){
  body{padding:14px 12px calc(28px + env(safe-area-inset-bottom))}
  .pv-side{margin:0 -12px 12px;padding:8px 12px}
  .brandbar{margin-bottom:12px}
  .card{padding:22px 16px 18px;border-radius:18px}
  .wrap.wide .card{padding-top:20px}
  h1{font-size:1.38rem}
  .sub{font-size:.92rem}
  /* Progress: one line each, whatever the phone. */
  .steps{gap:6px;margin-bottom:20px;font-size:.7rem}
  .steps li{min-width:0}
  .steps li > span:last-child{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .steps .done > span:last-child::before{width:10px;height:10px;margin-right:3px}
  /* Save stays under the thumb on long forms. */
  .setup .actions{position:sticky;bottom:0;z-index:15;margin:22px -16px -18px;padding:12px 16px calc(12px + env(safe-area-inset-bottom));
    background:rgba(255,255,255,.9);backdrop-filter:saturate(1.6) blur(14px);-webkit-backdrop-filter:saturate(1.6) blur(14px);
    border-top:1px solid #eef0f3;border-radius:0 0 18px 18px}
  .setup .actions + .cardid,.setup form + .cardid{margin-top:26px}
  /* Choices: tighter, with the Preview column slim. */
  .choice-go{padding:14px 12px;gap:12px}
  .choice-ico{width:42px;height:42px;border-radius:12px}
  .choice .ct{font-size:.98rem;gap:6px}
  .badge{font-size:.6rem;padding:2px 7px}
  .eye{width:62px;font-size:.7rem}
  /* A link: name and remove on one line, address under it, logo last. */
  .linkrow{padding:10px;gap:8px;border-radius:14px;background:#fbfcfd}
  .linkrow .t{order:1;flex:1 1 0;min-width:0}
  .linkrow .remove-link{order:2;width:50px;min-height:50px;align-self:auto;border-radius:12px}
  .linkrow input[type=url]{order:3;flex:1 1 100%}
  .linkrow select{order:4;flex:1 1 100%;min-height:46px;padding-top:10px;padding-bottom:10px;color:var(--text-soft)}
  .linkrow:not(:has(.remove-link)) .t{flex-basis:100%}
  label{margin-top:16px}
  .form-section{margin-top:22px;padding-top:20px}
}

/* ---------- Photo pickers ----------
   A tile with the current picture, what to do, and the format, in place of
   the browser's bare "Choose File / No file chosen". The real file input
   covers the tile, so a tap anywhere opens the picker and the cropper, the
   preview and the form all keep the same field. */
.picker{position:relative;display:flex;align-items:center;gap:14px;padding:12px 14px;border:1.5px dashed #cfd4dc;border-radius:14px;
  background:#fbfcfd;transition:border-color .15s var(--ease),background .15s var(--ease)}
.picker:hover,.picker:focus-within{border-color:var(--accent-ink);background:var(--accent-soft)}
.picker:focus-within{box-shadow:var(--ring)}
.picker input[type=file]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;margin:0;padding:0;border:0}
.picker-thumb{flex:0 0 auto;width:56px;height:56px;border-radius:50%;background:#eef0f3 center/cover no-repeat;display:grid;place-items:center;color:#9aa1ac;box-shadow:inset 0 0 0 1px rgba(16,24,40,.06)}
.picker--wide .picker-thumb{width:84px;height:48px;border-radius:10px}
.picker-thumb svg{width:22px;height:22px}
.picker-thumb.has-img svg{display:none}
.picker-text{flex:1;min-width:0}
.picker-title{display:block;font-weight:650;font-size:.95rem;color:var(--text)}
.picker-sub{display:block;font-size:.8rem;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.picker-btn{flex:0 0 auto;padding:8px 14px;border-radius:999px;background:var(--surface);border:1px solid var(--line-strong);font-size:.82rem;font-weight:650;color:var(--text)}
@media (max-width:599px){.picker{gap:12px;padding:10px 12px}.picker-thumb{width:48px;height:48px}.picker--wide .picker-thumb{width:64px;height:40px}.picker-btn{padding:7px 11px;font-size:.78rem}}
@media (min-width:1000px){
  .card{padding:36px 34px 30px}
  h1{font-size:1.6rem}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}
  .ok svg path{stroke-dashoffset:0}
}
</style>
</head>
<body>
<div class="wrap @yield('wrapclass')">
  {{-- Who is asking. A stranger's card asking for a PIN reads very
       differently with the platform's name above it. --}}
  <a class="brandbar" href="{{ url('/') }}" aria-label="ViteSEO NFC Cards home">
    <svg viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="#4fdbd7"/><path d="M12 13l8 15 8-15" fill="none" stroke="#0a2e34" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span>ViteSEO</span><small>NFC Cards</small>
  </a>
  @yield('body')
  <p class="foot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/></svg>Secured by ViteSEO</p>
</div>
@include('partials.setup-behaviour')
</body>
</html>
