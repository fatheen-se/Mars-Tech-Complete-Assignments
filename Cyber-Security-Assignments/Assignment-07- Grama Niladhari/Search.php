<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Resident</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 40px; }
        .wrap { max-width: 500px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); text-align: center; }
        h1 { color: #333; margin-bottom: 20px; }
        input[type="text"] { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 20px; background: #27ae60; color: #fff; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        button:hover { background: #1e8449; }
        .back { margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Search Resident</h1>
    <form method="post" action="Results.php">
        <input type="text" name="search_query" placeholder="Enter full name, address or NIC" required>
        <br>
        <button type="submit" name="search_button">Search</button>
    </form>
    <div class="back"><a href="index.php">Home</a></div>
</div>
</body>
</html>
