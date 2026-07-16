<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-rose-50 to-amber-100 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">Vulnerabilities</h1>
                    <p class="text-slate-500 mt-1">Manage detected vulnerabilities for each asset.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('vulnerabilities.create') }}"
                       class="rounded-2xl bg-gradient-to-r from-blue-500 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-200 transition hover:-translate-y-0.5">
                        Add Vulnerability
                    </a>

                    <a href="{{ route('vulnerabilities.export.pdf') }}"
                       class="rounded-2xl bg-gradient-to-r from-rose-500 to-red-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-200 transition hover:-translate-y-0.5">
                        Export PDF
                    </a>

                    <a href="{{ route('vulnerabilities.export.excel') }}"
                       class="rounded-2xl bg-gradient-to-r from-emerald-500 to-green-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-200 transition hover:-translate-y-0.5">
                        Export Excel
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-slate-900 via-rose-700 to-amber-500 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Vulnerability List</h2>
                    <p class="text-sm text-rose-100">All registered vulnerabilities in the audit system.</p>
                </div>

                <div class="p-6">
                    @if($vulnerabilities->count())

                        <form method="GET" action="{{ route('vulnerabilities.index') }}" class="mb-6 flex flex-wrap gap-3">
                            <input
                                type="text"
                                name="search"
                                placeholder="Search vulnerability..."
                                value="{{ request('search') }}"
                                class="w-64 rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 shadow-sm"
                            >

                            <select name="severity" class="rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 shadow-sm">
                                <option value="">All Severity</option>
                                <option value="High" @selected(request('severity') == 'High')>High</option>
                                <option value="Medium" @selected(request('severity') == 'Medium')>Medium</option>
                                <option value="Low" @selected(request('severity') == 'Low')>Low</option>
                            </select>

                            <select name="risk_level" class="rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 shadow-sm">
                                <option value="">All Risk</option>
                                <option value="Critical" @selected(request('risk_level') == 'Critical')>Critical</option>
                                <option value="High" @selected(request('risk_level') == 'High')>High</option>
                                <option value="Medium" @selected(request('risk_level') == 'Medium')>Medium</option>
                                <option value="Low" @selected(request('risk_level') == 'Low')>Low</option>
                            </select>

                            <select name="status" class="rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 shadow-sm">
                                <option value="">All Status</option>
                                <option value="Open" @selected(request('status') == 'Open')>Open</option>
                                <option value="Resolved" @selected(request('status') == 'Resolved')>Resolved</option>
                                <option value="Mitigated" @selected(request('status') == 'Mitigated')>Mitigated</option>
                            </select>

                            <button type="submit" class="rounded-2xl bg-gradient-to-r from-blue-500 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-200 transition hover:-translate-y-0.5">
                                Filter
                            </button>

                            <a href="{{ route('vulnerabilities.index') }}" class="rounded-2xl border border-slate-200 bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-200">
                                Reset
                            </a>
                        </form>

                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b border-slate-200 text-left text-sm font-semibold text-slate-600">
                                        <th class="px-4 py-4">Organization</th>
                                        <th class="px-4 py-4">Asset</th>
                                        <th class="px-4 py-4">Vulnerability</th>
                                        <th class="px-4 py-4">Severity</th>
                                        <th class="px-4 py-4">Risk Level</th>
                                        <th class="px-4 py-4">Status</th>
                                        <th class="px-4 py-4">Evidence</th>
                                        <th class="px-4 py-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-slate-700">
                                    @foreach($vulnerabilities as $vulnerability)
                                        <tr class="border-b border-slate-100 transition hover:bg-slate-50/80">
                                            <td class="px-4 py-4 font-semibold text-slate-800">
                                                {{ $vulnerability->asset->organization->name ?? '-' }}
                                            </td>
                                            <td class="px-4 py-4">
                                                {{ $vulnerability->asset->asset_name ?? '-' }}
                                            </td>
                                            <td class="px-4 py-4">
                                                {{ $vulnerability->vulnerability_name }}
                                            </td>
                                            <td class="px-4 py-4">
                                                @if($vulnerability->severity === 'High')
                                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600">High</span>
                                                @elseif($vulnerability->severity === 'Medium')
                                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-600">Medium</span>
                                                @else
                                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">Low</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4">
                                                @if($vulnerability->risk_level === 'Critical')
                                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Critical</span>
                                                @elseif($vulnerability->risk_level === 'High')
                                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600">High</span>
                                                @elseif($vulnerability->risk_level === 'Medium')
                                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-600">Medium</span>
                                                @else
                                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">Low</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4">
                                                @if($vulnerability->status === 'Open')
                                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600">Open</span>
                                                @elseif($vulnerability->status === 'Resolved')
                                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-600">Resolved</span>
                                                @else
                                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">{{ $vulnerability->status }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4">
                                                @forelse($vulnerability->evidences as $evidence)
                                                    <a href="{{ asset('storage/' . $evidence->file_path) }}"
                                                       target="_blank"
                                                       class="inline-flex rounded-xl bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-600 transition hover:bg-sky-100">
                                                        View
                                                    </a>
                                                @empty
                                                    <span class="text-xs text-slate-400">No evidence</span>
                                                @endforelse
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('evidence.create', $vulnerability->id) }}"
                                                       class="rounded-xl bg-green-50 px-3 py-2 text-xs font-semibold text-green-600 transition hover:bg-green-100">
                                                        Evidence
                                                    </a>

                                                    <a href="{{ route('vulnerabilities.edit', $vulnerability->id) }}"
                                                       class="rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 transition hover:bg-blue-100">
                                                        Edit
                                                    </a>

                                                        <a href="{{ route('vulnerabilities.show', $vulnerability->id) }}"
                                                        class="rounded-xl bg-purple-50 px-3 py-2 text-xs font-semibold text-purple-600 transition hover:bg-purple-100">
                                                        Checklist
                                                        </a>
                                                    <form action="{{ route('vulnerabilities.destroy', $vulnerability->id) }}" method="POST" onsubmit="return confirm('Delete this vulnerability?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="rounded-xl bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                            <h3 class="text-xl font-bold text-slate-700">No vulnerabilities found</h3>
                            <p class="mt-2 text-sm text-slate-500">Start by adding your first vulnerability.</p>
                            <a href="{{ route('vulnerabilities.create') }}"
                               class="mt-5 inline-flex items-center rounded-2xl bg-gradient-to-r from-rose-500 to-amber-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-200 transition hover:-translate-y-0.5">
                                Create Vulnerability
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>