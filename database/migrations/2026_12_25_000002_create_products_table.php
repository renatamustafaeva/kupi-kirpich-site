<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->boolean('is_stone');
            $table->string('image');
            $table->string('photo');
            $table->string('color');
            $table->string('texture');
            $table->json('formats');
            $table->json('uses');
            $table->boolean('is_base')->default(false);
            $table->unsignedInteger('price_low')->nullable();
            $table->unsignedInteger('price_high')->nullable();
            $table->string('sku');
            $table->text('description');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Стартовый каталог из прототипа, дальше правится в админке. Камень первым.
        $keys = ['slug', 'name', 'is_stone', 'image', 'photo', 'color', 'texture', 'formats', 'uses', 'is_base', 'price_low', 'price_high', 'sku', 'description'];
        foreach ([
            ['kamen-grafit', 'Камень графит', true, 's-graphite', 's-graphite2', 'Черный', 'Скол камня', ['Скол'], ['Квартира', 'Фасад', 'Ванная и кухня'], true, 1800, 2500, 'ГКм-01', 'Лист гибкого камня с фактурой природного скола.'],
            ['kamen-seryj', 'Камень серый', true, 's-grey', 's-grey2', 'Серый', 'Скол камня', ['Скол'], ['Фасад', 'Квартира'], true, 1800, 2500, 'ГКм-02', 'Светло-серый камень с разводами.'],
            ['kamen-peschanyj', 'Камень песочный', true, 's-sand', 'board2', 'Бежевый', 'Скол камня', ['Скол'], ['Фасад', 'Квартира'], true, 1800, 2500, 'ГКм-03', 'Слоистая фактура песчаника.'],
            ['kamen-svetlyj', 'Камень светлый', true, 'white-stone', 'ob-kamen', 'Белый', 'Скол камня', ['Скол'], ['Квартира', 'Ванная и кухня'], false, 1800, 2500, 'ГКм-04', 'Светлый лист с рельефом скалы.'],
            ['molochnyj', 'Молочный', false, 'b-white', 'board', 'Белый', 'Рельефная', ['На сетке', 'Поштучно'], ['Квартира', 'Фасад', 'Ванная и кухня', 'Печи и камины'], true, 1800, 2000, 'ГК-01', 'Самый популярный цвет для квартир. Делаем на мраморной крошке.'],
            ['bezhevyj', 'Бежевый', false, 'b-beige', 'board', 'Бежевый', 'Рельефная', ['На сетке', 'Поштучно'], ['Квартира', 'Фасад', 'Ванная и кухня'], true, 1800, 2000, 'ГК-02', 'Теплый светлый цвет, его часто берут для фасада и цоколя.'],
            ['seryj', 'Серый', false, 'b-grey', 'p-olive', 'Серый', 'Рельефная', ['На сетке', 'Поштучно'], ['Фасад', 'Квартира'], true, 1800, 2000, 'ГК-03', 'Нейтральный серый с рельефом. На фасаде его выбирают чаще других.'],
            ['krasnyj', 'Красный', false, 'b-red', 'p-red', 'Красный', 'Шершавая, с песком', ['На сетке', 'Поштучно'], ['Квартира', 'Фасад', 'Печи и камины'], true, 1800, 2000, 'ГК-04', 'Классический цвет красного кирпича для лофта, фасада и печей.'],
            ['korichnevyj', 'Коричневый', false, 'b-brown', 'p-brown', 'Коричневый', 'Шершавая, с песком', ['На сетке', 'Поштучно'], ['Фасад', 'Печи и камины', 'Квартира'], true, 1800, 2000, 'ГК-05', 'Темный теплый цвет, хорошо смотрится со светлым швом.'],
            ['grafit', 'Графит', false, 'b-graphite', 'p-graphite', 'Черный', 'Рельефная', ['На сетке', 'Поштучно'], ['Квартира', 'Фасад', 'Ванная и кухня'], true, 1800, 2000, 'ГК-06', 'Почти черный кирпич с рельефом. Подходит для акцентной стены и фасада.'],
            ['serobezhevyj', 'Серо-бежевый', false, 'b-greige', 'board', 'Бежевый', 'Рельефная', ['На сетке', 'Поштучно'], ['Фасад', 'Квартира'], false, 1800, 2000, 'ГК-07', 'Спокойный оттенок между серым и бежевым.'],
            ['peschanyj', 'Песочный', false, 'b-sand', 'p-sand', 'Бежевый', 'Шершавая, с песком', ['На сетке', 'Поштучно'], ['Фасад', 'Квартира'], false, 1800, 2000, 'ГК-08', 'Теплый песочный цвет с мелким зерном.'],
            ['terrakot', 'Терракот', false, 'b-terracotta', 'board', 'Красный', 'Шершавая, с песком', ['На сетке', 'Поштучно'], ['Фасад', 'Квартира', 'Печи и камины'], false, 1800, 2000, 'ГК-09', 'Оранжево-красный оттенок обожженной глины.'],
            ['obozhzhennyj', 'Обожженный', false, 'b-flash', 'board', 'Красный', 'Шершавая, с песком', ['Поштучно'], ['Фасад', 'Печи и камины'], false, null, null, 'ГК-10', 'Двухцветный кирпич с темным переходом, как у старой кладки.'],
        ] as $i => $row) {
            Product::create(array_combine($keys, $row) + ['sort' => $i + 1]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
