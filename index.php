<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Demo XSS Protection</title>
</head>
<body>

    <h2>Simple Searching Website App</h2>
    
    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Insert keyword...">
        <button type="submit">Search</button>
    </form>

    <hr>

    <?php
    if (isset($_GET['keyword'])) {
        $cari = htmlspecialchars($_GET['keyword'], ENT_QUOTES, 'UTF-8');
        echo "<p>Hasil pencarian untuk: <b>{$cari}</b></p>";
    }
    ?>

</body>
</html>