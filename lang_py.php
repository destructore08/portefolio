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
                            Premier Projects
                        </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Dev Mini launcher mc <hr>

Dans mon passer de dev, j'ai voulu recréer un luancher minecraft en python

pour sa je suis passer par plusieur étape
l'api du launcher , c'est a dire dévellopper le téléchargement des fichier, avec un system de fichier json principalement , avec comme intégration la modification du nom et de l'id (mode crack) .
<br>Pas de premium car mojang fais payer les tokens de connexion
<br>ensuite une fois le cli de fais
<br>il faut faire l'ui 
<br>les modules utilisé principalement sont : os, json, mcpi ou minecraft_python
customtkinter pour l'ui
<br>
le logiciel assez simple a prendre en main, avec une interface minimaliste mais fonctionnel
pas de possibilité de rejoindre les server premium 
monde solo oui, ainsi que les servers crack
<br>
d'autre launcher comme Tlauncher , Azlauncher sont possible au crack
attention, ne télécharger pas n'importe quoi sur internet 
toujours regardez l'authenticiter et la securiter du site web, avec notamment le "https" et le cadenas, ainsi que les RGPD , les TERMS, la Privacy page et la security page
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        Deuxiemes projects
                    </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Dans mon passer de dev, j'ai connu discord en 2019
a l'époque on avais discordjs avec npm
j'ai devellopper mon premier bot pour m'amuser
il pouvais faire des commandes simple type "!test"
aujoud'hui c'est avec un "/"
on avais beacoup plus de liberté pour faire des bots, mais aussi plus de probleme
j'analysais le source code de MEE6 avant d'etre bloquer et aujourd'hui je ne serais pas capable de dev ce que j'ai fais a l'époque du au changement de la societe , options tous réapprendre 
                </div>
            </div>
        </section>
    </main>
    <?php include("./composants/footer.php") ?>
</body>
</html>