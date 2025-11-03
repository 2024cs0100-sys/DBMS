<?php
session_start();
require 'flight_config.php';
$flights = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $src = $_GET['source'] ?? '';
    $dst = $_GET['destination'] ?? '';
    $query = "SELECT * FROM Flights WHERE source_airport LIKE ? AND destination_airport LIKE ? AND status='scheduled'";
    $stmt = $mysqli->prepare($query);
    $src_like = "%$src%";
    $dst_like = "%$dst%";
    $stmt->bind_param('ss', $src_like, $dst_like);
    $stmt->execute();
    $flights = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!doctype html><html><head><title>Search Flights</title></head><body>
<h2>Search Flights</h2>
<form method="get">
Source: <input name="source" value="<?=htmlspecialchars($_GET['source'] ?? '')?>">
Destination: <input name="destination" value="<?=htmlspecialchars($_GET['destination'] ?? '')?>">
<button name="search" type="submit">Search</button>
</form>
<?php if ($flights): ?>
<table border="1"><tr><th>Flight</th><th>Airline</th><th>From</th><th>To</th><th>Departure</th><th>Fare</th><th>Book</th></tr>
<?php foreach ($flights as $f): ?>
<tr>
<td><?=htmlspecialchars($f['flight_number'])?></td>
<td><?=htmlspecialchars($f['airline'])?></td>
<td><?=htmlspecialchars($f['source_airport'])?></td>
<td><?=htmlspecialchars($f['destination_airport'])?></td>
<td><?=htmlspecialchars($f['departure_datetime'])?></td>
<td><?=number_format($f['base_fare'],2)?></td>
<td>
<form method="post" action="book_flight.php">
<input type="hidden" name="flight_id" value="<?=$f['flight_id']?>">
<button type="submit">Book</button>
</form>
</td>
</tr>
<?php endforeach; ?></table>
<?php endif; ?>
</body></html>