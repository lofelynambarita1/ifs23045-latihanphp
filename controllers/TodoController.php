<?php
require_once(__DIR__ . '/../models/TodoModel.php');

class TodoController {
    private $model;

    public function __construct() {
        $this->model = new TodoModel();
    }

    public function index() {
        $page = $_GET['page'] ?? 'index';
        $filter = $_GET['filter'] ?? 'all';
        $search = $_GET['search'] ?? '';

        switch ($page) {
            case 'detail':
                $this->detail();
                break;
            case 'create':
                $this->create();
                break;
            case 'edit':
                $this->edit();
                break;
            default:
                $this->list($filter, $search);
        }
    }

    private function list($filter, $search) {
        $todos = $this->model->getAllTodos($filter, $search);
        require(__DIR__ . '/../views/TodoView.php');
    }

    private function detail() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ?page=index');
            exit;
        }
        $todo = $this->model->getTodoById($id);
        if (!$todo) {
            header('Location: ?page=index');
            exit;
        }
        require(__DIR__ . '/../views/TodoDetailView.php');
    }

    private function create() {
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($title)) {
                $error = "Title tidak boleh kosong!";
            } else {
                $result = $this->model->createTodo($title, $description);
                if ($result === true) {
                    header('Location: ?page=index');
                    exit;
                } else {
                    $error = "Title sudah ada atau terjadi kesalahan!";
                }
            }
        }
        
        require(__DIR__ . '/../views/TodoCreateView.php');
    }

    private function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ?page=index');
            exit;
        }

        $todo = $this->model->getTodoById($id);
        if (!$todo) {
            header('Location: ?page=index');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $is_finished = isset($_POST['is_finished']) ? 1 : 0;

            if (empty($title)) {
                $error = "Title tidak boleh kosong!";
            } else {
                $result = $this->model->updateTodo($id, $title, $description, $is_finished);
                if ($result === true) {
                    header('Location: ?page=index');
                    exit;
                } else {
                    $error = "Gagal mengupdate todo!";
                }
            }
        }
        
        require(__DIR__ . '/../views/TodoEditView.php');
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $is_finished = isset($_POST['is_finished']) ? 1 : 0;

            if ($id) {
                $this->model->updateStatus($id, $is_finished);
            }
        }
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '?page=index'));
        exit;
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if ($id) {
                $this->model->deleteTodo($id);
            }
        }
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '?page=index'));
        exit;
    }

    public function updateOrder() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            if ($data && isset($data['items'])) {
                foreach ($data['items'] as $item) {
                    $this->model->updateOrder($item['id'], $item['order']);
                }
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid data']);
            }
        }
        exit;
    }
}