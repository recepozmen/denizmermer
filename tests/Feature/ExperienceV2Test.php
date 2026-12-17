<?php

namespace Tests\Feature;

use App\Models\{Order, Product, Project, Quote, Transaction, TransactionCategory, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceV2Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function owner(): void
    {
        $this->actingAs(User::where('role', 'owner')->firstOrFail())->withSession(['2fa_verified' => true]);
    }

    public function test_financial_categories_and_deposits_match_the_transaction_type(): void
    {
        $this->owner();
        $income = TransactionCategory::where('type', 'income')->firstOrFail();
        $expense = TransactionCategory::where('type', 'expense')->firstOrFail();
        $payload = ['type' => 'expense', 'description' => 'V2 finance test', 'amount' => 25, 'payment_method' => 'cash', 'date' => today()->toDateString(), 'is_collection' => true, 'is_deposit' => true];
        $this->post(route('admin.finance.transaction.store'), $payload + ['category_id' => $income->id])->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('transactions', ['description' => $payload['description']]);
        $this->post(route('admin.finance.transaction.store'), $payload + ['category_id' => $expense->id])->assertSessionHas('success');
        $tx = Transaction::where('description', $payload['description'])->firstOrFail();
        $this->assertFalse((bool) $tx->is_deposit);
        $this->assertFalse((bool) $tx->is_collection);
    }

    public function test_overdue_orders_calendar_and_quote_preview(): void
    {
        $this->owner();
        $order = Order::firstOrFail();
        $order->update(['status' => 'in_progress', 'delivery_date' => today()->subDay()]);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Hızlı işlemler')->assertSee('teslim tarihi geçti');
        $this->get(route('admin.orders.index', ['overdue' => 1]))->assertOk()->assertSee($order->order_number)->assertSee('Gecikti');
        $order->update(['status' => 'completed']);
        $this->get(route('admin.orders.index', ['overdue' => 1]))->assertOk()->assertDontSee($order->order_number);
        $this->get(route('admin.calendar.index', ['view'=>'month', 'date'=>'2026-12-16']))->assertOk()->assertSee('Pzt')->assertSee('2026-12-16T09:00');
        $this->get(route('admin.calendar.index', ['view'=>'invalid', 'date'=>'invalid']))->assertOk();
        $quote = Quote::firstOrFail();
        $this->get(route('admin.quotes.index', ['q'=>$quote->customer->first_name]))->assertOk()->assertSee($quote->quote_number);
        $this->get(route('admin.quotes.show', ['quote'=>$quote, 'preview'=>1]))->assertOk()->assertSee('PDF indir')->assertSee($quote->quote_number);
        $this->get(route('admin.quotes.create', ['customers'=>1]))->assertOk()->assertJsonFragment(['id'=>$quote->customer_id]);
    }

    public function test_gallery_reordering_removal_and_demo_visibility(): void
    {
        $demo = Project::active()->where('slug', 'like', '%-demo')->firstOrFail();
        $this->get('/')->assertOk()->assertDontSee($demo->name)->assertDontSee('Demo Kayıt')->assertSee('Mutfağında Yapay Zekâ ile Dene');
        $this->get(route('projects.show', $demo->slug))->assertOk()->assertSee('Temsili proje örneği');
        $this->get(route('projects.index'))->assertOk()->assertDontSee($demo->name);
        $this->owner();
        $product = Product::firstOrFail();
        $images = ['/images/demo/stone-marmara.png', '/images/demo/hero-marble.png'];
        $product->update(['images'=>$images]);
        $payload = ['name'=>$product->name, 'slug'=>$product->slug, 'stock_status'=>$product->stock_status, 'is_active'=>1];
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('Görsel galerisi');
        $this->put(route('admin.products.update', $product), $payload + ['image_urls'=>implode("\n", array_reverse($images))])->assertSessionHas('success');
        $this->assertSame(array_reverse($images), $product->fresh()->images);
        $this->put(route('admin.products.update', $product), $payload + ['image_urls'=>'javascript:alert(1)'])->assertSessionHasErrors('image_urls');
        $this->put(route('admin.products.update', $product), $payload + ['image_urls'=>''])->assertSessionHas('success');
        $this->assertSame([], $product->fresh()->images);
        $this->assertFileExists(public_path('images/placeholder-marble.jpg'));
    }
}
