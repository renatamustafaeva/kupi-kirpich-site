<a class="pc" href="/catalog/{{ $p->slug }}" data-fmt="{{ implode('|', $p->formats) }}" data-c="{{ $p->color }}" data-use="{{ implode('|', $p->uses) }}" data-base="{{ $p->is_base ? 'Базовый цвет' : 'Под заказ' }}">
 <div class="im"><img src="/{{ $p->mainPhoto() }}" alt="{{ $p->fullName() }}" loading="lazy"><img src="/{{ $p->photo }}" alt="" loading="lazy"><span class="badge {{ $p->is_base ? '' : 'o' }}">{{ $p->is_base ? $s['days'].' дней' : 'Под заказ' }}</span></div>
 <div><div class="tt"><h3>{{ $p->name }}</h3><span class="meta mono">{{ $p->sku }}</span></div><div class="meta">{{ $p->is_stone ? 'лист '.$s['stone_size'].' мм' : $s['brick_size'].' мм' }} · {{ mb_strtolower($p->texture) }}</div></div>
 <div class="pr">@if ($p->price_low)<b>{{ $p::rub($p->price_low) }}/м²</b><span class="meta">{{ mb_strtolower($s['season_high']) }} от {{ $p::rub($p->price_high) }}</span>@else<b>Цена по запросу</b>@endif</div>
</a>
