<?php

namespace App\Services;

use App\Models\Tarefa;

class TarefaService
{

    public function list()
    {
        return Tarefa::all();
    }

    public function find(int $id)
    {
        return Tarefa::find($id);
    }

    public function create(array $data)
    {
        //cria dado no banco
        return Tarefa::create($data);
    }

    public function update(int $id, array $data)
    {
        //ache tarefa no banco pelo id
        $tarefa = Tarefa::find($id);

        //se id não existe, retorne vazio
        if (!$tarefa) {
            return null;
        }

        //altere as informações do banco de dados com o que o controller irá trazer 
        $tarefa->update($data);

        return $tarefa;
    }

    public function delete(int $id)
    {
        $tarefa = Tarefa::find($id);

        if (!$tarefa) {
            return false;
        }

        $tarefa->delete();

        return true;
    }
}