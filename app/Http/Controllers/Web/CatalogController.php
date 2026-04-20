<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Catalog/Home');
    }

    public function productShow(Product $product): Response
    {
        $product->load('category');

        return Inertia::render('Catalog/ProductShow', [
            'product' => (new ProductResource($product))->resolve(),
        ]);
    }

    public function login(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function adminProductsIndex(): Response
    {
        return Inertia::render('Admin/Products/Index');
    }

    public function adminProductsCreate(): Response
    {
        return Inertia::render('Admin/Products/Create');
    }

    public function adminProductsEdit(Product $product): Response
    {
        $product->load('category');

        return Inertia::render('Admin/Products/Edit', [
            'product' => (new ProductResource($product))->resolve(),
        ]);
    }
}
