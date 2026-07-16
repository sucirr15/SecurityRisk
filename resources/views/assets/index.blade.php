<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-violet-50 to-cyan-100 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">Assets</h1>
                    <p class="text-slate-500 mt-1">Manage organization assets for cybersecurity risk assessment.</p>
                </div>
                <a href="{{ route('assets.create') }}" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-violet-500 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-200 transition hover:-translate-y-0.5">
                    Add Asset
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-slate-900 via-violet-900 to-cyan-700 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Asset List</h2>
                    <p class="text-sm text-cyan-100">All registered assets in the audit system.</p>
                </div>

                <div class="p-6">
                    @if($assets->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b border-slate-200 text-left text-sm font-semibold text-slate-600">
                                        <th class="px-4 py-4">Organization</th>
                                        <th class="px-4 py-4">Asset Name</th>
                                        <th class="px-4 py-4">Asset Type</th>
                                        <th class="px-4 py-4">Asset Owner</th>
                                        <th class="px-4 py-4">Criticality</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-slate-700">
                                    @foreach($assets as $asset)
                                        <tr class="border-b border-slate-100 transition hover:bg-slate-50/80">
                                            <td class="px-4 py-4 font-semibold text-slate-800">{{ $asset->organization->name }}</td>
                                            <td class="px-4 py-4">{{ $asset->asset_name }}</td>
                                            <td class="px-4 py-4">{{ $asset->asset_type }}</td>
                                            <td class="px-4 py-4">{{ $asset->asset_owner }}</td>
                                            <td class="px-4 py-4">
                                                @if($asset->criticality === 'High')
                                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600">High</span>
                                                @elseif($asset->criticality === 'Medium')
                                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-600">Medium</span>
                                                @else
                                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">Low</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                            <h3 class="text-xl font-bold text-slate-700">No assets found</h3>
                            <p class="mt-2 text-sm text-slate-500">Start by adding your first asset.</p>
                            <a href="{{ route('assets.create') }}" class="mt-5 inline-flex items-center rounded-2xl bg-gradient-to-r from-violet-500 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-200 transition hover:-translate-y-0.5">
                                Create Asset
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>