<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Мои заказы')] class extends Component {
    public function with(): array
    {
        $orders = auth()->user()->orders()->with(['status', 'product'])->latest()->get();

        return [
            'orders' => $orders,
            'sum' => $orders->where('status.title', '!=', 'отменён')->sum('total'),
        ];
    }
}; ?>

<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl">Мои заказы</flux:heading>
        <flux:button :href="route('orders.create')" icon="plus" variant="primary" wire:navigate>
            Оформить заказ
        </flux:button>
    </div>

    @if (session('success'))
    <flux:callout variant="success" icon="check-circle" class="mb-6">
        <flux:callout.heading>{{ session('success') }}</flux:callout.heading>
    </flux:callout>
    @endif

    @if ($orders->isEmpty())
    <flux:text>У вас пока нет заказов. Нажмите «Оформить заказ», чтобы выбрать игрушку.</flux:text>
    @else
    <div class="space-y-4">
        @foreach ($orders as $order)
        <x-order-card :order="$order" wire:key="order-{{ $order->id }}" />
        @endforeach
    </div>

    <flux:text class="mt-6 text-end">
        Итого по заказам (без отменённых): <strong>{{ number_format($sum, 0, ',', ' ') }} ₽</strong>
    </flux:text>
    @endif
</div>