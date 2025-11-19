<?php
require_once "db.php";

$table = strtolower($_GET["table"] ?? "");
$allowed_tables = [
    "ppe_it","ppe_ff","pp_oe","ppe_other","rp",
    "se_it","se_ff","se_oe","se_sport equip","se_other",
    "se_it_lv","se_ff_lv","se_other_lv","se_communication_lv",
    "se_ff_nd","se_other_nd"
];

if (!in_array($table, $allowed_tables)) {
    die("Invalid module.");
}


$search = $_GET["search"] ?? "";
$condition_filter = $_GET["condition"] ?? "";


$sql = "SELECT * FROM $table WHERE is_deleted = 0";

if ($search != "") {
    $sql .= " AND (item_no LIKE '%$search%' OR article LIKE '%$search%' OR description LIKE '%$search%' OR serial_number LIKE '%$search%')";
}

if ($condition_filter != "") {
    $sql .= " AND item_condition = '$condition_filter'";
}

$sql .= " ORDER BY id DESC";
$result = $conn->query($sql);


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['multi_add'])) {

        $count = count($_POST['item_no']);
        for ($i=0; $i<$count; $i++) {
            $item_no = $_POST['item_no'][$i] ?? '';
            $article = $_POST['article'][$i] ?? '';
            $description = $_POST['description'][$i] ?? '';
            $serial_number = $_POST['serial_number'][$i] ?? '';
            $property_number = $_POST['property_number'][$i] ?? '';
            $asset_tracking_number = $_POST['asset_tracking_number'][$i] ?? '';
            $unit_of_measure = $_POST['unit_of_measure'][$i] ?? '';
            $unit_value = $_POST['unit_value'][$i] ?? '';
            $item_condition = $_POST['item_condition'][$i] ?? '';
            $date_acquired = $_POST['date_acquired'][$i] ?? '';
            $accountable_officer = $_POST['accountable_officer'][$i] ?? '';
            $location = $_POST['location'][$i] ?? '';

            $conn->query("INSERT INTO $table 
            (item_no, article, description, serial_number, property_number, asset_tracking_number, 
            unit_of_measure, unit_value, item_condition, date_acquired, accountable_officer, location) 
            VALUES 
            ('$item_no','$article','$description','$serial_number','$property_number','$asset_tracking_number',
            '$unit_of_measure','$unit_value','$item_condition','$date_acquired','$accountable_officer','$location')");
        }
    } else {

        $id = $_POST["id"] ?? "";
        if ($id != "") {
            $fields = [
                "item_no","article","description","serial_number","property_number",
                "asset_tracking_number","unit_of_measure","unit_value",
                "item_condition","date_acquired","accountable_officer","location"
            ];

            $updateStr = "";
            foreach ($fields as $f) {
                $v = $_POST[$f] ?? '';
                $updateStr .= "$f='$v',";
            }
            $updateStr = rtrim($updateStr, ",");
            $conn->query("UPDATE $table SET $updateStr WHERE id=$id");
        }
    }

    header("Location: module.php?table=$table");
    exit();
}


if (isset($_GET["delete"])) {
    $del_id = $_GET["delete"];
    $conn->query("UPDATE $table SET is_deleted=1 WHERE id=$del_id");
    header("Location: module.php?table=$table");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= strtoupper($table) ?> Module</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.card-hover:hover { transform: scale(1.02); }
</style>
</head>

<body class="bg-light">

<div class="container py-4">

    <h2 class="fw-bold text-center mb-4">
        <?= strtoupper($table) ?> MODULE
    </h2>


    <form method="GET" class="row g-2 mb-4">
        <input type="hidden" name="table" value="<?= $table ?>">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Search..."
                   value="<?= $search ?>">
        </div>
        <div class="col-md-3">
            <select name="condition" class="form-select">
                <option value="">All Conditions</option>
                <option value="Serviceable" <?= $condition_filter=="Serviceable"?"selected":"" ?>>Serviceable</option>
                <option value="Not Serviceable" <?= $condition_filter=="Not Serviceable"?"selected":"" ?>>Not Serviceable</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </form>


    <div class="mb-3">
        <a href="add_multiple.php?table=<?= $table ?>" class="btn btn-success">
            + Add Items
        </a>
    </div>


    <div class="table-responsive card p-3">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Item No.</th>
                    <th>Article</th>
                    <th>Description</th>
                    <th>Serial</th>
                    <th>Unit Value</th>
                    <th>Condition</th>
                    <th>QR</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["item_no"] ?></td>
                    <td><?= $row["article"] ?></td>
                    <td><?= $row["description"] ?></td>
                    <td><?= $row["serial_number"] ?></td>
                    <td><?= $row["unit_value"] ?></td>
                    <td><?= $row["item_condition"] ?></td>
                    <td>
                      <img src="qr.php?table=<?= $table ?>&id=<?= $row['id'] ?>" 
                        width="60" height="60" style="cursor:pointer"
                        onclick="window.open('item.php?table=<?= $table ?>&id=<?= $row['id'] ?>','_blank')">
                    </td>

                    <td>
                        <button class="btn btn-warning btn-sm" onclick='editItem(<?= json_encode($row) ?>)'>Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="delItem(<?= $row['id'] ?>)">Del</button>
                    </td>
                </tr>
            <?php endwhile; ?>

            </tbody>
        </table>
    </div>
</div>



<script>
function showMultiModal() {
  new bootstrap.Modal(document.getElementById('multiModal')).show();
}

function addRow() {
  const table = document.getElementById('multi-table').getElementsByTagName('tbody')[0];
  const rowCount = table.rows.length + 1;
  const row = table.insertRow();
  row.innerHTML = table.rows[0].innerHTML.replace(/1/g,rowCount); 
}

function removeRow(btn) {
  const row = btn.closest('tr');
  row.remove();

  const table = document.getElementById('multi-table').getElementsByTagName('tbody')[0];
  Array.from(table.rows).forEach((r,i)=>r.cells[0].innerText=i+1);
}

function editItem(data) {

    alert("Use single-edit modal if you want to edit individual rows");
}

function delItem(id) {
    Swal.fire({
        title: "Confirm",
        text: "Soft delete this item?",
        icon: "warning",
        showCancelButton: true
    }).then(res => {
        if (res.isConfirmed) {
            window.location = "?table=<?= $table ?>&delete=" + id;
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
