<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
</head>
<body>
    <h1>Калькулятор</h1>

    <?php
    $num1 = '';
    $num2 = '';
    $operation = '';
    $result = '';
    $error = '';

  
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $num1 = $_POST['num1'] ?? '';
        $num2 = $_POST['num2'] ?? '';
        $operation = $_POST['operation'] ?? '';

        if ($num1 === '' || $num2 === '' || $operation === '') {
            $error = 'Заполните все поля';
        } else {
            $num1 = floatval($num1);
            $num2 = floatval($num2);

            switch ($operation) {
                case '+':
                    $result = $num1 + $num2;
                    break;
                case '-':
                    $result = $num1 - $num2;
                    break;
                case '*':
                    $result = $num1 * $num2;
                    break;
                case '/':
                    if ($num2 == 0) {
                        $result = "Ошибка: Деление на ноль";
                    } else {
                        $result = $num1 / $num2;
                    }
                    break;
                default:
                    $result = "Неизвестная операция";
            }
        }
    }
    ?>

    <?php if($error !== ''): ?>
        <p style="color: red;">Ошибка: <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if($result !== '' && $error === ''): ?>
        <p>Результат: <?= htmlspecialchars($result) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label for="num1">Число 1:</label>
            <input type="number" name="num1" step="any" 
                   value="<?= htmlspecialchars($num1) ?>" required>
        </div>
        
        <div>
            <label for="num2">Число 2:</label>
            <input type="number" name="num2" step="any"
                   value="<?= htmlspecialchars($num2) ?>" required>
        </div>
        
        <div>
            <label for="operation">Выберите операцию:</label>
            <select name="operation" required>
                <option value="" >Выберите операцию</option>
                <option value="+" <?= $operation === "+" ? 'selected' : '' ?>>+</option>
                <option value="-" <?= $operation === "-" ? 'selected' : '' ?>>-</option>
                <option value="*" <?= $operation === "*" ? 'selected' : '' ?>>*</option>
                <option value="/" <?= $operation === "/" ? 'selected' : '' ?>>/</option>
            </select>
        </div>

        <button type="submit">Посчитать</button>
    </form>

</body>
</html>