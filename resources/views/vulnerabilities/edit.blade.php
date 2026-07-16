<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-rose-50 to-amber-100 py-10">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-slate-800">Edit Vulnerability</h1>
                <p class="text-slate-500 mt-1">Update the vulnerability record for the selected asset.</p>
            </div>

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-rose-600 via-fuchsia-600 to-amber-500 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Vulnerability Form</h2>
                    <p class="text-sm text-rose-100">Edit the vulnerability details below.</p>
                </div>

                <form action="{{ route('vulnerabilities.update', $vulnerability->id) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Asset</label>
                        <select name="asset_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-rose-500 focus:ring-4 focus:ring-rose-100">
                            <option value="">Select Asset</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}" @selected(old('asset_id', $vulnerability->asset_id) == $asset->id)>
                                    {{ $asset->organization->name }} - {{ $asset->asset_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('asset_id')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Vulnerability Name</label>
                        <input type="text" name="vulnerability_name" value="{{ old('vulnerability_name', $vulnerability->vulnerability_name) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-rose-500 focus:ring-4 focus:ring-rose-100">
                        @error('vulnerability_name')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                        <textarea name="description" rows="4" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-rose-500 focus:ring-4 focus:ring-rose-100">{{ old('description', $vulnerability->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Severity</label>
                        <select name="severity" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-rose-500 focus:ring-4 focus:ring-rose-100">
                            <option value="">Select Severity</option>
                            <option value="Low" @selected(old('severity', $vulnerability->severity) == 'Low')>Low</option>
                            <option value="Medium" @selected(old('severity', $vulnerability->severity) == 'Medium')>Medium</option>
                            <option value="High" @selected(old('severity', $vulnerability->severity) == 'High')>High</option>
                        </select>
                        @error('severity')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Status</label>
                        <select name="status" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-rose-500 focus:ring-4 focus:ring-rose-100">
                            <option value="Open" @selected(old('status', $vulnerability->status) == 'Open')>Open</option>
                            <option value="Mitigated" @selected(old('status', $vulnerability->status) == 'Mitigated')>Mitigated</option>
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-rose-500 to-amber-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-200 transition hover:-translate-y-0.5">
                            Update Vulnerability
                        </button>
                        <a href="{{ route('vulnerabilities.index') }}" class="inline-flex items-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>