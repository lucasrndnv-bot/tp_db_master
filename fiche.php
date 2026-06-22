<?php 
include("fonction.php");
$numero=$_GET["numero"];
$info=get_one_employee($numero);
$age= 2026 - $info[0]["year(birth_date)"] ;
$salaries=get_salary($numero);
$long=get_long($numero);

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
    <h1>
       EMPLOYEE N°  <?php echo $info[0]["emp_no"] ?>
    </h1>
<p><b> FIRST NAME : </b><?php echo $info[0]["first_name"] ; ?></p>
    <p><b> LAST NAME : </b><?php echo $info[0]["last_name"] ; ?></p>
    <p><b>AGE : </b><?php  echo $age ; ?></p>
    <p><b>GENDER : </b><?php echo $info[0]["gender"] ; ?></p>
    <p><b>HIRE DATE  : </b><?php echo $info[0]["hire_date"] ; ?></p>
    <p><b>EMPLOI LE PLUS LONG  : </b><?php echo $long[0]["title"] ; ?></p>

    <h2>HISTORIQUE DES SALAIRE </h2>
     <table>
        <tr>
            <th width="200">POSTE</th>
            <th width="200">SALARY</th>
            <th width="200">FROM_DATE</th>
            <th width="200">TO_DATE</th>
        </tr>
        <?php foreach ($salaries as $l){ ?>
        <tr>
            <td ><?php echo $l["title"] ; ?></td>
            <td><?php echo $l["salary"] ; ?></td>
            <td><?php echo $l["from_date"] ; ?></td>
            <td><?php echo $l["to_date"] ; ?></td>


        </tr>
         <?php } ?>
     </table>
     
   
     <div class="text-center mt-3">
     <a href="change_depart.php?num=<?php echo $info[0]["emp_no"] ?>" class="btn btn-outline-secondary">CHANGER DE DEPARTEMENT</a>
        </div>
        
        <div class="text-center mt-3">
        <a href="index.php" class="btn btn-outline-secondary">RETOUR</a>
        </div>
        
</body>
</html>