<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO reservations (guest_name, guest_email, checkin_date, checkout_date, room_type_id, room_type_name, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['guest_name'],
        $_POST['guest_email'],
        $_POST['checkin_date'],
        $_POST['checkout_date'],
        $_POST['room_type_id'],
        $_POST['room_type_name'],
        $_POST['notes'],
    ]);
    header('Location: index.php');
    exit;
}

$roomTypes = fetch_room_types();
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Reservation - System 1</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar"><h1>Pama Hotel Reservation System <span class="badge">SYSTEM 1</span></h1></div>
<div class="container">
    <div class="card">
        <h2>New Reservation</h2>

        <?php if (empty($roomTypes)): ?>
            <p style="color:#dc2626;">
                &#9888; Could not reach the Microservice API (<?= htmlspecialchars(MICROSERVICE_API_URL) ?>).
                Make sure the microservice container is running on port 81.
            </p>
        <?php endif; ?>

        <form method="POST" id="reservationForm">
            <label>Guest Name</label>
            <input type="text" name="guest_name" required>

            <label>Guest Email</label>
            <input type="email" name="guest_email" required>

            <label>Check-in Date</label>
            <input type="date" name="checkin_date" required>

            <label>Check-out Date</label>
            <input type="date" name="checkout_date" required>

            <label>Room Type <span style="font-weight:400;color:#6b7280;">(from Microservice API, port 81)</span></label>
            <select name="room_type_id" id="room_type_id" required onchange="syncRoomName()">
                <option value="">-- Select Room Type --</option>
                <?php foreach ($roomTypes as $rt): ?>
                    <option value="<?= htmlspecialchars($rt['id']) ?>">
                        <?= htmlspecialchars($rt['name']) ?> - &#8369;<?= number_format($rt['price_per_night'], 2) ?>/night
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="hidden" name="room_type_name" id="room_type_name">

            <label>Notes</label>
            <textarea name="notes" rows="3"></textarea>

            <p style="margin-top:16px;">
                <button class="btn btn-primary" type="submit">Save Reservation</button>
                <a class="btn btn-secondary" href="index.php">Cancel</a>
            </p>
        </form>
    </div>
</div>

<script>
function syncRoomName() {
    const select = document.getElementById('room_type_id');
    const chosen = select.options[select.selectedIndex];
    const name = chosen.text.split(' - ')[0];
    document.getElementById('room_type_name').value = name;
}
</script>
</body>
</html>
