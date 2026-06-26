<?php
//connexion a la base d edonnee
try {
    $bdd = new PDO('mysql:host=localhost;dbname=blog;charset=utf8', 'root', '');
    //echo "reussi";
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
// affichafe des element s de la base de donne sur l'interface utilisateur
$donnee = $bdd->prepare
    ('SELECT id_billets, titre, contenue, 
        DATE_FORMAT(date_creation, "%d/%m/%Y") as date_du_jour,
        HOUR(date_creation) as heure, 
        MINUTE(date_creation) as minutes, 
        SECOND(date_creation) AS second								
        FROM billets ORDER BY id_billets DESC LIMIT 5;'
    );
$donnee->execute();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>index</title>
</head>

<body>
    <h3 class="bl">BLOG</h3>
    <div class="container">
        <?php
        while ($aff = $donnee->fetch()){?>
        <div class="blog">
            <p class="p1">
            <?php echo htmlspecialchars($aff['titre'].'!'.' Le '.$aff['date_du_jour'].' à '.$aff['heure'].'h'.$aff['minutes'].'min'.
            $aff['second'].'s')
            ?>
            </p>
            <p class="p2">
            <?php
            echo htmlspecialchars($aff['contenue'])
            ?>
            <a href="commentaires.php"><i>commentaires</i></a><br>
            </p>


        <?php
        }  
        ?>


        </div>
        
        
    </div>

</body>

</html>