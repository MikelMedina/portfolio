@props(['name', 'githubUrl', 'deployUrl'])
<div class="block md:flex-row-reverse md:flex bg-gray-900 p-4 sm:p-6 md:p-7 rounded-2xl ring-1 ring-inset ring-gray-700 gap-4 md:gap-8">
    <picture class="mb-4 block md:max-w-xs md:mb-0 md:self-center">
        <source srcset="{{ asset("build/img/Proyectos/{$name}.avif") }}" type="image/avif">
        <source srcset="{{ asset("build/img/Proyectos/{$name}.webp") }}" type="image/webp">
        <img src="{{ asset("img/Proyectos/{$name}.png") }}" alt="Imagen proyecto {{ $name }} " class="block object-contain md:max-w-full" loading="lazy">
    </picture>
    <div class=" block">
        <div class="flex gap-3">
            <h3 class="text-xl sm:text-2xl mb-1 font-bold">{{ $name }}</h3>
            <a href="{{ $githubUrl }}" aria-label="Código de {{ $name }} en GitHub" target="_blank" rel="noreferrer noopener">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-github size-6 relative mt-0.5" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8"/>
                </svg>
            </a>

            @if(filled($deployUrl))
                <a href="{{ $deployUrl }}" target="_blank" rel="noreferrer noopener">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </a>
            @endif


        </div>

        {{-- Problemas con la imagen si el texto crece? --}}
        <p class=" text-base leading-relaxed sm:text-lg">
            {{ $description }}
        </p>

        <div class="mt-3">
            <p class="text-base sm:text-lg font-bold">Stack Tecnologico</p>
            <ul class="flex gap-x-2 gap-y-2 flex-wrap">
                {{ $stack }}
            </ul>
        </div>
    </div>
</div>    