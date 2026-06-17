<?php 
include("fonction.php");
$depart=$_GET["depart"];
$employees=get_employee_depart($depart);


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
<body class="bg-light">
    <!-- Bootstrap JS -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <div class="container mt-5">
       
        <div class="text-center mb-4">
            <h1 class="text-primary">
                <?php echo $depart; ?>
            </h1>
           
            
        </div>
        
        
        <div class="table-responsive shadow rounded">
            <table class="table table-bordered table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th width="200" class="align-middle"> NUMERO</th>
                        <th width="200" class="align-middle">
                             Nom
                        </th>
                        <th width="200" class="align-middle">
                             Prénom=
                        </th>
                        <th width="200" class="align-middle" >
                            FICHE
                        </th>
                    </tr>
                </thead>
                
                    <?php foreach($employees as $l){?>
                    <tr class="align-middle">
                        <td class="fw-bold"><?php echo $l["emp_no"];?></td>
                        <td ><?php echo $l["first_name"];?></td>
                        <td><?php echo $l["last_name"];?></td>
                        <td><a href="fiche.php?numero=<?php echo $l["emp_no"] ; ?>">Voir la fiche</a></td>
                    </tr>                    <?php }?>
                
                
            </table>
        </div>
        
        
        
        
    </div>
</body>
</html>