<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-semibold text-slate-800 mb-1">Nom de la catégorie *</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $category->name ?? '') }}"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Ex: Sécurité Laravel"
        >
        @error('name')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="color" class="block text-sm font-semibold text-slate-800 mb-1">Couleur du badge *</label>
        <select
            id="color"
            name="color"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500"
        >
            @foreach($colors as $value => $label)
                <option value="{{ $value }}" @selected(old('color', $category->color ?? 'indigo') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('color')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-slate-800 mb-1">Description</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Brève description du thème..."
        >{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
