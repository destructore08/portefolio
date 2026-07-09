<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="import" href="index.html">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>PorteFolio</title>
</head>
<body class="p-3 mb-2 bg-secondary text-white">
    <header class="container">

        <?php 
            include("./composants/navbar.php")
        ?>
        
        <hr>
    </header>

    <main class="container">

        <div class="row">
            <div class="col-12 col-md-6">
                <img style="width: 60%;" class="img-thumbnail" src="./images/5258892.jpg" alt="banner">
            </div>
            <div class="col-12 col-md-6">
                <ul class="list-group">
                    <li class="list-group-item active" aria-checked="true">Les différents Languages Informatiques</li>
                    <li class="list-group-item">Doc Html Css boostrap</li>
                    <li class="list-group-item">Doc batch</li>
                    <li class="list-group-item">Doc JS</li>
                    <li class="list-group-item">Doc python</li>
                </ul>
            </div>
        </div>
        <br>
    </main>
    <?php include("./composants/footer.php") ?>
</body>
</html>