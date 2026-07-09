<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Rancho&effect=shadow-multiple">
    <link href="https://fonts.googleapis.com/css2?family=Oi&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Porte folio</title>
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
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="./lang_py.html">Les languages</a>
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
        <section>
            <div class="row">
                <h1>Eric</h1>
                <p style="color: red;">Mon Porte-Folio</p>
                <div class="col">
                    <h2>Mon passé</h2>
                    <div class="row">
                        J'ai commencée a coder a 12 ans <br>
                        effectivement, le premier language est le batch <br>
                        après j'ai toucher au java-script, pour les bots discord avec JS <br>
                        Puis j'avais plein d'idée , j'ai donc fais du  html css pour coder mon premier site <br>
                        puis voulant toucher a minecraft, j'appris le python pour commencer dans le dur <br>
                        j'ai toujours voulu etre un crack <br>
                        j'ai aussi acquis des connaissances sur linux, et appris la gestion de server, avec les proxis <br>
                        j'ai toujours eu envie de faire des gros projects mais j'ai pas assez de connaissances<br>
                            <div class="col">
                                <h2>Actuellement</h2>
                                <div class="col">
                                    Actuellement je travaille en tant que castreur de maïs <br>
                                je suis en stage en informatique
                                <hr>
                                <img src="./images/codehtml.png" class="rounded float-end img-fluid" alt="code">
                                </div>
                            </div>
                    </div>
                    
                 </div>
            </div>
        </section>
        <hr>
        <section class="container">
            <h2>Les languages de <strong>programmation</strong> tester</h2>
            <div class="card" id="meslanguages"> 
                <div class="card-body row">
                    <div class="col">
                    <h2 class="card-title text-center">premier language</h2>
                    <h6 class="card-subtitle mb-2 text-body-secondary">html css</h6>
                    <h5 class="card-text"><a class="btn btn-outline-success" href="./lang_py.html#html">cliquer pour voir les infos</a></h5>
                    <img class="card-img-top" style="width: 50%;" src="images/htmlcss.png" alt="logo1">
                </div>
                <div class="col">
                    <h2 class="card-title text-center">deuxieme language</h2>
                    <h6 class="card-subtitle mb-2 text-body-secondary">batch</h6>
                    <h5 class="cardtext"><a class="btn btn-outline-success" href="./lang_py.html#batch">cliquer pour voir les infos</a></h6>
                    <img src="images/batch.jpeg" class="card-img-top" style="width: 15%;" alt="logo2" width="20%">
                </div>
                <div class="col">
                    <h2 class="card-title text-center">troisième language</h2>
                    <h6 class="card-subtitle mb-2 text-body-secondary">JS</h6>
                    <h5 class="card-text"><a class="btn btn-outline-success" href="./lang_py.html#js">cliquer pour voir les infos</a></h5>
                    <img src="images/JS.png" class="card-img-top" alt="logo3" style="width: 50%;">
                </div>
                <div class="col">
                    <h2 class="card-title text-center">Quatrieme language</h2> 
                    <h6 class="card-subtitle mb-2 text-body-secondary">python</h6>
                    <h5 class="card-text"><a class="btn btn-outline-success" href="./lang_py.html#python">cliquer pour voir les infos</a></h5>
                    <img src="images/python.png" class="card-img-top" alt="logo4" style="width: 50%;">
                </div>
                </div>

        </div>
        <hr>
        </section>
    </main>
    <footer>
        <p>fais by eric</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>