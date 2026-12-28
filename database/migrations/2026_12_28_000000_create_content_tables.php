<?php

use App\Models\Block;
use App\Models\Page;
use App\Models\PaletteColor;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();
            $table->string('name');
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('has_form')->default(true);
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::create('blocks', function (Blueprint $table) {
            $table->id();
            $table->string('page')->index();
            $table->string('key')->nullable();
            $table->string('name');
            $table->mediumText('html');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_custom')->default(false);
            $table->timestamps();
        });

        Schema::create('block_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('block_id')->constrained()->cascadeOnDelete();
            $table->mediumText('html');
            $table->timestamps();
        });

        Schema::create('palette_colors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('cover')->nullable()->after('image');
            $table->json('gallery')->nullable()->after('photo');
            $table->boolean('in_hero')->default(true);
        });

        // Фото товаров: вместо имени файла полный путь от public, чтобы работала загрузка из админки.
        foreach (DB::table('products')->get() as $p) {
            DB::table('products')->where('id', $p->id)->update([
                'image' => "img/{$p->image}.jpg",
                'photo' => "img/{$p->photo}.jpg",
                'cover' => 'img/'.preg_replace('/^b-/', 'c-', $p->image).'.jpg',
                'gallery' => json_encode($p->is_stone ? [] : ['img/wall.jpg']),
                'in_hero' => $p->image !== 'white-stone', // в кадре рука, для стены не годится
            ]);
        }

        for ($i = 1; $i <= 24; $i++) {
            PaletteColor::create(['name' => "Цвет № $i", 'image' => sprintf('img/k-%02d.jpg', $i), 'sort' => $i]);
        }

        foreach (config('site.settings') as $group) {
            foreach ($group as $key => [, $value]) {
                Setting::create(['key' => $key, 'value' => $value]);
            }
        }

        foreach (config('site.pages') as $path => [$name, $title, $description, $form]) {
            Page::create(['path' => $path, 'name' => $name, 'title' => $title, 'description' => $description, 'has_form' => $form, 'is_system' => true]);
            Block::import($path, $path === '/' ? '_home' : $path);
        }
        foreach (['_common', '_stone', '_brick'] as $page) {
            Block::import($page, $page);
        }
    }

    public function down(): void
    {
        // Откат стер бы все правки сайта.
        throw new RuntimeException('Содержимое сайта хранится в базе, откат запрещен. Восстановите базу из копии.');
    }
};
