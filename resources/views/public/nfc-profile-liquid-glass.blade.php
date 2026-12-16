<!DOCTYPE html>
<html lang="en" class="tone-{{ $profile->brandTone()['tone'] }}{{ $profile->brandTone()['pale'] ? ' is-pale' : '' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="light">
@include('partials.exo2')
<title>{{ $profile->display_name }}</title>
@include('public.partials.home-screen-head')
{{-- Liquid Glass theme. Same data as the classic profile view (card, profile,
     links, sitePages, cardQrSvg, shareMailto); only the look differs. The
     owner's --brand - from their photo or cover, or picked by them - is the
     soft light the frosted panels sit on, so every card keeps its own colour.
     On a deep colour (every photo colour) the glass is dark and the text
     light, exactly as always; on a lighter colour the owner picked, the glass
     turns bright and its text dark (the tone-mid / tone-light rules below).
     brandColor() and brandTone() return only server-made hex or rgba()
     values; nothing else may be interpolated here. --}}
@php $tone = $profile->brandTone(); @endphp
<style>
:root{
  --brand:{{ $profile->brandColor() }};
  --brand-soft:{{ $profile->brandColorSoftRgba() }};
  --glass:rgba(255,255,255,.14);
  --glass2:rgba(255,255,255,.22);
  --rim:rgba(255,255,255,.55);
  --line:rgba(255,255,255,.16);
  --ink:#f4f7f6;
  --ink-dim:#c7d2ce;
  --card-ink:#111827;
  --card-soft:#374151;
  --card-line:#e5e7ea;
  --radius:26px;
  /* Text that sits on the colour itself, outside any panel: the footer. */
  --sky-ink:{{ $tone['tone'] === 'deep' ? '#f4f7f6' : $tone['ink'] }};
  --sky-ink-dim:{{ $tone['tone'] === 'deep' ? '#c7d2ce' : $tone['inkDim'] }};
}
/* Light glass, for a page colour too light for white text to read on frosted
   white. Panels grow more opaque and every ink inside them turns dark. */
:root.tone-mid,:root.tone-light{
  --glass:rgba(255,255,255,.52);
  --glass2:rgba(255,255,255,.68);
  --rim:rgba(255,255,255,.95);
  --line:rgba(17,24,39,.12);
  --ink:#111827;
  /* Darker than a usual grey: bright glass over a saturated colour (pure
     red turns the panel pink) still has to carry it at 4.5:1. */
  --ink-dim:#1f2937;
}
*{box-sizing:border-box;min-width:0}
html{-webkit-text-size-adjust:100%}
body{
  margin:0;background:var(--brand);color:var(--ink);
  font:1rem/1.55 "Exo 2",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  -webkit-font-smoothing:antialiased;overflow-x:clip;
  padding:26px 18px calc(40px + env(safe-area-inset-bottom));
}
a{color:inherit}
img{max-width:100%;display:block}
h1,h2,h3,p{margin:0}
:focus-visible{outline:2px solid var(--rim);outline-offset:3px}

/* The light the glass sits on: fixed and static, never animated. */
.sky{position:fixed;inset:0;z-index:-1;overflow:hidden;pointer-events:none;background:var(--brand)}
.sky i{position:absolute;border-radius:50%}
.sky i:nth-child(1){width:80vmax;height:80vmax;left:-30vmax;top:-26vmax;background:radial-gradient(circle,var(--brand-soft),transparent 62%);filter:brightness(1.7)}
.sky i:nth-child(2){width:62vmax;height:62vmax;right:-28vmax;top:14vh;background:radial-gradient(circle,var(--brand-soft),transparent 64%);filter:brightness(2.1)}
.sky i:nth-child(3){width:58vmax;height:58vmax;left:-14vmax;bottom:-30vmax;background:radial-gradient(circle,var(--brand-soft),transparent 60%);filter:brightness(1.5)}
/* The owner's cover photo, when they uploaded one: shown in a band at the
   top of the hero, and blurred into the backdrop so the glass picks up its
   colours the way it picks up the brand colour. */
