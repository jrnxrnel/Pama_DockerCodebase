<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pama Room Type Service (System 2)</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar">
    <h1>Pama Room Type Service <span class="badge">SYSTEM 2 - MICROSERVICE</span></h1>
    <span>Runs on port 81 &middot; Provides room type data to the Pama Hotel Reservation System via API</span>
</div>

<div class="container">
    <div class="card">
        <p>This service manages room types and exposes them at
        <code>/api.php</code> so the <strong>Main System</strong> (port 80)
        can populate its dropdowns.</p>
        <div class="api-box">GET http://localhost:81/api.php</div>
        <p style="margin-top:16px;">
            <a class="btn btn-primary" href="create.php">+ Add Room Type</a>
            <a class="btn btn-secondary" href="api.php" target="_blank">View Raw API Output</a>
        </p>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th><th>Name</th><th>Price / Night</th><th>Description</th><th>Actions</th>
            </tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM room_types ORDER BY id ASC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <tr>
                <td>#<?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>&#8369;<?= number_format($row['price_per_night'], 2) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td class="actions">
                    <a class="btn btn-edit" href="update.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Delete this room type?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
