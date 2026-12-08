<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10 bg-slate-50 dark:bg-slate-950">
        <div class="w-full max-w-md rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 border-t-4 border-t-indigo-600 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/80 dark:border-slate-800 text-center">
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5 text-lg font-bold tracking-tight text-slate-900 dark:text-white">
                    <span class="h-8 w-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-sm font-bold">
                        M
                    </span>
                    <span>Maintenance Request System</span>
                </a>
            </div>

            <div class="p-6 sm:p-7 space-y-5">
                <div class="text-center">
                    <h1 class="text-xl font-semibold text-slate-900 dark:text-white">Sign in</h1>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Enter your credentials to access the dashboard.
                    </p>
                </div>

                @if (session('status'))
                    <div class="rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <x-inputs.form-input type="email" id="email" label="Email" :value="old('email')"
                        placeholder="Enter your email" required autofocus />

                    <x-inputs.form-input type="password" id="password" label="Password"
                        placeholder="Enter your password" required />

                    <div class="flex items-center justify-between gap-2 pt-1">
                        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                            <x-inputs.checkbox id="remember_me" name="remember" />
                            <span class="text-sm text-slate-600 dark:text-slate-400">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </div>

                    <x-inputs.button-primary class="w-full mt-2" wire:loading.attr="disabled">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i>{{ __('Login') }}
                    </x-inputs.button-primary>

                    @if (Route::has('register'))
                        <p class="pt-2 text-center text-sm text-slate-600 dark:text-slate-400">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                Register
                            </a>
                        </p>
                    @endif
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>