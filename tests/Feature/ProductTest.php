<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_product_listing_page(): void
    {
        $product = Product::create([
            'name' => 'iPhone 15',
            'description' => 'Apple smartphone',
            'price' => 60000,
            'quantity' => 5,
        ]);

        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('iPhone 15');
        $response->assertSee('Apple smartphone');
        $response->assertSee('₹60,000.00');
    }

    public function test_can_view_create_product_page(): void
    {
        $response = $this->get('/products/create');

        $response->assertStatus(200);
        $response->assertSee('Add New Product');
    }

    public function test_can_create_product_successfully(): void
    {
        $productData = [
            'name' => 'MacBook Pro',
            'description' => 'Apple laptop',
            'price' => 150000.50,
            'quantity' => 3,
        ];

        $response = $this->post('/products', $productData);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success', 'Product created successfully.');

        $this->assertDatabaseHas('products', [
            'name' => 'MacBook Pro',
            'quantity' => 3,
        ]);
    }

    public function test_validates_product_creation_fields(): void
    {
        $response = $this->post('/products', [
            'name' => '',
            'price' => 'not-a-number',
            'quantity' => 'invalid-integer',
        ]);

        $response->assertSessionHasErrors(['name', 'price', 'quantity']);
    }

    public function test_can_view_edit_product_page(): void
    {
        $product = Product::create([
            'name' => 'iPad Air',
            'description' => 'Apple tablet',
            'price' => 50000,
            'quantity' => 10,
        ]);

        $response = $this->get("/products/{$product->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('iPad Air');
    }

    public function test_can_update_product_successfully(): void
    {
        $product = Product::create([
            'name' => 'Old Phone',
            'description' => 'Old description',
            'price' => 10000,
            'quantity' => 2,
        ]);

        $response = $this->put("/products/{$product->id}", [
            'name' => 'Updated Phone',
            'description' => 'New description',
            'price' => 12000,
            'quantity' => 4,
        ]);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success', 'Product updated successfully.');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Phone',
            'price' => 12000,
        ]);
    }

    public function test_can_delete_product_successfully(): void
    {
        $product = Product::create([
            'name' => 'Temporary Product',
            'description' => 'To be deleted',
            'price' => 500,
            'quantity' => 1,
        ]);

        $response = $this->delete("/products/{$product->id}");

        $response->assertRedirect('/products');
        $response->assertSessionHas('success', 'Product deleted successfully.');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
