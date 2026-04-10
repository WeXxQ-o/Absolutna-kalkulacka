<?php
$first  = '';
$second = '';
$op     = '+';

$result = null;
$error  = null;

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function calculate(float $a, float $b, string $op, ?string &$error): ?float {
    if ($op === '+') return $a + $b;
    if ($op === '-') return $a - $b;
    if ($op === '*') return $a * $b;

    if ($op === '/') {
        if ($b === 0) {
            $error = 'Delenie nulou nie je povolené.';
            return null;
        }
        return $a / $b;
    }

    if ($op === '%') {
        if ($b === 0) {
            $error = 'Delenie nulou nie je povolené.';
            return null;
        }
        return $a % $b;
    }

    $error = 'Neznáma operácia.';
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first  = $_POST['a'] ?? '';
    $second = $_POST['b'] ?? '';
    $op     = $_POST['operator'] ?? '+';

    if (!is_numeric($first) || !is_numeric($second)) {
        $error = 'Zadaj platné čísla.';
    } else {
        $a = (float) $first;
        $b = (float) $second;
        $result = calculate($a, $b, $op, $error);
    }
}
?>

<!doctype html>
<html lang="sk">
<head>
  <meta charset="utf-8">
  <title>PHP Kalkulačka</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Jednoduchá PHP kalkulačka so základnými matematickými operáciami.">
  <meta name="theme-color" content="#2563eb">
  <meta name="color-scheme" content="light">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%232563eb'/><text x='50' y='68' font-size='50' text-anchor='middle' fill='white' font-family='system-ui' font-weight='bold'>=</text></svg>">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="card">
    <h2>Kalkulačka</h2>

    <form method="post" id="calcForm">
      <label>
        <span>Prvé číslo</span>
        <input type="number" step="any" name="a" value="<?= e($first) ?>" required>
      </label>

      <label>
        <span>Operácia</span>
        <select name="operator">
          <option value="+" <?= $op === '+' ? 'selected' : '' ?>>+</option>
          <option value="-" <?= $op === '-' ? 'selected' : '' ?>>−</option>
          <option value="*" <?= $op === '*' ? 'selected' : '' ?>>×</option>
          <option value="/" <?= $op === '/' ? 'selected' : '' ?>>÷</option>
          <option value="%" <?= $op === '%' ? 'selected' : '' ?>>mod</option>
        </select>
      </label>

      <label>
        <span>Druhé číslo</span>
        <input type="number" step="any" name="b" value="<?= e($second) ?>" required>
      </label>

      <button type="submit">Vypočítať</button>
      <button type="reset">Reset</button>
    </form>

    <?php if ($result !== null): ?>
      <div class="message result" aria-live="polite">Výsledok: <?= e((string) $result) ?></div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
      <div class="message error" aria-live="assertive"><?= e($error) ?></div>
    <?php endif; ?>
  </div>

  <script src="js/app.js"></script>
</body>
</html>