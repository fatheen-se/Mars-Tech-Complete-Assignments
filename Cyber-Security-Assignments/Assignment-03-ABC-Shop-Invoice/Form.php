<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABC Shop Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .row { margin-bottom: 20px; }
        .row input[type="text"] { width: 50%; padding: 5px; border: 3px solid #ddd; border-radius: 5px; font-size: 16px; color: #333; }
        .row input[type="text"]:focus { border-color: #3498db; outline: none; }
        .error { color: #e74c3c; font-size: 14px; margin-left: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        .btns { text-align: center; margin-top: 20px; }
        .btns input { padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin: 0 10px; color: #fff; }
        .btns input[type="submit"] { background: #3498db; }
        .btns input[type="submit"]:hover { background: #2980b9; }
        .btns input[type="reset"] { background: #e74c3c; }
        .btns input[type="reset"]:hover { background: #c0392b; }
    </style>
</head>
<body>
<div class="wrap">
<?php
session_start();

$errors = [];
$Shop = $Address = $Contact = $Email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $Shop = test_input($_POST["Shop"] ?? "");
    if ($Shop === "") {
        $errors["Shop"] = "Shop name is required";
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $Shop)) {
        $errors["Shop"] = "Only letters and white space allowed";
    }

    $Address = test_input($_POST["Address"] ?? "");
    if ($Address === "") {
        $errors["Address"] = "Address is required";
    } elseif (!preg_match("/^[a-zA-Z0-9-' ,.\/]*$/", $Address)) {
        $errors["Address"] = "Invalid Address Format";
    }

    $Contact = test_input($_POST["Contact"] ?? "");
    if ($Contact === "") {
        $errors["Contact"] = "Contact number is required";
    } elseif (!preg_match("/^[0-9]{3}-?[0-9]{3}-?[0-9]{4}$/", $Contact)) {
        $errors["Contact"] = "Invalid Contact Format";
    }

    $Email = test_input($_POST["Email"] ?? "");
    if ($Email === "") {
        $errors["Email"] = "Email is required";
    } elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $errors["Email"] = "Invalid Email Format";
    }

    $items = [];
    $rawCode = $_POST["Code"] ?? [];
    $rawName = $_POST["Name"] ?? [];
    $rawQty  = $_POST["Quantity"] ?? [];
    $rawPrice = $_POST["Price"] ?? [];

    for ($i = 0; $i < 4; $i++) {
        $Code = test_input($rawCode[$i] ?? "");
        $Name = test_input($rawName[$i] ?? "");
        $Qty  = test_input($rawQty[$i] ?? "");
        $Price = test_input($rawPrice[$i] ?? "");

        $rowError = false;
        if ($Code === "") { $errors["Code$i"] = "Item Code is required"; $rowError = true; }
        elseif (!preg_match("/^[a-zA-Z0-9]*$/", $Code)) { $errors["Code$i"] = "Invalid Code Format"; $rowError = true; }

        if ($Name === "") { $errors["Name$i"] = "Item Name is required"; $rowError = true; }
        elseif (!preg_match("/^[a-zA-Z ]*$/", $Name)) { $errors["Name$i"] = "Invalid Name Format"; $rowError = true; }

        if ($Qty === "" || !ctype_digit($Qty)) { $errors["Qty$i"] = "Quantity is required"; $rowError = true; }
        if ($Price === "" || !ctype_digit($Price)) { $errors["Price$i"] = "Price is required"; $rowError = true; }

        if (!$rowError) {
            $items[] = ["Code" => $Code, "Name" => $Name, "Quantity" => $Qty, "Price" => $Price];
        }
    }

    if (empty($errors)) {
        $_SESSION["Shop"] = $Shop;
        $_SESSION["Address"] = $Address;
        $_SESSION["Contact"] = $Contact;
        $_SESSION["Email"] = $Email;
        $_SESSION["items"] = $items;
        header("Location: Invoice.php");
        exit();
    }
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, "UTF-8");
}
?>
<h1>ABC Shop Invoice</h1>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <div class="row">Shop Name: <input type="text" name="Shop" value="<?php echo $Shop; ?>"><span class="error"><?php echo $errors["Shop"] ?? ""; ?></span></div>
    <div class="row">Address: <input type="text" name="Address" value="<?php echo $Address; ?>"><span class="error"><?php echo $errors["Address"] ?? ""; ?></span></div>
    <div class="row">Contact Number: <input type="text" name="Contact" value="<?php echo $Contact; ?>"><span class="error"><?php echo $errors["Contact"] ?? ""; ?></span></div>
    <div class="row">Email Address: <input type="text" name="Email" value="<?php echo $Email; ?>"><span class="error"><?php echo $errors["Email"] ?? ""; ?></span></div>

    <table>
        <tr><th>Item Code</th><th>Item Name</th><th>Quantity</th><th>Price</th></tr>
        <?php for ($i = 0; $i < 4; $i++): ?>
        <tr>
            <td><input type="text" name="Code[]" value="<?php echo htmlspecialchars($rawCode[$i] ?? "", ENT_QUOTES, "UTF-8"); ?>"><span class="error"><?php echo $errors["Code$i"] ?? ""; ?></span></td>
            <td><input type="text" name="Name[]" value="<?php echo htmlspecialchars($rawName[$i] ?? "", ENT_QUOTES, "UTF-8"); ?>"><span class="error"><?php echo $errors["Name$i"] ?? ""; ?></span></td>
            <td><input type="text" name="Quantity[]" value="<?php echo htmlspecialchars($rawQty[$i] ?? "", ENT_QUOTES, "UTF-8"); ?>"><span class="error"><?php echo $errors["Qty$i"] ?? ""; ?></span></td>
            <td><input type="text" name="Price[]" value="<?php echo htmlspecialchars($rawPrice[$i] ?? "", ENT_QUOTES, "UTF-8"); ?>"><span class="error"><?php echo $errors["Price$i"] ?? ""; ?></span></td>
        </tr>
        <?php endfor; ?>
    </table>
    <div class="btns">
        <input type="submit" value="Submit">
        <input type="reset" value="Clear">
    </div>
</form>
</div>
</body>
</html>