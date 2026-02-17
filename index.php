<?php
include 'db.php';

$sql = "SELECT * FROM documents";
$result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Система согласования документов</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Система согласования документов</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="success">✅ Документ успешно создан!</div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="error">❌ Ошибка: <?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<h2>Создать документ</h2>

<form action="add.php" method="POST">
    <input type="text" name="title" placeholder="Название" required>
    <input type="text" name="author" placeholder="Автор" required>
    <input type="text" name="responsible" placeholder="Ответственный" required>
    <textarea name="description" placeholder="Описание" required></textarea>
    <button type="submit">Создать</button>
</form>

<h2>Список документов</h2>

<?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($doc = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <strong><?= htmlspecialchars($doc['title']) ?></strong><br>
            Автор: <?= htmlspecialchars($doc['author']) ?><br>
            Ответственный: <?= htmlspecialchars($doc['responsible']) ?><br>
            Описание: <?= htmlspecialchars($doc['description']) ?><br>
            Статус: <b><?= htmlspecialchars($doc['status']) ?></b><br>
            Дата: <?= $doc['created_at'] ?><br><br>

            <form action="update_status.php" method="POST">
                <input type="hidden" name="id" value="<?= $doc['id'] ?>">
                <button type="submit" name="status" value="На согласовании">📋 На согласовании</button>
                <button type="submit" name="status" value="Одобрен">✅ Одобрен</button>
                <button type="submit" name="status" value="Отклонен">❌ Отклонен</button>
            </form>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Пока нет документов. Создайте первый документ!</p>
<?php endif; ?>

</body>
</html>