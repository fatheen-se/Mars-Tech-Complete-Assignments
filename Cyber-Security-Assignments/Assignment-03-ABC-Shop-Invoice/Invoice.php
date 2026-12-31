<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .info { text-align: center; margin-bottom: 20px; }
        .info p { margin: 5px 0; color: #555; }
        hr { border: 0; height: 1px; background: #ddd; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        .discount td { color: #e74c3c; }
        .total td { font-weight: bold; background: #f8f9fa; }
    </style>
</head>
<body>
<div class="wrap">
<?php
session_start();
if (!isset($_SESSION["Shop"], $_SESSION["Address"], $_SESSION["Contact"], $_SESSION["Email"], $_SESSION["items"])) {
    header("Location: Form.php");
    exit();
}
$Shop = $_SESSION["Shop"];
$Address = $_SESSION["Address"];
$Contact = $_SESSION["Contact"];
$Email = $_SESSION["Email"];
$items = $_SESSION["items"];

$Total = 0;
$TotalDiscount = 0;
foreach ($items as $item) {
    $qty = (int)$item["Quantity"];
    $price = (int)$item["Price"];
    $line = $qty * $price;
    $discount = 0;

    if ($qty > 50) {
        $free = (int)($qty / 30) * 5;
        $discount = $free * $price;
        $line -= $discount;
    } elseif ($qty > 20) {
        $discount = $line * 0.1;
        $line *= 0.9;
    } elseif ($qty > 10) {
        $discount = $line * 0.02;
        $line *= 0.98;
    }
    $Total += $line;
    $TotalDiscount += $discount;
}
?>
<h1><?php echo $Shop; ?></h1>
<div class="info">
    <p><?php echo $Address; ?></p>
    <p>Contact: <?php echo $Contact; ?></p>
    <p>Email: <?php echo $Email; ?></p>
</div>
<hr>
<table>
    <tr><th>Item Code</th><th>Item Name</th><th>Quantity</th><th>Price</th></tr>
    <?php foreach ($items as $item): ?>
    <tr>
        <td><?php echo $item["Code"]; ?></td>
        <td><?php echo $item["Name"]; ?></td>
        <td><?php echo $item["Quantity"]; ?></td>
        <td><?php echo (int)$item["Quantity"] * (int)$item["Price"]; ?></td>
    </tr>
    <?php endforeach; ?>
    <tr class="discount"><td></td><td></td><td><b>Discount</b></td><td><b><?php echo $TotalDiscount; ?></b></td></tr>
    <tr class="total"><td></td><td></td><td><b>Total</b></td><td><b><?php echo $Total; ?></b></td></tr>
</table>
</div>
</body>
</html>