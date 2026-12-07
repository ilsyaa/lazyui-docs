@props([
    'notes' => [],
])

@if ($notes !== [])
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        @foreach ($notes as $note)
            <div class="lazy-surface rounded-xl bg-card p-4">
                <h3 class="text-xs font-medium text-primary">{{ $note['title'] }}</h3>
                <p class="mt-1 text-xs leading-relaxed text-secondary">{{ $note['body'] }}</p>
            </div>
        @endforeach
    </div>
@endif
