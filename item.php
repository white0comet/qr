<?php
require_once "db.php";

$table = $_GET['table'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


$allowed = [
    "ppe_it","ppe_ff","pp_oe","ppe_other","rp",
    "se_it","se_ff","se_oe","se_sport_equip","se_other",
    "se_it_lv","se_ff_lv","se_other_lv","se_communication_lv",
    "se_ff_nd","se_other_nd"
];

if (!in_array($table, $allowed)) {
    die("Invalid module/table.");
}

if ($id <= 0) {
    die("Invalid item id.");
}


$sql = "SELECT * FROM `$table` WHERE `id` = $id AND `is_deleted` = 0 LIMIT 1";
$res = $conn->query($sql);

if ($res === false) {

    die("Database error: " . $conn->error);
}

$item = $res->fetch_assoc();

if (!$item) {
    die("Item not found or it was deleted.");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Item Details</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4 bg-light">
<div class="container card p-4">
    <h3 class="text-center mb-3">ITEM DETAILS</h3>

    <table class="table table-bordered">
        <?php foreach($item as $k => $v): ?>
            <?php if($k === 'id') continue; ?>
            <tr>
                <th style="width:35%"><?= strtoupper(str_replace("_"," ",$k)) ?></th>
                <td><?= htmlspecialchars($v) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="text-center mt-4">

        <img src="generate_qr.php?text=<?= urlencode($qr_text) ?>"
     class="img-fluid p-2 border" />
    </div>
</div>
</body>
</html>
