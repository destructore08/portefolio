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
        <section class="row">
            <div class="col-12 col-md-6">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Premier Projects, <b>Un Server Minecraft</b>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>Le projet de ma vie d'ados</p><hr>
                                <p>
                                    Comment j'en suis arrivée a cette idée ?<br>
                                    Comment j'ai fais et avec quelles config ?
                                    Quelle moyen j'ai utilisé pour pouvoir réussir ?
                                </p>
                                <button class="btn btn-primary">
                                    <a style="color: black;" href="#PreServ">En savoir Plus</a>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Deuxiemes projects: <b>Dev Mini launcher Minecraft</b>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>L'avancement du projet</p><hr>
                                <p>
                                    Quelle moyen j'ai utilisée ?
                                    Avec quelle languages de programmation ?
                                    Les differents support que j'ai utilisée
                                </p>
                                <button class="btn btn-primary">
                                    <a style="color: black;" href="#PreServ2">En savoir Plus</a>
                                </button>
                            </div>
                        </div>
                    </div> 
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTree" aria-expanded="false" aria-controls="collapseTwo">
                                Troisième projet: <b>Discord bot</b>
                            </button>
                        </h2>
                        <div id="collapseTree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>Un bot discord a l'ancienne</p><hr>
                                <p>
                                    Quelle techno j'ai utiliser ?
                                    Quelle moyen j'ai mobiliser ?
                                    Discord est-il bien ?

                                </p>
                                <button class="btn btn-primary">
                                    <a style="color: black;" href="#PreServ2">En savoir Plus</a>
                                </button>
                            </div>
                        </div>
                    </div> 
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefours" aria-expanded="false" aria-controls="collapseTwo">
                                Quatrieme projet: <b>La programmation générale</b>
                            </button>
                        </h2>
                        <div id="collapsefours" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>Pourquoi programmer</p><hr>
                                <p>
                                    Comment je me suis lancez ?
                                    Pourquoi sa et pas autre chose ?
                                    Comment j'ai fais ? 
                                </p>
                                <button class="btn btn-primary">
                                    <a style="color: black;" href="#PreServ4">En savoir Plus</a>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapseTwo">
                                Cinquième projet: <b>Mon future</b>
                            </button>
                        </h2>
                        <div id="collapsefive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p>Ce que je veux plus tard</p><hr>
                                <p>
                                    Quelles idée j'ai ?
                                    Comment je vais faire ?
                                    Quelles moyen technique je vais utiliser ?
                                </p>
                                <button class="btn btn-primary">
                                    <a style="color: black;" href="#PreServ5">En savoir Plus</a>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include("./composants/footer.php") ?>
</body>
</html>