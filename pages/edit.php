<?php
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $data = getData();
    $item = null;
    foreach ($data as $n) if ($n["id"] == $id) $item = $n;
    if (!$item) die("Tapılmadı!");
    ?>
    <!doctype html>
    <html lang="az">
    <head>
        <meta charset="UTF-8">
        <title>Edit Xəbər</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    </head>
    <body class="bg-light">

    <div class="container mt-5">
        <div class="card">
            <div class="card-header"><b>Xəbər redaktə</b></div>
            <div class="card-body">

                <form method="post">
                    <input type="hidden" name="id" value="<?= $item["id"] ?>">

                    <label class="form-label">Başlıq</label>
                    <input required type="text" name="title" class="form-control mb-3"
                           value="<?= htmlspecialchars($item["title"]) ?>">

                    <label class="form-label">Təsvir</label>
                    <textarea name="description" class="form-control"><?= $item["description"] ?></textarea>
                    <script>CKEDITOR.replace('description');</script>

                    <button name="edit" class="btn btn-primary mt-3 w-100">Yadda saxla</button>
                    <a href="index.php" class="btn btn-secondary mt-3 float-end">Geriyə</a>
                </form>

            </div>
        </div>
    </div>
    </body>
    </html>
    <?php
    exit;
}