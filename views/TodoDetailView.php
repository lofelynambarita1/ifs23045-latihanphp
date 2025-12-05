<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Todo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2em;
        }
        .detail-card {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .status-finished {
            background: #d4edda;
            color: #155724;
        }
        .status-unfinished {
            background: #fff3cd;
            color: #856404;
        }
        .detail-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }
        .detail-desc {
            color: #666;
            line-height: 1.6;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .detail-meta {
            color: #999;
            font-size: 14px;
            border-top: 1px solid #e0e0e0;
            padding-top: 15px;
        }
        .actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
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
        .btn-outline:hover {
            background: #667eea;
            color: white;
        }
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📄 Detail Todo</h1>

        <div class="detail-card">
            <div class="status-badge <?= $todo['is_finished'] === 't' ? 'status-finished' : 'status-unfinished' ?>">
                <?= $todo['is_finished'] === 't' ? '✓ Selesai' : '⏳ Belum Selesai' ?>
            </div>

            <div class="detail-title"><?= htmlspecialchars($todo['title']) ?></div>
            
            <?php if (!empty($todo['description'])): ?>
                <div class="detail-desc"><?= nl2br(htmlspecialchars($todo['description'])) ?></div>
            <?php endif; ?>

            <div class="detail-meta">
                <div><strong>Dibuat:</strong> <?= date('d M Y H:i', strtotime($todo['created_at'])) ?></div>
                <div><strong>Diupdate:</strong> <?= date('d M Y H:i', strtotime($todo['updated_at'])) ?></div>
                <div><strong>ID:</strong> #<?= $todo['id'] ?></div>
            </div>
        </div>

        <div class="actions">
            <a href="?page=index" class="btn btn-primary">← Kembali</a>
            <a href="?page=edit&id=<?= $todo['id'] ?>" class="btn btn-warning">✏️ Edit</a>
            <form method="POST" action="?action=delete" style="margin: 0;" 
                  onsubmit="return confirm('Yakin ingin menghapus?')">
                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                <button type="submit" class="btn btn-danger">🗑️ Hapus</button>
            </form>
        </div>
    </div>
</body>
</html>