<a class="pc" href="/catalog/{{ $p->slug }}" data-fmt="{{ implode('|', $p->formats) }}" data-c="{{ $p->color }}" data-use="{{ implode('|', $p->uses) }}" data-base="{{ $p->is_base ? 'Базовый цвет' : 'Под заказ' }}">
 <div class="im"><img src="/img/{{ $p->cover() }}.jpg" alt="{{ $p->fullName() }}" loading="lazy"><img src="/img/{{ $p->photo }}.jpg" alt="" loading="lazy"><span class="badge {{ $p->is_base ? '' : 'o' }}">{{ $p->is_base ? '5 дней' : 'Под заказ' }}</span></div>
 <div><div class="tt"><h3>{{ $p->name }}</h3><span class="meta mono">{{ $p->sku }}</span></div><div class="meta">{{ $p->is_stone ? 'лист 980 × 490 мм' : '350 × 60 × 3 мм' }} · {{ mb_strtolower($p->texture) }}</div></div>
 <div class="pr">@if ($p->price_low)<b>{{ $p::rub($p->price_low) }}/м²</b><span class="meta">май–октябрь от {{ $p::rub($p->price_high) }}</span>@else<b>Цена по запросу</b>@endif</div>
</a>
