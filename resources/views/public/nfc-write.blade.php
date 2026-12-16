@extends('layouts.public')
@section('title', 'Write to my tag')
@section('body')
<style>
  .tag-address{margin:0;padding:14px;background:var(--accent-soft);color:var(--text);border-radius:var(--radius-ctl);
    font-size:var(--t-body);font-weight:600;line-height:1.35;text-align:center;overflow-wrap:anywhere;user-select:all;-webkit-user-select:all}
  .tag-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
  .tag-actions button{flex:1 1 auto;width:auto;margin:0;padding:10px}
  .tag-actions button[hidden]{display:none}
  .tag-actions button:disabled{opacity:.65;cursor:wait}
  .tag-status{font-weight:600;color:var(--accent-ink);margin:10px 0 0}
  .tag-status:empty{margin:0}
  .tag-steps{margin-top:20px;border-top:1px solid var(--line);padding-top:16px;font-size:var(--t-caption)}
  .tag-steps h2{margin:0;font-size:var(--t-table)}
  .tag-steps ol{padding-left:20px;margin:8px 0 16px;color:var(--text-soft)}
  .tag-steps li+li{margin-top:6px}
  .tag-steps summary{cursor:pointer;color:var(--accent-ink);font-weight:600}
  .tag-steps img{display:block;width:min(100%,220px);margin:8px auto 0}
  #kept-items{overflow-wrap:anywhere;white-space:pre-wrap;padding-left:22px}
  #later{display:block;text-align:center;padding:12px}
  #later[hidden]{display:none}
</style>
<div class="card">
  <h1>Write to my tag</h1>
  @if (filled($card->card_name))
    <p class="sub" style="overflow-wrap:anywhere">{{ $card->card_name }}</p>
  @endif
  <p class="sub" id="write-info">This address stays the same when you edit your page. Writing it replaces everything on your card.</p>

  <p class="tag-address" id="address" tabindex="0">{{ $address }}</p>
  <ul id="kept-items" hidden></ul>
  <div class="tag-actions">
    <button type="button" class="btn-2" id="copy-address" hidden>Copy address</button>
    <button type="button" class="primary" id="write-tag" hidden>Write to my tag</button>
    <button type="button" class="btn-2" id="write-only" hidden>Write only my ViteSEO address</button>
    <button type="button" class="btn-2" id="cancel-write" hidden>Cancel</button>
    <button type="button" class="btn-2" id="continue" hidden>Continue without them</button>
  </div>
  <p class="tag-status" id="tag-status" role="status" aria-live="polite"></p>

  <div class="tag-steps">
    <h2>Use NFC Tools on iPhone or Android</h2>
    <ol>
      <li>Copy the web address above.</li>
      <li>Open <strong>NFC Tools</strong>. Tap <strong>Write</strong> and add a web address.</li>
      <li>Paste the address above and tap <strong>OK</strong>.</li>
      <li id="manual-keep" hidden>Add each item listed above after your ViteSEO address. The app won’t keep them automatically.</li>
      <li>Tap <strong>Write</strong>. Hold the card against your phone until the app says it’s done.</li>
    </ol>
    <details>
      <summary>Show QR code</summary>
      <img src="data:image/svg+xml;base64,{{ base64_encode($qrSvg) }}" alt="Scan to open this card">
    </details>
  </div>

  @unless ($card->nfcModeIsConfigured())
    <a class="primary" id="choose" href="{{ route('nfc.show', $card) }}">Choose what your card does</a>
    <a id="later" href="{{ route('nfc.show', $card) }}">I’ll write it later</a>
  @endunless
  <div class="foot">
    <a href="{{ route('nfc.manage', $card) }}">Manage your card</a>
    <br>Save this link to make changes later.
  </div>
  @include('public.partials.card-id')
