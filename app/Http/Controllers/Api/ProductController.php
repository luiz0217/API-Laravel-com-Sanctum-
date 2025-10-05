<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    protected ProductService $productService;
    // Injeção de Dependência do Service
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    
    public function index()
    {
        $products = $this->productService->getAllProducts();
        // Retorna uma coleção de Resources
        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
        ]);
        // Acesso ao usuário autenticado e chamada do Service
        $product = $this->productService->createProduct($request->validated(), $request->user()->id);
        return new ProductResource($product);
    }

    public function show(int $id)
    {
        $product = $this->productService->getProductById($id);
        if (!$product) {
            return response()->json(['message' => 'Produto não encontrado.'], 404);
        }
        return new ProductResource($product);
    }

    public function update(Request $request, int $id)
    {
        $product = $this->productService->getProductById($id);
        if (!$product) {
            return response()->json(['message' => 'Produto não encontrado.'], 404);
        }
        // Exemplo de verificação de permissão (Gate/Policy)
        if (Gate::denies('update', $product)) {
            return response()->json(['message' => 'Não autorizado.'], 403);
        }
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0.01',
        ]);
        $this->productService->updateProduct($id, $request->validated());
        return new ProductResource($product->fresh()); // Retorna o recurso atualizado
    }

    public function destroy(int $id)
    {
        $product = $this->productService->getProductById($id);
        if (!$product) {
            return response()->json(['message' => 'Produto não encontrado.'], 404);
        }
        // Exemplo de verificação de permissão
        if (Gate::denies('delete', $product)) {
            return response()->json(['message' => 'Não autorizado.'], 403);
        }
        $this->productService->deleteProduct($id);
        return response()->json(null, 204);
    }
}
