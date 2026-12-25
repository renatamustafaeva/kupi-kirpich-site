<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = ['new' => 'Новая', 'work' => 'В работе', 'closed' => 'Закрыта'];

    protected $guarded = [];
}
