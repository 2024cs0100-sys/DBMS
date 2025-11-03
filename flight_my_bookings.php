<?php
session_start();
require 'flight_config.php';
$_SESSION['user_id'] = $_SESSION['user_id'] ?? 2;
$user_id = $_SESSION['user_id'];
$stmt = $mysqli->prepare("SELECT b.*, f.airline, f.flight_number, f.source_airport, f.destination_airport FROM Bookings b JOIN Flights f ON b.flight_id=f.flight_id WHERE b.user_id=?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$bookings=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><title>My Bookings</title></head><body>
<h2>My Bookings</h2>
<table border="1"><tr><th>ID</th><th>Flight</th><th>Route</th><th>Fare</th><th>Status</th></tr>
<?php foreach($bookings as $b): ?>
<tr><td><?=$b['booking_id']?></td><td><?=$b['airline']?> <?=$b['flight_number']?></td>
<td><?=$b['source_airport']?>→<?=$b['destination_airport']?></td><td><?=$b['total_amount']?></td><td><?=$b['booking_status']?></td></tr>
<?php endforeach; ?></table>
</body></html>