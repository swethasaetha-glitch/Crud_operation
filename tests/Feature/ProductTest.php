<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $activeCategory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->activeCategory = Category::create(['name' => 'Mobiles', 'status' => 'Active']);
    }

    public function test_can_view_product_listing_page_with_category(): void
    {
        Product::create([
            'name' => 'iPhone 15',
            'category_id' => $this->activeCategory->id,
            'description' => 'Apple smartphone',
            'price' => 60000,
            'quantity' => 5,
        ]);

        $response = $this->actingAs($this->user)->get('/products');

        $response->assertStatus(200);
        $response->assertSee('iPhone 15');
        $response->assertSee('Mobiles');
        $response->assertSee('₹60,000.00');
    }

    public function test_create_product_page_shows_only_active_categories(): void
    {
        $inactiveCategory = Category::create(['name' => 'Obsolete Category', 'status' => 'Inactive']);

        $response = $this->actingAs($this->user)->get('/products/create');

        $response->assertStatus(200);
        $response->assertSee('Mobiles');
        $response->assertDontSee('Obsolete Category');
    }

    public function test_can_create_product_with_category_successfully(): void
    {
        $productData = [
            'name' => 'MacBook Pro',
            'category_id' => $this->activeCategory->id,
            'description' => 'Apple laptop',
            'price' => 150000.50,
            'quantity' => 3,
        ];

        $response = $this->actingAs($this->user)->post('/products', $productData);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success', 'Product created successfully.');

        $this->assertDatabaseHas('products', [
            'name' => 'MacBook Pro',
            'category_id' => $this->activeCategory->id,
            'quantity' => 3,
        ]);
    }

    public function test_validates_product_creation_fields(): void
    {
        $response = $this->actingAs($this->user)->post('/products', [
            'name' => '',
            'category_id' => 99999, // Invalid category
            'price' => 'not-a-number',
            'quantity' => 'invalid-integer',
        ]);

        $response->assertSessionHasErrors(['name', 'category_id', 'price', 'quantity']);
    }

    public function test_can_view_edit_product_page(): void
    {
        $product = Product::create([
            'name' => 'iPad Air',
            'category_id' => $this->activeCategory->id,
            'description' => 'Apple tablet',
            'price' => 50000,
            'quantity' => 10,
        ]);

        $response = $this->actingAs($this->user)->get("/products/{$product->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('iPad Air');
        $response->assertSee('Mobiles');
    }

    public function test_can_update_product_and_change_category(): void
    {
        $newCategory = Category::create(['name' => 'Accessories', 'status' => 'Active']);
        $product = Product::create([
            'name' => 'Old Phone',
            'category_id' => $this->activeCategory->id,
            'description' => 'Old description',
            'price' => 10000,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($this->user)->put("/products/{$product->id}", [
            'name' => 'Updated Phone',
            'category_id' => $newCategory->id,
            'description' => 'New description',
            'price' => 12000,
            'quantity' => 4,
        ]);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success', 'Product updated successfully.');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Phone',
            'category_id' => $newCategory->id,
            'price' => 12000,
        ]);
    }

    public function test_can_delete_product_successfully(): void
    {
        $product = Product::create([
            'name' => 'Temporary Product',
            'category_id' => $this->activeCategory->id,
            'description' => 'To be deleted',
            'price' => 500,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->delete("/products/{$product->id}");

        $response->assertRedirect('/products');
        $response->assertSessionHas('success', 'Product deleted successfully.');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_eloquent_belongs_to_category_relationship(): void
    {
        $product = Product::create([
            'name' => 'Smart Watch',
            'category_id' => $this->activeCategory->id,
            'price' => 15000,
            'quantity' => 4,
        ]);

        $this->assertInstanceOf(Category::class, $product->category);
        $this->assertEquals('Mobiles', $product->category->name);
    }
}
