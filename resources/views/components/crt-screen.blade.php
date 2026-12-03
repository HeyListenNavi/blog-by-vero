<div {{ $attributes->merge(['class' => 'crt-container relative overflow-hidden bg-black']) }}>
    {{ $overlay ?? '' }}

    <div class="crt-screen w-full h-full">
        {{ $slot }}
    </div>
</div>
