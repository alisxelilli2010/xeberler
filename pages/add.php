<?php
if (isset($_GET["add"])) {
    ?>
    <!doctype html>
    <html lang="az">
    <head>
        <meta charset="UTF-8">
        <title>Yeni xəbər</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    </head>
    <body class="bg-light">

    <div class="container mt-5">
        <div class="card">
            <div class="card-header"><b>Yeni xəbər</b></div>
            <div class="card-body">

                <form method="post">
                    <label class="form-label">Başlıq</label>
                    <input required type="text" name="title" class="form-control mb-3">

                    <label class="form-label">Təsvir</label>
                    <textarea name="description" class="form-control"></textarea>
                    <script>CKEDITOR.replace('description');</script>

                    <button name="add" class="btn btn-success mt-3">Yadda saxla</button>
                    <a href="index.php" class="btn btn-secondary mt-3">Geriyə</a>
                </form>

            </div>
        </div>
    </div>

    </body>
    </html>
    <?php
    exit;
}