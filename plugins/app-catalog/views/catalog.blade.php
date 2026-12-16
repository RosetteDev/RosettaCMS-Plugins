@foreach(['available' => 'Available Now', 'soon' => 'Coming Soon'] as $kind => $label)
    @if($groups->has($kind))
        <section class="app-catalog" id="{{ $kind }}">
            <h2>{{ $label }}</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,17rem),1fr));gap:2rem;margin-bottom:3rem">
                @foreach($groups[$kind] as $app)
                    <article>
                        <a href="{{ route('page.show', $app->slug) }}">
                            @if($app->featured_image_url)
                                <img src="{{ $app->featured_image_url }}" alt="" loading="lazy" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:1rem">
                            @endif
                            <h3>{{ $app->title }}</h3>
                        </a>
                        @if($app->excerpt)<p>{{ $app->excerpt }}</p>@endif
                        @if($kind === 'available')
                            @include('app-catalog::stores', ['entry' => $app->meta['extensions']['app_catalog']])
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endforeach
