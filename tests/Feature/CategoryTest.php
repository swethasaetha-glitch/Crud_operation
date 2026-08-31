<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_view_category_listing_page(): void
    {
        Category::create(['name' => 'Mobiles', 'status' => 'Active']);

        $response = $this->actingAs($this->user)->get('/categories');

        $response->assertStatus(200);
        $response->assertSee('Mobiles');
        $response->assertSee('Active');
    }

    public function test_can_create_category_successfully(): void
    {
        $response = $this->actingAs($this->user)->post('/categories', [
            'name' => 'Laptops',
            'status' => 'Active',
        ]);

        $response->assertRedirect('/categories');
        $response->assertSessionHas('success', 'Category created successfully.');

        $this->assertDatabaseHas('categories', [
            'name' => 'Laptops',
            'status' => 'Active',
        ]);
    }

    public function test_validates_unique_category_name(): void
    {
        Category::create(['name' => 'Electronics', 'status' => 'Active']);

        $response = $this->actingAs($this->user)->post('/categories', [
            'name' => 'Electronics',
            'status' => 'Active',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_can_update_category_successfully(): void
    {
        $category = Category::create(['name' => 'Old Category', 'status' => 'Active']);

        $response = $this->actingAs($this->user)->put("/categories/{$category->id}", [
            'name' => 'Updated Category',
            'status' => 'Inactive',
        ]);

        $response->assertRedirect('/categories');
        $response->assertSessionHas('success', 'Category updated successfully.');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
            'status' => 'Inactive',
        ]);
    }

    public function test_can_delete_unassigned_category(): void
    {
        $category = Category::create(['name' => 'Unused Category', 'status' => 'Active']);

        $response = $this->actingAs($this->user)->delete("/categories/{$category->id}");

        $response->assertRedirect('/categories');
        $response->assertSessionHas('success', 'Category deleted successfully.');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_cannot_delete_category_assigned_to_products(): void
    {
        $category = Category::create(['name' => 'Mobiles', 'status' => 'Active']);
        Product::create([
            'name' => 'iPhone 15',
            'category_id' => $category->id,
            'price' => 60000,
            'quantity' => 5,
        ]);

        $response = $this->actingAs($this->user)->delete("/categories/{$category->id}");

        $response->assertRedirect('/categories');
        $response->assertSessionHas('error');

        // Verify category still exists in database
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_eloquent_has_many_products_relationship(): void
    {
        $category = Category::create(['name' => 'Audio', 'status' => 'Active']);
        $product = Product::create([
            'name' => 'Headphones',
            'category_id' => $category->id,
            'price' => 2000,
            'quantity' => 10,
        ]);

        $this->assertTrue($category->products->contains($product));
        $this->assertEquals(1, $category->products()->count());
    }
}
