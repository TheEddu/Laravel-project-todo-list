<div class="bg-white p-6 rounded-xl shadow-lg space-y-4 max-w-md mx-auto">

    <h2 class="text-2xl font-semibold text-gray-800">
        Lista de Tarefas
    </h2>

    {{-- Verifica se o formulário está aberto ou não --}}
    @if(!$showForm)
        {{-- Se o formulário não estiver aberto, exibe o botão para abrir o formulário --}}
        <flux:button
            wire:click="openForm"
            variant="primary"
            class="w-full"
            {{-- class="w-full bg-blue-600 text-white py-2 rounded-lg" --}}
        >
            {{-- Add New Task --}}
            {{ __('Add New Task') }}
        </flux:button>

        {{-- Lista de tarefas --}}
        {{-- Usa o loop @forelse para exibir as tarefas ou uma mensagem caso não haja tarefas cadastradas --}}
        @forelse($tasks as $task)
            <div class="border p-4 rounded-lg space-y-2">

                <div class="flex justify-between items-start">

                    {{-- LADO ESQUERDO --}}
                    <div class="flex items-center gap-2">
                        <button
                            wire:click="toggleDescription({{ $task->id }})"
                            class="text-gray-500"
                        >
                            {{ $expandedTaskId === $task->id ? '▼' : '▶' }}
                        </button>

                        <input
                            type="checkbox"
                            wire:click="toggleComplete({{ $task->id }})"
                            :checked="$task->completed"
                        />

                        <span class="{{ $task->completed ? 'line-through text-gray-400' : '' }}">
                            {{ $task->title }}
                        </span>

                        @if($task->due_date)
                            <span class="text-xs text-gray-500 ml-2">
                                ({{ $task->due_date->format('d/m/Y') }})
                            </span>
                        @endif
                    </div>

                    {{-- LADO DIREITO (AÇÕES) --}}
                    <div class="flex items-center gap-1 shrink-0">
                        <flux:button
                            size="sm"
                            variant="ghost"
                            wire:click="editTask({{ $task->id }})"
                        >
                            ✏️
                        </flux:button>

                        <flux:button
                            size="sm"
                            variant="danger"
                            wire:click="deleteTask({{ $task->id }})"
                        >
                            ❌
                        </flux:button>
                    </div>

                </div>

                {{-- Exibe a descrição da tarefa apenas se o ID da tarefa for igual ao ID expandido e se a descrição existir --}}
                @if($expandedTaskId === $task->id && $task->description)
                    <div class="ml-6 text-sm text-gray-600">
                        {{ $task->description }}
                    </div>
                @endif

            </div>
            {{-- Se não houver tarefas, exibe uma mensagem indicando que nenhuma tarefa foi cadastrada --}}
            @empty
                <p class="text-gray-500">
                    Nenhuma tarefa cadastrada.
                </p>
            @endforelse

        </div>

    {{-- Se o formulário estiver aberto, exibe o formulário para criar ou editar uma tarefa --}}
    @else

        <div class="space-y-3">

            <input
                type="text"
                wire:model="newTask"
                placeholder="Título"
                class="w-full border rounded-lg px-3 py-2"
            >

            <input
                type="date"
                wire:model="due_date"
                class="w-full border rounded-lg px-3 py-2"
            >

            <textarea
                wire:model="description"
                placeholder="Descrição"
                class="w-full border rounded-lg px-3 py-2"
            ></textarea>

            <div class="flex gap-2">
                <button
                    wire:click="saveTask"
                    class="flex-1 bg-green-600 text-white py-2 rounded-lg"
                >
                {{-- O texto do botão muda dinamicamente para "Update Task" se estivermos editando uma tarefa, ou "Add Task" se estivermos criando uma nova tarefa --}}
                    {{ $editingTaskId ? 'Update Task' : 'Add Task' }}
                </button>

                <button
                    wire:click="closeForm"
                    class="flex-1 bg-red-600 text-white py-2 rounded-lg"
                >
                    Cancel
                </button>
            </div>

        </div>

    @endif

</div>

