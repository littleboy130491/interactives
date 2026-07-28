<x-layouts.app title="Archive" description="All interactive story pages.">
    <main class="archive">
        <header class="archive__header">
            <h1 class="archive__title">Archive</h1>
            <p class="archive__lede">Every page in the story, listed in one place.</p>
        </header>

        @forelse ($pages as $page)
            @if ($loop->first)
                <ul class="archive__list" role="list">
            @endif
                    <li>
                        <a class="archive__link" href="{{ $page['url'] }}">{{ $page['title'] }}</a>
                    </li>
            @if ($loop->last)
                </ul>
            @endif
        @empty
            <p class="archive__empty">No pages yet. Add a Blade file under <code>resources/views/pages</code>.</p>
        @endforelse
    </main>
</x-layouts.app>
