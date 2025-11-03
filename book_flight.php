<?php
session_start();
require 'flight_config.php';
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 2; // demo user
}
$user_id = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flight_id = intval($_POST['flight_id']);
    $stmt = $mysqli->prepare("SELECT * FROM Flights WHERE flight_id=?");
    $stmt->bind_param('i', $flight_id);
    $stmt->execute();
    $flight = $stmt->get_result()->fetch_assoc();
    if (!$flight) die('Flight not found.');
}
if (isset($_POST['confirm'])) {
    $flight_id = intval($_POST['flight_id']);
    $pname = $_POST['passenger_name'];
    $seat_class = $_POST['seat_class'];
    $mult = $seat_class==='Business'?1.8:($seat_class==='First'?2.5:($seat_class==='Premium Economy'?1.25:1.0));
    $fare = $flight['base_fare']*$mult;
    $booking_id = 'BK'.rand(100000,999999);
    $stmt = $mysqli->prepare("INSERT INTO Bookings (booking_id, user_id, flight_id, number_of_seats, total_amount) VALUES (?,?,?,?,?)");
    $seats = 1;
    $stmt->bind_param('siiid', $booking_id, $user_id, $flight_id, $seats, $fare);
    $stmt->execute();
    echo "<p>Booking successful! ID: $booking_id</p>";
    exit;
}
?>
<!doctype html><html><head><title>Book Flight</title></head><body>
<h2>Booking</h2>
<?php if (isset($flight)): ?>
<form method="post">
<input type="hidden" name="flight_id" value="<?=$flight['flight_id']?>">
Passenger Name: <input name="passenger_name" required><br>
Seat Class: <select name="seat_class">
<option>Economy</option><option>Premium Economy</option><option>Business</option><option>First</option>
</select><br>
<button name="confirm" type="submit">Confirm Booking</button>
</form>
<?php endif; ?>
</body></html>