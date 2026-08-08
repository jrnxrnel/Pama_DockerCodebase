<?php
require_once __DIR__ . '/config.php';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE room_types SET name = ?, price_per_night = ?, description = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], $_POST['price_per_night'], $_POST['description'], $id]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM room_types WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$room) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Room Type - System 2</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar"><h1>Pama Room Type Service <span class="badge">SYSTEM 2</span></h1></div>
<div class="container">
    <div class="card">
        <h2>Edit Room Type #<?= htmlspecialchars($room['id']) ?></h2>
        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($room['name']) ?>" required>

            <label>Price per Night (PHP)</label>
            <input type="number" step="0.01" name="price_per_night" value="<?= htmlspecialchars($room['price_per_night']) ?>" required>

            <label>Description</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($room['description']) ?></textarea>

            <p style="margin-top:16px;">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-secondary" href="index.php">Cancel</a>
            </p>
        </form>
    </div>
</div>
</body>
</html>
