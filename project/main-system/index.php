<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pama Hotel Reservation System (System 1)</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar">
    <h1>Pama Hotel Reservation System <span class="badge">SYSTEM 1 - MAIN</span></h1>
    <span>Runs on port 80 &middot; Room Type dropdown is fetched live from the Microservice on port 81</span>
</div>

<div class="container">
    <div class="card">
        <a class="btn btn-primary" href="create.php">+ New Reservation</a>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th><th>Guest</th><th>Email</th><th>Check-in</th><th>Check-out</th>
                <th>Room Type</th><th>Notes</th><th>Actions</th>
            </tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM reservations ORDER BY id ASC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <tr>
                <td>#<?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['guest_name']) ?></td>
                <td><?= htmlspecialchars($row['guest_email']) ?></td>
                <td><?= htmlspecialchars($row['checkin_date']) ?></td>
                <td><?= htmlspecialchars($row['checkout_date']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($row['room_type_name']) ?></span></td>
                <td><?= htmlspecialchars($row['notes']) ?></td>
                <td class="actions">
                    <a class="btn btn-edit" href="update.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Delete this reservation?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
