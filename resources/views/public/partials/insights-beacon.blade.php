{{-- Reports clicks on [data-t] elements to the owner's Insights.
     sendBeacon survives the page unloading as the link opens, never delays
     the navigation, and sends only WHAT was clicked: the server reads the
     label and URL back from the card itself. --}}
<script>
(function () {
  var url = @json(route('nfc.track', $card->public_id));
  var token = @json(csrf_token());
  document.addEventListener('click', function (e) {
    var el = e.target.closest && e.target.closest('[data-t]');
    if (!el || !navigator.sendBeacon) return;
    var f = new FormData();
    f.append('_token', token);
    f.append('k', el.getAttribute('data-t'));
    if (el.hasAttribute('data-id')) f.append('id', el.getAttribute('data-id'));
    try { navigator.sendBeacon(url, f); } catch (_) {}
  }, true);
})();
</script>
