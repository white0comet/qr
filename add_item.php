<?php
require "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_no = $_POST['item_no'] ?? '';
    $article = $_POST['article'] ?? '';
    $description = $_POST['description'] ?? '';
    $serial_number = $_POST['serial_number'] ?? '';
    $property_number = $_POST['property_number'] ?? '';
    $asset_tracking_number = $_POST['asset_tracking_number'] ?? '';
    $unit_of_measure = $_POST['unit_of_measure'] ?? '';
    $unit_value = $_POST['unit_value'] ?? '';
    $item_condition = $_POST['item_condition'] ?? '';
    $date_acquired = $_POST['date_acquired'] ?? '';
    $accountable_officer = $_POST['accountable_officer'] ?? '';
    $location = $_POST['location'] ?? '';

    $sql = "INSERT INTO items 
        (item_no, article, description, serial_number, property_number, asset_tracking_number, 
        unit_of_measure, unit_value, item_condition, date_acquired, accountable_officer, location)
        VALUES 
        ('$item_no', '$article', '$description', '$serial_number', '$property_number', '$asset_tracking_number',
        '$unit_of_measure', '$unit_value', '$item_condition', '$date_acquired', '$accountable_officer', '$location')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Item saved successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Item</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 20px;
        }
        .form-container {
            width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #aaa;
        }
        button {
            background: #007bff;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #005fcc; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Item</h2>

    <form method="POST">

        <label>Item No.</label>
        <input type="text" name="item_no">

        <label>Article</label>
        <input type="text" name="article">

        <label>Description</label>
        <textarea name="description" rows="3"></textarea>

        <label>Serial Number</label>
        <input type="text" name="serial_number">

        <label>Property Number</label>
        <input type="text" name="property_number">

        <label>Asset Tracking Number</label>
        <input type="text" name="asset_tracking_number">

        <label>Unit of Measure</label>
        <input type="text" name="unit_of_measure">

        <label>Unit Value</label>
        <input type="number" step="0.01" name="unit_value">

        <label>Condition</label>
        <select name="item_condition">
            <option value="">-- Select --</option>
            <option value="Serviceable">Serviceable</option>
            <option value="Not Serviceable">Not Serviceable</option>
        </select>

        <label>Date Acquired</label>
        <input type="date" name="date_acquired">

        <label>Accountable Officer</label>
        <input type="text" name="accountable_officer">

        <label>Location</label>
        <input type="text" name="location">

        <button type="submit">Save Item</button>
    </form>
</div>

</body>
</html>
