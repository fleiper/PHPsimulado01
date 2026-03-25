<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TarefaService;

class TarefaController extends Controller
{
    protected TarefaService $service; //INJEÇÃO DE DEPENDENCIA TIPIDA DO PHP MODERNO

    //O controller não faz regras, quem as faz é o service que está sendo "criado e refereciado" nesse construtor
    //Laravel injeta automaticamente o TarefaService no controller guarndando na propriedade $service, isso é injeção de dependencia DI
    public function __construct(TarefaService $service)
    {
        $this->service = $service;
    }

    // GET /tarefas || Chama o service para buscar todas tarefas E Retorna JSON com status HTTP 200 (significa que a solicitação foi bem-sucedida,)
    public function index()
    {
        $tarefas = $this->service->list();

        return response()->json($tarefas, 200);
    }

    // GET /tarefas/{id}
    public function show(int $id) //Recebe o id da URL
    {
        $tarefa = $this->service->find($id); //busca tarefa especifica com base no ID

        //Caso ele não encontre irá retornar erro 404 (página não encontrada), com a mensagem tarefa não encontra. Isso vai aparecer no postman
        if (!$tarefa) {
            return response()->json([
                'error' => 'Tarefa não encontrada'
            ], 404);
        }

        return response()->json($tarefa, 200); //e se tudo tiver certo, trazer tarefa
    }

    // POST /tarefas
    public function store(Request $request) //recebe os dados da requisição (imagina que fosse como as info do forms guardadas em uma request, mesma ideia)
    //faz a validação já aprendida anteriormente
    {
        $data = $request->validate([
            'titulo' => 'required|string',
            'descricao' => 'nullable|string',
            'status' => 'nullable|in:pendente,em_andamento,concluido'
        ]);

        //Define valor padrão se não vier
        $data['status'] = $data['status'] ?? 'pendente';

        //faz o service cria uma tarefa usando as regras já inseridas no service
        $tarefa = $this->service->create($data);

        //se foi criado retorna(significa que a solicitação foi bem-sucedida e um novo recurso foi criado)
        return response()->json($tarefa, 201);
    }

    // PUT /tarefas/{id}
    public function update(Request $request, int $id) //Recebe dados + ID
    {
        $data = $request->validate([
            'titulo' => 'sometimes|string',
            'descricao' => 'sometimes|string',
            'status' => 'sometimes|in:pendente,em_andamento,concluido'
        ]);

        //faz o service atualizar uma tarefa usando as regras já inseridas no service
        $tarefa = $this->service->update($id, $data);

        if (!$tarefa) {
            return response()->json([
                'error' => 'Tarefa não encontrada'
            ], 404);
        }

        return response()->json($tarefa, 200);
    }

    // DELETE /tarefas/{id}
    public function destroy(int $id)
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return response()->json([
                'error' => 'Tarefa não encontrada'
            ], 404);
        }

        return response()->json([
            'message' => 'Tarefa deletada com sucesso'
        ], 200);
    }
}