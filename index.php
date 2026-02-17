<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Система согласования документов</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }
        .nav {
            display: flex;
            gap: 15px;
        }
        .nav a {
            text-decoration: none;
            color: #667eea;
            font-weight: 500;
        }
        .nav a:hover {
            color: #764ba2;
        }
        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        input[type="text"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        input[type="text"]:focus,
        input[type="password"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102,126,234,0.3);
        }
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #f4f4f4;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #555;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 500;
        }
        .status-draft { background: #ffeeba; color: #856404; }
        .status-pending { background: #b8daff; color: #004085; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📄 Система согласования документов</h1>
            <div class="nav">
                <a href="index.php">Главная</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Личный кабинет</a>
                    <a href="logout.php">Выход (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="content">
            <?php if (isset($_SESSION['user_id'])): ?>
                <h2>Создать новый документ</h2>
                <form method="POST" action="create_document.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Название документа</label>
                        <input type="text" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Описание</label>
                        <textarea name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Файл документа</label>
                        <input type="file" name="document_file" accept=".pdf,.doc,.docx,.txt">
                    </div>
                    
                    <button type="submit">📤 Отправить на согласование</button>
                </form>

                <h2 style="margin-top: 40px;">Мои документы</h2>
                <?php
                // Получаем документы текущего пользователя
                $stmt = $pdo->prepare("SELECT * FROM documents WHERE author_id = ? ORDER BY created_at DESC");
                $stmt->execute([$_SESSION['user_id']]);
                $documents = $stmt->fetchAll();
                
                if (count($documents) > 0):
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Статус</th>
                            <th>Дата создания</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $doc): ?>
                        <tr>
                            <td>#<?= $doc['id'] ?></td>
                            <td><?= htmlspecialchars($doc['title']) ?></td>
                            <td><?= htmlspecialchars(mb_substr($doc['description'] ?? '', 0, 50)) ?>...</td>
                            <td>
                                <?php
                                $status_class = '';
                                switch($doc['status']) {
                                    case 'draft': $status_class = 'status-draft'; $status_text = 'Черновик'; break;
                                    case 'pending': $status_class = 'status-pending'; $status_text = 'На согласовании'; break;
                                    case 'approved': $status_class = 'status-approved'; $status_text = 'Утвержден'; break;
                                    case 'rejected': $status_class = 'status-rejected'; $status_text = 'Отклонен'; break;
                                    default: $status_class = ''; $status_text = $doc['status'];
                                }
                                ?>
                                <span class="status <?= $status_class ?>"><?= $status_text ?></span>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($doc['created_at'])) ?></td>
                            <td>
                                <a href="view_document.php?id=<?= $doc['id'] ?>" style="color: #667eea;">Просмотр</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p style="text-align: center; color: #999; padding: 20px;">У вас пока нет документов</p>
                <?php endif; ?>

            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <h2>Добро пожаловать в систему согласования документов</h2>
                    <p style="color: #666; margin: 20px 0;">Для работы с документами необходимо войти в систему</p>
                    <a href="login.php"><button>Войти</button></a>
                    <a href="register.php" style="margin-left: 10px;"><button style="background: #6c757d;">Регистрация</button></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>