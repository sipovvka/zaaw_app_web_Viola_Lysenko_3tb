<?php
require 'db.php';

 
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO tasks (title, category_id) VALUES (?, ?)");
    $stmt->execute([$_POST['title'], $_POST['category_id']]);
    header("Location: index.php"); exit;
}


if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE tasks SET title = ?, category_id = ?, status = ? WHERE id = ?");
    $stmt->execute([$_POST['title'], $_POST['category_id'], $_POST['status'], $_POST['id']]);
    header("Location: index.php"); exit;
}


if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: index.php"); exit;
}

$editTask = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editTask = $stmt->fetch();
}


$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$tasks = $pdo->query("SELECT tasks.*, categories.name AS cat_name 
                      FROM tasks JOIN categories ON tasks.category_id = categories.id 
                      ORDER BY tasks.id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menedżer Zadań CRUD</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 15px;
            color: #333;
        }
        .container { max-width: 850px; margin: 0 auto; }
        .text-center { text-align: center; margin-bottom: 25px; }
        h1 { font-size: 28px; margin-bottom: 5px; }
        .text-muted { color: #6c757d; font-size: 14px; }
        .main-card {
            background: #fff;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        h5 { font-size: 18px; color: #0d6efd; margin-bottom: 15px; }
        .row { display: flex; flex-wrap: wrap; gap: 10px; }
        .col-md-5 { flex: 3; min-width: 200px; }
        .col-md-3, .col-md-2 { flex: 1.5; min-width: 130px; }
        .d-flex { display: flex; gap: 6px; }
        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 15px;
        }
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 14px;
        }
        .w-100 { width: 100%; }
        .btn-primary { background: #0d6efd; color: #fff; }
        .btn-success { background: #198754; color: #fff; }
        .btn-outline-secondary { border: 1px solid #6c757d; color: #6c757d; background: #fff; }
        .btn-sm { padding: 5px 10px; font-size: 13px; }
        .btn-outline-warning { border: 1px solid #ffc107; color: #b58900; background: #fff; }
        .btn-outline-warning:hover { background: #ffc107; color: #000; }
        .btn-outline-danger { border: 1px solid #dc3545; color: #dc3545; background: #fff; }
        .btn-outline-danger:hover { background: #dc3545; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #2c3e50;
            color: #fff;
            padding: 12px;
            text-align: left;
            font-weight: 500;
        }
        th:first-child { border-top-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; text-align: right; }
        td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .text-end { text-align: right; white-space: nowrap; }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .bg-info { background: #cff4fc; color: #055160; }
        .bg-secondary { background: #e2e3e5; color: #41464b; }
        .bg-warning { background: #fff3cd; color: #664d03; }
        .bg-success { background: #d1e7dd; color: #0f5132; }
        .text-decoration-line-through { text-decoration: line-through; color: #999; }
    </style>
</head>

<body class="py-5">

<div class="container" style="max-width: 900px;">
    <div class="text-center mb-4">
        <h1 class="fw-bold text-dark">Menedżer Zadań</h1>
        <p class="text-muted">Aplikacja CRUD </p>
    </div>

    
    <div class="card main-card p-4 mb-4 bg-white">
        <h5 class="mb-3 fw-semibold text-primary">
            <?= $editTask ? 'Edytuj zadanie #' . $editTask['id'] : 'Dodaj nowe zadanie' ?>
        </h5>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $editTask['id'] ?? '' ?>">
            <div class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="title" class="form-control form-control-lg fs-6" 
                           placeholder="Wpisz treść zadania..." required 
                           value="<?= htmlspecialchars($editTask['title'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select form-select-lg fs-6">
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= ($editTask && $editTask['category_id'] == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($editTask): ?>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-lg fs-6">
                        <option <?= $editTask['status'] == 'Do zrobienia' ? 'selected' : '' ?>>Do zrobienia</option>
                        <option <?= $editTask['status'] == 'W trakcie' ? 'selected' : '' ?>>W trakcie</option>
                        <option <?= $editTask['status'] == 'Zrobione' ? 'selected' : '' ?>>Zrobione</option>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" name="<?= $editTask ? 'update' : 'add' ?>" 
                            class="btn btn-<?= $editTask ? 'success' : 'primary' ?> w-100 fw-semibold">
                        <?= $editTask ? 'Zapisz' : 'Dodaj' ?>
                    </button>
                    <?php if ($editTask): ?>
                        <a href="index.php" class="btn btn-outline-secondary">✕</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <div class="card main-card p-4 bg-white">
        <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Zadanie</th>
                        <th>Kategoria</th>
                        <th>Status</th>
                        <th class="text-end">Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tasks)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Brak zadań na liście. Dodaj pierwsze powyżej!</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($tasks as $t): 
                       
                        $badgeColor = 'secondary';
                        if ($t['status'] == 'W trakcie') $badgeColor = 'warning text-dark';
                        if ($t['status'] == 'Zrobione') $badgeColor = 'success';
                    ?>
                    <tr>
                        <td class="text-muted fw-bold"><?= $t['id'] ?></td>
                        <td class="<?= $t['status'] == 'Zrobione' ? 'text-decoration-line-through text-muted' : 'fw-medium' ?>">
                            <?= htmlspecialchars($t['title']) ?>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-info text-dark px-3 py-2">
                                <?= htmlspecialchars($t['cat_name']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $badgeColor ?> px-3 py-2">
                                <?= htmlspecialchars($t['status']) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="?edit=<?= $t['id'] ?>" class="btn btn-sm btn-outline-warning me-1">Edytuj</a>
                            <a href="?delete=<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Czy na pewno chcesz usunąć to zadanie?')">Usuń</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
