<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function page(Request $request): View
    {
        [$view, $title, $description] = config('site.pages')[$request->path()];

        /** @var view-string $template */
        $template = "site.$view";

        return view($template, ['products' => Product::shown()->get(), 'page' => $view, 'title' => $title, 'description' => $description]);
    }

    public function product(string $slug): View
    {
        $products = Product::shown()->get();
        $product = $products->firstWhere('slug', $slug) ?? abort(404);
        $size = $product->is_stone ? 'листами' : '350×60×3 мм';

        return view('site.product', [
            'products' => $products,
            'product' => $product,
            'related' => $products->where('is_stone', $product->is_stone)->where('id', '!=', $product->id)->take(3),
            'page' => 'catalog',
            'title' => $product->fullName().' от производителя · СевБрик',
            'description' => $product->fullName()." $size: "
                .($product->price_low ? "{$product->price_low} ₽/м² с ноября по апрель, от {$product->price_high} ₽ с мая по октябрь" : 'цена по запросу')
                .'. Заказ от 10 м², производство в Санкт-Петербурге.',
        ]);
    }

    public function lead(Request $request): JsonResponse
    {
        // Ловушка: человек это поле не видит, бот заполняет.
        if ($request->filled('website')) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'encoding:UTF-8', 'max:120'],
            'contact' => ['required', 'string', 'encoding:UTF-8', 'max:120'],
            'who' => ['nullable', 'string', 'encoding:UTF-8', 'max:120'],
            'area' => ['nullable', 'string', 'encoding:UTF-8', 'max:20'],
            'message' => ['nullable', 'string', 'encoding:UTF-8', 'max:3000'],
            'page' => ['nullable', 'string', 'encoding:UTF-8', 'max:255'],
            'agree' => ['accepted'],
        ]);
        unset($data['agree']);
        Lead::create($data);

        return response()->json(['ok' => true]);
    }
}
