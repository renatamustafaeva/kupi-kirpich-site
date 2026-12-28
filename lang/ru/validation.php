<?php

// Сообщения, которые видны в админке. Остальные берутся из английского набора Laravel.
return [
    'required' => 'Заполните поле «:attribute».',
    'numeric' => 'В поле «:attribute» нужно число.',
    'integer' => 'В поле «:attribute» нужно целое число.',
    'email' => 'Проверьте адрес почты.',
    'url' => 'Нужна ссылка, начиная с https://.',
    'regex' => 'Проверьте поле «:attribute».',
    'unique' => 'Такое значение уже есть.',
    'image' => 'Нужно фото.',
    'mimetypes' => 'Подойдут фото JPG, PNG и WebP.',
    'required_with' => 'Заполните поле «:attribute».',
    'min' => ['numeric' => 'Минимум :min.', 'string' => 'Минимум :min знаков.', 'array' => 'Минимум :min.', 'file' => 'Файл меньше :min КБ.'],
    'max' => ['numeric' => 'Максимум :max.', 'string' => 'Не длиннее :max знаков.', 'array' => 'Не больше :max.', 'file' => 'Файл больше :max КБ.'],
];
