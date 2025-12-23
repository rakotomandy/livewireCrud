@props([
    'status',
])

{{--
  Component: auth-session-status

  Beginner notes:
  - Shows a brief session status message (e.g. after password reset).
  - The component is only rendered when `$status` is not empty.
-->
@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600']) }}>
        {{ $status }}
    </div>
@endif
