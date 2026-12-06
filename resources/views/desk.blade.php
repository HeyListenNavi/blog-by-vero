@extends('layouts.app')

@section('body')
    @php
        $notebookPages = collect(range(1, 30))
            ->map(fn (int $page): string => Vite::image("desk/notebook/{$page}.webp"))
            ->values()
            ->all();

        $cards = [
            [
                'video' => 'desk/mouse/3',
                'caption' => 'Hello friend',
                'class' => 'col-span-full 3xl:absolute 3xl:top-[24%] 3xl:left-[34%] 3xl:-rotate-2 3xl:w-72 z-50',
            ],
            [
                'video' => 'desk/mouse/2',
                'caption' => null,
                'class' => '-rotate-3 z-10 3xl:absolute 3xl:top-[3%] 3xl:left-[4%] 3xl:-rotate-12 3xl:w-56',
            ],
            [
                'video' => 'desk/mouse/6',
                'caption' => null,
                'class' => 'rotate-2 z-10 3xl:absolute 3xl:top-[2%] 3xl:left-[46%] 3xl:rotate-6 3xl:w-44',
            ],
            [
                'video' => 'desk/mouse/1',
                'caption' => null,
                'class' => 'rotate-3 z-10 3xl:absolute 3xl:top-[12%] 3xl:right-[4%] 3xl:rotate-12 3xl:w-60',
            ],
            [
                'video' => 'desk/mouse/4',
                'caption' => null,
                'class' => '-rotate-2 z-10 3xl:absolute 3xl:bottom-[6%] 3xl:left-[12%] 3xl:rotate-6 3xl:w-52',
            ],
            [
                'video' => 'desk/mouse/7',
                'caption' => null,
                'class' => 'rotate-2 z-10 3xl:absolute 3xl:bottom-[3%] 3xl:right-[28%] 3xl:-rotate-6 3xl:w-48',
            ],
            [
                'video' => 'desk/mouse/5',
                'caption' => null,
                'class' => '-rotate-3 z-20 3xl:absolute 3xl:bottom-[10%] 3xl:right-[3%] 3xl:-rotate-3 3xl:w-56',
            ],
        ];

        $turntables = collect(['clock', 'orangepi', 'eliza', 'big-clock', 'glasses'])
            ->mapWithKeys(fn (string $folder): array => [
                $folder => collect(range(1, 8))
                    ->map(fn (int $frame): string => Vite::image("desk/{$folder}/{$frame}.webp"))
                    ->values()
                    ->all(),
            ])
            ->all();

        $arrows = collect(range(1, 8))
            ->map(fn (int $frame): string => Vite::image("arrows/{$frame}.webp"))
            ->values()
            ->all();

        $models = [
            'Sertralina' => [
                Vite::media('desk/sertralina/model.glb'),
            ],
            'Books' => [
                Vite::media('desk/jjk/model.glb'),
                Vite::media('desk/chainsawman/model.glb'),
            ],
        ];

        $keyboardSounds = collect([
            'alpha' => 3,
            'enter' => 1,
            'shift' => 2,
            'space' => 2,
        ])->map(fn (int $count, string $type): array => collect(range(1, $count))
            ->map(fn (int $i): array => [
                'press' => Vite::media("desk/keyboard-sounds/{$type}-{$i}-press.mp3"),
                'release' => Vite::media("desk/keyboard-sounds/{$type}-{$i}-release.mp3"),
            ])
            ->values()
            ->all()
        )->all();
    @endphp

    <div
        class="bg-background-primary grid h-dvh w-full select-none grid-rows-[1fr_auto] overflow-hidden p-2 sm:p-4"
        x-data="desk()"
        x-on:keydown.escape.window="activeObject = null"
    >
        <div class="relative min-h-0 overflow-hidden">
            <img
                class="pointer-events-none h-full w-full object-contain"
                src="{{ Vite::image('desk/desk-dark.webp') }}"
                draggable="false"
                loading="lazy"
            />
            <img
                class="pointer-events-none absolute inset-0 h-full w-full object-contain transition-opacity duration-1000 ease-in-out"
                src="{{ Vite::image('desk/desk-light.webp') }}"
                draggable="false"
                x-cloak
                x-bind:style="`opacity: ${brightness / 100}`"
                loading="lazy"
            />

            <template
                x-for="(object, key) in objects"
                x-bind:key="key"
            >
                <svg
                    class="pointer-events-none absolute inset-0 z-20 h-full w-full"
                    viewBox="0 0 3184 2123"
                    x-show="brightness == 100"
                    x-transition:enter="transition-opacity duration-500"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-500"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    x-cloak
                >
                    <path
                        class="pointer-events-auto cursor-pointer transition-all duration-150"
                        x-on:pointerenter="hoveredObject = object"
                        x-on:pointerleave="if (hoveredObject == object) hoveredObject = null"
                        x-on:click="activeObject = object"
                        x-bind:d="object.svg"
                        fill="transparent"
                        vector-effect="non-scaling-stroke"
                        stroke-linejoin="round"
                        stroke="var(--color-highlight)"
                        stroke-width="1.5"
                        stroke-opacity="0.65"
                        stroke-dasharray="6 6"
                    />
                </svg>
            </template>

            <div>
                <template
                    x-for="(object, key) in objects"
                    x-bind:key="key"
                >
                    <img
                        class="drop-shadow-highlight/60 pointer-events-none absolute inset-0 h-full w-full object-contain opacity-0 drop-shadow-lg transition-opacity ease-in-out"
                        x-bind:src="object.image"
                        x-show="brightness == 100"
                        x-cloak
                        x-bind:class="{ 'opacity-100!': activeObject == object || hoveredObject == object }"
                        draggable="false"
                        loading="lazy"
                    />
                </template>
            </div>

            <button
                class="bg-background-secondary text-foreground hover:text-highlight-secondary fixed bottom-4 left-4 z-50 cursor-pointer border border-black px-2.5 py-1.5 text-xs shadow-lg shadow-black focus:outline-none md:bottom-6 md:left-6"
                type="button"
                x-show="fullscreenSupported && activeObject === null"
                x-cloak
                x-on:click="toggleFullscreen()"
                x-bind:aria-label="isFullscreen ? 'Salir de pantalla completa' : 'Pantalla completa'"
                x-text="isFullscreen ? '⛶ Salir' : '⛶ Pantalla completa'"
            ></button>

            <div
                class="bg-background-secondary text-foreground fixed top-6 left-4 z-50 hidden items-center gap-2 border border-black px-3 py-2 text-xs shadow-lg shadow-black portrait:flex lg:hidden!"
                x-data="{ dismissed: false }"
                x-show="!dismissed && activeObject === null"
                x-cloak
            >
                <span>↻ Rota tu telefono para verlo mejor</span>
                <button
                    class="text-highlight-secondary cursor-pointer pl-1 focus:outline-none"
                    type="button"
                    aria-label="Dismiss rotate hint"
                    x-on:click="dismissed = true"
                >
                    x
                </button>
            </div>

            <div
                class="text-highlight-secondary fixed bottom-32 right-3 z-50 animate-bounce pt-3 text-center text-xs md:bottom-40 md:right-4"
                x-show="brightness < 100"
                x-transition:enter="transition-opacity duration-500"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-500"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
            >
                <p>Enciende la Luz</p>
                <p>↓</p>
            </div>

            <div
                class="bg-background-secondary fixed bottom-4 right-4 z-50 flex origin-bottom-right scale-75 flex-col items-center gap-4 border border-black p-3 shadow-lg shadow-black md:bottom-6 md:right-6 2xl:scale-100"
                x-bind:class="{ 'is-on': brightness === 100 }"
            >
                <button
                    class="switch focus:outline-none"
                    type="button"
                    aria-label="Toggle Power"
                    x-on:click="brightness = brightness === 100 ? 0 : 100"
                    x-bind:aria-pressed="brightness === 100"
                >
                    <div class="button">
                        <div class="light"></div>
                        <div class="dots"></div>
                        <div class="characters"></div>
                    </div>
                </button>

                <div class="flex items-center gap-2">
                    <div class="status-indicator"></div>
                    <span class="text-highlight/60 text-xs">Luces</span>
                </div>
            </div>

            <div
                class="z-100 fixed left-0 top-0 flex h-full w-full flex-col items-center justify-center bg-black/90 p-2"
                x-show="activeObject !== null"
                x-cloak
                role="dialog"
                aria-modal="true"
                x-bind:aria-label="activeObject?.name ?? 'Desk object'"
            >
                <button
                    class="bg-background-secondary text-foreground hover:text-highlight-secondary fixed right-4 top-4 z-50 cursor-pointer border border-black px-3 py-1.5 text-xs shadow-lg shadow-black focus:outline-none"
                    type="button"
                    aria-label="Close modal"
                    x-on:click="activeObject = null"
                >
                    x
                </button>

                <template x-if="activeObject?.type === 'notebook'">
                    <main
                        class="relative flex h-full w-full flex-col items-center justify-center gap-2 overflow-hidden p-2"
                        x-data="notebook(@js($notebookPages))"
                    >
                        <div class="flex min-h-0 w-full flex-1 items-center justify-center overflow-hidden">
                            <div class="flex h-full w-full max-w-[min(100%,calc((100dvh-7.5rem)*800/550))] items-center justify-center portrait:max-w-[min(100%,calc((100dvh-7.5rem)*400/550))]">
                                <div
                                    id="notebook-flipbook"
                                    x-cloak
                                    x-ref="book"
                                    class="bg-background-primary pixel-corners-big"
                                >
                                    <div class="page bg-background-primary text-background-primary"></div>
                                    @foreach ($notebookPages as $page)
                                        <div class="page">
                                            <img
                                                class="h-full w-full object-fit"
                                                src="{{ $page }}"
                                                alt="Notebook page {{ $loop->iteration }}"
                                                decoding="async"
                                            >
                                        </div>
                                    @endforeach
                                    <div class="page bg-background-primary text-background-primary"></div>
                                </div>
                            </div>
                        </div>

                        <div class="relative z-10 flex shrink-0 flex-col items-center gap-1.5">
                            <x-button
                                type="button"
                                x-on:click="show = true"
                            >
                                Pantalla Completa
                            </x-button>

                            <p class="text-foreground/50 text-center text-sm">
                                Arrastra las páginas del cuaderno :3
                            </p>
                        </div>

                        <x-window
                            class="absolute left-1/2 top-1/2 h-[95%] w-[95%] -translate-x-1/2 -translate-y-1/2"
                            title="Notebook"
                            x-show="show == true"
                            x-cloak
                            x-on:close-window="show = false"
                        >
                            <div class="my-auto items-center overflow-auto p-2 2xl:flex">
                                <img
                                    class="w-full"
                                    x-bind:src="pages[currentPage - 1]"
                                >
                                <img
                                    class="w-full"
                                    x-bind:src="pages[currentPage]"
                                >
                            </div>
                        </x-window>
                    </main>
                </template>

                <template x-if="activeObject?.type === 'desktop'">
                    <div class="flex h-full w-full flex-col items-center justify-center gap-3">
                        <x-crt-screen class="is-on min-h-0 w-full flex-1 max-h-[900px] max-w-[900px]">
                            <iframe
                                class="h-full w-full"
                                src="{{ config('app.url') }}"
                                frameborder="0"
                                loading="lazy"
                            >
                                <p>Your browser does not support iframes</p>
                            </iframe>
                        </x-crt-screen>
                        <p class="text-foreground/50 shrink-0 text-center text-sm">
                            Explora el blog en el monitor :3
                        </p>
                    </div>
                </template>

                <template x-if="activeObject?.type === 'mouse'">
                    <div class="flex h-full w-full flex-col items-center justify-center gap-3">
                        <div class="3xl:h-[720px] relative mx-auto my-auto grid h-full min-h-0 w-full max-w-5xl grid-cols-1 gap-8 overflow-y-auto overflow-x-clip p-4 lg:grid-cols-2 lg:p-8 xl:p-12 2xl:grid-cols-3">
                            @foreach ($cards as $card)
                                <x-polaroid
                                    class="{{ $card['class'] }} drop-shadow-background-primary w-full drop-shadow-lg transition-all duration-300 ease-out hover:z-30 hover:rotate-0 hover:scale-105"
                                    caption="{{ $card['caption'] }}"
                                >
                                    <video
                                        class="pixel-corners-big aspect-[4/3] h-auto w-full bg-black"
                                        autoplay
                                        preload="auto"
                                        disablepictureinpicture
                                        disableremoteplayback
                                        loop
                                        muted
                                        playsinline
                                        webkit-playsinline
                                        x-init="$el.muted = true; $el.play().catch(() => {})"
                                    >
                                        <source
                                            src="{{ Vite::media("{$card['video']}.mp4") }}"
                                            type="video/mp4"
                                        >
                                        <source
                                            src="{{ Vite::media("{$card['video']}.webm") }}"
                                            type="video/webm"
                                        >
                                        Your browser does not support the video tag.
                                    </video>
                                </x-polaroid>
                            @endforeach
                        </div>
                    </div>
                </template>

                <template x-if="activeObject?.type === 'keyboard'">
                    <div class="flex h-full w-full flex-col items-center justify-center gap-1 overflow-hidden">
                        <div
                            class="relative mx-auto aspect-[3456/2304] w-full max-w-[min(72rem,100%,calc((100dvh-2.5rem)*3456/2304))] select-none overflow-visible"
                            x-data="keyboard(@js($keyboardSounds))"
                            x-on:blur.window="clearAll()"
                        >
                            <div class="pointer-events-none absolute inset-x-0 top-[12%] z-30 flex items-center justify-center">
                                <template
                                    x-for="hit in hits"
                                    x-bind:key="hit.id"
                                >
                                    <span
                                        class="pixel-corners-small animate-key-combo bg-background-tertiary text-highlight absolute px-3 py-1 font-bold text-xl tracking-wider"
                                        x-bind:style="`margin-left: ${hit.offset}px; rotate: ${hit.tilt}deg;`"
                                        x-on:animationend="removeHit(hit.id)"
                                        x-text="hit.label"
                                    ></span>
                                </template>
                            </div>
                        <textarea
                            class="sr-only"
                            aria-label="Keyboard input"
                            x-ref="keyCatcher"
                            rows="1"
                            inputmode="none"
                            x-on:focus="active = true"
                            x-on:blur="clearAll()"
                            x-on:keydown="handleKeyDown($event)"
                            x-on:keyup="handleKeyUp($event)"
                        ></textarea>

                        <svg
                            class="pointer-events-none absolute h-0 w-0"
                            aria-hidden="true"
                        >
                            <defs>
                                <filter
                                    id="kb-inner-shadow"
                                    x="-20%"
                                    y="-20%"
                                    width="140%"
                                    height="140%"
                                >
                                    <feGaussianBlur stdDeviation="8" />
                                </filter>
                            </defs>
                        </svg>

                        <img
                            class="h-full w-full object-cover"
                            src="{{ Vite::image('desk/keyboard/1.png') }}"
                            alt="Keyboard"
                        />

                        <svg
                            class="absolute inset-0 h-full w-full"
                            viewBox="0 0 3456 2304"
                        >
                            <path
                                class="cursor-pointer"
                                d="M448 1000L466 987L485 981L497 964L508 960.5L2965.5 947L2980.5 965L3010.5 988L3031 1006.5L3299 1593.5L3269 1784L3217 1809.5C2216.83 1805.17 215.5 1796.1 211.5 1794.5C207.5 1792.9 174.5 1773.5 158.5 1764L136 1616.5L143 1574L428.5 1019.5L448 1000Z"
                                opacity="0"
                                x-on:click="focusKeyboard()"
                            />
                        </svg>

                        <template
                            x-for="key in keys"
                            x-bind:key="key.code"
                        >
                            <svg
                                class="pointer-events-none absolute inset-0 h-full w-full"
                                viewBox="0 0 3456 2304"
                            >
                                <defs>
                                    <clipPath x-bind:id="'clip-' + key.code">
                                        <path x-bind:d="key.svg" />
                                    </clipPath>
                                </defs>

                                <g
                                    style="display: none;"
                                    x-show="pressed[key.code]"
                                    x-bind:clip-path="`url(#clip-${key.code})`"
                                >
                                    <path
                                        x-bind:d="key.svg"
                                        fill="#1c1813"
                                        fill-opacity="0.9"
                                    />
                                    <g x-bind:transform="`translate(0, ${travelY})`">
                                        <image
                                            href="{{ Vite::image('desk/keyboard/1.png') }}"
                                            style="filter: brightness(0.84) contrast(1.06);"
                                            width="3456"
                                            height="2304"
                                            preserveAspectRatio="none"
                                        />
                                    </g>
                                    <path
                                        x-bind:d="key.svg"
                                        fill="none"
                                        stroke="#14100c"
                                        stroke-width="18"
                                        stroke-opacity="0.75"
                                        filter="url(#kb-inner-shadow)"
                                    />
                                </g>

                                <path
                                    class="pointer-events-auto cursor-pointer"
                                    x-bind:d="key.svg"
                                    fill="transparent"
                                    x-on:pointerdown.prevent="focusKeyboard(); press(key.code)"
                                    x-on:pointerup="release(key.code)"
                                    x-on:pointerleave="release(key.code)"
                                    x-on:pointercancel="release(key.code)"
                                />
                            </svg>
                        </template>
                        </div>
                        <p class="text-foreground/50 shrink-0 text-center text-sm">
                            Haz clic en el teclado y escribe :3
                        </p>
                    </div>
                </template>

                <template x-if="activeObject?.type === 'object'">
                    <div
                        class="flex h-full w-full flex-col items-center justify-center gap-2 overflow-hidden"
                        x-data="{
                            index: 0,
                            loadedCount: 0,
                            turntables: @js($turntables),
                            arrows: @js($arrows),
                            get rotatingObject() { return this.turntables[activeObject?.folder] ?? []; },
                            get isReady() { return this.rotatingObject.length > 0 && this.loadedCount >= this.rotatingObject.length; },
                            get progress() { return this.rotatingObject.length > 1 ? this.index / (this.rotatingObject.length - 1) : 0; },
                            preloadFrames() {
                                const frames = this.rotatingObject;
                                this.loadedCount = 0;
                                frames.forEach((src) => {
                                    const img = new Image();
                                    img.onload = () => { this.loadedCount++; };
                                    img.onerror = () => { this.loadedCount++; };
                                    img.src = src;
                                });
                            },
                        }"
                        x-effect="activeObject; index = 0; preloadFrames()"
                    >
                        <div
                            class="flex min-h-0 w-full flex-1 flex-col items-center justify-center gap-2"
                            x-show="!isReady"
                            x-cloak
                        >
                            <p class="text-highlight animate-pulse text-sm">
                                Cargando objeto... (<span x-text="loadedCount"></span>/<span x-text="rotatingObject.length"></span>)
                            </p>
                        </div>

                        <img
                            class="disable-blur pointer-events-none fixed right-4 top-16 size-12 md:size-16"
                            x-show="isReady"
                            x-cloak
                            x-bind:src="arrows[index]"
                            draggable="false"
                        />

                        <div
                            class="flex min-h-0 w-full flex-1 items-center justify-center overflow-hidden"
                            x-show="isReady"
                            x-cloak
                        >
                            <img
                                class="pointer-events-none max-h-full max-w-full object-contain"
                                x-bind:src="rotatingObject[index]"
                                draggable="false"
                            />
                        </div>

                        <div
                            class="relative flex w-full shrink-0 items-center justify-center"
                            x-show="isReady"
                            x-cloak
                        >
                            <input
                                class="absolute z-50 w-1/2 cursor-pointer opacity-0 disabled:cursor-not-allowed"
                                type="range"
                                value="0"
                                min="0"
                                step="1"
                                x-bind:disabled="!isReady"
                                x-bind:max="rotatingObject.length - 1"
                                x-model.number="index"
                            />
                            <div class="relative w-1/2 py-2">
                                <div class="pixel-corners-small bg-background-primary relative h-[8px] w-full">
                                    <span
                                        class="pixel-corners-small bg-highlight absolute bottom-0 left-0 top-0 h-[8px] transition-all"
                                        x-bind:style="`width: ${progress * 100}%`"
                                    ></span>
                                </div>
                                <img
                                    class="disable-blur absolute left-0 top-1/2 w-6 transition-transform"
                                    src="{{ Vite::image('thumb/center.webp') }}"
                                    x-bind:style="`left: ${progress * 100}%; translate: -${progress * 100}% -50%`"
                                />
                            </div>
                        </div>

                        <p class="text-foreground/50 text-center text-sm">
                            Mueve el slider para rotar el objeto :3
                        </p>
                    </div>
                </template>

                <template x-if="activeObject?.type === 'model'">
                    <div
                        class="flex h-full w-full flex-col items-center justify-center gap-2 overflow-hidden"
                        x-data="{
                            pixelated: false,
                            loading: true,
                            index: 0,
                            slideClass: 'translate-x-0 opacity-100 transition-all duration-300 ease-out',
                            isSliding: false,
                            models: @js($models),
                            get currentModels() { return this.models[activeObject?.name] ?? []; },
                            switchModel(step) {
                                if (this.isSliding || this.currentModels.length <= 1) {
                                    return;
                                }

                                this.isSliding = true;
                                const outClass = step > 0 ? '-translate-x-full opacity-0' : 'translate-x-full opacity-0';
                                const inStartClass = step > 0 ? 'translate-x-full opacity-0' : '-translate-x-full opacity-0';

                                this.slideClass = `${outClass} transition-all duration-200 ease-in`;

                                setTimeout(() => {
                                    this.loading = true;
                                    this.index = (this.index + step + this.currentModels.length) % this.currentModels.length;
                                    this.slideClass = `${inStartClass} transition-none`;

                                    requestAnimationFrame(() => {
                                        requestAnimationFrame(() => {
                                            this.slideClass = 'translate-x-0 opacity-100 transition-all duration-300 ease-out';
                                            this.isSliding = false;
                                        });
                                    });
                                }, 200);
                            },
                        }"
                        x-effect="activeObject; index = 0; loading = true; slideClass = 'translate-x-0 opacity-100 transition-all duration-300 ease-out'"
                        x-bind:class="{ 'is-on': pixelated }"
                    >
                        <div class="flex min-h-0 w-full flex-1 flex-col items-center justify-center gap-2 md:flex-row md:gap-4">
                            <div class="relative flex h-full min-h-0 w-full flex-1 items-center justify-center overflow-hidden md:order-2">
                                <div
                                    class="pointer-events-none absolute inset-0 z-20 flex items-center justify-center"
                                    x-show="loading"
                                    x-cloak
                                >
                                    <p class="text-highlight animate-pulse text-sm">
                                        Cargando modelo 3D...
                                    </p>
                                </div>
                                <div
                                    class="flex h-full w-full items-center justify-center"
                                    x-bind:class="slideClass"
                                >
                                    <model-viewer
                                        x-bind:src="currentModels[index]"
                                        x-on:load="loading = false"
                                        x-on:error="loading = false"
                                        style="width: 100%; height: 100%;"
                                        camera-controls
                                        touch-action="pan-y"
                                        auto-rotate
                                        rotation-per-second="30deg"
                                        interaction-prompt="none"
                                        shadow-intensity="1"
                                    >
                                        <effect-composer>
                                            <pixelate-effect
                                                granularity="8"
                                                x-bind:blend-mode="pixelated ? 'default' : 'skip'"
                                            ></pixelate-effect>
                                            <glitch-effect x-bind:blend-mode="pixelated ? 'default' : 'skip'"></glitch-effect>
                                        </effect-composer>
                                    </model-viewer>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-center gap-6 md:contents"
                                x-show="currentModels.length > 1"
                            >
                                <x-button
                                    type="button"
                                    class="md:order-1"
                                    aria-label="Previous model"
                                    x-on:click="switchModel(-1)"
                                >
                                    ←
                                </x-button>
                                <x-button
                                    type="button"
                                    class="md:order-3"
                                    aria-label="Next model"
                                    x-on:click="switchModel(1)"
                                >
                                    →
                                </x-button>
                            </div>
                        </div>

                        <button
                            class="switch fixed bottom-4 right-4 z-50 origin-bottom-right scale-75 focus:outline-none md:bottom-6 md:right-6 md:scale-100"
                            type="button"
                            aria-label="Toggle Power"
                            x-on:click="pixelated = !pixelated"
                            x-bind:aria-pressed="pixelated"
                        >
                            <div class="button">
                                <div class="light"></div>
                                <div class="dots"></div>
                                <div class="characters"></div>
                            </div>
                        </button>

                        <p class="text-foreground/50 shrink-0 text-center text-sm">
                            Arrastra para rotar el modelo :3
                        </p>
                    </div>
                </template>
            </div>
        </div>
    </div>
@endsection
