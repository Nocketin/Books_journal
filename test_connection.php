<?php
// Тест подключения к базе данных
include "config.php";

echo "<h2>Тест подключения к базе данных</h2>";

// Проверяем подключение
$conn = getConn();

if ($conn != null) {
    echo "<p style='color: green;'>✅ Подключение к базе данных успешно!</p>";
    
    // Проверяем, существует ли база данных
    try {
        $result = $conn->query("SELECT DATABASE() as current_db");
        $db_name = $result->fetch(PDO::FETCH_ASSOC);
        echo "<p>Текущая база данных: <strong>" . $db_name['current_db'] . "</strong></p>";
        
        // Проверяем таблицы
        $tables = $conn->query("SHOW TABLES");
        $table_list = $tables->fetchAll(PDO::FETCH_COLUMN);
        echo "<p>Найденные таблицы: " . implode(', ', $table_list) . "</p>";
        
        // Проверяем данные в таблице books
        if (in_array('books', $table_list)) {
            $books = $conn->query("SELECT COUNT(*) as count FROM books");
            $count = $books->fetch(PDO::FETCH_ASSOC);
            echo "<p>Количество книг в таблице: <strong>" . $count['count'] . "</strong></p>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Ошибка при работе с базой данных: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Не удалось подключиться к базе данных!</p>";
    echo "<p>Возможные причины:</p>";
    echo "<ul>";
    echo "<li>MySQL сервер не запущен</li>";
    echo "<li>Неправильные учетные данные (логин/пароль)</li>";
    echo "<li>База данных 'books_journal' не существует</li>";
    echo "<li>Неправильный хост (должен быть localhost)</li>";
    echo "</ul>";
}

// Показываем текущие настройки
echo "<h3>Текущие настройки подключения:</h3>";
echo "<ul>";
echo "<li>Хост: localhost</li>";
echo "<li>База данных: books_journal</li>";
echo "<li>Пользователь: root</li>";
echo "<li>Пароль: (пустой)</li>";
echo "</ul>";
?>