.sky b{position:absolute;inset:0;background-position:center;background-size:cover;filter:blur(42px) brightness(.7) saturate(1.2);opacity:.5;transform:scale(1.2)}
.cover{margin:-26px -22px 0;height:150px;border-radius:var(--radius) var(--radius) 0 0;overflow:hidden;position:relative}
.cover img{width:100%;height:100%;object-fit:cover;object-position:center;display:block}
/* 4:1 (1584x396, the common profile-banner size), so such a banner shows whole. */
.has-cover .cover{height:auto;aspect-ratio:4/1}
.cover::after{content:"";position:absolute;inset:0;background:linear-gradient(to bottom,transparent 55%,rgba(0,0,0,.18))}
.has-cover .av{margin-top:-62px;position:relative}
/* On a phone the 4:1 band is short: overlap it less so the banner still shows. */
@media (max-width:599px){.has-cover .av{margin-top:-40px}}
.sky i:nth-child(4){width:30vmax;height:30vmax;right:4vw;bottom:10vh;background:radial-gradient(circle,rgba(255,255,255,.3),transparent 66%)}

.wrap{max-width:560px;margin:0 auto;display:grid;gap:16px}

/* Liquid glass panel */
.g{position:relative;background:var(--glass);border-radius:var(--radius);
  -webkit-backdrop-filter:blur(26px) saturate(180%);backdrop-filter:blur(26px) saturate(180%);
  box-shadow:inset 0 1px 1px var(--rim),inset 0 -1px 1px rgba(255,255,255,.1),0 20px 44px -22px rgba(0,0,0,.55);}
.g::before{content:"";position:absolute;inset:0;border-radius:inherit;padding:1px;pointer-events:none;
  background:linear-gradient(140deg,var(--rim),transparent 34%,transparent 64%,rgba(255,255,255,.4));
  -webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude}
.g::after{content:"";position:absolute;inset:0 0 58% 0;border-radius:inherit;pointer-events:none;
  background:linear-gradient(180deg,rgba(255,255,255,.22),transparent)}
.g>*{position:relative;z-index:1}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  .g{background:rgba(32,38,36,.82)}
}

/* Top bar */
.topbar{display:flex;justify-content:flex-end;margin-bottom:-6px}
.menu{position:relative}
.menu summary{list-style:none;width:42px;height:42px;display:grid;place-items:center;border-radius:50%;cursor:pointer;color:var(--ink);background:var(--glass);box-shadow:inset 0 1px 1px var(--rim)}
.menu summary::-webkit-details-marker{display:none}
.menu summary svg{fill:currentColor}
.menu-panel{position:absolute;right:0;top:48px;z-index:5;min-width:200px;display:grid;gap:2px;padding:6px;border-radius:18px;background:rgba(28,34,32,.72);-webkit-backdrop-filter:blur(20px);backdrop-filter:blur(20px);box-shadow:inset 0 1px 1px var(--rim),0 18px 40px -16px rgba(0,0,0,.6)}
.menu-panel a,.menu-panel button{display:flex;align-items:center;gap:10px;min-height:44px;padding:0 12px;border:0;background:none;color:var(--ink);font:inherit;font-size:15px;text-align:left;text-decoration:none;border-radius:12px;cursor:pointer;width:100%}
.menu-panel a:hover,.menu-panel button:hover{background:var(--glass2)}
.menu-panel svg{width:18px;height:18px;fill:currentColor;flex:none}

