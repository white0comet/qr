<?php
require "db.php";


$search = $_GET['search'] ?? '';
$filter_condition = $_GET['condition'] ?? '';


$sql = "SELECT * FROM items WHERE deleted = 0";


if (!empty($search)) {
    $sql .= " AND (
        item_no LIKE '%$search%' OR 
        article LIKE '%$search%' OR 
        description LIKE '%$search%' OR
        serial_number LIKE '%$search%' OR
        property_number LIKE '%$search%' OR
        accountable_officer LIKE '%$search%' OR
        location LIKE '%$search%'
    )";
}


if (!empty($filter_condition)) {
    $sql .= " AND item_condition = '$filter_condition'";
}

$sql .= " ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Items List</title>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2 class="mb-4">Items List</h2>


    <form class="row g-3 mb-4" method="GET">

        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search anything..."
                   value="<?= $search ?>">
        </div>

        <div class="col-md-3">
            <select name="condition" class="form-select">
                <option value="">All Conditions</option>
                <option value="Serviceable" <?= $filter_condition=="Serviceable"?"selected":"" ?>>Serviceable</option>
                <option value="Not Serviceable" <?= $filter_condition=="Not Serviceable"?"selected":"" ?>>Not Serviceable</option>
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary w-100" type="submit">Search / Filter</button>
        </div>

        <div class="col-md-2">
            <a href="add_item.php" class="btn btn-success w-100">➕ Add Item</a>
        </div>

    </form>


    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Item No</th>
                        <th>Article</th>
                        <th>Description</th>
                        <th>Condition</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['item_no'] ?></td>
                            <td><?= $row['article'] ?></td>
                            <td><?= $row['description'] ?></td>
                            <td><?= $row['item_condition'] ?></td>

                            <td>
                                <a href="edit_item.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                                    Edit
                                </a>

                                <button onclick="deleteItem(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-3">No items found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

<script>

function deleteItem(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This item will be moved to deleted items (soft delete).",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = "delete_item.php?id=" + id;
        }
    });
}
</script>

</body>
</html>
