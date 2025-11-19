<?php
require "db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM items WHERE id = $id");
$item = $result->fetch_assoc();


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_no = $_POST['item_no'];
    $article = $_POST['article'];
    $description = $_POST['description'];
    $serial_number = $_POST['serial_number'];
    $property_number = $_POST['property_number'];
    $asset_tracking_number = $_POST['asset_tracking_number'];
    $unit_of_measure = $_POST['unit_of_measure'];
    $unit_value = $_POST['unit_value'];
    $item_condition = $_POST['item_condition'];
    $date_acquired = $_POST['date_acquired'];
    $accountable_officer = $_POST['accountable_officer'];
    $location = $_POST['location'];

    $sql = "UPDATE items SET
            item_no='$item_no',
            article='$article',
            description='$description',
            serial_number='$serial_number',
            property_number='$property_number',
            asset_tracking_number='$asset_tracking_number',
            unit_of_measure='$unit_of_measure',
            unit_value='$unit_value',
            item_condition='$item_condition',
            date_acquired='$date_acquired',
            accountable_officer='$accountable_officer',
            location='$location'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Updated successfully!'); window.location='items.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Item</title>
<style>
    body { font-family: Arial; padding: 20px; background: #f2f2f2; }
    .form-container {
        width: 500px; margin: auto; background: white; padding: 25px;
        border-radius: 10px; box-shadow: 0 0 10px #ccc;
    }
    input, textarea, select {
        width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #aaa;
    }
    button { background: #28a745; color: white; padding: 12px; width: 100%; border: none; border-radius: 5px; }
</style>
</head>
<body>

<div class="form-container">
<h2>Edit Item</h2>

<form method="POST">

    <label>Item No.</label>
    <input type="text" name="item_no" value="<?= $item['item_no'] ?>">

    <label>Article</label>
    <input type="text" name="article" value="<?= $item['article'] ?>">

    <label>Description</label>
    <textarea name="description"><?= $item['description'] ?></textarea>

    <label>Serial Number</label>
    <input type="text" name="serial_number" value="<?= $item['serial_number'] ?>">

    <label>Property Number</label>
    <input type="text" name="property_number" value="<?= $item['property_number'] ?>">

    <label>Asset Tracking Number</label>
    <input type="text" name="asset_tracking_number" value="<?= $item['asset_tracking_number'] ?>">

    <label>Unit of Measure</label>
    <input type="text" name="unit_of_measure" value="<?= $item['unit_of_measure'] ?>">

    <label>Unit Value</label>
    <input type="number" step="0.01" name="unit_value" value="<?= $item['unit_value'] ?>">

    <label>Condition</label>
    <select name="item_condition">
        <option value="">-- Select --</option>
        <option <?= $item['item_condition']=="Serviceable" ? "selected" : "" ?>>Serviceable</option>
        <option <?= $item['item_condition']=="Not Serviceable" ? "selected" : "" ?>>Not Serviceable</option>
    </select>

    <label>Date Acquired</label>
    <input type="date" name="date_acquired" value="<?= $item['date_acquired'] ?>">

    <label>Accountable Officer</label>
    <input type="text" name="accountable_officer" value="<?= $item['accountable_officer'] ?>">

    <label>Location</label>
    <input type="text" name="location" value="<?= $item['location'] ?>">

    <button type="submit">Save Changes</button>
</form>
</div>

</body>
</html>
