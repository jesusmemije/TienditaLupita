@php
    $topClientMaxSales = (float) ($topClients->first()->delivered_sales ?? 0);
@endphp
@if ($topClients->isNotEmpty())
    <ol class="divide-y divide-stone-100">
        @foreach ($topClients as $client)
            <li class="flex items-center gap-3 py-3">
                <span
                    @class([
                        'grid size-9 shrink-0 place-items-center rounded-lg text-xs font-extrabold',
                        'bg-[var(--brand)] text-white' => $loop->first,
                        'bg-stone-100 text-stone-500' => !$loop->first,
                    ])>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                        <p class="truncate text-sm font-bold">{{ $client->name }}</p>
                        <p class="shrink-0 text-xs text-stone-500">{{ $client->delivered_order_count }}
                            {{ $client->delivered_order_count === 1 ? 'pedido' : 'pedidos' }}</p>
                    </div>
                    @if ($client->internal_name)
                        <p class="truncate text-xs text-stone-500">{{ $client->internal_name }}</p>
                    @endif
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-stone-100" role="presentation">
                        <span class="block h-full rounded-full bg-[var(--brand)]"
                            style="width: {{ $topClientMaxSales > 0 ? min(100, ((float) $client->delivered_sales / $topClientMaxSales) * 100) : 0 }}%"></span>
                    </div>
                </div>
                <span
                    class="shrink-0 text-sm font-extrabold tabular-nums">${{ number_format((float) $client->delivered_sales, 2) }}</span>
            </li>
        @endforeach
    </ol>
@else
    <p class="py-8 text-center text-sm text-stone-500">Cuando completes una entrega, tus mejores clientas aparecerán aquí.</p>
@endif
