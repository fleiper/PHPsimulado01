<?php

namespace App\Models;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
  
   protected $fillable = [
        'titulo',
        'descricao',
        'status'
    ];
      protected function casts(): array
    {
        return [
            'status' => Status::class
        ];
    }
}

   

  