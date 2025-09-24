<?php
echo "<h2>Проверка расширений PHP для работы с MySQL</h2>";

// Проверяем основные расширения
$extensions = [
    'pdo' => 'PDO (PHP Data Objects)',
    'pdo_mysql' => 'PDO MySQL Driver',
    'mysqli' => 'MySQLi Extension',
    'mysql' => 'MySQL Extension (устаревшее)'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Расширение</th><th>Описание</th><th>Статус</th></tr>";

foreach ($extensions as $ext => $desc) {
    $loaded = extension_loaded($ext);
    $status = $loaded ? "✅ Загружено" : "❌ НЕ загружено";
    $color = $loaded ? "green" : "red";
    
    echo "<tr>";
    echo "<td><strong>$ext</strong></td>";
    echo "<td>$desc</td>";
    echo "<td style='color: $color;'>$status</td>";
    echo "</tr>";
}

echo "</table>";

// Проверяем версию PHP
echo "<h3>Информация о PHP</h3>";
echo "<p><strong>Версия PHP:</strong> " . phpversion() . "</p>";

// Проверяем доступные PDO драйверы
echo "<h3>Доступные PDO драйверы:</h3>";
$pdo_drivers = PDO::getAvailableDrivers();
if (in_array('mysql', $pdo_drivers)) {
    echo "<p style='color: green;'>✅ MySQL драйвер для PDO доступен</p>";
} else {
    echo "<p style='color: red;'>❌ MySQL драйвер для PDO НЕ доступен</p>";
}
echo "<p>Доступные драйверы: " . implode(', ', $pdo_drivers) . "</p>";

// Тест подключения к MySQL
echo "<h3>Тест подключения к MySQL</h3>";
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "<p style='color: green;'>✅ Подключение к MySQL серверу успешно!</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Ошибка подключения к MySQL: " . $e->getMessage() . "</p>";
}
?>
