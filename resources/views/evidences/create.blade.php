<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-emerald-50 to-cyan-100 py-10">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-slate-800">Add Evidence</h1>
                <p class="text-slate-500 mt-1">Upload audit evidence for a selected vulnerability.</p>
            </div>

            <div class="overflow-hidden rounded-3xl bg-white/90 shadow-2xl shadow-slate-200 ring-1 ring-white/60 backdrop-blur">
                <div class="bg-gradient-to-r from-emerald-700 via-cyan-700 to-blue-700 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">Evidence Form</h2>
                    <p class="text-sm text-emerald-100">Fill in the evidence details below.</p>
                </div>

                <form action="{{ route('evidences.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Vulnerability</label>
                        <select name="vulnerability_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">
                            <option value="">Select Vulnerability</option>
                            @foreach($vulnerabilities as $vulnerability)
                                <option value="{{ $vulnerability->id }}" @selected(old('vulnerability_id') == $vulnerability->id)>
                                    {{ $vulnerability->asset->organization->name }} - {{ $vulnerability->asset->asset_name }} - {{ $vulnerability->vulnerability_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('vulnerability_id')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Evidence Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">
                        @error('title')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Upload File</label>
                        <input type="file" name="file" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-slate-700 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">
                        @error('file')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-200 transition hover:-translate-y-0.5">
                            Upload Evidence
                        </button>
                        <a href="{{ route('evidences.index') }}" class="inline-flex items-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>