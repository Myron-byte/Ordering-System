<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up | The Classic Club</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="min-h-screen grid lg:grid-cols-[0.95fr_1.05fr]">
        <section class="flex items-center justify-center bg-slate-100 px-6 py-12 text-slate-900 sm:px-10">
            <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl shadow-slate-300/50 ring-1 ring-slate-200">
                <div class="mb-8">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-sky-700">Create account</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight">Sign up</h2>
                    <p class="mt-2 text-sm text-slate-500">Create your user account to access the ordering system.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                        <input id="password" name="password" type="password" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    </div>

                    <button type="submit" class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Create account
                    </button>
                </form>

                <p class="mt-6 text-sm text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-sky-700 hover:text-sky-900">Sign in</a>
                </p>
            </div>
        </section>

        <section class="relative flex items-end overflow-hidden bg-[radial-gradient(circle_at_top_right,_rgba(56,189,248,0.25),_transparent_35%),linear-gradient(135deg,_#020617,_#0f172a_55%,_#111827)] px-8 py-12 sm:px-12 lg:px-16">
            <div class="absolute inset-0 opacity-40" style="background-image: linear-gradient(rgba(148,163,184,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,0.08) 1px, transparent 1px); background-size: 44px 44px;"></div>
            <div class="relative max-w-2xl space-y-6">
                <div class="inline-flex items-center rounded-full border border-sky-400/30 bg-sky-400/10 px-4 py-2 text-sm text-sky-200">
                    New user access
                </div>
                <h1 class="text-4xl font-semibold tracking-tight sm:text-5xl">Register once, then manage the full system from your own account.</h1>
                <p class="max-w-xl text-base leading-7 text-slate-300 sm:text-lg">
                    Use the sign up page to create the first account, then return to the dashboard and start using the protected admin screens.
                </p>
            </div>
        </section>
    </div>
</body>
</html>