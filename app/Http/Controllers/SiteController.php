<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Page;
use App\Models\PaletteColor;
use App\Models\Product;
use App\Support\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function page(Request $request): View
    {
        $page = Page::where('path', $request->path())->firstOrFail();
        $content = new Content($this->editing($request));

        return $this->show($content, $page->path, $page->path, $content->text($page->title), $content->text((string) $page->description), $page->has_form);
    }

    public function product(Request $request, string $slug): View
    {
        $p = Product::shown()->where('slug', $slug)->firstOrFail();
        $content = new Content($this->editing($request), $p);
        $s = $content->values;
        $size = $p->is_stone ? 'листами' : str_replace(' × ', '×', $s['brick_size']).' мм';
        $schema = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p->fullName(), 'sku' => $p->sku, 'description' => $p->description, 'image' => url($p->mainPhoto()), 'brand' => ['@type' => 'Brand', 'name' => 'СевБрик']]
            + ($p->price_low ? ['offers' => ['@type' => 'Offer', 'price' => $p->price_low, 'priceCurrency' => 'RUB', 'availability' => 'https://schema.org/InStock']] : []);

        return $this->show($content, $p->is_stone ? '_stone' : '_brick', 'catalog', $p->fullName().' от производителя · СевБрик', $p->fullName()." $size: "
            .($p->price_low ? "{$p->price_low} ₽/м² с ноября по апрель, от {$p->price_high} ₽ с мая по октябрь" : 'цена по запросу')
            .". Заказ от {$s['min_order']} м², производство в Санкт-Петербурге.", true, $schema);
    }

    private function editing(Request $request): bool
    {
        return $request->boolean('edit') && $request->user()?->is_admin;
    }

    /** @param array<string, mixed>|null $schema */
    private function show(Content $content, string $blocks, string $page, string $title, string $description, bool $hasForm, ?array $schema = null): View
    {
        $body = $content->page($blocks);
        $organization = config('site.organization');
        array_walk_recursive($organization, function (&$value) use ($content) {
            $value = $content->text($value);
        });
        $schemas = array_filter([$schema]);
        if ($faq = Content::faq($body->toHtml())) {
            $schemas[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faq)];
        }
        $joints = [];
        foreach (preg_split('/\R/', $content->values['joints']) ?: [] as $line) {
            if (preg_match('/^(.+?)\s*(#[0-9a-f]{6})$/i', trim($line), $m)) {
                $joints[] = [$m[1], $m[2]];
            }
        }

        return view('site.page', compact('content', 'body', 'page', 'title', 'description', 'hasForm', 'organization') + [
            'schemas' => $schemas,
            'js' => [
                'products' => $content->products->map->forJs()->values(),
                'palette' => PaletteColor::where('is_active', true)->orderBy('sort')->get()->map(fn (PaletteColor $c) => ['n' => $c->name, 'img' => '/'.$c->image]),
                'price' => $content->prices(),
                'joints' => $joints ?: [['Светлый', '#dcd6cb']],
                's' => $content->values,
                'page' => $page,
            ] + ($content->edit ? ['edit' => ['page' => $blocks, 'form' => $hasForm]] : []),
        ]);
    }

    /** Обход не запрещаем и на закрытом сайте: иначе робот не увидит noindex и редирект. */
    public function robots(): Response
    {
        return response("User-agent: *\nDisallow:\n".(app()->isProduction() ? "\nSitemap: ".url('sitemap.xml')."\n" : ''), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $urls = [...Page::orderBy('id')->pluck('path'), ...Product::shown()->pluck('slug')->map(fn ($slug) => "catalog/$slug")];
        $xml = implode('', array_map(fn ($path) => '<url><loc>'.e(url()->to($path)).'</loc></url>', $urls));

        return response('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$xml.'</urlset>', 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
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
