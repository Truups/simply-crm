@extends('layouts.auth')

@section('title', 'Login CRM')

@section('content')
    <section aria-labelledby="login-card-title"
        class="flex min-h-screen flex-col items-center justify-center bg-neutral-100 px-4 py-16">
        <div class="w-full max-w-sm">
            <div class="rounded-2xl bg-white p-6 shadow-xs ring-1 ring-neutral-950/10 sm:p-8">
                <h1 id="login-card-title" class="mt-6 text-2xl font-semibold tracking-tight text-neutral-950">
                    Sign in to Simply CRM
                </h1>
                <p class="mt-2 text-sm text-neutral-600">Welcome back. Enter your details to continue.</p>

                <form id="login-card-form" class="mt-8 space-y-4" method="POST" action="{{ route('login.attempt') }}">
                    @csrf

                    @if ($errors->any())
                        <div id="login-card-error" role="alert"
                            class="flex gap-2.5 rounded-lg bg-red-50 p-3 text-[13px] text-red-700 ring-1 ring-red-600/20 ring-inset">
                            <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" x2="12" y1="8" y2="12" />
                                <line x1="12" x2="12.01" y1="16" y2="16" />
                            </svg>
                            <p>{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <div>
                        <label for="login-card-email"
                            class="mb-1.5 block text-sm font-medium text-neutral-950">Email</label>
                        <input id="login-card-email" name="email" type="email" autocomplete="email" required
                            value="{{ old('email') }}" placeholder="john@simplycrm.com"
                            class="block h-10 w-full rounded-lg bg-neutral-100 px-3 text-sm text-neutral-950 outline-1 -outline-offset-1 outline-neutral-200 placeholder:text-neutral-600 hover:outline-neutral-300 focus:outline-2 focus:-outline-offset-2 focus:outline-zinc-950" />
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-4">
                            <label for="login-card-password" class="text-sm font-medium text-neutral-950">Password</label>
                            <a href="#"
                                class="rounded-sm text-sm text-neutral-600 transition-colors duration-150 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950">Forgot
                                password?</a>
                        </div>
                        <div class="relative">
                            <input id="login-card-password" name="password" type="password" autocomplete="current-password"
                                required
                                class="block h-10 w-full rounded-lg bg-neutral-100 pr-11 pl-3 text-sm text-neutral-950 outline-1 -outline-offset-1 outline-neutral-200 hover:outline-neutral-300 focus:outline-2 focus:-outline-offset-2 focus:outline-zinc-950 aria-[invalid=true]:outline-red-600" />
                            <button type="button" id="login-card-toggle" aria-label="Show password" aria-pressed="false"
                                aria-controls="login-card-password"
                                class="group absolute inset-y-0 right-0 flex w-10 cursor-pointer items-center justify-center rounded-r-lg text-neutral-600 transition-colors duration-150 hover:text-neutral-950 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-zinc-950">
                                <svg class="size-4 group-aria-pressed:hidden" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path
                                        d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="hidden size-4 group-aria-pressed:block" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path
                                        d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                    <path
                                        d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                    <path d="m2 2 20 20" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="login-card-submit"
                        class="group mt-2 inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-indigo-400 px-4 text-sm font-medium text-white shadow-xs transition-colors duration-150 hover:bg-indigo-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-950 active:translate-y-px disabled:cursor-not-allowed disabled:opacity-60">
                        <svg class="hidden size-4 animate-spin group-aria-busy:block motion-reduce:animate-none"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                        </svg>
                        <span id="login-card-submit-label">Sign in</span>
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-neutral-600">
                New to Simply CRM?
                <a href="#"
                    class="rounded-sm font-medium text-zinc-950 underline decoration-zinc-950/30 underline-offset-4 transition-colors duration-150 hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950">Create
                    an account</a>
            </p>
        </div>
    </section>

    <script>
        const toggle = document.getElementById('login-card-toggle');
        const password = document.getElementById('login-card-password');
        toggle.addEventListener('click', () => {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show);
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });

        const form = document.getElementById('login-card-form');
        const submit = document.getElementById('login-card-submit');
        form.addEventListener('submit', () => {
            submit.setAttribute('aria-busy', 'true');
            submit.disabled = true;
        });
    </script>
@endsection
