{{--
    Layout: components/layouts/app.blade.php

    Beginner notes:
    - This layout composes the sidebar layout and provides a `<flux:main>`
        region where page content (the `$slot`) is rendered.
    - Use this layout when you want the standard app chrome (sidebar + header).
-->
<x-layouts.app.sidebar :title="$title ?? null">
        <flux:main>
                {{ $slot }}
        </flux:main>
</x-layouts.app.sidebar>
