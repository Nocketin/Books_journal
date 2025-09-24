<?php
include "config.php";
$conn = getConn();
$books = [];
$error = false;

if ($conn != null) {
    try {
        $data = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
        $books = $data->fetchAll();
    } catch (PDOException $e) {
        $error = true;
        $msg = 'Ошибка при получении данных из БД';
    }
} else {
    $error = true;
    $msg = 'Нет доступа к БД';
}

if ($error) {
    header("Location: error.php?msg=" . urlencode($msg));
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="styles.css">

    <title>Журнал прочитанных книг</title>
</head>

<body>

    <script>
        function deleteBook(id) {
            window.location = `delete.php?id=${id}`;
        }

        function editBook(id) {
            window.location = `edit.php?id=${id}`;
        }

        function colorStatus() {
            let statuses = document.getElementsByClassName("btn-status");

            for (let btn of statuses) {
                switch (btn.textContent.trim()) {
                    case "не прочитана":
                        btn.className = "btn btn-status status-не-прочитана";
                        break;
                    case "прочитана":
                        btn.className = "btn btn-status status-прочитана";
                        break;
                }
            }
        }

        document.addEventListener("DOMContentLoaded", colorStatus);
    </script>


    <h1>📚 Журнал прочитанных книг</h1>

    <button type="button" class="btn btn-add" onclick="window.location='add.php'">➕ Добавить книгу</button>

    <table class="main-table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Название</th>
                <th>Автор</th>
                <th>Описание</th>
                <th>Рейтинг</th>
                <th>Статус</th>
                <th>Дата добавления</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?php echo htmlspecialchars($book['id']) ?></td>
                    <td><?php echo htmlspecialchars($book['title']) ?></td>
                    <td><?php echo htmlspecialchars($book['author']) ?></td>
                    <td><?php echo htmlspecialchars($book['description']) ?></td>
                    <td>
                        <?php if ($book['rating']): ?>
                            <span class="rating"><?php echo $book['rating'] ?>/10</span>
                        <?php else: ?>
                            <span style="color: #999;">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class='btn btn-status'><?php echo htmlspecialchars($book['status']) ?></span>
                    </td>
                    <td><?php echo htmlspecialchars($book['created_at']) ?></td>
                    <td data-label='Действия'>
                        <div class='action-buttons'>
                            <button type='button' class='btn btn-edit' onclick="editBook(<?php echo $book['id'] ?>)" title="Редактировать">
                                ✏️
                            </button>
                            <button type='button' class='btn btn-delete' onclick="deleteBook(<?php echo $book['id'] ?>)" title="Удалить">
                                🗑️
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>