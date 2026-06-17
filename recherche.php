<?php
include("fonction.php");
$departements=get_departments();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employés du département</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h1>RECHERCHE</h1>

    <form action="traitement.php" method="GET">
    <p><b> DEPARTEMENT : </b><select name="departement" >
        <?php foreach ($departements as $l) { ?>
        <option value="<?php echo $l["dept_name"] ?>"><?php echo $l["dept_name"] ?></option>
        <?php } ?>
    </select></p>
    <p><b>NOM : </b><input type="text" name="first"></p>
    <p><b>PRENOM : </b><input type="text" name="last"></p>
    <b>AGE : </b> 
    <p>min : <input type="text" name="min"></p>
    <p>max : <input type="text" name="max"></p>
    <input type="submit" value="RECHERCHER">
    </form>
</body>
</html>