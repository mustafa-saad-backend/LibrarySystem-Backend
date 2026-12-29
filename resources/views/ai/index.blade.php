@extends('layouts.app')

@section('title', __('app.ai_title'))

@section('content')

    <style>
        .ai-markdown > * + * { margin-top: .65rem; }
        .ai-markdown p { margin: 0 0 .55rem; }
        .ai-markdown p:last-child { margin-bottom: 0; }
        .ai-markdown strong { font-weight: 700; color: #3e321d; }
        .ai-markdown h1, .ai-markdown h2, .ai-markdown h3 { margin: .85rem 0 .45rem; font-weight: 700; line-height: 1.5; color: #352b1c; }
        .ai-markdown h1 { font-size: 1.05rem; }
        .ai-markdown h2 { font-size: .98rem; }
        .ai-markdown h3 { font-size: .92rem; }
        .ai-markdown ul, .ai-markdown ol { margin: .55rem 0; padding-inline-start: 1.35rem; }
        .ai-markdown ul { list-style: disc; }
        .ai-markdown ol { list-style: decimal; }
        .ai-markdown li { margin: .2rem 0; padding-inline-start: .15rem; }
        .ai-markdown blockquote { margin: .7rem 0; border-inline-start: 3px solid #c9b58e; padding: .25rem .8rem; color: #625742; }
        .ai-markdown table { display: block; width: 100%; max-width: 100%; overflow-x: auto; border-collapse: collapse; font-size: .78rem; }
        .ai-markdown th, .ai-markdown td { border: 1px solid #e7dfcf; padding: .45rem .6rem; text-align: start; white-space: nowrap; }
        .ai-markdown th { background: #f6f1e7; font-weight: 700; color: #44371f; }
        .ai-markdown code { border-radius: .3rem; background: #f3efe7; padding: .1rem .3rem; font-size: .88em; }
        .ai-markdown pre { overflow-x: auto; border-radius: .65rem; background: #f5f2ec; padding: .8rem; direction: ltr; text-align: left; }
        .ai-markdown pre code { background: transparent; padding: 0; }
        .ai-markdown a { color: #75551b; text-decoration: underline; text-underline-offset: 2px; }
        .ai-markdown hr { margin: .9rem 0; border-color: #e7dfcf; }
    </style>

    <div class="space-y-6">

        {{-- ===== AI PAGE HEADER ===== --}}
        <div class="flex flex-wrap items-center justify-between gap-4">

            <div class="flex min-w-0 items-center gap-3">

                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#d7c19a] text-[#173b32] shadow-soft">
                    <x-icon name="book-open" class="h-7 w-7" />
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-bold tracking-[.18em] text-brass-600">
                        {{ __('app.ai_eyebrow') }}
                    </p>

                    <h1 class="mt-1 text-xl font-bold tracking-tight text-ink-900 sm:text-2xl">
                        {{ __('app.ai_title') }}
                    </h1>

                    <p class="mt-1 text-xs leading-5 text-ink-500">
                        {{ __('app.ai_description') }}
                    </p>
                </div>

            </div>

            <div class="flex flex-wrap items-center gap-2">

                <span
                    class="inline-flex items-center gap-2 rounded-xl border border-success-100 bg-success-50 px-3 py-2 text-[11px] font-semibold text-success-700">
                    <span class="h-2 w-2 rounded-full bg-success-500"></span>
                    {{ __('app.ai_local') }}
                </span>

                <span
                    class="inline-flex items-center gap-2 rounded-xl border border-[#e5e1d6] bg-[#fffefa] px-3 py-2 text-[11px] font-semibold text-ink-600">
                    <x-icon name="chart" class="h-4 w-4 text-brass-600" />
                    {{ config('ollama.model', 'qwen2.5:3b') }}
                </span>

            </div>

        </div>


        {{-- ===== ERROR MESSAGE ===== --}}
        @if (session('ai_error'))
            <div
                class="flex items-start gap-3 rounded-xl border border-danger-100 bg-danger-50 p-4 text-sm text-danger-700">

                <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0" />

                <p class="leading-6">
                    {{ session('ai_error') }}
                </p>

            </div>
        @endif


        @if ($errors->has('message'))
            <div class="rounded-xl border border-danger-100 bg-danger-50 px-4 py-3 text-xs text-danger-700">
                {{ $errors->first('message') }}
            </div>
        @endif


        {{-- ===== MAIN AI WORKSPACE ===== --}}
        <div class="grid min-w-0 grid-cols-1 items-start gap-5 xl:grid-cols-[290px_minmax(0,1fr)]"> {{-- ===== CONVERSATION SIDEBAR ===== --}}
            <aside
                class="flex min-h-[230px] flex-col overflow-hidden rounded-2xl border border-[#e5e1d6] bg-[#fffefa] shadow-card xl:h-[680px] xl:min-h-0">
                {{-- Sidebar Header --}}
                <div class="border-b border-[#eeebe3] p-5">

                    <div class="mb-4 flex items-center justify-between gap-2">

                        <div>
                            <h2 class="text-sm font-bold text-ink-900">
                                {{ __('app.ai_conversations') }}
                            </h2>

                            <p class="mt-1 text-[10px] text-ink-500">
                                {{ $conversations->count() }} / 30
                            </p>
                        </div>

                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#f1e9d8] text-brass-700">
                            <x-icon name="inbox" class="h-[18px] w-[18px]" />
                        </span>

                    </div>

                    <a href="{{ route('admin.ai.index') }}"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#173b32] bg-[#4d3701] px-4 py-3 text-xs font-semibold text-white shadow-sm transition-all hover:-translate-y-0.5 hover:bg-[#285849]">

                        <x-icon name="plus" class="h-4 w-4" />

                        {{ __('app.ai_new_conversation') }}

                    </a>

                </div>


                {{-- Conversation List --}}
                <div class="min-h-0 flex-1 space-y-2 overflow-y-auto p-3">
                    @forelse ($conversations as $item)
                        <div @class([
                            'group flex min-w-0 items-center gap-1 rounded-xl border p-2 transition-colors',
                            'border-[#e5dac4] bg-[#f7f6f0]' => $activeConversation?->id === $item->id,
                            'border-transparent hover:border-[#e5e1d6] hover:bg-[#fbfaf6]' =>
                                $activeConversation?->id !== $item->id,
                        ])>

                            <a href="{{ route('admin.ai.show', $item->id) }}"
                                class="flex min-w-0 flex-1 items-center gap-2.5 rounded-lg px-1.5 py-2">

                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#f1e9d8] text-ink-700">
                                    <x-icon name="inbox" class="h-4 w-4" />
                                </span>

                                <span class="min-w-0 flex-1">

                                    <span class="block truncate text-xs font-semibold text-ink-800">
                                        {{ $item->title ?: __('app.ai_new_conversation') }}
                                    </span>

                                    <span class="mt-1 block text-[10px] text-ink-500">
                                        {{ $item->last_message_at?->diffForHumans() }}
                                    </span>

                                </span>

                            </a>


                            {{-- Delete Conversation --}}
                            <form method="POST" action="{{ route('admin.ai.conversations.destroy', $item->id) }}"
                                onsubmit="return confirm('{{ __('app.ai_confirm_delete') }}')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" title="{{ __('app.delete') }}" aria-label="{{ __('app.delete') }}"
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-ink-400 opacity-70 transition-colors hover:bg-danger-50 hover:text-danger-600 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100">

                                    <x-icon name="trash" class="h-4 w-4" />

                                </button>

                            </form>

                        </div>

                    @empty

                        <div class="flex flex-col items-center justify-center px-4 py-12 text-center">

                            <div
                                class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#f1e9d8] text-brass-600">
                                <x-icon name="inbox" class="h-6 w-6" />
                            </div>

                            <p class="text-xs font-semibold text-ink-700">
                                {{ __('app.ai_empty_conversations') }}
                            </p>

                        </div>
                    @endforelse

                </div>


                {{-- Sidebar Footer --}}
                <div class="border-t border-[#eeebe3] bg-[#fbfaf6] px-4 py-3">

                    <p class="text-center text-[10px] leading-5 text-ink-500">
                        {{ __('app.ai_footer_note') }}
                    </p>

                </div>

            </aside>



            {{-- ===== CHAT PANEL ===== --}}
            <section
                class="flex min-h-[650px] min-w-0 flex-col overflow-hidden rounded-2xl border border-[#e5e1d6] bg-[#fffefa] shadow-card xl:h-[680px] xl:min-h-0">

                {{-- Chat Header --}}
                <div class="flex items-center justify-between gap-3 border-b border-[#eeebe3] px-4 py-4 sm:px-6">

                    <div class="flex min-w-0 items-center gap-3">

                        <div
                            class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#d7c19a] text-[#173b32] ">
                            <x-icon name="book-open" class="h-5 w-5" />

                            <span
                                class="absolute -bottom-1 -end-1 h-3 w-3 rounded-full border-2 border-[#fffefa] bg-success-500"></span>
                        </div>

                        <div class="min-w-0">

                            <h2 class="truncate text-sm font-bold text-ink-900">
                                {{ $activeConversation?->title ?: __('app.ai_title') }}
                            </h2>

                            <p class="mt-1 truncate text-[10px] text-ink-500">
                                {{ __('app.ai_assistant') }} · {{ __('app.ai_local') }}
                            </p>

                        </div>

                    </div>

                    <span
                        class="hidden shrink-0 rounded-lg bg-[#f7f6f0] px-3 py-2 text-[10px] font-semibold text-ink-600 sm:block">
                        {{ __('app.ai_model') }}: {{ config('ollama.model', 'qwen2.5:3b') }}
                    </span>

                </div>



                {{-- Messages Area --}}
                <div id="ai-messages"
                    class="min-h-0 flex-1 space-y-5 overflow-x-hidden overflow-y-auto bg-[#fbfaf6] p-4 sm:p-6">


                    @if ($messages->isEmpty())

                        {{-- Welcome Screen --}}
                        <div class="flex min-h-full flex-col items-center justify-center px-2 py-8 text-center">
                            <div
                                class="mb-5 flex h-[76px] w-[76px] items-center justify-center rounded-[26px] border border-[#e4d4b5] bg-[#d7c19a] text-[#173b32] shadow-soft">
                                <x-icon name="book-open" class="h-9 w-9" />
                            </div>

                            <p class="mb-2 text-[10px] font-bold tracking-[.2em] text-brass-600">
                                EMERALD INTELLIGENCE
                            </p>

                            <h3 class="text-lg font-bold text-ink-900 sm:text-xl">
                                {{ __('app.ai_welcome_title') }}
                            </h3>

                            <p class="mt-3 max-w-md text-xs leading-7 text-ink-500">
                                {{ __('app.ai_welcome_description') }}
                            </p>


                            {{-- Quick Questions --}}
                            <div class="mt-8 grid w-full max-w-2xl grid-cols-1 gap-3 sm:grid-cols-3">

                                <form method="POST" action="{{ route('admin.ai.conversations.store') }}">

                                    @csrf

                                    <input type="hidden" name="message" value="{{ __('app.ai_suggestion_inventory') }}">

                                    <button type="submit"
                                        class="flex min-h-[76px] w-full items-center gap-3 rounded-xl border border-[#e5e1d6] bg-[#fffefa] p-4 text-start transition-all hover:-translate-y-0.5 hover:border-[#c9b58e] hover:shadow-card">

                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#f1e9d8] text-brass-700">
                                            <x-icon name="chart" class="h-4 w-4" />
                                        </span>

                                        <span class="text-xs font-semibold leading-5 text-ink-700">
                                            {{ __('app.ai_suggestion_inventory') }}
                                        </span>

                                    </button>

                                </form>


                                <form method="POST" action="{{ route('admin.ai.conversations.store') }}">

                                    @csrf

                                    <input type="hidden" name="message" value="{{ __('app.ai_suggestion_orders') }}">

                                    <button type="submit"
                                        class="flex min-h-[76px] w-full items-center gap-3 rounded-xl border border-[#e5e1d6] bg-[#fffefa] p-4 text-start transition-all hover:-translate-y-0.5 hover:border-[#c9b58e] hover:shadow-card">

                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#f1e9d8] text-brass-700">
                                            <x-icon name="bag" class="h-4 w-4" />
                                        </span>

                                        <span class="text-xs font-semibold leading-5 text-ink-700">
                                            {{ __('app.ai_suggestion_orders') }}
                                        </span>

                                    </button>

                                </form>


                                <form method="POST" action="{{ route('admin.ai.conversations.store') }}">

                                    @csrf

                                    <input type="hidden" name="message" value="{{ __('app.ai_suggestion_books') }}">

                                    <button type="submit"
                                        class="flex min-h-[76px] w-full items-center gap-3 rounded-xl border border-[#e5e1d6] bg-[#fffefa] p-4 text-start transition-all hover:-translate-y-0.5 hover:border-[#c9b58e] hover:shadow-card">

                                        <span
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#f1e9d8] text-brass-700">
                                            <x-icon name="book" class="h-4 w-4" />
                                        </span>

                                        <span class="text-xs font-semibold leading-5 text-ink-700">
                                            {{ __('app.ai_suggestion_books') }}
                                        </span>

                                    </button>

                                </form>

                            </div>

                        </div>
                    @else
                        {{-- Existing Messages --}}
                        @foreach ($messages as $message)
                            @if ($message->role === 'user')
                                <div class="flex justify-end">

                                    <div class="max-w-[90%] sm:max-w-[82%]">

                                        <div class="mb-1.5 flex items-center justify-end gap-2 px-1">

                                            <span class="text-[10px] font-semibold text-ink-500">
                                                {{ __('app.ai_you') }}
                                            </span>

                                            <span class="text-[10px] text-ink-400">
                                                {{ $message->created_at?->format('H:i') }}
                                            </span>

                                        </div>

                                        <div dir="auto"
                                            class="rounded-2xl rounded-ee-md bg-[#4d3701] px-4  text-white shadow-sm">

                                            <p style="unicode-bidi: plaintext;"
                                                class="whitespace-pre-wrap break-words text-[14px] leading-7">
                                                {{ $message->content }}</p>

                                        </div>

                                    </div>

                                </div>
                            @else
                                <div class="flex items-start gap-2.5">

                                    <div
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#d7c19a] text-[#173b32]">
                                        <x-icon name="book-open" class="h-5 w-5" />
                                    </div>

                                    <div class="min-w-0 max-w-[94%] flex-1 sm:max-w-[86%]">

                                        <div class="mb-1.5 flex items-center gap-2 px-1">

                                            <span class="text-[10px] font-bold text-ink-800">
                                                {{ __('app.ai_assistant') }}
                                            </span>

                                            <span class="text-[10px] text-ink-400">
                                                {{ $message->created_at?->format('H:i') }}
                                            </span>

                                        </div>

                                        <div dir="auto"
                                            class="rounded-2xl rounded-es-md border border-[#e5e1d6] bg-[#fffefa] px-4 py-3.5 shadow-card">

                                            <div dir="auto" style="unicode-bidi: plaintext;"
                                                class="ai-markdown break-words text-[13px] leading-7 text-ink-800">
                                                {!! \Illuminate\Support\Str::markdown($message->content, [
                                                    'html_input' => 'strip',
                                                    'allow_unsafe_links' => false,
                                                ]) !!}
                                            </div>

                                        </div>

                                        <p class="mt-2 px-1 text-[9px] font-medium text-ink-400">
                                            LIBRARY AI · {{ __('app.ai_local') }}
                                        </p>

                                    </div>

                                </div>
                            @endif

                            @if (session('ai_error') && $loop->last && $message->role === 'user')
                                <form method="POST" action="{{ route('admin.ai.retry', $activeConversation->id) }}"
                                    class="mt-3 flex justify-end ai-chat-form ">
                                    @csrf

                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg border border-[#e5e1d6] bg-[#fffefa] px-3 py-2 text-xs font-semibold text-ink-700 transition hover:border-[#c9b58e] hover:bg-[#f7f6f0]">
                                        <x-icon name="refresh" class="h-4 w-4" />

                                        {{ __('app.ai_retry') }}
                                    </button>
                                </form>
                            @endif
                        @endforeach

                    @endif

                </div>



                {{-- Message Composer --}}
                <div class="border-t border-[#eeebe3] bg-[#fffefa] p-4 sm:p-5">

                    <form method="POST"
                        action="{{ $activeConversation
                            ? route('admin.ai.messages.store', $activeConversation->id)
                            : route('admin.ai.conversations.store') }}"
                        class="ai-chat-form">

                        @csrf

                        <div
                            class="rounded-2xl border border-[#e5e1d6] bg-[#fffefa] p-3 shadow-card transition-colors focus-within:border-[#c9b58e]">

                            <label for="ai-message" class="sr-only">
                                {{ __('app.ai_input_placeholder') }}
                            </label>

                            <textarea id="ai-message" name="message" rows="2" maxlength="4000" required
                                placeholder="{{ __('app.ai_input_placeholder') }}"
                                class="max-h-40 min-h-[56px] w-full resize-y border-0 bg-transparent px-2 py-2 text-[13px] leading-6 text-ink-900 outline-none placeholder:text-ink-400 focus:border-0 focus:ring-0">{{ old('message') }}</textarea>


                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#f0ede6] pt-3">

                                <p class="text-[10px] leading-5 text-ink-400">
                                    {{ __('app.ai_message_hint') }}
                                </p>

                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#173b32] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:-translate-y-0.5 hover:bg-[#285849] hover:shadow-md">

                                    {{ __('app.ai_send') }}

                                    <x-icon name="send" class="h-4 w-4" />

                                </button>

                            </div>

                        </div>

                    </form>

                    <p class="mt-3 text-center text-[10px] leading-5 text-ink-400">
                        {{ __('app.ai_footer_note') }}
                    </p>

                </div>

            </section>

        </div>

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const messages = document.getElementById('ai-messages');

            // استعادة موضع المحادثة بعد تحديث الصفحة
            if (sessionStorage.getItem('ai_scroll_bottom') === 'true') {

                sessionStorage.removeItem('ai_scroll_bottom');

                function scrollToBottom() {

                    if (messages) {
                        messages.scrollTop = messages.scrollHeight;
                    }

                    window.scrollTo(0, document.documentElement.scrollHeight);
                }

                setTimeout(scrollToBottom, 100);
                setTimeout(scrollToBottom, 400);
                setTimeout(scrollToBottom, 800);
            }

            // نماذج إرسال الرسائل
            const forms = document.querySelectorAll('.ai-chat-form');

            forms.forEach(function(form) {

                form.addEventListener('submit', function() {

                    // حفظ أننا نريد العودة لآخر المحادثة بعد التحديث
                    sessionStorage.setItem('ai_scroll_bottom', 'true');

                    const button = form.querySelector(
                        'button[type="submit"]'
                    );

                    if (!button) return;

                    button.disabled = true;

                    button.classList.add(
                        'opacity-60',
                        'cursor-not-allowed'
                    );

                    button.innerHTML = `
                    <span class="flex items-center gap-2">
                        <span class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>
                        جاري التحليل...
                    </span>
                `;
                });
            });

        });
    </script>
@endsection
