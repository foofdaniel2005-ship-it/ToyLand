@props(['order'])

@php
$badgeColor = match ($order->status->title) {
'собран' => 'blue',
'доставлен' => 'green',
'отменён' => 'red',
default => 'zinc',
};
@endphp

<flux:card class="space-y-4">
    <div class="flex items-start justify-between gap-4">
        <div>
            <flux:heading level="2">{{ $order->product->title }}</flux:heading>
            <flux:text>
                {{ $order->product->category }} · {{ $order->quantity }} шт. × {{ $order->product->priceLabel() }}
            </flux:text>
        </div>

        <div>
            @if (isset($status))
            {{ $status }}
            @else
            <flux:badge :color="$badgeColor">{{ $order->status->title }}</flux:badge>
            @endif
        </div>
    </div>

    <dl class="grid grid-cols-1 gap-x-4 gap-y-2 text-sm sm:grid-cols-[150px_1fr]">
        {{ $slot }}

        <dt class="text-zinc-500">Сумма заказа</dt>
        <dd class="font-semibold">{{ $order->totalLabel() }}</dd>

        <dt class="text-zinc-500">Доставка</dt>
        <dd>{{ $order->date->format('d.m.Y') }}, {{ $order->address }}</dd>

        <dt class="text-zinc-500">Способ оплаты</dt>
        <dd>{{ $order->payment }}</dd>
    </dl>
</flux:card>