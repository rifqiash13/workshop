<x-layouts::app.sidebar :title="$title ?? null">
    <main id="admin-content">
        {{ $slot ?? '' }}
    </main>
</x-layouts::app.sidebar>
