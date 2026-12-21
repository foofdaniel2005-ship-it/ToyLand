<?php

use App\Models\Order;
use App\Models\Status;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Все заказы')] class extends Component {
    public function updateStatus(int $orderId, int $statusId): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $order = Order::findOrFail($orderId);
        $status = Status::findOrFail($statusId);

        $order->update(['status_id' => $status->id]);

        Flux::toast(variant: 'success', text: 'Статус заказа обновлён');
    }

    public function with(): array
    {
        return [
            'orders' => Order::with(['user', 'status', 'product'])->latest()->get(),
            'statuses' => Status::all(),
        ];
    }
}; ?>

<div class="mx-auto max-w-4xl">
    <flux:heading size="xl" class="mb-6">Все заказы</flux:heading>

    @if ($orders->isEmpty())
    <flux:text>Заказов пока нет.</flux:text>
    @else
    <div class="space-y-4">
        @foreach ($orders as $order)
        <x-order-card :order="$order" wire:key="admin-order-{{ $order->id }}">
            <x-slot:status>
                <flux:select
                    size="sm"
                    aria-label="Статус заказа"
                    wire:change="updateStatus({{ $order->id }}, $event.target.value)">
                    @foreach ($statuses as $status)
                    <flux:select.option :value="$status->id" :selected="$order->status_id === $status->id">
                        {{ $status->title }}
                    </flux:select.option>
                    @endforeach
                </flux:select>
            </x-slot:status>

            <dt class="text-zinc-500">Покупатель</dt>
            <dd>{{ $order->user->fullName() }}</dd>

            <dt class="text-zinc-500">Телефон</dt>
            <dd><a href="tel:{{ $order->user->tel }}" class="underline">{{ $order->user->tel }}</a></dd>

            <dt class="text-zinc-500">Email</dt>
            <dd><a href="mailto:{{ $order->user->email }}" class="underline">{{ $order->user->email }}</a></dd>
        </x-order-card>
        @endforeach
    </div>
    @endif
</div>