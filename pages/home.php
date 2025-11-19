<?php
$data = getData();
?>
<!doctype html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Xəbərlər</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .add-box {
            border: 2px dashed #999;
            padding: 25px;
            text-align: center;
            cursor: pointer;
        }

        .add-box i {
            font-size: 35px;
            color: #333;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">

    <a href="index.php?add" class="text-decoration-none">
        <div class="add-box mb-4">
            <i class="fa fa-plus"></i>
        </div>
    </a>

    <div class="card">
        <div class="card-header"><b>Xəbər siyahısı</b></div>
        <div class="card-body">

            <?php if (count($data) == 0): ?>
                <p>Xəbər yoxdur...</p>
            <?php endif; ?>

            <?php foreach ($data as $news): ?>
                <div class="d-flex justify-content-between align-items-center border p-3 mb-2 rounded">
                    <b><?= htmlspecialchars(strip_tags($news["title"])) ?></b>
                    <b><?= htmlspecialchars(strip_tags($news["description"])) ?></b>

                    <div>
                        <a href="index.php?edit=<?= $news['id'] ?>" class="btn btn-warning btn-sm">
                            <i class="fa fa-edit"></i>
                        </a>

                        <a href="index.php?delete=<?= $news['id'] ?>" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

</body>
</html>