<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO room_types (name, price_per_night, description) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['price_per_night'], $_POST['description']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Room Type - System 2</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar"><h1>Pama Room Type Service <span class="badge">SYSTEM 2</span></h1></div>
<div class="container">
    <div class="card">
        <h2>Add Room Type</h2>
        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Price per Night (PHP)</label>
            <input type="number" step="0.01" name="price_per_night" required>

            <label>Description</label>
            <textarea name="description" rows="3"></textarea>

            <p style="margin-top:16px;">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-secondary" href="index.php">Cancel</a>
            </p>
        </form>
    </div>
</div>
</body>
</html>
