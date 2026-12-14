<?php

namespace Tests\Feature;

use App\Models\CategoryProduct;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    private function seedInitialData(): CategoryProduct
    {
        $category = CategoryProduct::create([
            'category_name' => 'Makanan US',
            'description' => 'Berisikan list makanan sedap khas Amerika',
        ]);

        Product::create([
            'name_product' => 'Cheeseburger',
            'stock_product' => 11,
            'price_product' => 57293,
            'desc_product' => 'Garlic sauce',
            'id_category' => $category->id_category,
        ]);

        return $category;
    }

    public function test_api_test_endpoint_returns_200(): void
    {
        $this->getJson('/api/test')
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
            ]);
    }

    public function test_products_index_returns_product_resource_with_category(): void
    {
        $category = $this->seedInitialData();

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('total_data', 1)
            ->assertJsonPath('data.0.nama_produk', 'Cheeseburger')
            ->assertJsonPath('data.0.status_stok', 'Tersedia')
            ->assertJsonPath('data.0.harga_rupiah', 'Rp 57.293')
            ->assertJsonPath('data.0.kategori.id', $category->id_category)
            ->assertJsonPath('data.0.kategori.nama', 'Makanan US');
    }

    public function test_products_store_validation_and_crud_lifecycle(): void
    {
        $category = $this->seedInitialData();

        // Skenario B: Input tidak valid -> 422
        $this->postJson('/api/products', [
            'name_product' => 'AB',
            'stock_product' => -5,
        ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['name_product', 'stock_product', 'price_product', 'desc_product', 'id_category']);

        // Skenario A: Input valid -> 201
        $createResponse = $this->postJson('/api/products', [
            'name_product' => 'Spicy Chicken',
            'stock_product' => 25,
            'price_product' => 38000,
            'desc_product' => 'Ayam krispi saus pedas',
            'id_category' => $category->id_category,
        ])
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_produk', 'Spicy Chicken')
            ->assertJsonPath('data.harga_rupiah', 'Rp 38.000')
            ->assertJsonPath('data.kategori.nama', 'Makanan US');

        $productId = $createResponse->json('data.id');

        // Show 200 & 404
        $this->getJson("/api/products/{$productId}")
            ->assertOk()
            ->assertJsonPath('data.id', $productId);

        $this->getJson('/api/products/99999')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        // Update sebagian (sometimes|required) -> 200
        $this->putJson("/api/products/{$productId}", [
            'stock_product' => 30,
            'price_product' => 42000,
        ])
            ->assertOk()
            ->assertJsonPath('data.stok', 30)
            ->assertJsonPath('data.harga_rupiah', 'Rp 42.000');

        // Update invalid -> 422
        $this->putJson("/api/products/{$productId}", [
            'stock_product' => -1,
        ])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        // Delete pertama -> 200, delete kedua -> 404
        $this->deleteJson("/api/products/{$productId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->deleteJson("/api/products/{$productId}")
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    public function test_categories_crud_and_foreign_key_delete_protection(): void
    {
        $usedCategory = $this->seedInitialData();

        // List categories -> 200
        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('total_data', 1);

        // Validasi gagal -> 422
        $this->postJson('/api/categories', [
            'category_name' => 'AB',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category_name', 'description']);

        // Tambah kategori baru -> 201
        $createResponse = $this->postJson('/api/categories', [
            'category_name' => 'Minuman Segar',
            'description' => 'Daftar minuman dingin dan jus buah',
        ])
            ->assertStatus(201)
            ->assertJsonPath('data.category_name', 'Minuman Segar');

        $newCategoryId = $createResponse->json('data.id_category');

        // Update kategori -> 200
        $this->putJson("/api/categories/{$newCategoryId}", [
            'category_name' => 'Minuman Segar',
            'description' => 'Daftar minuman dingin, kopi, dan jus buah',
        ])
            ->assertOk()
            ->assertJsonPath('data.description', 'Daftar minuman dingin, kopi, dan jus buah');

        // Proteksi hapus kategori yang masih dipakai produk -> 422
        $this->deleteJson("/api/categories/{$usedCategory->id_category}")
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        // Hapus kategori baru yang kosong -> 200, lalu ulang -> 404
        $this->deleteJson("/api/categories/{$newCategoryId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->deleteJson("/api/categories/{$newCategoryId}")
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }
}
