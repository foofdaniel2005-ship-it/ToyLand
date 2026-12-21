<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Status;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Оформление заказа')] class extends Component {
    public string $product_id = '';
    public ?int $quantity = 1;
    public string $date = '';
    public string $address = '';
    public string $payment = '';

    protected function rules(): array
    {
        return [
            'product_id' => ['required', Rule::exists(Product::class, 'id')],
            'quantity' => ['required', 'integer', 'min:1', 'max:' . Order::MAX_QUANTITY],
            'date' => ['required', 'date', 'after:today'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'payment' => ['required', Rule::in(Order::PAYMENTS)],
        ];
    }

    #[Computed]
    public function total(): int
    {
        $price = Product::find($this->product_id)?->price ?? 0;

        return $price * max(0, (int) $this->quantity);
    }

    public function with(): array
    {
        return [
            'products' => Product::orderBy('category')->orderBy('title')->get(),
        ];
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['total'] = Product::findOrFail($data['product_id'])->price * $data['quantity'];
        $data['status_id'] = Status::where('title', Status::NEW)->value('id');

        auth()->user()->orders()->create($data);

        session()->flash('success', 'Заказ оформлен. Статус заказа — «новый».');
        $this->redirectRoute('orders.index', navigate: true);
    }
}; ?>

<div class="mx-auto max-w-2xl">
    <flux:heading size="xl">Оформление заказа</flux:heading>
    <flux:subheading class="mb-6">Выберите игрушку — менеджер соберёт заказ и передаст его курьеру.</flux:subheading>

    <form wire:submit="save" class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <flux:select wire:model.live="product_id" label="Игрушка" required>
            <flux:select.option value="" hidden>Выберите игрушку</flux:select.option>
            @foreach ($products as $product)
            <flux:select.option :value="$product->id">
                {{ $product->category }}: {{ $product->title }} — {{ $product->priceLabel() }}
            </flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model.live="quantity" type="number" label="Количество" min="1" :max="\App\Models\Order::MAX_QUANTITY" required />

        <flux:callout icon="banknotes" class="sm:col-span-2" aria-live="polite">
            <flux:callout.heading>Сумма заказа: {{ number_format($this->total, 0, ',', ' ') }} ₽</flux:callout.heading>
        </flux:callout>

        <div class="sm:col-span-2">
            <flux:input wire:model="date" type="date" label="Дата доставки" :min="now()->addDay()->toDateString()" required />
        </div>

        <div class="sm:col-span-2">
            <flux:textarea wire:model="address" label="Адрес доставки" rows="3" placeholder="г. Казань, ул. Баумана, д. 5, кв. 12" required />
        </div>

        <div class="sm:col-span-2">
            <flux:radio.group wire:model="payment" label="Способ оплаты" required>
                @foreach (\App\Models\Order::PAYMENTS as $method)
                <flux:radio :value="$method" :label="$method" />
                @endforeach
            </flux:radio.group>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button :href="route('orders.index')" wire:navigate>Отмена</flux:button>
            <flux:button type="submit" variant="primary">Оформить заказ</flux:button>
        </div>
    </form>
</div>