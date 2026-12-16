<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent"><h2 class="h5 mb-0">App Catalog</h2></div>
    <div class="card-body">
        <label for="catalog-kind" class="form-label">Display this page as</label>
        <select id="catalog-kind" class="form-select" name="app_catalog[kind]">
            @foreach(['none' => 'Standard page', 'catalog' => 'Catalog overview', 'soon' => 'App · Coming Soon', 'available' => 'App · Available Now'] as $key => $label)
                <option value="{{ $key }}" @selected(old('app_catalog.kind', $entry['kind'] ?? 'none') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="form-text">The overview lists published apps using their titles, excerpts and featured images.</p>
        @foreach(['apple' => 'App Store', 'google' => 'Google Play'] as $key => $label)
            <label class="form-label" for="catalog-{{ $key }}">{{ $label }} URL</label>
            <input class="form-control mb-2" type="url" id="catalog-{{ $key }}" name="app_catalog[{{ $key }}]"
                   value="{{ old('app_catalog.'.$key, $entry[$key] ?? '') }}" maxlength="2048">
        @endforeach
        <p class="form-text">Only Available Now apps show store links. Leave either link blank to hide it.</p>
    </div>
</div>
