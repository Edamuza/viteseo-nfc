  function isAddress(item) {
    return ['url', 'absolute-url'].includes(item.recordType);
  }

  function allowedAddress(value) {
    try {
      return ['http:', 'https:', 'tel:', 'mailto:', 'sms:'].includes(new URL(value).protocol);
    } catch {
      return false;
    }
  }

  function canKeep(item) {
    // Android app records can open an app ahead of the card's first address.
    if (item.recordType === 'android.com:pkg') return false;
    if (isAddress(item)) return allowedAddress(item.data);
    return !item.children || item.children.every(canKeep);
  }