/* Hero */
.hero{padding:26px 22px 22px;text-align:center}
.av{width:118px;height:118px;margin:0 auto 16px;border-radius:50%;padding:5px;background:var(--glass2);box-shadow:inset 0 1px 1px var(--rim),0 14px 30px -12px rgba(0,0,0,.5)}
.av img{width:100%;height:100%;border-radius:50%;object-fit:cover}
.av .fb{width:100%;height:100%;border-radius:50%;display:grid;place-items:center;font-size:40px;font-weight:700;color:var(--ink);background:rgba(255,255,255,.12)}
h1{font-size:clamp(28px,7vw,40px);line-height:1.08;letter-spacing:-.02em;font-weight:700}
.headline{margin-top:8px;font-size:17px;color:var(--ink-dim)}
.meta{margin-top:6px;font-size:14px;color:var(--ink-dim)}
.sep{border:0;border-top:1px solid var(--line);margin:18px auto;max-width:120px}
.tagline{font-size:16px;line-height:1.5;color:var(--ink);max-width:30em;margin:0 auto}

.iconrow{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:18px}
.iconrow a{width:44px;height:44px;border-radius:14px;display:grid;place-items:center;background:var(--glass2);box-shadow:inset 0 1px 1px var(--rim);color:var(--ink)}
.iconrow svg{width:22px;height:22px}

