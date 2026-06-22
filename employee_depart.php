<?php 
include("fonction.php");
$depart=$_GET["depart"];


$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * 20;
$total = count_employee_depart($depart);
$employees = get_employee_depart_POSITION($depart, $offset);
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
        
        </table>
        </div>
        
        
        <div class="text-center mt-4">
            <?php if($page > 1): ?>
                <a href="?depart=<?php echo $depart; ?>&page=<?php echo $page - 1; ?>" class="btn btn-secondary">
                    Précédent
                </a>
            <?php endif; ?>
            
            <span class="mx-3">Page <?php echo $page; ?></span>
            
            <?php if($page * 20 < $total): ?>
                <a href="?depart=<?php echo $depart; ?>&page=<?php echo $page + 1; ?>" class="btn btn-secondary">
                    Suivant
                </a>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-outline-secondary">Retour</a>
        </div>
        
        
    </div>
</body>
</html>