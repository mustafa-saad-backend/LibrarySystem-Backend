@extends('layouts.guest')

@section('title', __('app.login_title'))

@section('content')
    <div class="flex min-h-screen bg-[#f5f3ec]">
        <aside class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-[#173b32] p-12 text-white lg:flex xl:p-16">
            <div class="pointer-events-none absolute -end-24 -top-24 h-80 w-80 rounded-full border border-white/[0.08]"></div>
            <div class="pointer-events-none absolute -end-6 -top-6 h-44 w-44 rounded-full border border-white/[0.07]"></div>

            <div class="relative flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#d7c19a] text-[#173b32] shadow-lg shadow-black/10">
                    <x-icon name="book-open" class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-base font-bold text-white">{{ __('app.app_name') }}</p>
                    <p class="mt-0.5 text-xs text-[#d2d8d2]">{{ __('app.admin_panel') }}</p>
                </div>
            </div>

            <div class="relative max-w-lg space-y-5">
                <span class="block h-[3px] w-12 rounded-full bg-[#d7c19a]"></span>
                <h2 class="text-[27px] font-semibold leading-[1.8] text-white xl:text-3xl">
                    {{ __('app.login_tagline') }}
                </h2>
                <p class="max-w-sm text-sm leading-7 text-[#cbd5ce]">{{ __('app.admin_panel') }}</p>
            </div>

            <p class="relative text-xs text-[#c0c9c1]">{{ __('app.app_name') }} <span class="mx-1 text-[#d7c19a]">·</span> {{ __('app.admin_panel') }}</p>
        </aside>

        <main class="flex w-full flex-col justify-center px-6 py-12 sm:px-12 lg:w-1/2 xl:px-20">
            <div class="mx-auto w-full max-w-[410px] rounded-[26px] border border-[#e7e2d7] bg-[#fffefa] p-6 shadow-soft sm:p-9">
                <div class="mb-8">
                    <span class="mb-3 block h-[3px] w-9 rounded-full bg-brass-400"></span>
                    <h1 class="text-2xl font-bold tracking-tight text-ink-900">{{ __('app.login_title') }}</h1>
                    <p class="mt-2 text-sm leading-6 text-ink-600">{{ __('app.login_tagline') }}</p>
                </div>

                <div class="mb-7 inline-flex rounded-xl border border-[#e5e1d6] bg-[#f8f7f2] p-1 text-xs">
                    <a href="{{ route('language.switch', 'ar') }}"
                       class="rounded-lg px-3.5 py-2 transition-colors {{ app()->getLocale() === 'ar' ? 'bg-[#173b32] font-semibold text-white shadow-sm' : 'text-ink-600 hover:text-ink-900' }}">
                        {{ __('app.arabic') }}
                    </a>
                    <a href="{{ route('language.switch', 'en') }}"
                       class="rounded-lg px-3.5 py-2 transition-colors {{ app()->getLocale() === 'en' ? 'bg-[#173b32] font-semibold text-white shadow-sm' : 'text-ink-600 hover:text-ink-900' }}">
                        {{ __('app.english') }}
                    </a>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <x-input name="phone" type="text" :label="__('app.phone')" :value="old('phone')" dir="ltr" required autofocus autocomplete="username" />
                    <x-input name="password" type="password" :label="__('app.password')" required autocomplete="current-password" />

                    <label class="flex cursor-pointer items-center gap-2.5 text-[13px] text-ink-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-ink-300 text-ink-900 focus:ring-ink-900/20">
                        {{ __('app.remember_me') }}
                    </label>

                    <x-button type="submit" size="lg" class="w-full !rounded-xl !bg-black !text-white shadow-sm hover:!bg-[#252525]">
                        {{ __('app.login') }}
                    </x-button>
                </form>
            </div>
        </main>
    </div>
@endsection
