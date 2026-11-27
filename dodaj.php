<?php
require_once __DIR__ . '/config.php';
$gatunki = $pdo->query("SELECT id, nazwa FROM gatunki ORDER BY nazwa")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tytul = trim($_POST['tytul'] ?? '');
    $rezyser = trim($_POST['rezyser'] ?? '');
    $rok = (int)($_POST['rok'] ?? 0);
    $gatunek_id = (int)($_POST['gatunek_id'] ?? 0);
    $ocena = (float)($_POST['ocena'] ?? 0);

    if ($tytul === '') $errors[] = 'Tytuł jest wymagany.';
    if ($rezyser === '') $errors[] = 'Reżyser jest wymagany.';
    if ($rok < 1888 || $rok > (int)date('Y') + 1) $errors[] = 'Podaj poprawny rok.';
    if ($gatunek_id <= 0) $errors[] = 'Wybierz gatunek.';
    if ($ocena < 0 || $ocena > 10) $errors[] = 'Ocena musi być w zakresie 0–10.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO filmy (tytul,rezyser,rok,gatunek_id,ocena) VALUES (?,?,?,?,?)");
        $stmt->execute([$tytul,$rezyser,$rok,$gatunek_id,$ocena]);
        redirect('index.php?ok=1');
    }
}
?>
<!doctype html><html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dodaj film</title><link rel="stylesheet" href="style.css"></head>
<body><header class="topbar"><div class="brand">🎬 FilmVault</div><nav><a href="index.php">Filmy</a><a class="active" href="dodaj.php">+ Dodaj film</a></nav></header>
<main class="container narrow"><section class="form-card"><p class="eyebrow">CREATE</p><h1>Dodaj film</h1>
<?php foreach($errors as $e): ?><div class="alert error"><?= h($e) ?></div><?php endforeach; ?>
<form method="post">
<label>Tytuł<input name="tytul" required value="<?= h($_POST['tytul'] ?? '') ?>"></label>
<label>Reżyser<input name="rezyser" required value="<?= h($_POST['rezyser'] ?? '') ?>"></label>
<div class="grid2"><label>Rok<input type="number" name="rok" min="1888" max="<?= date('Y')+1 ?>" required value="<?= h($_POST['rok'] ?? date('Y')) ?>"></label>
<label>Ocena (0–10)<input type="number" name="ocena" min="0" max="10" step="0.1" required value="<?= h($_POST['ocena'] ?? '5') ?>"></label></div>
<label>Gatunek<select name="gatunek_id" required><option value="">-- wybierz --</option><?php foreach($gatunki as $g): ?><option value="<?= $g['id'] ?>" <?= (($_POST['gatunek_id'] ?? '') == $g['id']) ? 'selected' : '' ?>><?= h($g['nazwa']) ?></option><?php endforeach; ?></select></label>
<div class="form-actions"><a class="button secondary" href="index.php">Anuluj</a><button type="submit">Dodaj film</button></div>
</form></section></main><footer>FilmVault • Azure App Service</footer></body></html>
