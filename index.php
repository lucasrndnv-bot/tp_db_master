<?php 
include("fonction.php");
$departements=get_departments();
$mess=' ';
if(isset($_GET["message"])){
    $mess=$_GET["message"];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Départements</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-light">
    <!-- Bootstrap JS -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2 class="text-primary">
                 Liste des Départements
            </h2>
            <hr class="w-25 mx-auto">
        </div>
        <div class="recherche">
            <a href="recherche.php">RECHERCHE</a>
            <a href="tableau.php">NOMBRE EMPLOYEE ET SALAIRE MOYEN</a>
        </div>
        <div class="table-responsive shadow rounded">
            <table class="table table-bordered table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th width="200" class="align-middle">NUMERO DEPARTEMENT</th>
                        <th width="200" class="align-middle">NOM DEPARTEMENT</th>
                        <th width="200" class="align-middle">MANAGER NAME</th>
                        <th width="200" class="align-middle">NOMBRE D'EMPLOYEES</th>
                        <th width="200" class="align-middle">LISTE EMPLOYEES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($departements as $l){?>
                    <tr class="align-middle">
                        <td class="text-center fw-bold"><?php echo $l["dept_no"];?></td>
                        <td><?php echo $l["dept_name"];?></td>
                        <td>
                            <?php 
                            $dep=get_manager($l["dept_no"]);
                            echo $dep[0]["first_name"]; ?>     
                            <?php echo $dep[0]["last_name"]; ?>
                        </td>
                        <td class="text-center fw-bold"><?php $nombre=get_nombre_emp($l["dept_name"]) ;
                       echo $nombre[0]["nombre"];  ?></td>
                        <td class="text-center">
                            <a href="employee_depart.php?depart=<?php echo $l['dept_name'] ?>" 
                               class="btn btn-primary btn-sm">
                                 Voir liste
                            </a>
                        </td>
                    </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
        
       <?php echo $mess ?>
    </div>
</body>
</html>