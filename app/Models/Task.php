<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Task extends Model
{
    protected $fillable = [
        'title',
        'company',
        'location',
        'description',
        'type',
    ];

    const TASK_TYPES = [
        ['id' => 1, 'name' => 'Email',],
        ['id' => 2, 'name' => 'Call'],
        ['id' => 3, 'name' => 'Meeting'],
        ['id' => 4, 'name' => 'Deals']
    ];

    public function taskTypeSlugs()
    {
        return collect(self::TASK_TYPES)->mapWithKeys (function ($name) {
            return [$name['id'] => Str::slug($name['name'])];
        })->toArray();

        // return collect(self::TASK_TYPES)->map(function ($name) {
        //     return Str::slug($name);
        // });
    }
}
