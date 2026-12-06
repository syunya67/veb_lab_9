<?php
// Исходные параметры
$x = -2;            // начальное значение аргумента
$encounting = 30;   // количество вычисляемых значений функции
$step = 1;          // шаг изменения аргумента
$min_value = -100;  // минимальное значение функции, останавливающее вычисления
$max_value = 500;   // максимальное значение функции, останавливающее вычисления
$type = 'E';        // тип верстки: 'A', 'B', 'C', 'D' или 'E'

$layout_names = [
    'A' => 'A — Простая верстка текстом',
    'B' => 'B — Маркированный список',
    'C' => 'C — Нумерованный список',
    'D' => 'D — Табличная верстка',
    'E' => 'E — Блочная верстка'
];
$current_layout_name = $layout_names[$type] ?? 'Неизвестный тип верстки';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Доброскок Ксения Ивановна, группа 251-362, Лабораторная работа №9 (Вариант 4)</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <div class="header-content">
        <img src="https://upload.wikimedia.org/wikipedia/commons/9/90/LogoMospolytech.jpg?utm_source=ru.wikipedia.org&utm_campaign=index&utm_content=original" alt="Логотип университета" class="logo">
        <div class="student-info">
            <h1>Лабораторная работа №9 (Вариант 4)</h1>
            <p>Доброскок Ксения Ивановна, группа 251-362</p>
        </div>
    </div>
</header>

<main>
    <h2>Табулирование функции</h2>

    <div class="main-layout">
        <!-- Левая колонка: результаты и статистика -->
        <div class="left-column">
            <div class="results-container">
            <?php
            $valid_values = [];
            $row_num = 1;

            if ($type == 'B') {
                echo "<ul>\n";
            } elseif ($type == 'C') {
                echo "<ol>\n";
            } elseif ($type == 'D') {
                echo "<table class=\"func-table\">\n";
                echo "<thead><tr><th>№</th><th>Аргумент (x)</th><th>Значение f(x)</th></tr></thead>\n<tbody>\n";
            }

            for ($i = 0; $i < $encounting; $i++, $x += $step) {
                if ($x <= 10) {
                    if ($x == 5) {
                        $f = 'error';
                    } else {
                        $f = (5 - $x) / (1 - $x / 5);
                    }
                } elseif ($x < 20) {
                    $f = ($x * $x) / 4 + 7;
                } else {
                    $f = 2 * $x - 21;
                }

                if ($f !== 'error') {
                    $f = round($f, 3);
                    if ($f >= $max_value || $f < $min_value) {
                        break;
                    }
                    $valid_values[] = $f;
                }

                if ($type == 'A') {
                    if ($i > 0) {
                        echo "<br>\n";
                    }
                    echo 'f(' . $x . ')=' . $f;
                } elseif ($type == 'B' || $type == 'C') {
                    echo '<li>f(' . $x . ')=' . $f . "</li>\n";
                } elseif ($type == 'D') {
                    echo '<tr><td>' . $row_num . '</td><td>' . $x . '</td><td>' . $f . "</td></tr>\n";
                    $row_num++;
                } elseif ($type == 'E') {
                    echo '<div class="block-item">f(' . $x . ')=' . $f . "</div>\n";
                }
            }

            if ($type == 'B') {
                echo "</ul>\n";
            } elseif ($type == 'C') {
                echo "</ol>\n";
            } elseif ($type == 'D') {
                echo "</tbody>\n</table>\n";
            } elseif ($type == 'E') {
                echo "<div class=\"clearfix\"></div>\n";
            }
            ?>
            </div>

            <section class="statistics">
                <h3>Статистика вычислений</h3>
                <?php if (count($valid_values) > 0): ?>
                    <?php
                    $max_res = max($valid_values);
                    $min_res = min($valid_values);
                    $sum_res = round(array_sum($valid_values), 3);
                    $avg_res = round($sum_res / count($valid_values), 3);
                    ?>
                    <ul>
                        <li><strong>Максимальное значение:</strong> <?= $max_res ?></li>
                        <li><strong>Минимальное значение:</strong> <?= $min_res ?></li>
                        <li><strong>Сумма всех значений:</strong> <?= $sum_res ?></li>
                        <li><strong>Среднее арифметическое:</strong> <?= $avg_res ?></li>
                    </ul>
                <?php else: ?>
                    <p>Нет корректных числовых значений для расчета статистики.</p>
                <?php endif; ?>
            </section>
        </div>

        <!-- Правая колонка: фотография заданной функции -->
        <aside class="right-column">
            <h3>Заданная функция</h3>
            <figure class="formula-box">
                <img src="image/image.png" alt='image/image.png'>
                <figcaption>Кусочно-заданная функция f(x)</figcaption>
            </figure>
        </aside>
    </div>
</main>

<footer>
    <p>Тип верстки: <strong><?= htmlspecialchars($current_layout_name) ?></strong>, Московский Политех, <?= date('Y') ?></p>
</footer>

</body>
</html>
