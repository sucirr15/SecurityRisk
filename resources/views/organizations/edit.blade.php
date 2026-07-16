<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-fuchsia-50 to-cyan-100 py-10">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-slate-800">Edit Organization</h1>
                <p class="text-slate-500 mt-1">Update the organization profile for the audit system.</p>
            </div>

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-fuchsia-600 via-blue-600 to-cyan-500 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Organization Form</h2>
                    <p class="text-sm text-blue-100">Edit the organization details below.</p>
                </div>

                <form action="{{ route('organizations.update', $organization->id) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Organization Name</label>
                        <input type="text" name="name" value="{{ old('name', $organization->name) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100">
                        @error('name')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Business Sector</label>
                        <input type="text" name="business_sector" value="{{ old('business_sector', $organization->business_sector) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100">
                        @error('business_sector')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Employee Count</label>
                        <input type="number" name="employee_count" value="{{ old('employee_count', $organization->employee_count) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100">
                        @error('employee_count')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">System Type</label>
                        <select name="system_type" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100">
                            <option value="">Select System Type</option>
                            <option value="Web" @selected(old('system_type', $organization->system_type) == 'Web')>Web</option>
                            <option value="Mobile" @selected(old('system_type', $organization->system_type) == 'Mobile')>Mobile</option>
                            <option value="Internal Network" @selected(old('system_type', $organization->system_type) == 'Internal Network')>Internal Network</option>
                            <option value="Cloud" @selected(old('system_type', $organization->system_type) == 'Cloud')>Cloud</option>
                        </select>
                        @error('system_type')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-fuchsia-500 to-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-fuchsia-200 transition hover:-translate-y-0.5">
                            Update Organization
                        </button>
                        <a href="{{ route('organizations.index') }}" class="inline-flex items-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>