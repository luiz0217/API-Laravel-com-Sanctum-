<?php

namespace App\Services;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Models\Product;

class ProductService
{
    protected ProductRepositoryInterface $productRepository;
    // Injeção de Dependência no construtor
    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }
    public function getAllProducts()
    {
        // Lógica de negócio, se houver, antes de chamar o Repository
        return $this->productRepository->all();
    }
    public function getProductById(int $id): ?Product
    {
        return $this->productRepository->find($id);
    }
    public function createProduct(array $data, int $userId): Product
    {
        // Exemplo de Lógica de Negócio: Adicionar o ID do usuário autenticado
        $data['user_id'] = $userId;
        return $this->productRepository->create($data);
    }
    public function updateProduct(int $id, array $data): bool
    {
        // Exemplo de Lógica de Negócio: Poderia verificar permissões mais complexas aqui
        return $this->productRepository->update($id, $data);
    }
    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }
}
