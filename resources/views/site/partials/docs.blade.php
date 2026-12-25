<div class="docs" style="{{ $style ?? '' }}">
@foreach (config('site.docs') as $doc)
 <div class="doc"><button type="button" data-doc="{{ $doc['img'] }}" aria-label="Открыть: {{ $doc['title'] }}"><img src="/img/{{ $doc['img'] }}.jpg" alt="{{ $doc['title'] }}" loading="lazy"></button><div><h3>{{ $doc['title'] }}</h3><span class="mono">{{ $doc['number'] }}</span><p>{{ $doc['text'] }}</p><div class="cls">@foreach ($doc['marks'] as $mark)<span>{{ $mark }}</span>@endforeach</div></div></div>
@endforeach
</div>
