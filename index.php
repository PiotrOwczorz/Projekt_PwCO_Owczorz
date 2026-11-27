<?php
require_once __DIR__ . '/config.php';

echo "<pre>";
echo "DB_HOST: " . getenv('DB_HOST') . "\n";
echo "DB_DATABASE: " . getenv('DB_DATABASE') . "\n";
echo "DB_USERNAME: " . getenv('DB_USERNAME') . "\n";
echo "</pre>";

echo "<pre>";

try {
    $test = $pdo->query("SELECT COUNT(*) FROM filmy");
    echo "Liczba filmów widoczna przez PHP: " . $test->fetchColumn() . "\n";
} catch (PDOException $e) {
    echo "Błąd SQL: " . $e->getMessage() . "\n";
}

echo "</pre>";

try {
    $test = $pdo->query("
        SELECT f.*, g.nazwa AS gatunek
        FROM filmy f
        LEFT JOIN gatunki g ON g.id = f.gatunek_id
        ORDER BY f.id DESC
    ");

    $testFilmy = $test->fetchAll();

    echo "<pre>";
    echo "Liczba rekordów po JOIN: " . count($testFilmy) . "\n";
    print_r($testFilmy);
    echo "</pre>";

} catch (PDOException $e) {
    echo "Błąd SQL: " . $e->getMessage();
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT f.*, g.nazwa AS gatunek FROM filmy f LEFT JOIN gatunki g ON g.id=f.gatunek_id
                           WHERE f.tytul LIKE :q OR f.rezyser LIKE :q OR g.nazwa LIKE :q
                           ORDER BY f.id DESC");
    $stmt->execute(['q' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT f.*, g.nazwa AS gatunek FROM filmy f LEFT JOIN gatunki g ON g.id=f.gatunek_id ORDER BY f.id DESC");
}
$filmy = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FilmVault — biblioteka filmów</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">🎬 FilmVault</div>
  <nav><a class="active" href="index.php">Filmy</a><a href="dodaj.php">+ Dodaj film</a></nav>
</header>
<main class="container">
  <section class="hero">
    <div>
      <p class="eyebrow">AZURE CRUD • PHP + MYSQL</p>
      <h1>Biblioteka filmów</h1>
      <p>Zarządzaj filmami w prostej aplikacji CRUD wdrażanej automatycznie przez GitHub Actions.</p>
    </div>
    <div class="badge">● Online ready</div>
  </section>

  <form class="search" method="get">
    <input name="search" value="<?= h($search) ?>" placeholder="Szukaj po tytule, reżyserze lub gatunku...">
    <button type="submit">Szukaj</button>
    <?php if ($search !== ''): ?><a class="button secondary" href="index.php">Wyczyść</a><?php endif; ?>
  </form>

  <?php if (isset($_GET['ok'])): ?><div class="alert success">Operacja zakończona powodzeniem.</div><?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?><div class="alert success">Film został usunięty.</div><?php endif; ?>

  <div class="table-card">
    <div class="table-head"><strong>Lista filmów</strong><span><?= count($filmy) ?> rekordów</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Tytuł</th><th>Reżyser</th><th>Rok</th><th>Gatunek</th><th>Ocena</th><th>Akcje</th></tr></thead>
        <tbody>
        <?php foreach ($filmy as $film): ?>
          <tr>
            <td><?= h($film['id']) ?></td>
            <td class="title"><?= h($film['tytul']) ?></td>
            <td><?= h($film['rezyser']) ?></td>
            <td><?= h($film['rok']) ?></td>
            <td><span class="tag"><?= h($film['gatunek'] ?? '—') ?></span></td>
            <td><span class="rating">★ <?= number_format((float)$film['ocena'], 1) ?></span></td>
            <td class="actions">
              <a href="edytuj.php?id=<?= (int)$film['id'] ?>">Edytuj</a>
              <a class="danger" href="usun.php?id=<?= (int)$film['id'] ?>" onclick="return confirm('Czy na pewno usunąć ten film?')">Usuń</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$filmy): ?><tr><td colspan="7" class="empty">Brak filmów.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<footer>FilmVault • projekt CRUD na zaliczenie • Azure App Service</footer>
</body>
</html>
