<?php
function safe($v) { return htmlspecialchars($v ?? "", ENT_QUOTES); }

$a  = isset($_GET['a']) ? floatval($_GET['a']) : null;
$b  = isset($_GET['b']) ? floatval($_GET['b']) : null;
$op = $_GET['op'] ?? 'add';
$result = $error = null;

if ($a !== null && $b !== null) {
  switch ($op) {
    case 'add':       $result = $a + $b; break;
    case 'sub':       $result = $a - $b; break;
    case 'div':       $error = ($b == 0) ? "Cannot divide by zero." : null;
                      if (!$error) $result = $a / $b; break;
    default:          $error = "Unknown operation.";
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Task 3.3 – PHP Calculator</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 680px; margin: 3rem auto; }
    .row { display:flex; gap:12px; margin:.5rem 0; }
    .res { margin-top:1rem; padding:10px; background:#eef; border-radius:6px; }
    .err { margin-top:1rem; padding:10px; background:#fee; border-radius:6px; color:#900; }
  </style>
</head>
<body>
  <h1>PHP Calculator</h1>
  <form method="get">
    <div class="row">
      <label>A: <input type="number" step="any" name="a" value="<?=safe($_GET['a'] ?? '')?>"></label>
      <label>B: <input type="number" step="any" name="b" value="<?=safe($_GET['b'] ?? '')?>"></label>
      <label>Op:
        <select name="op">
          <option value="add" <?= $op==='add'?'selected':'' ?>>Add</option>
          <option value="sub" <?= $op==='sub'?'selected':'' ?>>Subtract</option>
          <option value="div" <?= $op==='div'?'selected':'' ?>>Divide</option>
        </select>
      </label>
      <button type="submit">Calculate</button>
    </div>
  </form>

  <?php if ($error): ?>
    <div class="err"><strong>Error:</strong> <?=safe($error)?></div>
  <?php elseif ($result !== null): ?>
    <div class="res"><strong>Result:</strong> <?=safe($result)?></div>
  <?php endif; ?>

  <p>Direct links: 
    <a href="?a=5&b=7&op=add">5 + 7</a> •
    <a href="?a=10&b=3&op=sub">10 − 3</a> •
    <a href="?a=10&b=2&op=div">10 ÷ 2</a>
  </p>
</body>
</html>
