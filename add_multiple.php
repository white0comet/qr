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


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    header("Location: module.php?table=$table");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Multiple Items - <?= strtoupper($table) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background:#f0f2f5; padding:20px; }
.table td, .table th { vertical-align: middle; }
.table-responsive { overflow-x: auto; }
table#multi-table th:nth-child(3), table#multi-table td:nth-child(3) { min-width: 250px; } 
table#multi-table th:nth-child(2), table#multi-table td:nth-child(2) { min-width: 150px; } 
table#multi-table th:nth-child(13), table#multi-table td:nth-child(13) { min-width: 150px; }
table#multi-table textarea.form-control { resize: vertical; min-height: 40px; }
</style>
</head>
<body>

<div class="container">

<h2 class="mb-4 text-center">Add Multiple Items - <?= strtoupper($table) ?></h2>

<form method="POST">




<div class="table-responsive">
<table class="table table-bordered table-striped" id="multi-table">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Item No</th>
      <th>Article</th>
      <th>Description</th>
      <th>Serial</th>
      <th>Property No</th>
      <th>Asset Tracking No</th>
      <th>Unit Measure</th>
      <th>Unit Value</th>
      <th>Condition</th>
      <th>Date Acquired</th>
      <th>Officer</th>
      <th>Location</th>
      <th><button type="button" class="btn btn-sm btn-primary" onclick="addRow()">+ Row</button></th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>1</td>
      <td><input type="text" name="item_no[]" class="form-control"></td>
      <td><input type="text" name="article[]" class="form-control"></td>
      <td><textarea name="description[]" class="form-control" rows="1"></textarea></td>
      <td><input type="text" name="serial_number[]" class="form-control"></td>
      <td><input type="text" name="property_number[]" class="form-control"></td>
      <td><input type="text" name="asset_tracking_number[]" class="form-control"></td>
      <td><input type="text" name="unit_of_measure[]" class="form-control"></td>
      <td><input type="number" step="0.01" name="unit_value[]" class="form-control"></td>
      <td>
        <select name="item_condition[]" class="form-select">
          <option value="">-- Select --</option>
          <option value="Serviceable">Serviceable</option>
          <option value="Not Serviceable">Not Serviceable</option>
        </select>
      </td>
      <td><input type="date" name="date_acquired[]" class="form-control"></td>
      <td><input type="text" name="accountable_officer[]" class="form-control"></td>
      <td><input type="text" name="location[]" class="form-control"></td>
      <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button></td>
    </tr>
  </tbody>
</table>
</div>


<div class="d-flex justify-content-end gap-2 mt-3">
  <a href="module.php?table=<?= $table ?>" class="btn btn-secondary btn-lg">Cancel</a>
  <button type="submit" class="btn btn-success btn-lg">Save All</button>
</div>

</form>
</div>

<script>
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

function importFromExcel() {
    const data = document.getElementById('excelPaste').value.trim();
    if (!data) return;

    const rows = data.split("\n").map(r => r.split("\t"));
    const tableBody = document.getElementById('multi-table').getElementsByTagName('tbody')[0];

    while(tableBody.rows.length > 0) tableBody.deleteRow(0);

    rows.forEach((r, idx) => {
        const row = tableBody.insertRow();
        row.innerHTML = `
            <td>${idx+1}</td>
            <td><input type="text" name="item_no[]" class="form-control" value="${r[0]||''}"></td>
            <td><input type="text" name="article[]" class="form-control" value="${r[1]||''}"></td>
            <td><textarea name="description[]" class="form-control" rows="1">${r[2]||''}</textarea></td>
            <td><input type="text" name="serial_number[]" class="form-control" value="${r[3]||''}"></td>
            <td><input type="text" name="property_number[]" class="form-control" value="${r[4]||''}"></td>
            <td><input type="text" name="asset_tracking_number[]" class="form-control" value="${r[5]||''}"></td>
            <td><input type="text" name="unit_of_measure[]" class="form-control" value="${r[6]||''}"></td>
            <td><input type="number" step="0.01" name="unit_value[]" class="form-control" value="${r[7]||''}"></td>
            <td>
                <select name="item_condition[]" class="form-select">
                    <option value="">-- Select --</option>
                    <option value="Serviceable" ${r[8]=='Serviceable'?'selected':''}>Serviceable</option>
                    <option value="Not Serviceable" ${r[8]=='Not Serviceable'?'selected':''}>Not Serviceable</option>
                </select>
            </td>
            <td><input type="date" name="date_acquired[]" class="form-control" value="${r[9]||''}"></td>
            <td><input type="text" name="accountable_officer[]" class="form-control" value="${r[10]||''}"></td>
            <td><input type="text" name="location[]" class="form-control" value="${r[11]||''}"></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button></td>
        `;
    });

    document.getElementById('excelPaste').value = '';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
