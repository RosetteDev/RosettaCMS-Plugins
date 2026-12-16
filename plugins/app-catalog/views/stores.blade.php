@if($entry['kind'] === 'soon')
    <p><strong>Coming Soon</strong></p>
@elseif($entry['kind'] === 'available')
    <div class="app-store-links" style="display:flex;flex-wrap:wrap;gap:.75rem">
        @foreach(['apple' => 'App Store', 'google' => 'Google Play'] as $key => $label)
            @if(!empty($entry[$key]) && str_starts_with(strtolower($entry[$key]), $key === 'apple' ? 'https://apps.apple.com/' : 'https://play.google.com/store/apps/'))
                <a href="{{ $entry[$key] }}" style="background:#163d35;color:white;padding:.6em 1em;border-radius:2em;text-decoration:none">{{ $label }} ↗</a>
            @endif
        @endforeach
    </div>
@endif
