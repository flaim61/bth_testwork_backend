<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use Tests\TestCase;

#[RequiresPhpExtension('pdo_sqlite')]
class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_is_public_and_paginates(): void
    {
        $category = Category::factory()->create();
        Product::factory()->count(3)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);
    }

    public function test_products_can_be_filtered_by_category(): void
    {
        $first = Category::factory()->create();
        $second = Category::factory()->create();

        Product::factory()->create(['category_id' => $first->id]);
        Product::factory()->create(['category_id' => $second->id]);

        $response = $this->getJson('/api/products?category_id='.$first->id);

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }

    public function test_guest_cannot_create_products(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Widget',
            'price' => 19.99,
            'category_id' => $category->id,
        ]);

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_create_product(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/products', [
            'name' => 'Widget',
            'price' => 19.99,
            'category_id' => $category->id,
            'description' => 'Nice widget',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Widget');

        $this->assertDatabaseHas('products', [
            'name' => 'Widget',
            'category_id' => $category->id,
        ]);
    }

    public function test_authenticated_user_can_delete_product(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson('/api/products/'.$product->id);

        $response->assertNoContent();
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }
}