</div>
<script>
(() => {
  const address = document.getElementById('address');
  const url = address.textContent;
  const status = document.getElementById('tag-status');
  const copy = document.getElementById('copy-address');
  const write = document.getElementById('write-tag');
  const only = document.getElementById('write-only');
  const cancel = document.getElementById('cancel-write');
  const proceed = document.getElementById('continue');
  const info = document.getElementById('write-info');
  const instructions = info.textContent;
  const steps = document.querySelector('.tag-steps');
  const canWrite = window.isSecureContext && typeof window.NDEFReader === 'function';
  const later = document.getElementById('later');
  const key = 'nfc-write:' + url;
  const draft = new URLSearchParams(location.hash.slice(1)).get('items');
  let kept = [];

  @include('public.partials.tag-items')

  function restore({ bytes, children, ...record }) {
    if (bytes) record.data = new Uint8Array(bytes);
    if (children) record.data = { records: children.map(restore) };
    return record;
  }

  function showInstructions() {
    info.textContent = instructions;
    proceed.hidden = true;
    steps.hidden = copy.hidden = false;
    write.hidden = !canWrite;
  }

  let saved;
  if (draft) history.replaceState(null, '', location.pathname + location.search);
  try {
    // Bind pending items to this card, including on refresh or a later visit in this tab.
    if (draft) {
      const data = sessionStorage.getItem('nfc-draft:' + draft);
      if (!data) throw new Error();
      sessionStorage.setItem(key, data);
      sessionStorage.removeItem('nfc-draft:' + draft);
    }
    saved = sessionStorage.getItem(key);
    if (saved !== null) {
      const items = JSON.parse(saved);
      if (!items.every(canKeep)) throw new Error();
      kept = items.map(restore);
    }
    showInstructions();
  } catch {
    if (draft || saved != null) {
      info.textContent = 'Your saved items are unavailable. Continuing will replace everything on your card when you write.';
      steps.hidden = true;
      proceed.hidden = false;
      proceed.onclick = () => {
        try { sessionStorage.removeItem(key); } catch {}
        showInstructions();
      };
    } else {
      showInstructions();
    }
  }

  if (kept.length) {
    info.textContent =
      'Phones open the first item on the card. Your ViteSEO page goes first. Keep this tab open until you write your card.';
    const list = document.getElementById('kept-items');
    for (const item of kept) {
      const row = document.createElement('li');
      row.textContent = typeof item.data === 'string' ? item.data :
        /vcard/i.test(item.mediaType) ? 'Contact card' : 'Other saved item';
      list.append(row);
    }
    list.hidden = false;
    document.getElementById('manual-keep').hidden = false;
  }

  copy.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(url);
      status.textContent = 'Address copied.';
    } catch {
      const range = document.createRange();
      range.selectNodeContents(address);
      const selection = window.getSelection();
      selection.removeAllRanges();
      selection.addRange(range);
      status.textContent = 'Select Copy to copy the address.';
    }
  });

  if (!canWrite) return;
  let controller;
  cancel.onclick = () => controller?.abort();
  window.addEventListener('pagehide', () => controller?.abort());
  write.onclick = () => writeTag(kept);
  only.onclick = () => writeTag([]);

  async function writeTag(items) {
    controller = new AbortController();
    const { signal } = controller;
    write.disabled = only.disabled = copy.disabled = true;
    cancel.hidden = false;
    status.textContent = 'Hold the tag against the back of your phone.';
    try {
      const writer = new NDEFReader();
      await writer.write({ records: [{ recordType: 'url', data: url }, ...items] }, { signal });
      if (kept.length) {
        try { sessionStorage.removeItem(key); } catch {}
        if (!items.length) {
          document.getElementById('kept-items').hidden = true;
          document.getElementById('manual-keep').hidden = true;
          info.textContent = instructions;
        }
      }
      status.textContent = kept.length && !items.length ? 'Done! Only your ViteSEO address was saved.' : 'Done! Your card is ready.';
      if (later) later.hidden = true;
      write.hidden = only.hidden = true;
    } catch (error) {
      if (signal.aborted || error.name === 'AbortError') {
        status.textContent = 'Writing cancelled.';
        return;
      }
      if (kept.length) only.hidden = false;
      const messages = {
        TypeError: items.length ? "One of your saved items can't be copied. You can write only your ViteSEO address." : null,
        NotAllowedError: 'Allow NFC access and check that your tag isn’t locked.',
        NotSupportedError: 'Check that NFC is on and your tag can be written to.',
        NetworkError: 'Hold your tag still against the phone and try again.',
        NotReadableError: 'Check that your card has enough space and isn’t locked.',
      };
      status.textContent = messages[error.name] || 'Couldn’t write to your tag. Try NFC Tools below.';
    } finally {
      controller = null;
      cancel.hidden = true;
      write.disabled = only.disabled = copy.disabled = false;
    }
  }
})();
</script>
@endsection
