<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-emerald-50 to-cyan-100 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">Evidence</h1>
                    <p class="text-slate-500 mt-1">Manage uploaded audit evidence for vulnerabilities.</p>
                </div>

                <a href="{{ route('evidences.create') }}"
                   class="rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-4 py-2 text-white shadow hover:opacity-90">
                    Add Evidence
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-emerald-700 via-cyan-700 to-blue-700 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Evidence List</h2>
                    <p class="text-sm text-emerald-100">All uploaded security audit evidence.</p>
                </div>

                <div class="p-6">
                    @if($evidences->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b border-slate-200 text-left text-sm font-semibold text-slate-600">
                                        <th class="px-4 py-4">Organization</th>
                                        <th class="px-4 py-4">Asset</th>
                                        <th class="px-4 py-4">Vulnerability</th>
                                        <th class="px-4 py-4">Title</th>
                                        <th class="px-4 py-4">File</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-slate-700">
                                    @foreach($evidences as $evidence)
                                        <tr class="border-b border-slate-100 transition hover:bg-slate-50/80">
                                            <td class="px-4 py-4 font-semibold text-slate-800">{{ $evidence->vulnerability->asset->organization->name }}</td>
                                            <td class="px-4 py-4">{{ $evidence->vulnerability->asset->asset_name }}</td>
                                            <td class="px-4 py-4">{{ $evidence->vulnerability->vulnerability_name }}</td>
                                            <td class="px-4 py-4">{{ $evidence->title }}</td>
                                            <td class="px-4 py-4">
                                                <a href="{{ asset('storage/' . $evidence->file_path) }}" target="_blank" class="rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 transition hover:bg-blue-100">
                                                    View File
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                            <h3 class="text-xl font-bold text-slate-700">No evidence found</h3>
                            <p class="mt-2 text-sm text-slate-500">Start by uploading your first audit evidence.</p>
                            <a href="{{ route('evidences.create') }}" class="mt-5 inline-flex items-center rounded-2xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-200 transition hover:-translate-y-0.5">
                                Upload Evidence
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>