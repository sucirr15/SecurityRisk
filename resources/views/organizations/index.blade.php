<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-cyan-50 to-blue-100 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">Organizations</h1>
                    <p class="text-slate-500 mt-1">Manage organization profiles for security audit assessments.</p>
                </div>
                <a href="{{ route('organizations.create') }}" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-300 transition hover:-translate-y-0.5">
                    Add Organization
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-slate-900 via-blue-900 to-cyan-700 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Organization List</h2>
                    <p class="text-sm text-cyan-100">All registered organizations in the audit system.</p>
                </div>

                <div class="p-6">
                    @if($organizations->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b border-slate-200 text-left text-sm font-semibold text-slate-600">
                                        <th class="px-4 py-4">Name</th>
                                        <th class="px-4 py-4">Business Sector</th>
                                        <th class="px-4 py-4">Employees</th>
                                        <th class="px-4 py-4">System Type</th>
                                        <th class="px-4 py-4">Exposure Level</th>
                                        <th class="px-4 py-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-slate-700">
                                    @foreach($organizations as $organization)
                                        <tr class="border-b border-slate-100 transition hover:bg-slate-50/80">
                                            <td class="px-4 py-4 font-semibold text-slate-800">{{ $organization->name }}</td>
                                            <td class="px-4 py-4">{{ $organization->business_sector }}</td>
                                            <td class="px-4 py-4">{{ $organization->employee_count }}</td>
                                            <td class="px-4 py-4">{{ $organization->system_type }}</td>
                                            <td class="px-4 py-4">
                                                @if($organization->exposure_level === 'High')
                                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600">High</span>
                                                @elseif($organization->exposure_level === 'Medium')
                                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-600">Medium</span>
                                                @else
                                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">Low</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="flex items-center gap-3">
                                                    <a href="{{ route('organizations.edit', $organization->id) }}" class="rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 transition hover:bg-blue-100">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('organizations.destroy', $organization->id) }}" method="POST" onsubmit="return confirm('Delete this organization?')">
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
                            <h3 class="text-xl font-bold text-slate-700">No organizations found</h3>
                            <p class="mt-2 text-sm text-slate-500">Start by adding your first organization profile.</p>
                            <a href="{{ route('organizations.create') }}" class="mt-5 inline-flex items-center rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-300 transition hover:-translate-y-0.5">
                                Create Organization
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>