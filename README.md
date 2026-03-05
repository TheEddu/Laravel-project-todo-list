
# Desenvolvimento do Projeto Todo App
**Stack:** Laravel 12 · Livewire · MySQL · Tailwind CSS · FluxUI

---

## 1. Contexto do Projeto

O projeto consiste em uma aplicação de gerenciamento de tarefas (Todo App) desenvolvida com **Laravel 12** e **Livewire**, utilizando **MySQL** como banco de dados e **Tailwind CSS + FluxUI** para interface.

O objetivo foi construir uma aplicação CRUD funcional com:

- Criação de tarefas
- Edição de tarefas
- Exclusão
- Marcação como concluída
- Expansão de descrição

Além da implementação funcional, o desenvolvimento envolveu diagnóstico e correção de problemas relacionados a:

- Estado reativo
- Modelagem de dados
- Validação de entrada
- Integração entre interface e banco de dados
- Organização de layout com Flexbox
- Consistência visual com design system (FluxUI)

---

## 2. Arquitetura Geral

### 2.1 Componentes principais

O projeto é composto pelos arquivos principais:

- [`TodoApp.php` → Componente Livewire (lógica)](app/Livewire/TodoApp.php)

- [`todo-app.blade.php` → View do componente](resources/views/livewire/todo-app.blade.php)

- [`Task.php` → Model Eloquent](app/Models/Task.php)

- [`home.blade.php` → View principal da aplicação](resources/views/home.blade.php)
---

## 3. Estrutura do Componente Livewire

Arquivo: `TodoApp.php`

### 3.1 Propriedades Públicas

```php
public $newTask = '';
public $editingTaskId = null;
public $showForm = false;
public $description = '';
public $due_date = null;
public $expandedTaskId = null;
````

### Papel de cada propriedade:

| Propriedade      | Responsabilidade                    |
| ---------------- | ----------------------------------- |
| `newTask`        | Título da tarefa                    |
| `description`    | Descrição                           |
| `due_date`       | Data opcional                       |
| `editingTaskId`  | Controla modo edição                |
| `showForm`       | Controla visibilidade do formulário |
| `expandedTaskId` | Controla exibição de descrição      |

---

## 4. Fluxo de Funcionamento

### 4.1 Modo Criação

* `editingTaskId = null`
* Botão exibe “Add New Task”
* Método `Task::create()` é executado

### 4.2 Modo Edição

* `editingTaskId = ID`
* Campos são preenchidos
* Botão exibe “Update Task”
* Método `update()` é executado

---

## 5. Problemas Encontrados e Correções

---

## Problema 1 — `MethodNotAllowedHttpException (POST not supported)`

Erro:

```
The POST method is not supported for route dashboard. Supported methods: GET, HEAD.
```
```

### Causa

Um formulário estava enviando `POST` para uma rota que aceitava apenas `GET`.

### Correção

* Ajustar rota para aceitar `POST`
* Ou ajustar formulário para enviar via método correto
* No contexto Livewire, garantir que ações estejam usando `wire:click`

---

## Problema 2 — Erro SQL de Data Vazia

Erro:
```
Incorrect date value: '' for column 'due_date'
```

Query gerada:

```sql
insert into `tasks` (...) values (..., '', ...)
```


### Causa

O campo `due_date` estava recebendo string vazia (`''`) em vez de `NULL`.

MySQL aceita:

* Data válida
* NULL

Mas não aceita string vazia para campo `DATE`.

### Correção aplicada

Antes:

```php
'due_date' => $this->due_date,
```

Depois:

```php
'due_date' => $this->due_date ?: null,
```

Ou utilizando reset coerente:

```php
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
```

### Observação Arquitetural

* `''` ≠ `null`
* Ausência de data deve ser semanticamente `null`

---

## Problema 3 — Estado não resetado ao cancelar edição

Sintoma:

* Clicar em "Cancel" fechava formulário
* Mas ao abrir novamente, ainda estava em modo edição

### Causa

`editingTaskId` não estava sendo resetado corretamente.

### Correção

Centralização da limpeza de estado:

```php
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
```

E botão:

```blade
<flux:button wire:click="resetForm">
    Cancel
</flux:button>
```

### Conceito Importante

Livewire mantém estado entre requisições.
Interface muda, mas estado persiste até ser explicitamente alterado.

---

## Problema 4 — Layout inconsistente dos botões

Sintoma:

* Botões de editar/excluir mudavam de posição dependendo do tamanho do título.

### Causa

Estrutura incorreta de Flexbox.

### Correção

Separação clara entre:

* Bloco de conteúdo
* Bloco de ações

```blade
<div class="flex justify-between items-start">

    <div class="flex items-center gap-2">
        <!-- conteúdo -->
    </div>

    <div class="flex items-center gap-1 shrink-0">
        <!-- ações -->
    </div>
</div>
```

### Conceito

Layout deve ser definido por agrupamento funcional, não por proximidade acidental.

## 6. Funcionamento Final do Sistema

Fluxo completo:

1. Usuário clica em "Add New Task"
2. Formulário abre
3. Usuário preenche dados
4. Sistema valida e cria registro
5. Estado é resetado
6. Lista é atualizada reativamente
7. Usuário pode:

   * Marcar como concluída
   * Editar
   * Excluir
   * Expandir descrição

Sem refresh manual de página.

---

## 7. Lições Técnicas Aprendidas

### 7.1 Estado Reativo

Livewire mantém estado entre requisições.
Reset explícito é obrigatório.

### 7.2 Modelagem Correta

* Datas opcionais devem ser `nullable`
* String vazia não é equivalente a `null`

### 7.3 Separação de Responsabilidades

* Layout → Tailwind
* Componentes UI → FluxUI
* Estado → Livewire
* Persistência → Eloquent

### 7.4 Organização Visual

Agrupamento funcional melhora previsibilidade do layout.

---

## 8. Conclusão

O projeto evoluiu de um CRUD básico para uma aplicação com:

* Controle adequado de estado
* Tratamento correto de dados opcionais
* Estrutura visual organizada
* Diagnóstico e correção de erros reais
* Integração consistente entre backend e frontend reativo

Mais do que implementar funcionalidades, o desenvolvimento envolveu aprendizado de:

* Persistência de dados
* Comportamento do MySQL
* Reatividade do Livewire
* Organização arquitetural
* Design system com FluxUI

Esse projeto demonstra domínio progressivo de arquitetura Laravel moderna e resolução prática de problemas reais durante o desenvolvimento.
