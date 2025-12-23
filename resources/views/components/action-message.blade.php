@props([
        'on',
])

{{--
    Component: action-message

    Beginner notes:
    - Small Alpine-powered component to temporarily show a status message
    - Use from forms or Livewire components to surface saved/updated messages
    - `@this.on('<event>')` listens for a Livewire event and shows the message
-->
<div
    x-data="{ shown: false, timeout: null }"
    x-init="@this.on('{{ $on }}', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000); })"
    x-show.transition.out.opacity.duration.1500ms="shown"
    x-transition:leave.opacity.duration.1500ms
    style="display: none"
    {{ $attributes->merge(['class' => 'text-sm']) }}
>
    {{ $slot->isEmpty() ? __('Saved.') : $slot }}
</div>
