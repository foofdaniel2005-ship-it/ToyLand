<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\QueryException;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed();
    $this->admin = User::where('login', 'administrator')->first();
    $this->user = User::factory()->create(['login' => 'ivan']);
    $this->bear = Product::where('title', 'Плюшевый медведь, 40 см')->first();
});

test('Cтатусы и каталог', function () {
    expect(Status::pluck('title')->all())->toEqualCanonicalizing(['новый', 'собран', 'доставлен', 'отменён']);
    expect(Product::count())->toBeGreaterThanOrEqual(5);
});

test('Главная, вход и регистрация', function () {
    $this->get('/')->assertRedirect('/login');
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
});

test('Регистрация', function () {
    $this->post('/register', [
        'lastname' => 'Петров',
        'firstname' => 'Пётр',
        'middlename' => 'Петрович',
        'tel' => '+79001112233',
        'email' => 'petrov@example.com',
        'login' => 'petrov',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ])->assertRedirect('/dashboard');

    $created = User::where('login', 'petrov')->first();
    expect($created)->not->toBeNull();
    expect($created->role)->toBe('user');
    $this->actingAs($created)->get('/dashboard')->assertRedirect('/orders');
});

test('Вход', function () {
    $this->from('/login')->post('/login', [
        'login' => 'administrator',
        'password' => 'wrong',
    ])->assertSessionHasErrors(['login' => 'Неверный логин или пароль.']);

    $this->post('/login', [
        'login' => 'administrator',
        'password' => 'administrator',
    ])->assertRedirect('/dashboard');

    $this->actingAs($this->admin)->get('/dashboard')->assertRedirect('/admin/orders');
});

test('Разграничение доступа', function () {
    $this->get('/orders')->assertRedirect('/login');
    $this->get('/admin/orders')->assertRedirect('/login');
    $this->actingAs($this->user)->get('/admin/orders')->assertForbidden();
    $this->actingAs($this->admin)->get('/orders')->assertForbidden();
    $this->actingAs($this->admin)->get('/orders/create')->assertForbidden();
});

test('Форма заказа', function () {
    Livewire::actingAs($this->user)->test('pages::orders.create')
        ->assertSee(['Плюшевый медведь, 40 см', '990 ₽', 'Сумма заказа: 0 ₽'])
        ->set('product_id', (string) $this->bear->id)
        ->assertSee('Сумма заказа: 990 ₽')
        ->set('quantity', 3)
        ->assertSee('Сумма заказа: 2 970 ₽');
});

test('Создание заказа', function () {
    Livewire::actingAs($this->user)->test('pages::orders.create')
        ->set('product_id', (string) $this->bear->id)
        ->set('quantity', 2)
        ->set('date', now()->addDays(2)->toDateString())
        ->set('address', 'г. Казань, ул. Баумана, д. 5, кв. 12')
        ->set('payment', 'Онлайн на сайте')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect('/orders');

    $order = Order::first();
    expect($order)->not->toBeNull();
    expect($order->total)->toBe(1980);
    expect($order->status->title)->toBe('новый');
});

test('Игрушку из заказа нельзя удалить из каталога', function () {
    $order = $this->user->orders()->create([
        'product_id' => $this->bear->id,
        'status_id' => Status::where('title', 'новый')->value('id'),
        'quantity' => 1,
        'total' => 990,
        'date' => now()->addDay()->toDateString(),
        'address' => 'г. Казань, ул. Баумана, д. 5',
        'payment' => 'Наличными курьеру',
    ]);

    expect(fn() => $order->product->delete())->toThrow(QueryException::class);
});
