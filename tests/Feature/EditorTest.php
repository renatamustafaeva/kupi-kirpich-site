<?php

use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\PageResource\ManagePages;
use App\Filament\Resources\PaletteColorResource\ManagePaletteColors;
use App\Filament\Resources\ProductResource\ManageProducts;
use App\Models\Block;
use App\Models\Page;
use App\Models\PaletteColor;
use App\Models\Product;
use App\Models\User;
use App\Support\BlockHtml;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create()->forceFill(['is_admin' => true]);
    $this->actingAs($this->admin);
    $this->block = fn (string $html) => Block::create(['page' => 'cookie', 'name' => 'Тест', 'html' => BlockHtml::normalize($html), 'sort' => 50, 'is_custom' => true]);
    $this->send = fn (Block $b, array $data) => $this->postJson("/redaktor/{$b->id}", ['hash' => $b->hash()] + $data);
    $this->made = [];
});

afterEach(fn () => array_map(fn ($f) => @unlink(public_path($f)), $this->made));

it('дает править только администратору', function () {
    $b = ($this->block)('<p>Текст</p>');
    $this->get('/cookie?edit=1')->assertSee('editor.js')->assertSee('data-i="0"', false);
    foreach ([User::factory()->create(), null] as $user) {
        $user ? $this->actingAs($user) : auth()->logout();
        $this->get('/cookie?edit=1')->assertOk()->assertDontSee('editor.js')->assertDontSee('data-i=');
        ($this->send)($b, ['change' => ['i' => 0, 'html' => 'Взлом']])->assertForbidden();
        foreach (['fajl', "{$b->id}/otmena", "{$b->id}/mesto", "{$b->id}/novyj"] as $url) {
            $this->postJson("/redaktor/$url")->assertForbidden();
        }
    }
    expect($b->fresh()->html)->toBe('<p>Текст</p>');
});

it('меняет текст, сохраняет вставки и отменяет правку', function () {
    $b = ($this->block)('<div><p>Звоните <a href="tel:[phone_link]">[phone]</a></p><p>Второй</p></div>');
    ($this->send)($b, ['change' => ['i' => 1, 'html' => 'Пишите <b>нам</b> <a href="tel:+7000" data-h="tel:{phone_link}" data-i="2"><span class="ed-t" data-t="phone">+7</span></a>']])
        ->assertOk()->assertJson(['delta' => 1]);
    expect($b->fresh()->html)->toBe('<div><p>Пишите <b>нам</b> <a href="tel:[phone_link]">[phone]</a></p><p>Второй</p></div>');
    $this->get('/cookie')->assertSee('<a href="tel:+79219712178">+7 921 971-21-78</a>', false);
    $this->postJson("/redaktor/{$b->id}/otmena")->assertOk();
    expect($b->fresh()->html)->toContain('Звоните')->and($b->versions()->count())->toBe(0);
});

it('не пропускает скрипты, чужие файлы и опасные ссылки', function () {
    $b = ($this->block)('<div><p>Текст</p><img src="/img/wall.jpg" alt=""><a href="/">Ссылка</a></div>');
    ($this->send)($b, ['change' => ['i' => 1, 'html' => 'А<script>alert(1)</script><img src=x onerror=alert(1)><b onclick="x()" style="color:red">Б</b><a href="javascript:x()">В</a><table><tr><td>Г</td></tr></table>']])->assertOk();
    expect($b->fresh()->html)->toContain('<p>А<b>Б</b><a>В</a>Г</p>');
    $b->refresh();
    $img = 4; // после правки: div, p, b, a, img, a
    ($this->send)($b, ['change' => ['i' => $img, 'attrs' => ['src' => 'https://evil.example/x.png']]])->assertUnprocessable();
    ($this->send)($b, ['change' => ['i' => $img, 'attrs' => ['onerror' => 'x']]])->assertUnprocessable();
    ($this->send)($b, ['change' => ['i' => 5, 'attrs' => ['href' => 'javascript:alert(1)']]])->assertUnprocessable();
    ($this->send)($b, ['change' => ['i' => 0, 'html' => 'стереть все']])->assertUnprocessable();
    ($this->send)($b, ['change' => ['i' => 5, 'attrs' => ['href' => 'https://vk.ru/x']]])->assertOk();
    expect($b->fresh()->html)->toContain('<a href="https://vk.ru/x" target="_blank" rel="noopener">');
});

it('отклоняет правку устаревшей страницы', function () {
    $b = ($this->block)('<p>Текст</p>');
    $this->postJson("/redaktor/{$b->id}", ['hash' => 'old', 'change' => ['i' => 0, 'html' => 'Новый']])->assertStatus(409);
    expect($b->fresh()->html)->toBe('<p>Текст</p>');
});

it('копирует, двигает и удаляет элементы списка', function () {
    $b = ($this->block)('<ul><li>1</li><li id="x">2</li></ul>');
    ($this->send)($b, ['op' => ['do' => 'dup', 'i' => 2]])->assertOk();
    expect($b->refresh()->html)->toBe('<ul><li>1</li><li id="x">2</li><li>2</li></ul>');
    ($this->send)($b, ['op' => ['do' => 'up', 'i' => 2]])->assertOk();
    ($this->send)($b->refresh(), ['op' => ['do' => 'del', 'i' => 3]])->assertOk();
    expect($b->refresh()->html)->toBe('<ul><li id="x">2</li><li>1</li></ul>');
});

