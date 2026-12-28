<?php

use App\Filament\Resources\LeadResource\ManageLeads;
use App\Filament\Resources\ProductResource\ManageProducts;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Product;
use App\Models\User;
use App\Support\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

$admin = fn () => User::factory()->create()->forceFill(['is_admin' => true]);
$form = ['name' => 'Иван', 'contact' => '+7 900 000-00-00', 'message' => 'Расчет', 'page' => '/', 'agree' => '1'];

it('открывает все страницы без старого названия и старых цен монтажа', function () {
    foreach (Page::pluck('path') as $path) {
        $this->get($path)->assertOk()->assertSee('СевБрик')->assertDontSee('Купи кирпич')->assertDontSee('2200 ₽')->assertDontSee('fonts.googleapis')
            ->tap(fn ($r) => expect($r->getContent())->not->toMatch('/\[(w:)?[a-z_0-9]+\]/'));
    }
});

it('открывает каждый товар, а чужой адрес и скрытый товар отдают 404', function () {
    foreach (Product::all() as $product) {
        $this->get("/catalog/{$product->slug}")->assertOk()->assertSee($product->fullName());
    }
    $this->get('/catalog/net-takogo')->assertNotFound();
    Product::where('slug', 'grafit')->update(['is_active' => false]);
    $this->get('/catalog/grafit')->assertNotFound();
});

it('ссылается только на существующие картинки и ролики', function () {
    $paths = [...Page::pluck('path'), ...Product::pluck('slug')->map(fn ($slug) => "catalog/$slug")];
    foreach ($paths as $path) {
        preg_match_all('~(?:src|poster|href)="(/(?:img|uploads|video|css|js|favicon)[^"?]*)~', $this->get($path)->getContent(), $found);
        foreach (array_unique($found[1]) as $file) {
            expect(file_exists(public_path($file)))->toBeTrue("$path: нет файла $file");
        }
    }
});

it('сохраняет заявку', function () use ($form) {
    $this->postJson('/zayavka', $form)->assertOk();
    expect(Lead::sole())->name->toBe('Иван')->status->toBe('new');
});

it('не сохраняет заявку без согласия и заявку от бота', function () use ($form) {
    $this->postJson('/zayavka', ['agree' => null] + $form)->assertUnprocessable();
    $this->postJson('/zayavka', ['website' => 'spam'] + $form)->assertOk();
    // битая кодировка сломала бы список заявок в админке
    $this->post('/zayavka', ['name' => "\xCF\xF0"] + $form, ['Accept' => 'application/json'])->assertUnprocessable();
    expect(Lead::count())->toBe(0);
});

it('пускает в админку только администратора, регистрация закрыта', function () use ($admin) {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/register')->assertNotFound();
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->actingAs($admin())->get('/admin')->assertOk();
});

it('меняет цену товара и статус заявки из админки', function () use ($admin, $form) {
    $this->actingAs($admin());
    $product = Product::firstWhere('slug', 'kamen-grafit');
    Livewire::test(ManageProducts::class)->callTableAction('edit', $product, ['price_low' => 1950])->assertHasNoTableActionErrors();
    $this->get('/catalog/kamen-grafit')->assertSee('1950');

    $this->postJson('/zayavka', $form);
    Livewire::test(ManageLeads::class)->callTableAction('edit', Lead::sole(), ['status' => 'work'])->assertHasNoTableActionErrors();
    expect(Lead::sole()->status)->toBe('work');
});

it('закрыт от индексации везде, кроме боевого сайта', function () {
    foreach (['/', '/catalog', '/admin/login'] as $path) {
        $this->get($path)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
    app()->detectEnvironment(fn () => 'production');
    $this->get('/')->assertHeaderMissing('X-Robots-Tag')->assertDontSee('noindex');
});

it('не склеивает слова соседних элементов, когда робот снимает теги', function () {
    expect(Content::spaced('<a>Каталог</a><a>Цены</a><p>Да<br>Нет</p>'))->toBe('<a>Каталог</a> <a>Цены</a> <p>Да <br>Нет</p>')
        ->and(Content::spaced('<p>м<sup>2</sup> <b>Сев</b>Брик, <a>тут</a>.</p>'))->toBe('<p>м<sup>2</sup> <b>Сев</b>Брик, <a>тут</a>.</p>');
    $this->get('/')->assertDontSee('Каталог</a><a', false);
});

it('не показывает рабочих пометок', function () {
    $paths = [...Page::pluck('path'), 'catalog/grafit', 'catalog/kamen-grafit'];
    foreach ($paths as $path) {
        $this->get($path)->assertDontSee('todo')->assertDontSee('черновик')->assertDontSee('уточняется')->assertDontSee('сверить')->assertDontSee('после проверки документа');
    }
    $this->get('/soglashenie')->assertSee('Редакция от 28.12.2026');
});

it('ведет технический домен, www и http на основной адрес', function () {
    $this->get('https://cy090343.tw1.ru/ceny')->assertOk();
    config(['app.url' => 'https://sevbrik.ru', 'app.redirect_to_main' => true]);
    app()->detectEnvironment(fn () => 'production');
    foreach (['https://cy090343.tw1.ru', 'https://www.sevbrik.ru', 'http://sevbrik.ru'] as $host) {
        $this->get("$host/ceny?a=1")->assertStatus(301)->assertHeader('Location', 'https://sevbrik.ru/ceny?a=1');
    }
    $this->get('https://sevbrik.ru/ceny')->assertOk()->assertSee('<link rel="canonical" href="https://sevbrik.ru/ceny">', false);
    $this->get('https://sevbrik.ru/robots.txt')->assertSee('Sitemap: https://sevbrik.ru/sitemap.xml');
    $this->get('https://sevbrik.ru/sitemap.xml')->assertSee('<loc>https://sevbrik.ru/catalog/grafit</loc>', false);
    $this->get('https://sevbrik.ru/admin/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});
