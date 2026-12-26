<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class InventoryTest extends TestCase {
    use RefreshDatabase;
    public function test_sale_creates_movement_and_decrements_stock():void {
        $this->post('/movements',['product_id'=>1,'kind'=>'sale','quantity'=>2])->assertRedirect('/');
        $this->assertDatabaseHas('products',['id'=>1,'stock'=>13]);
        $this->assertDatabaseHas('movements',['product_id'=>1,'quantity'=>2,'amount_cents'=>99800]);
    }
    public function test_sale_cannot_oversell():void {
        $this->post('/movements',['product_id'=>1,'kind'=>'sale','quantity'=>999])->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('movements',0);
        $this->assertDatabaseHas('products',['id'=>1,'stock'=>15]);
    }
    public function test_receipt_increases_stock():void {
        $this->post('/movements',['product_id'=>3,'kind'=>'receipt','quantity'=>6])->assertRedirect('/');
        $this->assertDatabaseHas('products',['id'=>3,'stock'=>11]);
    }
}
