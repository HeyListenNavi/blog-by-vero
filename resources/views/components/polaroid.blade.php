@props([
    'title' => null,
    'caption' => null,
])

<div {{ $attributes->merge(['class' => 'bg-foreground pixel-corners-big flex flex-col gap-4 px-4 pb-18 pt-4 transition-transform']) }}>
    <div class="pixel-corners-big--wrapper">
        {{ $slot }}
    </div>

    <div>
        @isset($title)
            <p class="text-background-primary text-center text-lg font-bold">{{ $title }}</p>
        @endisset

        @isset($caption)
            <p class="text-background-primary/40 text-center text-sm">{{ $caption }}</p>
        @endisset
    </div>
</div>
