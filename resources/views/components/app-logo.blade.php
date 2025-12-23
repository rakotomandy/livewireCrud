{{--
  Component: app-logo

  Beginner notes:
  - Simple visual component that shows the project logo and title.
  - Used in headers or auth pages to brand the application.
  - Composes `x-app-logo-icon` for the SVG and text for the label.
-->
<div class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
    <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
</div>
<div class="ms-1 grid flex-1 text-start text-sm">
    <span class="mb-0.5 truncate leading-tight font-semibold">Laravel Starter Kit</span>
</div>
