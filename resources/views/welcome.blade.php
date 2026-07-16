<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Risk Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950 text-white min-h-screen">

    <div class="min-h-screen flex flex-col">
        
        <header class="w-full px-6 lg:px-12 py-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-wide text-cyan-400">SRM System</h1>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="rounded-xl bg-cyan-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/30 hover:bg-cyan-400 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl border border-white/20 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 transition">
                        Log in
                    </a>

                    <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/30 hover:opacity-90 transition">
                        Register
                    </a>
                @endauth
            </div>
        </header>

        <main class="flex-1 flex items-center">
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full">
                <div class="grid lg:grid-cols-2 gap-12 items-center">

                    <div>
                        <span class="inline-flex rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-1 text-sm font-medium text-cyan-300 mb-6">
                            Cybersecurity Audit Platform
                        </span>

                        <h2 class="text-4xl lg:text-6xl font-bold leading-tight">
                            Security Risk
                            <span class="bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">
                                Management System
                            </span>
                        </h2>

                        <p class="mt-6 text-lg text-slate-300 leading-8 max-w-xl">
                            A modern web-based platform to manage organizations, assets, vulnerabilities, evidence, and security risk reports in one place.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="{{ route('login') }}" class="rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-500/30 hover:opacity-90 transition">
                                Get Started
                            </a>

                            <a href="{{ route('register') }}" class="rounded-2xl border border-white/20 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
                                Create Account
                            </a>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur shadow-2xl">
                            <div class="text-cyan-400 text-3xl mb-3">🏢</div>
                            <h3 class="text-xl font-semibold">Organizations</h3>
                            <p class="mt-2 text-sm text-slate-300">Manage organization profiles for audit assessments.</p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur shadow-2xl">
                            <div class="text-cyan-400 text-3xl mb-3">💻</div>
                            <h3 class="text-xl font-semibold">Assets</h3>
                            <p class="mt-2 text-sm text-slate-300">Register and classify critical organizational assets.</p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur shadow-2xl">
                            <div class="text-cyan-400 text-3xl mb-3">⚠️</div>
                            <h3 class="text-xl font-semibold">Vulnerabilities</h3>
                            <p class="mt-2 text-sm text-slate-300">Track discovered vulnerabilities and calculate risk level.</p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur shadow-2xl">
                            <div class="text-cyan-400 text-3xl mb-3">📄</div>
                            <h3 class="text-xl font-semibold">Reports</h3>
                            <p class="mt-2 text-sm text-slate-300">Export security risk reports to PDF and Excel formats.</p>
                        </div>
                    </div>

                </div>
            </div>
        </main>

        <footer class="px-6 lg:px-12 py-6 text-center text-sm text-slate-400">
            Security Risk Management System © {{ date('Y') }}
        </footer>

    </div>

</body>
</html>