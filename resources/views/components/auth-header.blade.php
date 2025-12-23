@props([
    'title',
    'description',
])

{{--
  Component: auth-header

  Beginner notes:
  - Small layout helper for authentication pages. Pass `title` and
    `description` when rendering.
  - Uses Flux UI components (`flux:heading`, `flux:subheading`) from the
    Flux component library included in the starter kit.
-->
<div class="flex w-full flex-col text-center">
    <flux:heading size="xl">{{ $title }}</flux:heading>
    <flux:subheading>{{ $description }}</flux:subheading>
</div>
