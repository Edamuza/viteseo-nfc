@extends('layouts.public')
@section('title', 'Add your own card')
@section('body')
<style>
  .add-card [hidden]{display:none!important}
  .add-card .wide{width:100%;margin-top:12px}
  .add-card .quiet{display:block;margin:12px auto 0;padding:10px;background:none;border:none;
    font:inherit;font-size:.9rem;font-weight:600;cursor:pointer;color:var(--accent-ink)}
  .add-card .item{margin-top:12px;padding:14px;border:1px solid var(--line);border-radius:var(--radius-ctl)}
  .add-card .item p{white-space:pre-wrap;overflow-wrap:anywhere;margin:0}
  .add-card .item-controls{display:flex;gap:16px;align-items:center;margin-top:8px}
  .add-card .item-controls label,.add-card .item-controls button{margin:0;padding:10px 0;cursor:pointer}
  .add-card .item-controls input{accent-color:var(--accent-ink)}
  .add-card .item-controls button{margin-left:auto}
  .add-card .item:has(input[value=remove]:checked) p{text-decoration:line-through;color:var(--muted)}
  #scan-status:not(:empty){margin:14px 0;color:var(--accent-ink);font-weight:600}
</style>
<div class="card add-card">
  <h1 id="heading" tabindex="-1">Scan your card</h1>
  <p id="scan-status" role="status" aria-live="polite"></p>
  <div id="scan-step" hidden>
    <p class="sub" id="scan-info">Check what’s on your card before you add it. Scanning won’t change anything.</p>
    <button type="button" class="primary" id="scan" hidden>Scan my card</button>
    <form id="paste">
      <label for="address">Card’s web address</label>
      <input type="url" id="address" placeholder="https://" autocomplete="off" aria-describedby="paste-help" required>
      <span class="hint" id="paste-help">Tap your card with your phone, then copy the address it opens and paste it here.</span>
      <button class="btn-2 wide">Check address</button>
    </form>
    <button type="button" class="quiet" id="skip">Skip — my card is new or empty</button>
  </div>

  <div id="review" hidden>
    <div id="items"></div>
    <a class="primary" id="manage" hidden>Manage this card</a>
    <div id="choices">
      <p class="hint">Phones open the first item on the card. Your ViteSEO page goes first.</p>
      <button type="button" class="primary" id="append">Keep these and add my ViteSEO page</button>
      <button type="button" class="btn-2 wide" id="replace">Replace everything with my ViteSEO page</button>
    </div>
  </div>

  <div id="create-step">
    <p class="sub">Choose a PIN to protect your card. Next, you’ll save your ViteSEO web address on it.</p>

    @if ($errors->any())
      <div class="err" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form id="create" method="POST" action="{{ route('add-card.store') }}">
      @csrf
      <input type="hidden" name="draft" id="draft" value="{{ old('draft') }}">
      <div hidden>
        <label for="website">Leave this blank</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>
      <label for="card_name">Card name <span class="opt">(optional)</span></label>
      <input id="card_name" type="text" name="card_name" maxlength="80" value="{{ old('card_name') }}"
             placeholder="My work card" autocomplete="off">
      <span class="hint">People who tap your card won’t see this name.</span>

      <label for="new_pin">Choose a 6-digit PIN</label>
      <input class="pin" id="new_pin" name="new_pin" type="password" inputmode="numeric"
             pattern="[0-9]{6}" maxlength="6" autocomplete="new-password" required>
      <span class="hint">Keep it safe. You’ll need it to edit or delete this card.</span>
      <label for="new_pin_confirmation">Repeat your PIN</label>
      <input class="pin" id="new_pin_confirmation" name="new_pin_confirmation" type="password" inputmode="numeric"
             pattern="[0-9]{6}" maxlength="6" autocomplete="new-password" required>

      <div class="actions">
        @include('public.partials.back-button', ['href' => route('home'), 'label' => 'Home'])
        <button class="primary" type="submit">Add my card</button>
      </div>
    </form>
  </div>
  <button type="button" class="quiet" id="restart" hidden>Start over</button>
