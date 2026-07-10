<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
        <section class="row">
            <div class="col-5 offset-4">
                <div style="width: 50%; text-align: center;" class="alert alert-warning" role="alert">
                    En fabrications
                </div>
            </div>
            <div class="card" style="width: 18rem;">
            <img src="..." class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <?php include("./composants/footer.php") ?>
    </footer>
</body>
</html>