it('в списке калькулятора меняет только названия', function () {
    $b = ($this->block)('<select><option value="0">Нет</option><option value="[install_in]">Да, [install_in]</option></select>');
    ($this->send)($b, ['change' => ['i' => 0, 'options' => ['Не нужен']]])->assertUnprocessable();
    ($this->send)($b, ['change' => ['i' => 0, 'options' => ['Не нужен', 'Нужен, [install_in]']]])->assertOk();
    expect($b->fresh()->html)->toBe('<select><option value="0">Не нужен</option><option value="[install_in]">Нужен, [install_in]</option></select>');
});

it('добавляет, двигает, скрывает и удаляет блоки, системные не удаляет', function () {
    $first = Block::where('page', 'ceny')->orderBy('sort')->first();
    $this->postJson("/redaktor/{$first->id}/novyj", ['key' => 'faq'])->assertOk();
    $new = Block::where('page', 'ceny')->where('is_custom', true)->sole();
    expect($new->sort)->toBe($first->sort + 1);
    $this->get('/ceny')->assertSee('FAQPage');
    $this->postJson("/redaktor/{$new->id}/mesto", ['do' => 'up'])->assertOk();
    expect(Block::where('page', 'ceny')->orderBy('sort')->first()->id)->toBe($new->id);
    $this->postJson("/redaktor/{$new->id}/mesto", ['do' => 'toggle'])->assertOk();
    $this->get('/ceny')->assertDontSee('FAQPage');
    $this->postJson("/redaktor/{$new->id}/mesto", ['do' => 'del'])->assertOk();
    $this->postJson("/redaktor/{$first->id}/mesto", ['do' => 'del'])->assertUnprocessable();
    expect($new->fresh())->toBeNull()->and($first->fresh())->not->toBeNull();
});

it('загружает фото и не принимает другие файлы', function () {
    $path = $this->postJson('/redaktor/fajl', ['file' => UploadedFile::fake()->image('Мое фото.jpg', 3000, 1500)])->assertOk()->json('path');
    $this->made[] = $path;
    expect($path)->toStartWith('/uploads/moe-foto-')->and(getimagesize(public_path($path))[0])->toBe(1920);
    $this->postJson('/redaktor/fajl', ['file' => UploadedFile::fake()->createWithContent('x.php', '<?php echo 1;')])->assertUnprocessable();
    $this->postJson('/redaktor/fajl', ['file' => UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>')])->assertUnprocessable();
});

it('каждый элемент каждого блока сохраняется без потерь', function () {
    foreach (Block::all() as $b) {
        expect(BlockHtml::apply($b->html, [], null, []))->toBe($b->html);
    }
});

it('настройки меняют тексты, калькулятор и документы', function () {
    Livewire::test(SiteSettings::class)->assertOk()
        ->fillForm(['phone' => '+7 900 111-22-33', 'mesh_area' => '0.6', 'inn' => '111', 'joints' => 'Белый'])->call('save')->assertHasFormErrors(['joints'])
        ->fillForm(['joints' => "Белый #ffffff\nСерый #888888"])->call('save')->assertHasNoFormErrors();
    $this->get('/')->assertSee('tel:+79001112233', false)->assertDontSee('+7 921 971-21-78');
    $this->get('/politika')->assertSee('ИНН 111')->assertDontSee('arendakatera')->assertDontSee('Оверкин');
    $this->get('/kalkulyator')->assertSee('0.6')->assertSee('#ffffff');
});

it('добавляет товар с фото, цвет палитры и страницу', function () {
    $photo = fn () => UploadedFile::fake()->image('foto.jpg', 400, 200);
    Livewire::test(ManageProducts::class)->callAction('create', [
        'is_stone' => 0, 'name' => 'Синий', 'sku' => 'ГК-99', 'description' => 'Новый', 'price_low' => 1700, 'price_high' => 1900, 'color' => 'Серый', 'texture' => 'Гладкая',
        'uses' => ['Фасад'], 'formats' => ['Поштучно'], 'image' => $photo(), 'photo' => $photo(), 'gallery' => [$photo()],
    ])->assertHasNoActionErrors();
    $p = Product::latest('id')->first();
    array_push($this->made, $p->image, $p->photo, ...$p->gallery);
    $this->get('/catalog/'.$p->slug)->assertOk()->assertSee("/{$p->image}")->assertDontSee('Лист на сетке');
    $this->get('/ceny')->assertSee('1700');

    Livewire::test(ManagePaletteColors::class)->callAction('create', ['name' => 'Небесный', 'image' => $photo()])->assertHasNoActionErrors();
    $this->made[] = PaletteColor::firstWhere('name', 'Небесный')->image;
    $this->get('/palitra')->assertSee('Небесный', false);

    Livewire::test(ManagePages::class)->callAction('create', ['name' => 'Акции', 'path' => 'admin', 'title' => 'Акции'])->assertHasActionErrors(['path']);
    Livewire::test(ManagePages::class)->callAction('create', ['name' => 'Акции', 'path' => 'akcii', 'title' => 'Акции', 'has_form' => true])->assertHasNoActionErrors();
    $this->get('/akcii')->assertOk()->assertSee('<h1>Акции</h1>', false);
    Page::firstWhere('path', 'ceny')->delete();
    $this->get('/ceny')->assertOk();
    Page::firstWhere('path', 'akcii')->delete();
    $this->get('/akcii')->assertNotFound();
});