</div>
<script>
(() => {
  const byId = id => document.getElementById(id);
  const scan = byId('scan');
  const status = byId('scan-status');
  const draft = byId('draft');
  const site = new URL(@js(config('app.url')));
  const canScan = window.isSecureContext && typeof window.NDEFReader === 'function';
  let controller;
  let items = [];

  function show(step, title, message = '') {
    for (const id of ['scan-step', 'review', 'create-step']) byId(id).hidden = step !== id;
    byId('restart').hidden = step === 'scan-step';
    byId('heading').textContent = title;
    byId('heading').focus();
    status.textContent = message;
  }

  function create(message = '') {
    show('create-step', 'Add your own card', message);
  }

  function stop() {
    controller?.abort();
    controller = null;
    scan.textContent = 'Scan my card';
  }

  function start() {
    stop();
    if (draft.value) {
      try { sessionStorage.removeItem('nfc-draft:' + draft.value); } catch {}
    }
    draft.value = '';
    byId('new_pin').value = '';
    byId('new_pin_confirmation').value = '';
    items = [];
    byId('items').replaceChildren();
    byId('address').value = '';
    show('scan-step', 'Scan your card');
  }

  // Keep binary data and metadata intact, including vCards and nested smart posters.
  function read(record) {
    const { recordType, id, mediaType, lang, encoding, data } = record;
    const item = { recordType };
    if (id) item.id = id;
    if (mediaType) item.mediaType = mediaType;
    if (lang) item.lang = lang;
    if (recordType === 'smart-poster') {
      item.children = record.toRecords().map(read);
    } else if (['url', 'absolute-url', 'text'].includes(recordType)) {
      item.data = new TextDecoder(encoding || 'utf-8', { fatal: true }).decode(data);
      if (recordType === 'text') item.encoding = 'utf-8';
    } else if (data) {
      item.bytes = Array.from(new Uint8Array(data.buffer, data.byteOffset, data.byteLength));
    }
    return item;
  }

  @include('public.partials.tag-items')

  function validEdit(field) {
    field.setCustomValidity(field.type === 'url' && !allowedAddress(field.value)
      ? 'Use an address starting with http:, https:, tel:, mailto: or sms:.' : '');
    return field.reportValidity();
  }

  function describe(item) {
    if (item.recordType === 'android.com:pkg') return 'Android app';
    if (isAddress(item)) return 'A web address: ' + item.data;
    if (item.recordType === 'text') return 'Text: ' + item.data;
    if (/^(text\/(x-)?vcard|text\/directory)(;|$)/i.test(item.mediaType)) return 'Contact card';
    if (item.children) return item.children.map(describe).join('\n');
    return 'Other item (' + (item.bytes?.length || 0) + ' bytes)';
  }

  function render(item, index, editable) {
    const row = document.createElement('div');
    row.className = 'item';
    const label = document.createElement('p');
    label.textContent = describe(item);
    row.append(label);
    byId('items').append(row);
    if (!editable) return;
    if (!canKeep(item)) {
      label.textContent += "\nThis item can't be kept.";
      return;
    }

    const controls = document.createElement('div');
    controls.className = 'item-controls';
    controls.setAttribute('role', 'group');
    controls.setAttribute('aria-label', 'Item ' + (index + 1));
    for (const action of ['Keep', 'Remove']) {
      const option = document.createElement('label');
      const radio = document.createElement('input');
      radio.type = 'radio';
      radio.name = 'item-' + index;
      radio.value = action.toLowerCase();
      radio.checked = action === 'Keep';
      option.append(radio, ' ' + action);
      controls.append(option);
    }
    row.append(controls);
    if (!isAddress(item) && item.recordType !== 'text') return;

    const edit = document.createElement('button');
    edit.type = 'button';
    edit.className = 'quiet';
    edit.textContent = 'Edit';
    const field = document.createElement(isAddress(item) ? 'input' : 'textarea');
    if (isAddress(item)) field.type = 'url';
    field.setAttribute('aria-label', (isAddress(item) ? 'Web address ' : 'Text ') + (index + 1));
    field.value = item.data;
    field.required = true;
    field.hidden = true;
    edit.onclick = () => {
      if (field.hidden) {
        row.querySelector('input').checked = true;
        field.hidden = false;
        edit.textContent = 'Done';
        field.focus();
      } else if (validEdit(field)) {
        item.data = field.value;
        label.textContent = describe(item);
        field.hidden = true;
        edit.textContent = 'Edit';
      }
    };
    controls.append(edit);
    row.append(field);
  }

  async function review(scanned) {
    stop();
    items = scanned.filter(item => item.recordType !== 'empty');
    if (!items.length) return create('Empty card');
    byId('scan-step').hidden = true;
    status.textContent = 'Checking your card…';
    try {
      // Only send local card paths. Other addresses, query strings and text stay on the device.
      let manage;
      for (const item of items.flatMap(item => item.children || [item])) {
        if (!isAddress(item)) continue;
        let url;
        try { url = new URL(item.data); } catch { continue; }
        if (!['http:', 'https:'].includes(url.protocol) || url.hostname !== site.hostname ||
            url.username || url.password || !/^\/n\/[a-zA-Z0-9_-]+\/?$/.test(url.pathname)) continue;
        const response = await fetch(@js(route('add-card.lookup')), {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
            'X-CSRF-TOKEN': byId('create').elements._token.value },
          body: JSON.stringify({ address: site.origin + url.pathname }),
        });
        if (!response.ok) throw new Error();
        const result = await response.json();
        if (result.found) {
          manage = result.manage_url;
          break;
        }
      }
      byId('items').replaceChildren();
      items.forEach((item, index) => render(item, index, !manage));
      byId('append').hidden = !items.some(canKeep);
      byId('choices').hidden = !!manage;
      byId('manage').hidden = !manage;
      if (manage) byId('manage').href = manage;
      show('review', 'What’s on your card', manage ? 'This card is already on ViteSEO' :
        items.length === 1 ? '1 item found' : items.length + ' items found');
    } catch {
      show('scan-step', 'Scan your card', 'Couldn’t check your card. Try again in a minute.');
    }
  }

  byId('append').onclick = () => {
    const kept = [];
    for (const [index, row] of Array.from(byId('items').children).entries()) {
      if (row.querySelector('input:checked')?.value !== 'keep') continue;
      const field = row.querySelector('input[type=url],textarea');
      if (field && !field.hidden) {
        if (!validEdit(field)) return;
        items[index].data = field.value;
      }
      kept.push(items[index]);
    }
    if (!kept.length) {
      status.textContent = 'Choose an item to keep or select Replace everything.';
      return;
    }
    try {
      const key = @js((string) Str::uuid());
      sessionStorage.setItem('nfc-draft:' + key, JSON.stringify(kept));
      draft.value = key;
      create('Your selected items will follow your ViteSEO page.');
    } catch {
      status.textContent = 'This browser can’t save your items. Allow site storage and try again.';
    }
  };
  byId('replace').onclick = () => create('Writing will replace everything on your card.');
  byId('skip').onclick = () => { stop(); create(); };
  byId('restart').onclick = start;
  byId('paste').onsubmit = event => {
    event.preventDefault();
    const address = byId('address').value.trim();
    if (!/^https?:\/\//i.test(address)) {
      status.textContent = 'Enter a web address starting with https:// or http://.';
      return;
    }
    review([{ recordType: 'url', data: address }]);
  };

  scan.hidden = !canScan;
  if (!canScan) byId('scan-info').textContent = 'This browser can’t read cards on your device. Paste an address or skip this step.';
  scan.onclick = async () => {
    if (controller) {
      stop();
      status.textContent = 'Scan stopped.';
      return;
    }
    controller = new AbortController();
    const { signal } = controller;
    scan.textContent = 'Stop scanning';
    status.textContent = 'Hold your card against the back of your phone.';
    const failed = () => {
      if (signal.aborted) return;
      stop();
      status.textContent = 'Couldn’t read your card. Turn on NFC, allow access and try again, or paste its address.';
    };
    try {
      const reader = new NDEFReader();
      reader.onreadingerror = failed;
      reader.onreading = event => {
        if (signal.aborted) return;
        try {
          review(event.message.records.map(read));
        } catch {
          failed();
        }
      };
      await reader.scan({ signal });
    } catch {
      failed();
    }
  };
  window.addEventListener('pagehide', stop);
  if (@js($errors->any())) create();
  else start();
})();
</script>
@endsection
