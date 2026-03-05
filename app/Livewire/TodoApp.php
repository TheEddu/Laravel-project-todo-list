<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;

class TodoApp extends Component
{
    // Define as propriedades públicas para armazenar as tarefas e a nova tarefa
    public $newTask = '';
    public $editingTaskId = null;
    public $showForm = false;
    public $description = '';
    public $due_date = null;
    public $expandedTaskId = null;


    // Métodos para abrir e fechar o formulário de criação/edição de tarefas
    public function openForm()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function closeForm()
    {
        $this->reset(['newTask', 'description', 'due_date']);
        $this->showForm = false;
    }


    // Método para adicionar uma nova tarefa
    public function saveTask()
    {
        $this->validate([
            'newTask' => 'required|min:3'
        ]);
        // Se editingTaskId estiver definido, significa que estamos editando uma tarefa existente...
        if ($this->editingTaskId) {

            $task = Task::findOrFail($this->editingTaskId);

            $task->update([
                'title' => $this->newTask,
                'description' => $this->description,
                // 'due_date' => $this->due_date,
                'due_date' => $this->due_date !== '' ? $this->due_date : null,

            ]);
        //, caso contrário, estamos criando uma nova tarefa
        } else {

            Task::create([
                'title' => $this->newTask,
                'description' => $this->description,
                // 'due_date' => $this->due_date,
                'due_date' => $this->due_date !== '' ? $this->due_date : null,
                'completed' => false,
            ]);
        }
        // Após salvar ou atualizar a tarefa, resetamos o formulário para limpar os campos e fechar o formulário
        $this->resetForm();
    }

    // Método para alternar o status de conclusão de uma tarefa
    public function toggleComplete($id)
    {
        $task = Task::findOrFail($id);
        $task->completed = !$task->completed;
        $task->save();
    }
    // Método para alternar a exibição da descrição de uma tarefa
    // Se a tarefa já estiver expandida, escomde a descrição; caso contrário, expande a descrição da tarefa clicada
    public function toggleDescription($id)
    {
        if ($this->expandedTaskId === $id) {
            $this->expandedTaskId = null;
        } else {
            $this->expandedTaskId = $id;
        }
    }

    // Método para carregar os dados de uma tarefa existente no formulário para edição
    public function editTask($id)
    {
        $task = Task::findOrFail($id);

        $this->editingTaskId = $task->id;
        $this->newTask = $task->title;
        $this->description = $task->description;
        $this->due_date = $task->due_date?->format('Y-m-d');

        $this->showForm = true;
    }


    // Método para excluir uma tarefa
    public function deleteTask($id)
    {
        Task::findOrFail($id)->delete();
    }

    // Método para resetar o formulário após salvar ou cancelar
    public function resetForm()
    {
        $this->reset([
            'newTask',
            'description',
            'editingTaskId',
            'due_date',
        ]);

        $this->showForm = false;
    }



    // Método para renderizar a view do componente, passando as tarefas ordenadas por data de criação mais recente
    public function render()
    {
        return view('livewire.todo-app', [
            'tasks' => Task::latest()->get()
        ]);
    }

}
