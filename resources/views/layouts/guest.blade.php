<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Account access' }} | CRRMS</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f7efeb] font-sans text-stone-900 antialiased">
        <div class="grid min-h-screen grid-rows-[auto_1fr] md:grid-cols-2 md:grid-rows-1">
            <aside class="relative isolate flex flex-col justify-between gap-6 overflow-hidden bg-[#651525] bg-[radial-gradient(ellipse_at_bottom_right,#a6273e,transparent_70%)] p-6 text-white md:gap-12 md:p-12 xl:p-20">
                <div class="absolute inset-0 -z-10 opacity-10 [background-size:48px_48px] [background-image:linear-gradient(to_right,white_1px,transparent_1px),linear-gradient(to_bottom,white_1px,transparent_1px)] [mask-image:linear-gradient(135deg,transparent_30%,black)]" aria-hidden="true"></div>

                <div class="flex items-center gap-3 text-xl font-extrabold tracking-widest">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-rose-100 text-[#8b1d2c]">
                        <x-heroicon-o-building-office class="h-6 w-6" aria-hidden="true" />
                    </span>
                    CRRMS
                </div>

                <div class="max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-rose-200">Batangas State University</p>
                    <p class="mt-2 text-2xl font-extrabold leading-tight tracking-tight md:mt-4 md:text-4xl xl:text-6xl">Campus Resource Reservation Management System</p>
                    <p class="mt-5 hidden max-w-sm text-lg leading-relaxed text-rose-100 md:block">Reserve campus facilities, borrow equipment, and track your requests.</p>
                </div>

                <div class="hidden items-center gap-3 md:flex" aria-hidden="true">
                    <span class="grid h-16 w-16 place-items-center rounded-2xl border border-white/25 bg-white/10 text-rose-100">
                        <x-heroicon-o-calendar class="h-8 w-8" />
                    </span>
                    <span class="grid h-24 w-24 place-items-center rounded-2xl bg-rose-100 text-[#8b1d2c]">
                        <x-heroicon-o-building-office class="h-12 w-12" />
                    </span>
                    <span class="grid h-16 w-16 place-items-center rounded-2xl border border-white/25 bg-white/10 text-rose-100">
                        <x-heroicon-o-cube class="h-8 w-8" />
                    </span>
                </div>
            </aside>

            <main class="grid place-items-center px-5 py-8 sm:p-10 xl:p-16">
                <div class="w-full max-w-md rounded-3xl border border-[#edddda] bg-[#fffdfa] p-6 shadow-[0_18px_50px_rgba(91,31,40,0.08)] sm:p-10">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>