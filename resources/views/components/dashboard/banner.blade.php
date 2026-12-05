@props(['title'])

<section @class([
    'account-dashboard-banner relative isolate overflow-hidden rounded-3xl p-6 text-white sm:p-9 xl:pr-[18rem]',
    'min-h-[10rem] flex items-center' => !isset($actions),
])>
    <div class="relative max-w-2xl">
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">{{ $title }}</h1>
        <p class="mt-3 break-words text-sm leading-relaxed text-white sm:text-base">{{ $description }}</p>
        @isset($actions)
            <div class="mt-6 flex flex-wrap gap-3">{{ $actions }}</div>
        @endisset
    </div>
    <div class="pointer-events-none absolute right-9 top-1/2 hidden -translate-y-1/2 items-center gap-3 xl:flex" aria-hidden="true">
        <span class="grid h-14 w-14 place-items-center rounded-2xl border border-white/25 bg-white/10"><x-heroicon-o-calendar class="h-7 w-7" /></span>
        <span class="account-banner-tile account-banner-mark grid h-24 w-24 place-items-center rounded-2xl"><x-heroicon-o-building-office class="h-12 w-12" /></span>
        <span class="grid h-14 w-14 place-items-center rounded-2xl border border-white/25 bg-white/10"><x-heroicon-o-cube class="h-7 w-7" /></span>
    </div>
</section>