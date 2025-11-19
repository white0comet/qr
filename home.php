
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    

</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center">Dashboard</h2>
    <div class="row g-3">
        <?php
        $modules = [
            "PPE_IT","PPE_FF","PP_OE","PPE_Other","RP",
            "SE_IT","SE_FF","SE_OE","SE_SPORT EQUIP","SE_OTHER",
            "SE_IT_LV","SE_FF_LV","SE_OTHER_LV","SE_COMMUNICATION_LV","SE_FF_ND","SE_OTHER_ND"
        ];

        foreach ($modules as $m):
            $slug = strtolower(str_replace(" ", "_", $m));
        ?>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h5 class="card-title"><?= $m ?></h5>
                <a href="module.php?table=<?= $slug ?>" class="btn btn-primary mt-3">View Items</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<style>
        body {
            background: #eef1f5;
            padding: 40px;
        }
        .floating-card {
            border-radius: 20px;
            padding: 30px;
            background: white;
            transition: 0.2s;
            text-align: center;
            cursor: pointer;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .floating-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .card-desc {
            font-size: 0.95rem;
            color: #555;
        }
        
    </style>
