<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //

     protected $fillable = [
        'board_list_id',
        'title',
        'description',
        'position',
        'priority',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function list()
    {
        return $this->belongsTo(BoardList::class, 'board_list_id');
    }
}
