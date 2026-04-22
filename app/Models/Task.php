<?php

namespace App\Models;

use App\Http\Enums\Task\Status;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
    ];
}
