@extends('layouts.app')

@section('body')

@pushOnce('scripts')
    <script>
        function crtEmulator() {
            return {
                powerOn: false,
                isBooting: false,
                activeLines: [],
                messages: [
                    'BOOTING...',
                    'CHECKING_RAM... 640KB OK',
                    'LOADING_KERNEL...',
                    'MOUNTING_FILESYSTEM...',
                    'INIT_GRAPHICS_DRIVERS...',
                    'Welcome to Navi@HeyListen'
                ],
                async runBoot() {
                    this.isBooting = true;
                    this.activeLines = [];
                    for (let msg of this.messages) {
                        if (!this.powerOn) break;
                        this.activeLines.push(msg);
                        await new Promise(l => setTimeout(l, 500));
                    }
                    setTimeout(() => { this.isBooting = false; }, 600);
                }
            }
        }
    </script>
@endPushOnce

<main
    x-data="crtEmulator()"
    x-effect="if (powerOn) runBoot();"
    x-bind:class="{ 'is-on': powerOn }"
    class="min-h-svh w-screen bg-background-primary p-8 flex flex-col gap-4"
>
    <a class="underline cursor-pointer hover:text-highlight-secondary transition-colors" href="{{ route('home') }}">← ~/</a>

    <div
        x-show="!powerOn"
        x-transition:enter="transition-opacity duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-500"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-40 right-4 pt-3 text-xs text-center text-highlight-secondary animate-bounce z-50"
    >
        <p>POWER ON HERE</p>
        <p>↓</p>
    </div>
    <div class="fixed bottom-6 right-6 z-50 flex flex-col gap-4 items-center bg-background-secondary p-3 border border-black shadow-lg shadow-black">
        <button
            type="button"
            x-on:click="powerOn = !powerOn"
            class="switch focus:outline-none"
            x-bind:aria-pressed="powerOn"
            aria-label="Toggle Power"
        >
            <div class="button">
                <div class="light"></div>
                <div class="dots"></div>
                <div class="characters"></div>
            </div>
        </button>

        <div class="flex gap-2 items-center">
            <div class="status-indicator"></div>
            <span class="text-xs text-highlight/60">POWER</span>
        </div>
    </div>

    <section class="w-full 4xl:p-8 flex flex-col items-center justify-start gap-8 max-w-8xl mx-auto">
        <header class="w-full flex flex-col justify-between items-start gap-4">
            <div class="flex items-center gap-4 text-highlight text-xs">
                <span class="px-1.5 py-0.5 bg-highlight text-background-primary font-bold">LIVE</span>
                <span class="opacity-40">PORT: 8000</span>
            </div>

             <h1 class="text-3xl 4xl:text-5xl text-foreground font-black tracking-tighter uppercase italic"
                style="text-shadow: 3px 3px 0 color-mix(in srgb, var(--color-highlight), transparent 40%)">
                > {{ $sketch->title }}
            </h1>
        </header>

        <article class="w-full grid grid-cols-1 4xl:grid-cols-[1fr_30%] gap-8">
            <div class="flex flex-col gap-4">
                <x-window title="{{ $sketch->title }}">
                    <x-crt-screen
                        x-bind:class="{ 'is-on': powerOn }"
                        class="aspect-video md:aspect-3/2 lg:aspect-16/9"
                    >
                        <x-slot:overlay>
                            <div
                                x-show="isBooting"
                                x-transition:leave="transition ease-in duration-500"
                                class="absolute top-5 left-5 z-30 flex flex-col gap-1 pointer-events-none"
                            >
                                <template x-for="line in activeLines">
                                    <div
                                        x-text="line"
                                        class="text-highlight font-mono text-[10px] md:text-xs leading-none"
                                        style="text-shadow: 0 0 5px var(--color-highlight);"
                                    ></div>
                                </template>
                            </div>
                        </x-slot>

                        <div
                            class="h-full w-full transition-opacity duration-1000"
                            x-bind:class="{ 'opacity-0': isBooting, 'opacity-100': !isBooting }"
                        >
                            <iframe
                                class="w-full h-full"
                                src="{{ $sketch->url }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            >
                            </iframe>
                        </div>
                    </x-crt-screen>
                </x-window>

                <div class="flex items-center gap-4">
                    <x-button
                        :href="$sketch->url"
                        target="_blank"
                        class="ml-auto 4xl:ml-0"
                    >
                        [ FULLSCREEN ]
                    </x-button>
                </div>
            </div>

            <aside class="flex flex-col gap-6 pb-28">
                <div class="flex flex-col gap-8 border-2 border-background-tertiary p-4 bg-background-secondary relative">
                    <section class="flex flex-col gap-2 font-mono text-xs">
                        <div>
                            <p class="text-foreground/30"><span class="text-foreground/70">vero@navi:~$</span> <span class="text-foreground">pwd</span></p>
                            <p class="text-foreground/40">/home/vero/projects/sketches</p>
                        </div>

                        <div>
                            <p class="text-foreground/30"><span class="text-foreground/70">vero@navi:~/sketches$</span> <span class="text-foreground">ls</span></p>
                            <p class="text-foreground/40">archive/  <span class="text-highlight">src/</span>  <span class="text-highlight-secondary">{{ Str::slug($sketch->title) }}/</span>  README.md</p>
                        </div>

                        <p class="text-foreground/30"><span class="text-foreground/70">vero@navi:~/sketches$</span> <span class="text-foreground">cd {{ Str::slug($sketch->title) }}</span></p>

                        <p class="text-foreground/30"><span class="text-foreground/70">vero@navi:~/sketches/{{ Str::slug($sketch->title) }}$</span> <span class="text-highlight font-bold tracking-widest">php artisan serve</span></p>
                    </section>

                    <section class="flex flex-col gap-1">
                        <div class="flex items-center gap-2">
                            <span class="text-highlight-secondary text-xs">●</span>
                            <h3 class="text-xs font-bold tracking-widest text-highlight">cat README.md</h3>
                        </div>
                        <div class="text-xs prose prose-sm prose-headings:text-foreground prose-strong:text-highlight dark:prose-invert text-foreground/70 leading-relaxed border-l-2 border-highlight/20 pl-4 py-1">
                            @if($sketch->description)
                                {!! 
                                    \Filament\Forms\Components\RichEditor\RichContentRenderer::make($sketch->description)
                                        ->customBlocks([
                                            \App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks\PostLinkBlock::class,
                                        ])
                                        ->toHtml() 
                                !!}
                            @else
                                <span class="italic opacity-30">NO_DATA_STREAM_AVAILABLE</span>
                            @endif
                        </div>
                    </section>

                    <footer class="flex justify-center">
                        <a class="text-xs text-center text-foreground/20 hover:text-highlight-secondary hover:underline transition-all" href="https://p5js.org/" target="_blank">core: p5.js</a>
                    </footer>
                </div>
            </aside>
        </article>
    </section>
</main>
@endsection
