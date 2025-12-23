{{--
  Layout: components/layouts/auth.blade.php

  Beginner notes:
  - Lightweight layout for authentication pages (login, register, etc.).
  - Wraps content with `layouts.auth.simple`, which provides centered
    form layout and minimal chrome.
-->
<x-layouts.auth.simple :title="$title ?? null">
    {{ $slot }}
</x-layouts.auth.simple>
