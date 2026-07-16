<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-violet-50 to-cyan-100 py-10">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-slate-800">Add Asset</h1>
                <p class="text-slate-500 mt-1">Create a new asset for cybersecurity assessment.</p>
            </div>

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-violet-600 via-fuchsia-600 to-cyan-500 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Asset Form</h2>
                    <p class="text-sm text-cyan-100">Fill in the asset details below.</p>
                </div>

                <form action="{{ route('assets.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Organization</label>
                        <select name="organization_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100">
                            <option value="">Select Organization</option>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected(old('organization_id') == $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                        @error('organization_id')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Asset Name</label>
                        <input type="text" name="asset_name" value="{{ old('asset_name') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100">
                        @error('asset_name')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Asset Type</label>
                        <input type="text" name="asset_type" value="{{ old('asset_type') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100">
                        @error('asset_type')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Asset Owner</label>
                        <input type="text" name="asset_owner" value="{{ old('asset_owner') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100">
                        @error('asset_owner')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Criticality</label>
                        <select name="criticality" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100">
                            <option value="">Select Criticality</option>
                            <option value="Low" @selected(old('criticality') == 'Low')>Low</option>
                            <option value="Medium" @selected(old('criticality') == 'Medium')>Medium</option>
                            <option value="High" @selected(old('criticality') == 'High')>High</option>
                        </select>
                        @error('criticality')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-violet-500 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-200 transition hover:-translate-y-0.5">
                            Save Asset
                        </button>
                        <a href="{{ route('assets.index') }}" class="inline-flex items-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>