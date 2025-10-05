<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function all(): Collection
    {
        return Product::all();
    }
    public function find(int $id): ?Product
    {
        return Product::find($id);
    }
    public function create(array $data): Product
    {
        return Product::create($data);
    }
    public function update(int $id, array $data): bool
    {
        $product = $this->find($id);
        if (!$product) {
            return false;
        }
        return $product->update($data);
    }
    public function delete(int $id): bool
    {
        $product = $this->find($id);
        if (!$product) {
            return false;
        }
        return $product->delete();
    }
}
