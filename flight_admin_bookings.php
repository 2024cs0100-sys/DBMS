<?php
session_start();
require 'flight_config.php';
$stmt=$mysqli->query("SELECT b.*,u.full_name,f.airline,f.flight_number FROM Bookings b JOIN Users u ON b.user_id=u.user_id JOIN Flights f ON b.flight_id=f.flight_id ORDER BY booking_date DESC");
$rows=$stmt->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><title>Admin Bookings</title></head><body>
<h2>All Bookings</h2><table border="1"><tr><th>ID</th><th>User</th><th>Flight</th><th>Fare</th><th>Status</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=$r['booking_id']?></td><td><?=$r['full_name']?></td><td><?=$r['airline']?> <?=$r['flight_number']?></td><td><?=$r['total_amount']?></td><td><?=$r['booking_status']?></td></tr><?php endforeach; ?>
</table></body></html>