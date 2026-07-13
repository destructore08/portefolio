<?php 
$recettes = [
    [
        "full_name" => "mayo",
        "age" => 17,
        "isAdmin" => true,  
        "email" => 'mathieu.nebra@exemple.com'      
    ],
    [
        "full_name" => "moutarde",
        "age" => 19,
        "isAdmin" => false,
        "email" => 'laurene.castor@exemple.com'
    ],
    [
        "full_name" => "ketchup",
        "age" => 15,
        "isAdmin" => true,
        "email" => 'mickael.andrieu@exemple.com'
    ],

];

$users = [
    [
        'full_name' => 'Mickaël Andrieu',
        'email' => 'mickael.andrieu@exemple.com',
        'age' => 34,
    ],
    [
        'full_name' => 'Mathieu Nebra',
        'email' => 'mathieu.nebra@exemple.com',
        'age' => 34,
    ],
    [
        'full_name' => 'Laurène Castor',
        'email' => 'laurene.castor@exemple.com',
        'age' => 28,
    ],
];

function displayAuthor(string $authorEmail, array $users): string
{
    foreach ($users as $user) {
        if ($authorEmail === $user['email']) {
            return $user['full_name'] . '(' . $user['age'] . ' ans)';
        }
    }
}


function isAdminVerif(array $recette) : bool {
    if (array_key_exists('isAdmin', $recette)) {
        $isTrueAdmin = $recette['isAdmin'];
    } else {
        $isTrueAdmin = false;
    }

    return $isTrueAdmin;
}

function getAdmins(array $recettes) : array {
    $listAdmin = [];

    foreach($recettes as $recette){
        if(isAdminVerif($recette)){
            $listAdmin[] = $recette;
        }
    }
    return $listAdmin;
}

$admins = getAdmins($recettes);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test</title>
</head>
<body>
    <ul>
        <li> 
            <?php 
                for($lines = 0; $lines <=2; $lines++){ 
                    echo 'auteur:' . $recettes[$lines]['full_name'] . '<br />';
                }
            ?>
        </li>
        <br>
        <li> <?php for($lines = 0; $lines <=2; $lines++) {echo 'age:' . $recettes[$lines]['age'] . '<br />';} ?></li>
    </ul>

    <ul>
        
            <?php 
                foreach($admins as $admin){ 
                    echo '<li>' . $admin['full_name'] . '</li>';
                }
            ?>
        </li>
    </ul>


</body>
</html>