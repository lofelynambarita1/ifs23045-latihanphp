<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List - PHP & PostgreSQL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }
        .controls {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .search-box {
            flex: 1;
            min-width: 250px;
        }
        .search-box input {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .filter-buttons {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .btn-outline {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        .btn-outline:hover,
        .btn-outline.active {
            background: #667eea;
            color: white;
        }
        .todo-list {
            list-style: none;
        }
        .todo-item {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
            cursor: move;
        }
        .todo-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .todo-item.finished {
            opacity: 0.6;
            background: #e8f5e9;
        }
        .todo-item.finished .todo-title {
            text-decoration: line-through;
        }
        .drag-handle {
            cursor: grab;
            color: #999;
            font-size: 20px;
            user-select: none;
        }
        .drag-handle:active {
            cursor: grabbing;
        }
        .todo-checkbox {
            width: 24px;
            height: 24px;
            cursor: pointer;
            accent-color: #667eea;
            transform: scale(1.2);
            flex-shrink: 0;
        }
        .todo-checkbox:hover {
            transform: scale(1.3);
        }
        .todo-content {
            flex: 1;
        }
        .todo-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .todo-desc {
            color: #666;
            font-size: 14px;
        }
        .todo-actions {
            display: flex;
            gap: 10px;
        }
        .btn-sm {
            padding: 8px 16px;
            font-size: 14px;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        .btn-info:hover {
            background: #138496;
        }
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        .empty-state svg {
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        @media (max-width: 768px) {
            .container { padding: 20px; }
            .controls { flex-direction: column; }
            .filter-buttons { flex-wrap: wrap; }
            .todo-item { flex-wrap: wrap; }
            .todo-actions { width: 100%; justify-content: flex-end; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Todo List</h1>

        <div class="controls">
            <div class="search-box">
                <form method="GET" action="">
                    <input type="hidden" name="page" value="index">
                    <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                    <input type="text" name="search" placeholder="🔍 Cari todo..." 
                           value="<?= htmlspecialchars($search) ?>">
                </form>
            </div>
            <div class="filter-buttons">
                <a href="?page=index&filter=all" class="btn btn-outline <?= $filter === 'all' ? 'active' : '' ?>">
                    Semua
                </a>
                <a href="?page=index&filter=unfinished" class="btn btn-outline <?= $filter === 'unfinished' ? 'active' : '' ?>">
                    Belum
                </a>
                <a href="?page=index&filter=finished" class="btn btn-outline <?= $filter === 'finished' ? 'active' : '' ?>">
                    Selesai
                </a>
            </div>
            <a href="?page=create" class="btn btn-primary">+ Tambah Todo</a>
        </div>

        <?php if (empty($todos)): ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/>
                </svg>
                <h3>Tidak ada todo</h3>
                <p>Mulai dengan menambahkan todo baru!</p>
            </div>
        <?php else: ?>
            <ul class="todo-list" id="todoList">
                <?php foreach ($todos as $todo): 
                    // Handle berbagai format boolean dari PostgreSQL
                    $isFinished = ($todo['is_finished'] === 't' || 
                                  $todo['is_finished'] === 'true' || 
                                  $todo['is_finished'] === true || 
                                  $todo['is_finished'] == 1 || 
                                  $todo['is_finished'] === '1');
                ?>
                    <li class="todo-item <?= $isFinished ? 'finished' : '' ?>" data-id="<?= $todo['id'] ?>">
                        <span class="drag-handle">⋮⋮</span>
                        
                        <form method="POST" action="?action=update-status" style="margin: 0;" id="form-status-<?= $todo['id'] ?>">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <input type="checkbox" 
                                   class="todo-checkbox" 
                                   name="is_finished" 
                                   value="1"
                                   <?= $isFinished ? 'checked' : '' ?>
                                   onchange="this.form.submit()">
                        </form>

                        <div class="todo-content">
                            <div class="todo-title"><?= htmlspecialchars($todo['title']) ?></div>
                            <?php if (!empty($todo['description'])): ?>
                                <div class="todo-desc"><?= htmlspecialchars($todo['description']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="todo-actions">
                            <a href="?page=detail&id=<?= $todo['id'] ?>" class="btn btn-info btn-sm">Detail</a>
                            <a href="?page=edit&id=<?= $todo['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form method="POST" action="?action=delete" style="margin: 0;" 
                                  onsubmit="return confirm('Yakin ingin menghapus todo \'<?= htmlspecialchars($todo['title']) ?>\'?')">
                                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <script>
        // Drag and Drop untuk sorting
        const todoList = document.getElementById('todoList');
        let draggedItem = null;

        if (todoList) {
            todoList.addEventListener('dragstart', function(e) {
                if (e.target.classList.contains('todo-item')) {
                    draggedItem = e.target;
                    e.target.style.opacity = '0.5';
                }
            });

            todoList.addEventListener('dragend', function(e) {
                if (e.target.classList.contains('todo-item')) {
                    e.target.style.opacity = '1';
                }
            });

            todoList.addEventListener('dragover', function(e) {
                e.preventDefault();
                const afterElement = getDragAfterElement(todoList, e.clientY);
                if (draggedItem) {
                    if (afterElement == null) {
                        todoList.appendChild(draggedItem);
                    } else {
                        todoList.insertBefore(draggedItem, afterElement);
                    }
                }
            });

            todoList.addEventListener('drop', function(e) {
                e.preventDefault();
                if (draggedItem) {
                    updateOrder();
                }
            });

            // Enable dragging
            document.querySelectorAll('.todo-item').forEach(item => {
                item.setAttribute('draggable', 'true');
            });
        }

        function getDragAfterElement(container, y) {
            const draggableElements = [...container.querySelectorAll('.todo-item:not(.dragging)')];
            
            return draggableElements.reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;
                
                if (offset < 0 && offset > closest.offset) {
                    return { offset: offset, element: child };
                } else {
                    return closest;
                }
            }, { offset: Number.NEGATIVE_INFINITY }).element;
        }

        function updateOrder() {
            const items = document.querySelectorAll('.todo-item');
            const data = {
                items: Array.from(items).map((item, index) => ({
                    id: item.dataset.id,
                    order: index + 1
                }))
            };

            fetch('?action=update-order', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            }).catch(err => {
                console.error('Error updating order:', err);
            });
        }
    </script>
</body>
</html>