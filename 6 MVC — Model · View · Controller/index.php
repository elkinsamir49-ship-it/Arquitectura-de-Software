<?php

class TaskModel {
    private static array $tasks = [
        ['id' => 1, 'title' => 'Comprar leche', 'done' => false],
        ['id' => 2, 'title' => 'Estudiar MVC', 'done' => true],
    ];

    public function all(): array {
        return self::$tasks;
    }

    public function save(array $data): void {
        self::$tasks[] = [
            'id' => count(self::$tasks) + 1,
            'title' => $data['title'],
            'done' => false
        ];
    }

    public function update(int $id, array $data): void {
        foreach (self::$tasks as &$task) {
            if ($task['id'] === $id) {
                $task['title'] = $data['title'] ?? $task['title'];
                $task['done'] = $data['done'] ?? $task['done'];
            }
        }
    }

    public function delete(int $id): void {
        foreach (self::$tasks as $index => $task) {
            if ($task['id'] === $id) {
                unset(self::$tasks[$index]);
            }
        }
        self::$tasks = array_values(self::$tasks);
    }
}

class TaskView {
    public function renderList(array $tasks): string {
        $html = '<ul>';
        foreach ($tasks as $task) {
            $status = $task['done'] ? '✓' : 'X';
            $html .= "<li>[{$status}] <strong>{$task['title']}</strong> (ID: {$task['id']})</li>";
        }
        $html .= '</ul>';
        return $html;
    }

    public function renderCreateForm(): string {
        return '
            <form action="index.php?action=store" method="POST">
                <label for="title">Nueva Tarea:</label>
                <input type="text" id="title" name="title">
                <button type="submit">Guardar</button>
            </form>
        ';
    }
}

class TaskController {
    private TaskModel $model;
    private TaskView $view;

    public function __construct() {
        $this->model = new TaskModel();
        $this->view = new TaskView();
    }

    public function index(): string {
        $tasks = $this->model->all();
        return $this->view->renderCreateForm() . $this->view->renderList($tasks);
    }

    public function store(array $data): string {
        if (!isset($data['title']) || trim($data['title']) === '') {
            throw new Exception("Error: El campo title no puede estar vacío.");
        }

        $this->model->save($data);
        return $this->index();
    }

    public function update(int $id, array $data): string {
        if (isset($data['title']) && trim($data['title']) === '') {
            throw new Exception("Error: El campo title no puede estar vacío.");
        }

        $this->model->update($id, $data);
        return $this->index();
    }

    public function destroy(int $id): string {
        $this->model->delete($id);
        return $this->index();
    }
}

$controller = new TaskController();
echo $controller->index();