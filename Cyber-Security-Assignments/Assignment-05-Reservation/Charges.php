<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Charges</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 700px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .info p { margin: 6px 0; font-size: 16px; }
        .info b { color: #333; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        .total { font-weight: bold; background: #eaf4fd; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; font-size: 15px; }
    </style>
</head>
<body>
<div class="wrap">
<?php
session_start();
if (!isset($_SESSION["CustomerName"], $_SESSION["Hotel"], $_SESSION["RoomType"], $_SESSION["Days"], $_SESSION["Board"], $_SESSION["ActHours"])) {
    header("Location: Reservation.php");
    exit();
}

$hotels = [
    "Riverside hotel" => [
        "Standard Double" => 7500,
        "Deluxe Twin Room" => 8500,
        "Executive Suite" => 10000,
    ],
    "Lagoon view hotel" => [
        "Standard Double" => 8500,
        "Deluxe Twin Room" => 10000,
        "Executive Suite" => 12500,
    ],
    "Nature Villa" => [
        "Standard Double" => 10000,
        "Deluxe Twin Room" => 12500,
        "Executive Suite" => 15000,
    ],
    "Beach Resort" => [
        "Standard Double" => 12500,
        "Deluxe Twin Room" => 15000,
        "Executive Suite" => 20000,
    ],
];

$activities = [
    "Spa" => 5000,
    "Cycling" => 400,
    "Swimming" => 1000,
    "Gym" => 850,
];

$CustomerName = $_SESSION["CustomerName"];
$Hotel = $_SESSION["Hotel"];
$RoomType = $_SESSION["RoomType"];
$Days = (int)$_SESSION["Days"];
$Board = $_SESSION["Board"];
$ActHours = $_SESSION["ActHours"];

$roomRate = $hotels[$Hotel][$RoomType];
$roomCharges = $roomRate * $Days;
$boardCharges = ($Board === "Full Board") ? 3500 : 0;

$activityCharges = 0;
$activityLines = [];
foreach ($activities as $name => $rate) {
    $hrs = (float)($ActHours[$name] ?? 0);
    if ($hrs > 0) {
        $cost = $rate * $hrs;
        $activityCharges += $cost;
        $activityLines[] = [$name, $hrs, $rate, $cost];
    }
}

$total = $roomCharges + $boardCharges + $activityCharges;
?>
<h1>Reservation Charges</h1>
<div class="info">
    <p><b>Customer Name:</b> <?php echo $CustomerName; ?></p>
    <p><b>Hotel Name:</b> <?php echo $Hotel; ?></p>
    <p><b>Room Type:</b> <?php echo $RoomType; ?></p>
    <p><b>No. of Days:</b> <?php echo $Days; ?></p>
    <p><b>Board Basis:</b> <?php echo $Board; ?></p>
</div>
<table>
    <tr><th>Charge</th><th>Amount (Rs.)</th></tr>
    <tr><td>Room Charges (<?php echo number_format($roomRate); ?> x <?php echo $Days; ?>)</td><td><?php echo number_format($roomCharges); ?></td></tr>
    <tr><td>Board Charges (<?php echo $Board; ?>)</td><td><?php echo number_format($boardCharges); ?></td></tr>
    <?php foreach ($activityLines as $line): ?>
        <tr><td><?php echo $line[0]; ?> (<?php echo $line[1]; ?> hr x Rs. <?php echo number_format($line[2]); ?>)</td><td><?php echo number_format($line[3]); ?></td></tr>
    <?php endforeach; ?>
    <tr class="total"><td>Total Charges</td><td>Rs. <?php echo number_format($total); ?></td></tr>
</table>
<div class="back"><a href="Reservation.php">Make another reservation</a></div>
</div>
</body>
</html>