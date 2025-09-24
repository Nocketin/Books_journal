<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Редактирование книги</title>
</head>

<body>

    <?php
    include "config.php";

    $conn = getConn();

    if (isset($_POST["id"])) {
        if ($conn != null) {
            $id = htmlspecialchars(trim($_POST["id"]));
            $title = htmlspecialchars(trim($_POST["title"]));
            $author = htmlspecialchars(trim($_POST["author"]));
            $description = htmlspecialchars(trim($_POST["description"]));
            $rating = !empty($_POST["rating"]) ? (int)$_POST["rating"] : null;
            $status = htmlspecialchars($_POST["status"]);

            try {
                $stmt = $conn->prepare("UPDATE books SET
                 title = ?,
                 author = ?,
                 description = ?,
                 rating = ?,
                 status = ?
                WHERE id = ?");

                $stmt->bindParam(1, $title);
                $stmt->bindParam(2, $author);
                $stmt->bindParam(3, $description);
                $stmt->bindParam(4, $rating);
                $stmt->bindParam(5, $status);
                $stmt->bindParam(6, $id, PDO::PARAM_INT);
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

    if (isset($_GET["id"])) {
        if ($conn != null) {
            try {
                $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
                $stmt->bindParam(1, $_GET["id"], PDO::PARAM_INT);
                $stmt->execute();
                $book = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$book) {
                    $msg = 'Запись о книге не найдена';
                    header("Location: error.php?msg=" . urlencode($msg));
                    exit();
                }
            } catch (PDOException $e) {
                header("Location: error.php?msg=" . urlencode($e->getMessage()));
                exit();
            }
        } else {
            $msg = 'Нет доступа к БД';
            header("Location: error.php?msg=" . urlencode($msg));
            exit();
        }
    }
    ?>

    <h1>✏️ Редактирование книги #<?php echo $book["id"]  ?></h1>

    <div class="container">
        <form method="POST" action="edit.php">
            <div class="form-group">
                <label>Id: </label>
                <input name="id" type="text" style="background-color: #0067815e;" value="<?php echo $book["id"]  ?>" readonly required>
            </div>
            <div class="form-group">
                <label>Название: <span style="color: red;">*</span></label>
                <input name="title" type="text" value="<?php echo htmlspecialchars($book["title"])  ?>" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Автор: <span style="color: red;">*</span></label>
                <input name="author" type="text" value="<?php echo htmlspecialchars($book["author"]) ?>" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Описание:</label>
                <textarea name="description" maxlength="2000" rows="5"><?php echo htmlspecialchars($book["description"]) ?></textarea>
            </div>
            <div class="form-group">
                <label>Рейтинг (1-10):</label>
                <input name="rating" type="number" min="1" max="10" value="<?php echo $book["rating"] ? $book["rating"] : '' ?>" placeholder="Оцените книгу от 1 до 10">
            </div>
            <div class="form-group">
                <label>Статус: <span style="color: red;">*</span></label>
                <select name="status" required>
                    <option value="не прочитана"
                        <?php if ($book["status"] == "не прочитана") echo "selected" ?>>
                        не прочитана
                    </option>
                    <option value="прочитана"
                        <?php if ($book["status"] == "прочитана") echo "selected" ?>>
                        прочитана
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label>Дата добавления: </label>
                <input name="created_at" style="background-color: #0067815e;" value="<?php echo $book["created_at"]  ?>" readonly required>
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