<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-purple-50 to-cyan-100 py-10">
        <div class="mx-auto max-w-5xl px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-purple-600 via-blue-500 to-cyan-500 px-8 py-6">
                    <h2 class="text-3xl font-bold text-white">{{ $vulnerability->vulnerability_name }}</h2>
                    <p class="mt-2 text-sm text-white/90">{{ $vulnerability->description }}</p>
                </div>

                <div class="p-8">
                    @if(session('success'))
                        <div class="mb-4 rounded-2xl bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-6 grid gap-4 md:grid-cols-4">
                        <div class="rounded-2xl bg-rose-50 p-4">
                            <p class="text-sm text-slate-500">Severity</p>
                            <p class="mt-1 font-semibold text-rose-600">{{ $vulnerability->severity }}</p>
                        </div>

                        <div class="rounded-2xl bg-amber-50 p-4">
                            <p class="text-sm text-slate-500">Risk Level</p>
                            <p class="mt-1 font-semibold text-amber-600">{{ $vulnerability->risk_level }}</p>
                        </div>

                        <div class="rounded-2xl bg-sky-50 p-4">
                            <p class="text-sm text-slate-500">Status</p>
                            <p class="mt-1 font-semibold text-sky-600">{{ $vulnerability->status }}</p>
                        </div>

                        <div class="rounded-2xl bg-emerald-50 p-4">
                            <p class="text-sm text-slate-500">Compliance Score</p>
                            <p class="mt-1 font-semibold text-emerald-600">{{ $complianceScore }}%</p>
                        </div>
                    </div>

                    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-800">Audit Finding</h3>
                        <p class="mt-3 text-sm text-slate-500">Finding Level</p>
                        <p class="text-base font-semibold text-rose-600">{{ $auditFinding }}</p>

                        <p class="mt-4 text-sm text-slate-500">Description</p>
                        <p class="text-sm text-slate-700">{{ $findingDescription }}</p>

                        <p class="mt-4 text-sm text-slate-500">Non-Compliant Controls</p>
                        <p class="text-sm font-semibold text-slate-800">{{ $nonCompliantCount }}</p>

                       <p class="mt-4 text-sm text-slate-500">Recommendation</p>
                        <p class="text-sm text-slate-700">{{ $recommendation }}</p>

                        </div>

                        <div class="mb-6 rounded-2xl border border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-900 p-6 shadow-sm">
                            <h3 class="text-lg font-bold text-white">AI Audit Advisor</h3>

                            <p class="mt-3 text-sm text-slate-300">Audit Status</p>
                            <p class="text-base font-semibold text-cyan-300">{{ $aiAuditStatus }}</p>

                            <p class="mt-4 text-sm text-slate-300">AI Insight</p>
                            <p class="text-sm text-slate-100">{{ $aiInsight }}</p>

                            <p class="mt-4 text-sm text-slate-300">Recommended Next Action</p>
                            <p class="text-sm text-slate-100">{{ $aiNextAction }}</p>
                        </div>

                        <div class="overflow-hidden rounded-2xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Control</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Checklist</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($vulnerability->auditChecklists as $check)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-slate-800">{{ $check->control_name }}</td>
                                        <td class="px-6 py-4 text-sm text-slate-600">{{ $check->check_item }}</td>
                                        <td class="px-6 py-4">
                                            @if($check->status === 'Compliant')
                                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                                    {{ $check->status }}
                                                </span>
                                            @else
                                                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-600">
                                                    {{ $check->status }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('audit-checklists.update', $check->id) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-cyan-500 focus:ring-cyan-500">
                                                    <option value="Non-Compliant" {{ $check->status === 'Non-Compliant' ? 'selected' : '' }}>Non-Compliant</option>
                                                    <option value="Compliant" {{ $check->status === 'Compliant' ? 'selected' : '' }}>Compliant</option>
                                                </select>
                                                <button type="submit"
                                                    class="rounded-xl bg-cyan-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-cyan-600">
                                                    Update
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-6 text-center text-sm text-slate-500">
                                            No audit checklist found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('vulnerabilities.index') }}"
                           class="inline-flex rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>