<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="import" href="index.html">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>Python</title>
</head>
<body class="p-3 mb-2 bg-secondary text-white">
    <header class="container">

        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-expand-lg bg-body-tertiary">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="#"><img src="./images/photo.jpeg" alt="photo" class="img-fluid" width="50px" style="border-radius: 5px;"></a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="./index.html">Home</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="#">Les languages</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="./mes_infos.html">Mes infos</a>
                            </li>
                        </ul>
                            <form class="d-flex">
                                <input class="form-control me-2" type="search" placeholder="search news" aria-label="search">
                                <button class="btn btn-outline-success" type="submit">Search</button>
                            </form>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        </nav>
    <hr>
    </header>

    <main class="container">
        <div class="row">
            <div class="col-8">
                <img style="width: 60%;" class="img-thumbnail" src="./images/5258892.jpg" alt="banner">
            </div>
            <div class="col-4">
                <ul class="list-group">
                    <li class="list-group-item active" aria-checked="true">Les différents Languages Informatiques</li>
                    <li class="list-group-item">Doc Html Css boostrap</li>
                    <li class="list-group-item">Doc batch</li>
                    <li class="list-group-item">Doc JS</li>
                    <li class="list-group-item">Doc python</li>
                </ul>
            </div>
        </div>

        <section class="row">
            <div class="col-2 offset-8">
                <div style="color: black"; class="card card-body">
                    <img src="./images/htmlcss.png" class="card-img-top img-thumbnail" alt="htmlcsspic">
                    <br>
                    <h5 class="card-title">html css</h5>
                    <p class="card-text">debut 2022 : les bases du html</p>
                    <a href="#htmlbase" class="btn btn-primary">en savoir plus</a>
                </div>
            </div>
            <div class="col-2">
                <div style="color: black;" class="card card-body">
                    <img style="width: 28%;" src="./images/batch.jpeg" class="card-img-top img-thumbnail" alt="htmlcsspic">
                    <h5 class="card-title">batch</h5>
                    <p class="card-text"> debut 2022: manipuler les fonctions de base de windows consol</p>
                    <a href="#batch" class="btn btn-primary">en savoir plus</a>
                </div>
        </section>
        
        <section class="row">
            <div class="col-8">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Accordion Item #1
                        </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>This is the first item’s accordion body.</strong> It is shown by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It’s also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                        </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Accordion Item #2
                        </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>This is the second item’s accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It’s also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                        </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Accordion Item #3
                        </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>This is the third item’s accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It’s also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                        </div>
                        </div>
                    </div>
                    </div>
            </div>
            <div class="col-2">
                <div style="color: black;" class="card card-body">
                    <img src="./images/JS.png" class="card-img-top img-thumbnail" alt="htmlcsspic">
                    <h5 class="card-title">JS</h5>
                    <p class="card-text"> debut 2021: construction de bot discord, gestion du server</p>
                    <a href="#js" class="btn btn-primary">en savoir plus</a>
                </div>
            </div>
            <div class="col-2">
                <div style="color: black;" class="card card-body">
                    <img src="./images/python.png" class="card-img-top img-thumbnail" alt="htmlcsspic">
                    <h5 class="card-title">python</h5>
                    <p class="card-text">Tout mon parcour python (formation auto-didact)</p>
                    <a href="#python" class="btn btn-primary">en savoir plus</a>
                </div>
            </div>
        </section>
    </main>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

</body>
</html>