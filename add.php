<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Добавление книги</title>
</head>

<body>

    <?php
    include "config.php";

    $conn = getConn();

    if (isset($_POST["title"])) {
        if ($conn != null) {
            $title = htmlspecialchars(trim($_POST["title"]));
            $author = htmlspecialchars(trim($_POST["author"]));
            $description = htmlspecialchars(trim($_POST["description"]));
            $rating = !empty($_POST["rating"]) ? (int)$_POST["rating"] : null;
            $status = htmlspecialchars($_POST["status"]);

            try {
                $stmt = $conn->prepare("INSERT INTO books 
                (title, author, description, rating, status) VALUES  
                (?, ?, ?, ?, ?)");

                $stmt->bindParam(1, $title);
                $stmt->bindParam(2, $author);
                $stmt->bindParam(3, $description);
                $stmt->bindParam(4, $rating);
                $stmt->bindParam(5, $status);
                $stmt->execute();
            } catch (PDOException $e) {
                header("Location: error.php?msg=" . urlencode($e->getMessage()));
                exit();
            }
            header("Location: index.php");
            exit();
        } else {
            $msg = 'Нет доступа к БД';
            header("Location: error.php?msg=" . urlencode($msg));
            exit();
        }
    }
    ?>

    <h1>📖 Добавление книги</h1>

    <div class="container">
        <form method="POST" action="add.php">
            <div class="form-group">
                <label>Название: <span style="color: red;">*</span></label>
                <input name="title" type="text" placeholder="Введите название книги" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Автор: <span style="color: red;">*</span></label>
                <input name="author" type="text" placeholder="Введите имя автора" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Описание:</label>
                <textarea name="description" maxlength="2000" rows="5" placeholder="Введите описание книги"></textarea>
            </div>
            <div class="form-group">
                <label>Рейтинг (1-10):</label>
                <input name="rating" type="number" min="1" max="10" placeholder="Оцените книгу от 1 до 10">
            </div>
            <div class="form-group">
                <label>Статус: <span style="color: red;">*</span></label>
                <select name="status" required>
                    <option value="не прочитана" selected>
                        не прочитана
                    </option>
                    <option value="прочитана">
                        прочитана
                    </option>
                </select>
            </div>
            <div class="action-buttons">
                <button type="reset" class="btn btn-reset">Сброс</button>
                <button type="submit" class="btn btn-submit">Подтвердить</button>
                <button type="button" class="btn btn-cancel" onclick="window.location = 'index.php'">Отмена</button>
            </div>
        </form>
    </div>
</body>

</html>