.reach{display:grid;gap:8px;margin-top:18px;text-align:left}
.reach-row{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:16px;background:var(--glass2);box-shadow:inset 0 1px 1px var(--rim)}
.reach-row .ri{width:22px;height:22px;flex:none;color:var(--ink)}
.reach-row .ri svg{width:22px;height:22px;fill:currentColor}
.reach-row .rv{flex:1;font-size:15px;overflow-wrap:anywhere}
.reach-row .ra{min-height:40px;display:inline-flex;align-items:center;padding:0 16px;border-radius:999px;font-weight:600;font-size:14px;text-decoration:none;background:#fff;color:var(--card-ink)}

.actions{display:flex;gap:10px;margin-top:20px}
.actions a{flex:1;min-height:50px;display:inline-flex;align-items:center;justify-content:center;border-radius:999px;font-weight:600;font-size:16px;text-decoration:none}
.sharebtn{background:var(--glass2);color:var(--ink);box-shadow:inset 0 1px 1px var(--rim),inset 0 0 0 1px var(--line)}
.ctabtn{background:#fff;color:var(--card-ink);box-shadow:0 10px 24px -12px rgba(0,0,0,.6)}

/* Accounts */
.panel{padding:18px 18px 10px}
.panel h2{font-size:14px;letter-spacing:.02em;text-transform:uppercase;color:var(--ink-dim);margin-bottom:12px;font-weight:600}
.acct{display:flex;align-items:center;gap:14px;padding:14px;border-radius:18px;text-decoration:none;color:var(--ink);background:var(--glass2);box-shadow:inset 0 1px 1px var(--rim);margin-bottom:8px}
.acct-ico{width:26px;height:26px;flex:none;display:grid;place-items:center;color:var(--ink)}
.acct-ico svg{width:24px;height:24px}
.acct-text{flex:1;min-width:0}
.acct-name{font-weight:600;font-size:16px;overflow-wrap:anywhere}
.acct-dead{font-size:13px;color:var(--ink-dim)}
.acct-open{width:20px;height:20px;flex:none;color:var(--ink-dim)}
.acct-open svg{width:20px;height:20px;fill:currentColor}

/* Footer + advanced trigger */
.adv-wrap{display:flex;justify-content:center;margin-top:2px}
.adv-trigger{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 18px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;color:var(--ink);background:var(--glass);box-shadow:inset 0 1px 1px var(--rim)}
footer{text-align:center;padding-top:6px}
footer nav{display:flex;flex-wrap:wrap;justify-content:center;gap:4px 16px;margin-bottom:8px}
footer nav a{font-size:13px;color:var(--sky-ink-dim);text-decoration:none;min-height:40px;display:inline-flex;align-items:center}
footer nav a:hover{color:var(--sky-ink)}
.by{font-size:12px;color:var(--sky-ink-dim)}

/* Modals, opened by :target like the rest of the platform */
.modal{position:fixed;inset:0;z-index:40;display:flex;align-items:flex-end;justify-content:center;padding:16px;
  background:rgba(8,12,11,.5);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);
  opacity:0;visibility:hidden;transition:opacity .22s}
.modal:target{opacity:1;visibility:visible}
.modal-box{width:100%;max-width:460px;max-height:86vh;overflow:auto;border-radius:26px;padding:20px;color:var(--card-ink);
  background:rgba(255,255,255,.82);-webkit-backdrop-filter:blur(30px) saturate(180%);backdrop-filter:blur(30px) saturate(180%);
  box-shadow:inset 0 1px 1px rgba(255,255,255,.9),0 -10px 50px -10px rgba(0,0,0,.5);
  transform:translateY(16px);transition:transform .22s}
.modal:target .modal-box{transform:none}
.modal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.modal-head h2{font-size:20px;font-weight:700}
.modal-x{width:38px;height:38px;display:grid;place-items:center;border-radius:50%;text-decoration:none;color:var(--card-soft);background:rgba(0,0,0,.05)}
.qr-stage{display:flex;justify-content:center;margin-bottom:14px}
.qr-card{text-align:center}
.qr-img{width:180px;height:180px;margin:0 auto;padding:12px;border-radius:18px;background:#fff;box-shadow:0 8px 24px -12px rgba(0,0,0,.4)}
.qr-img img{width:100%;height:100%}
.dl{display:inline-block;margin-top:10px;font-size:14px;font-weight:600;color:var(--card-ink)}
.modal-row{display:flex;align-items:center;gap:12px;min-height:52px;padding:0 6px;border-top:1px solid var(--card-line);text-decoration:none;color:var(--card-ink)}
.modal-row .ri{width:24px;height:24px;color:var(--card-soft)}
.modal-row .ri svg{width:24px;height:24px;fill:currentColor}
.modal-row .rt{flex:1;font-weight:500}
.modal-row .rc{color:var(--card-soft);font-size:20px}
.linkbar{display:flex;align-items:center;gap:10px;margin-top:14px;padding:10px 10px 10px 14px;border-radius:14px;background:rgba(0,0,0,.05)}
.linkbar .u{flex:1;font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--card-soft)}
.copybtn{display:inline-flex;align-items:center;gap:6px;min-height:40px;padding:0 14px;border:0;border-radius:999px;background:var(--card-ink);color:#fff;font:inherit;font-size:14px;font-weight:600;cursor:pointer}
.copybtn svg{width:15px;height:15px;fill:currentColor}
.welcome{margin-bottom:14px}
.welcome-eyebrow{font-size:13px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;color:var(--card-soft)}
.welcome h3{font-size:19px;font-weight:700;margin-top:4px}
.welcome-copy{margin-top:8px;color:var(--card-soft);line-height:1.55}
.welcome-cta{display:inline-flex;align-items:center;min-height:44px;margin-top:12px;padding:0 18px;border-radius:999px;background:var(--card-ink);color:#fff;font-weight:600;text-decoration:none}
.adv-body{display:grid;gap:10px}
.kv{display:flex;justify-content:space-between;gap:16px;font-size:14px;padding:8px 0;border-top:1px solid var(--card-line)}
.kv .k{color:var(--card-soft)}
.kv .v{font-weight:500;text-align:right;overflow-wrap:anywhere}
.prose p{margin:0 0 10px;color:var(--card-soft);line-height:1.6}

/* Light glass: deeper shadows read as smudges on a pale page, and white
   buttons on bright glass lose their edge, so they turn ink-dark. */
.tone-mid .g,.tone-light .g{box-shadow:inset 0 1px 1px var(--rim),inset 0 -1px 1px rgba(255,255,255,.35),0 18px 40px -24px rgba(17,24,39,.35)}
.tone-mid .menu-panel,.tone-light .menu-panel{background:rgba(255,255,255,.9);box-shadow:inset 0 1px 1px #fff,0 18px 40px -16px rgba(17,24,39,.35)}
.tone-mid .ctabtn,.tone-light .ctabtn,.tone-mid .reach-row .ra,.tone-light .reach-row .ra{background:#111827;color:#fff}
.tone-mid .av .fb,.tone-light .av .fb{background:rgba(255,255,255,.55)}
.tone-mid .sky b,.tone-light .sky b{filter:blur(42px) saturate(1.2);opacity:.4}
.tone-mid :focus-visible,.tone-light :focus-visible{outline-color:#111827}
/* On a mid colour the footer is white text on the page itself: the glow
   behind it stays soft, or a bright patch would wash the text out. */
.tone-mid .sky i:nth-child(-n+3){filter:none}
.tone-mid .sky i:nth-child(4){opacity:.3}
/* On a light colour the footer is black text: the blurred cover behind it
   stays faint, or a dark patch of the photo would swallow the text. */
.tone-light .sky b{opacity:.06}
.is-pale .g{box-shadow:inset 0 1px 1px var(--rim),inset 0 0 0 1px rgba(17,24,39,.08),0 18px 40px -24px rgba(17,24,39,.3)}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  .tone-mid .g,.tone-light .g{background:rgba(255,255,255,.88)}
}

.toast{position:fixed;left:50%;bottom:calc(26px + env(safe-area-inset-bottom));transform:translateX(-50%) translateY(10px);z-index:60;
  display:flex;align-items:center;gap:8px;padding:10px 16px;border-radius:999px;font-size:14px;font-weight:600;color:var(--card-ink);
  background:rgba(255,255,255,.9);-webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);box-shadow:0 12px 30px -12px rgba(0,0,0,.5);
  opacity:0;pointer-events:none;transition:opacity .2s,transform .2s}
.toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
.toast svg{width:18px;height:18px;fill:none;stroke:#0f766e;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
@media (prefers-reduced-motion:reduce){.modal,.modal-box,.toast{transition:none}}
</style>
</head>
<body>
<div class="sky" aria-hidden="true"><i></i><i></i><i></i><i></i>@if ($profile->cover_path)<b style="background-image:url('{{ asset('storage/'.$profile->cover_path) }}')"></b>@endif</div>

<div class="wrap">

  <div class="topbar">
    <details class="menu">
      <summary aria-label="More options">
        <svg width="19" height="19" viewBox="0 0 24 24"><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/></svg>
      </summary>
      <div class="menu-panel">
        {{-- The owner's way in. Editing lives inside Manage, behind the PIN, with
             everything else about the card; the page offers the one door. --}}
        <a href="{{ route('nfc.manage', $card->public_id) }}"><svg viewBox="0 0 24 24"><path d="M19.14 12.94a7.07 7.07 0 0 0 0-1.88l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.61-.22l-2.39.96a7 7 0 0 0-1.62-.94l-.36-2.54A.5.5 0 0 0 13.9 2h-3.84a.5.5 0 0 0-.5.42l-.36 2.54a7 7 0 0 0-1.62.94l-2.39-.96a.5.5 0 0 0-.61.22L2.66 8.48a.5.5 0 0 0 .12.64l2.03 1.58a7.07 7.07 0 0 0 0 1.88l-2.03 1.58a.5.5 0 0 0-.12.64l1.92 3.32c.13.22.39.3.61.22l2.39-.96c.5.38 1.04.7 1.62.94l.36 2.54c.04.24.25.42.5.42h3.84c.25 0 .46-.18.5-.42l.36-2.54a7 7 0 0 0 1.62-.94l2.39.96c.22.08.48 0 .61-.22l1.92-3.32a.5.5 0 0 0-.12-.64l-2.03-1.58zM12 15.6a3.6 3.6 0 1 1 0-7.2 3.6 3.6 0 0 1 0 7.2z"/></svg> Manage card</a>
        <button type="button" data-copy="{{ $card->nfcUrl() }}"><svg viewBox="0 0 24 24"><path d="M16 1H4a2 2 0 0 0-2 2v14h2V3h12V1zm3 4H8a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm0 16H8V7h11v14z"/></svg> Copy link</button>
      </div>
    </details>
  </div>

  <section class="g hero {{ $profile->cover_path ? 'has-cover' : '' }}">
    @if ($profile->cover_path)
      <div class="cover"><img src="{{ asset('storage/'.$profile->cover_path) }}" alt="" aria-hidden="true"></div>
    @endif
    <div class="av">
      @if ($profile->avatar_path)
        <img src="{{ asset('storage/'.$profile->avatar_path) }}" alt="{{ $profile->display_name }}">
      @else
        <div class="fb">{{ $profile->initials() }}</div>
      @endif
    </div>

    <h1>{{ $profile->display_name }}</h1>
    @if ($profile->headline)<p class="headline">{{ $profile->headline }}</p>@endif
    @if ($profile->username || $profile->location)
      <p class="meta">{{ trim(implode(' · ', array_filter([$profile->username, $profile->location]))) }}</p>
    @endif

    @php
      $branded = $links->filter(fn ($l) => ! in_array(\App\Services\LinkPlatform::iconFor($l->icon, $l->url), ['web', \App\Services\LinkPlatform::NONE], true));
    @endphp
    @if (config('nfc.profile_icon_row') && $branded->isNotEmpty())
      <div class="iconrow">
        @foreach ($branded as $link)
          @php $platform = \App\Services\LinkPlatform::iconFor($link->icon, $link->url); @endphp
          <a href="{{ \App\Services\LinkPlatform::safeHref($link->url) }}" rel="noopener noreferrer nofollow ugc" target="_blank"
             aria-label="{{ \App\Services\LinkPlatform::label($platform) }}">
            <x-platform-icon :platform="$platform" />
          </a>
        @endforeach
      </div>
    @endif

    @if ($profile->tagline)
      <hr class="sep">
      <p class="tagline">{{ $profile->tagline }}</p>
    @endif

    @php
      $dialable = $profile->phone ? \App\Rules\SafePhoneNumber::toDialable($profile->phone) : null;
    @endphp
    @if ($dialable || $profile->email)
      <div class="reach">
        @if ($dialable)
          <div class="reach-row">
            <span class="ri" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.2.4 2.4.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.4 0 .8-.2 1l-2.3 2.2z"/></svg></span>
            <span class="rv">{{ $profile->phone }}</span>
            <a class="ra" href="tel:{{ $dialable }}" data-t="call">Call</a>
          </div>
        @endif
        @if ($profile->email)
          <div class="reach-row">
            <span class="ri" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4.2-8 4.8-8-4.8V6l8 4.8L20 6v2.2z"/></svg></span>
            <span class="rv">{{ $profile->email }}</span>
            <a class="ra" href="mailto:{{ $profile->email }}" data-t="email">Email</a>
          </div>
        @endif
      </div>
    @endif

    @php $cta = $profile->cta(); @endphp
    <div class="actions">
      <a class="sharebtn" href="#share" aria-haspopup="dialog" aria-controls="share">Share</a>
      @if ($cta)
        <a class="ctabtn" href="{{ $cta['href'] }}" rel="noopener noreferrer nofollow ugc" target="_blank" data-t="cta">{{ $cta['label'] }}</a>
      @endif
    </div>
  </section>

  @if ($links->isNotEmpty())
    <section class="g panel">
      <h2>Accounts</h2>
      @foreach ($links as $link)
        @php
          $platform = \App\Services\LinkPlatform::iconFor($link->icon, $link->url);
          $noLogo   = $platform === \App\Services\LinkPlatform::NONE;
          $href     = \App\Services\LinkPlatform::safeHref($link->url);
          $kind     = $noLogo ? null : \App\Services\LinkPlatform::label($platform);
          $name     = trim((string) $link->title) ?: (string) $kind;
        @endphp
        @if ($href === '#')
          <div class="acct">
            @unless ($noLogo)
              <span class="acct-ico"><x-platform-icon :platform="$platform" /></span>
            @endunless
            <div class="acct-text">
              <div class="acct-name">{{ $name }}</div>
              <span class="acct-dead">This link is unavailable</span>
            </div>
          </div>
        @else
          <a class="acct" href="{{ $href }}" rel="noopener noreferrer nofollow ugc" target="_blank" data-t="link" data-id="{{ $link->id }}">
            @unless ($noLogo)
              <span class="acct-ico"><x-platform-icon :platform="$platform" /></span>
            @endunless
            <div class="acct-text">
              <div class="acct-name">{{ $name }}</div>
            </div>
            <span class="acct-open" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42L17.59 5H14V3zM5 5h6v2H5v12h12v-6h2v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/></svg></span>
          </a>
        @endif
      @endforeach
    </section>
  @endif

  <div class="adv-wrap">
    <a class="adv-trigger" href="#advanced-details" aria-haspopup="dialog" aria-controls="advanced-details">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6 3 12l5 6"/><path d="m16 6 5 6-5 6"/></svg>
      Advanced details
    </a>
  </div>

  <footer>
    <nav aria-label="ViteSEO information">
      <a href="#about">What is this?</a>
      <a href="#terms">Terms of Service</a>
      <a href="#privacy">Privacy Policy</a>
      <a href="{{ route('nfc.manage', $card->public_id) }}">Manage this card</a>
    </nav>
    <div class="by">Powered by <a href="https://urielpapa.com" target="_blank" rel="noopener" style="color:inherit">urielpapa.com</a></div>
  </footer>

</div>

<div class="modal" id="share" role="dialog" aria-modal="true" aria-labelledby="share-title">
  <div class="modal-box">
    <div class="modal-head">
      <h2 id="share-title">Share Profile</h2>
      <a class="modal-x" href="#" aria-label="Close">&#10005;</a>
    </div>
    <div class="qr-stage">
      <div class="qr-card">
        <div class="qr-img">
          <img src="{{ route('nfc.profile.qr', $card->public_id) }}" alt="QR code for this profile">
        </div>
        <a class="dl" href="{{ route('nfc.profile.qr', $card->public_id) }}" download>Download QR</a>
      </div>
    </div>
    <a class="modal-row" href="{{ $shareMailto }}">
      <span class="ri"><svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4.2-8 4.8-8-4.8V6l8 4.8L20 6v2.2z"/></svg></span>
      <span class="rt">Share via Email</span><span class="rc">&rsaquo;</span>
    </a>
    <a class="modal-row" href="{{ route('nfc.profile.vcard', $card->public_id) }}">
      <span class="ri"><svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zM9 8.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4zm3.5 8h-7v-.6c0-1.2 1.6-2.2 3.5-2.2s3.5 1 3.5 2.2v.6zM19 15h-4v-1.5h4V15zm0-3h-4v-1.5h4V12zm0-3h-4V7.5h4V9z"/></svg></span>
      <span class="rt">Add to contacts (vCard)</span><span class="rc">&rsaquo;</span>
    </a>
    <a class="modal-row" href="#" data-a2hs>
      <span class="ri"><svg viewBox="0 0 24 24"><path d="M17 1H7a2 2 0 0 0-2 2v18a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2zm0 18H7V5h10v14zm-6-11h2v3h3v2h-3v3h-2v-3H8v-2h3V8z"/></svg></span>
      <span class="rt">Add to Home Screen</span><span class="rc">&rsaquo;</span>
    </a>
    @if ($walletUrl ?? null)
      <a class="modal-row" href="{{ $walletUrl }}" data-wallet>
        <span class="ri"><svg viewBox="0 0 24 24"><path d="M19 5H5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3zm1 12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-5h16v5zm0-7H4V8a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2zm-4 5h2v-1.5h-2V15z"/></svg></span>
        <span class="rt">Add to Apple Wallet</span><span class="rc">&rsaquo;</span>
      </a>
    @endif
    <div class="linkbar">
      <span class="u">{{ $card->nfcUrl() }}</span>
      <button class="copybtn" type="button" data-copy="{{ $card->nfcUrl() }}">Copy link
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M16 1H4a2 2 0 0 0-2 2v14h2V3h12V1zm3 4H8a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm0 16H8V7h11v14z"/></svg>
      </button>
    </div>
  </div>
</div>

@php
  $welcomeCtaHref = filled($profile->welcome_cta_url)
      ? \App\Services\LinkPlatform::safeHref($profile->welcome_cta_url)
      : '#';
  $hasWelcomeCta = filled($profile->welcome_cta_label) && $welcomeCtaHref !== '#';
  $hasWelcome = filled($profile->welcome_eyebrow)
      || filled($profile->welcome_heading)
      || filled($profile->welcome_body)
      || $hasWelcomeCta;
@endphp

<div class="modal" id="advanced-details" role="dialog" aria-modal="true" aria-labelledby="advanced-details-title">
  <div class="modal-box">
    <div class="modal-head">
      <h2 id="advanced-details-title">Advanced details</h2>
      <a class="modal-x" href="#" aria-label="Close">&#10005;</a>
    </div>
    @if ($hasWelcome)
      <section class="welcome">
        @if (filled($profile->welcome_eyebrow))<p class="welcome-eyebrow">{{ $profile->welcome_eyebrow }}</p>@endif
        @if (filled($profile->welcome_heading))<h3>{{ $profile->welcome_heading }}</h3>@endif
        @if (filled($profile->welcome_body))<p class="welcome-copy">{{ $profile->welcome_body }}</p>@endif
        @if ($hasWelcomeCta)<a class="welcome-cta" href="{{ $welcomeCtaHref }}" rel="noopener noreferrer nofollow ugc" target="_blank" data-t="welcome">{{ $profile->welcome_cta_label }}</a>@endif
      </section>
    @endif
    <div class="adv-body">
      <div class="kv"><span class="k">Permanent URL</span><span class="v">{{ $card->nfcUrl() }}</span></div>
      <div class="kv"><span class="k">Last updated</span><span class="v">{{ $profile->updated_at->format('j F Y') }}</span></div>
    </div>
  </div>
</div>

@foreach (['about', 'terms', 'privacy'] as $sitePageKey)
  @php $sitePage = $sitePages->get($sitePageKey); @endphp
  @if ($sitePage)
    <div class="modal" id="{{ $sitePageKey }}" role="dialog" aria-modal="true" aria-labelledby="{{ $sitePageKey }}-title">
      <div class="modal-box">
        <div class="modal-head">
          <h2 id="{{ $sitePageKey }}-title">{{ $sitePage->title }}</h2>
          <a class="modal-x" href="#" aria-label="Close">&#10005;</a>
        </div>
        <div class="prose">
          @foreach ($sitePage->paragraphs() as $paragraph)
            <p>{{ $paragraph }}</p>
          @endforeach
        </div>
      </div>
    </div>
  @endif
@endforeach

<div class="toast" id="toast" role="status" aria-live="polite">
  <svg viewBox="0 0 24 24"><path d="m5 13 4 4L19 7"/></svg>
  <span>Link copied</span>
</div>

<script>
{
  function copyFallback(value, done) {
    var field = document.createElement('textarea');
    field.value = value;
    field.setAttribute('readonly', '');
    field.style.position = 'fixed';
    field.style.opacity = '0';
    document.body.appendChild(field);
    field.select();
    if (document.execCommand('copy')) { done(); }
    document.body.removeChild(field);
  }
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var value = btn.dataset.copy;
      var toast = document.getElementById('toast');
      var done = function () {
        toast.classList.add('show');
        setTimeout(function () { toast.classList.remove('show'); }, 1900);
      };
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(value).then(done).catch(function () { copyFallback(value, done); });
        return;
      }
      copyFallback(value, done);
    });
  });
}
</script>
@include('public.partials.home-screen')
@include('public.partials.insights-beacon')
</body>
</html>
