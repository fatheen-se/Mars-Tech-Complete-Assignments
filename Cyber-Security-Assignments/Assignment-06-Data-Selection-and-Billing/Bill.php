<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet Usage Bill</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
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
if (!isset($_SESSION["ClientName"], $_SESSION["AccountNumber"], $_SESSION["Package"], $_SESSION["ExtraGB"])) {
    header("Location: Form.php");
    exit();
}

$packages = [
    "Basic" => 760,
    "Web Lite" => 1520,
    "Any Blast" => 2340,
    "Family Plan" => 3790,
];

$ClientName = $_SESSION["ClientName"];
$AccountNumber = $_SESSION["AccountNumber"];
$Fiber = $_SESSION["Fiber"] ?? "Fibre";
$Package = $_SESSION["Package"];
$ExtraGB = (float)$_SESSION["ExtraGB"];

$monthlyRental = $packages[$Package];
$fiberRental = ($Fiber === "Fibre") ? 760 : 0;

function extra_gb_charges($gb) {
    $remaining = $gb;
    $cost = 0;
    $tier1 = min($remaining, 4); $cost += $tier1 * 100; $remaining -= $tier1;
    $tier2 = min($remaining, 15); $cost += $tier2 * 85; $remaining -= $tier2;
    $tier3 = min($remaining, 30); $cost += $tier3 * 75; $remaining -= $tier3;
    $cost += $remaining * 60;
    return $cost;
}

$extraCharges = extra_gb_charges($ExtraGB);
$total = $monthlyRental + $fiberRental + $extraCharges;
?>
<h1>Internet Usage Bill</h1>
<div class="info">
    <p><b>Internet Usage Bill of Account Number:</b> <?php echo $AccountNumber; ?></p>
    <p><b>Customer Name:</b> <?php echo $ClientName; ?></p>
    <p><b>Internet Package:</b> <?php echo $Package; ?></p>
    <p><b>Rental:</b> <?php echo ($Fiber === "Fibre") ? "Fiber" : "Non-Fiber"; ?></p>
</div>
<table>
    <tr><th>Charge</th><th>Units</th><th>Amount (Rs.)</th></tr>
    <?php if ($Fiber === "Fibre"): ?>
        <tr><td>Fiber Rental</td><td>-</td><td><?php echo number_format($fiberRental, 2); ?></td></tr>
    <?php endif; ?>
    <tr><td>Monthly Rental (<?php echo $Package; ?>)</td><td>-</td><td><?php echo number_format($monthlyRental, 2); ?></td></tr>
    <tr><td>Extra GB Charges</td><td><?php echo $ExtraGB; ?></td><td><?php echo number_format($extraCharges, 2); ?></td></tr>
    <tr class="total"><td>Total</td><td>-</td><td>Rs. <?php echo number_format($total, 2); ?></td></tr>
</table>
<div class="back"><a href="Form.php">Make another bill</a></div>
</div>
</body>
</html>