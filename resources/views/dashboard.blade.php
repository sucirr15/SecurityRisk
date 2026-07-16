<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-cyan-50 to-blue-100 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-slate-800">Security Risk Dashboard</h1>
                <p class="mt-2 text-slate-500">Overview of organizations, assets, vulnerabilities, and critical cyber risks.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-3xl bg-white p-6 shadow-xl shadow-slate-200/60 ring-1 ring-slate-100">
                    <p class="text-sm font-medium text-slate-500">Organizations</p>
                    <h2 class="mt-2 text-4xl font-bold text-slate-800">{{ $organizations }}</h2>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-xl shadow-slate-200/60 ring-1 ring-slate-100">
                    <p class="text-sm font-medium text-slate-500">Assets</p>
                    <h2 class="mt-2 text-4xl font-bold text-slate-800">{{ $assets }}</h2>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-xl shadow-slate-200/60 ring-1 ring-slate-100">
                    <p class="text-sm font-medium text-slate-500">Vulnerabilities</p>
                    <h2 class="mt-2 text-4xl font-bold text-slate-800">{{ $vulnerabilities }}</h2>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-xl shadow-red-100/60 ring-1 ring-red-100">
                    <p class="text-sm font-medium text-slate-500">Critical Risks</p>
                    <h2 class="mt-2 text-4xl font-bold text-red-600">{{ $criticalRisks }}</h2>
                </div>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                <div class="overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-200/60 ring-1 ring-slate-100 lg:col-span-2">
                    <div class="bg-gradient-to-r from-slate-900 via-blue-900 to-cyan-700 px-6 py-5">
                        <h3 class="text-lg font-semibold text-white">Risk Summary</h3>
                        <p class="text-sm text-cyan-100">Current overview of cybersecurity risk exposure.</p>
                    </div>

                    <div class="p-6">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Risk Posture</p>
                                <h4 class="mt-2 text-2xl font-bold text-slate-800">
                                    @if($criticalRisks > 0)
                                        Needs Immediate Attention
                                    @elseif($vulnerabilities > 0)
                                        Acceptable Risk
                                    @else
                                        Secure
                                    @endif
                                </h4>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Open Risk Rate</p>
                                <h4 class="mt-2 text-2xl font-bold text-slate-800">
                                    @if($vulnerabilities > 0)
                                        {{ round(($criticalRisks / $vulnerabilities) * 100) }}%
                                    @else
                                        0%
                                    @endif
                                </h4>
                            </div>
                        </div>

                        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-50">
                                    <tr class="text-left text-slate-600">
                                        <th class="px-4 py-3 font-semibold">Metric</th>
                                        <th class="px-4 py-3 font-semibold">Value</th>
                                        <th class="px-4 py-3 font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                                    <tr>
                                        <td class="px-4 py-3">Organizations Registered</td>
                                        <td class="px-4 py-3">{{ $organizations }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-600">Tracked</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3">Assets Registered</td>
                                        <td class="px-4 py-3">{{ $assets }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-600">Active</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3">Vulnerabilities Found</td>
                                        <td class="px-4 py-3">{{ $vulnerabilities }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-600">Monitored</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3">Critical Risks</td>
                                        <td class="px-4 py-3">{{ $criticalRisks }}</td>
                                        <td class="px-4 py-3">
                                            @if($criticalRisks > 0)
                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-600">Urgent</span>
                                            @else
                                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">Stable</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-8">
                            <h3 class="mb-4 text-lg font-semibold text-slate-800">Assets per Organization</h3>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <canvas id="organizationChart" height="120"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-200/60 ring-1 ring-slate-100">
                    <div class="bg-gradient-to-r from-fuchsia-600 via-blue-600 to-cyan-500 px-6 py-5">
                        <h3 class="text-lg font-semibold text-white">Risk Distribution</h3>
                        <p class="text-sm text-blue-100">Distribution of risk levels across vulnerabilities.</p>
                    </div>

                    <div class="space-y-5 p-6">
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm font-semibold">
                                <span class="text-red-600">Critical</span>
                                <span class="text-slate-700">{{ $criticalCount }}</span>
                            </div>
                            <div class="h-3 w-full rounded-full bg-slate-100">
                                <div class="h-3 rounded-full bg-red-500" style="width: {{ max($criticalCount * 20, $criticalCount > 0 ? 15 : 0) }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm font-semibold">
                                <span class="text-rose-600">High</span>
                                <span class="text-slate-700">{{ $highCount }}</span>
                            </div>
                            <div class="h-3 w-full rounded-full bg-slate-100">
                                <div class="h-3 rounded-full bg-rose-500" style="width: {{ max($highCount * 20, $highCount > 0 ? 15 : 0) }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm font-semibold">
                                <span class="text-amber-600">Medium</span>
                                <span class="text-slate-700">{{ $mediumCount }}</span>
                            </div>
                            <div class="h-3 w-full rounded-full bg-slate-100">
                                <div class="h-3 rounded-full bg-amber-400" style="width: {{ max($mediumCount * 20, $mediumCount > 0 ? 15 : 0) }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm font-semibold">
                                <span class="text-emerald-600">Low</span>
                                <span class="text-slate-700">{{ $lowCount }}</span>
                            </div>
                            <div class="h-3 w-full rounded-full bg-slate-100">
                                <div class="h-3 rounded-full bg-emerald-500" style="width: {{ max($lowCount * 20, $lowCount > 0 ? 15 : 0) }}%"></div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <canvas id="vulnerabilityChart" height="220"></canvas>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-semibold text-slate-700">Current Recommendation</p>
                            <p class="mt-2 text-sm text-slate-500">
                                Prioritize remediation for critical and high risks on sensitive assets.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const vulnerabilityCtx = document.getElementById('vulnerabilityChart');

        new Chart(vulnerabilityCtx, {
            type: 'pie',
            data: {
                labels: ['Critical', 'High', 'Medium', 'Low'],
                datasets: [{
                    data: [
                        {{ $criticalCount }},
                        {{ $highCount }},
                        {{ $mediumCount }},
                        {{ $lowCount }}
                    ],
                    backgroundColor: [
                        '#ef4444',
                        '#f43f5e',
                        '#f59e0b',
                        '#22c55e'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const organizationCtx = document.getElementById('organizationChart');

        new Chart(organizationCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($orgLabels) !!},
                datasets: [{
                    label: 'Assets',
                    data: {!! json_encode($orgCounts) !!},
                    backgroundColor: '#3b82f6',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>