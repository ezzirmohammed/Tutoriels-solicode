<?php

$taches = [
    [
        "id" => 1,
        "titre" => "Terminer le tutoriel JSON",
        "categorie" => "SoliCode",
        "terminee" => false
    ],
    [
        "id" => 2,
        "titre" => "Réviser PHP",
        "categorie" => "Révision",
        "terminee" => true
    ],
    [
        "id" => 3,
        "titre" => "Faire les exercices Git",
        "categorie" => "SoliCode",
        "terminee" => false
    ]
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes tâches</title>
</head>

<body>

    <h1>Mon gestionnaire de tâches</h1>

    <h2>Liste des tâches</h2>

    <?php foreach ($taches as $tache) { ?>

        <div>

            <h3><?php echo $tache["titre"]; ?></h3>

            <p>Catégorie : <?php echo $tache["categorie"]; ?></p>

            <?php if ($tache["terminee"] == true) { ?>

                <p>Tâche terminée</p>

            <?php } else { ?>

                <p>Tâche non terminée</p>

            <?php } ?>

        </div>

    <?php } ?>

</body>

</html>