<?php

namespace App\Enums;

enum Status: string
{
    case PENDENTE = 'pendente';
    case EM_ANDAMENTO = 'em_andamento';
    case CONCLUIDO = 'concluido';
}