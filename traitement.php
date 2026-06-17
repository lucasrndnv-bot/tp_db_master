<?php
include("fonction.php");
$first=$_GET["first"];
$last=$_GET["last"];
$min=$_GET["min"];
$max=$_GET["max"];
$dep=$_GET["departement"];
$prem=get_employee_depart($dep);
$sec=array();
for ($i=0;$i<count($prem);$i++){
    $age = 2026 - $prem[$i]["year(birth_date)"];
    if(($age<=$max) && ($age>=$min) ){
        $sec[]=$prem[$i];
    }
}
$final=array();
for ($i=0;$i<count($sec);$i++){
    if(($first== $sec[$i]["first_name"]) && ($last== $sec[$i]["last_name"]) ){
        $final[]=$sec[$i];
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="table-responsive shadow rounded">
            <table class="table table-bordered table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th width="200" class="align-middle"> NUMERO</th>
                        <th width="200" class="align-middle">
                             Nom
                        </th>
                        <th width="200" class="align-middle">
                             Prénom
                        </th>
                        <th width="200" class="align-middle" >
                            FICHE
                        </th>
                    </tr>
                </thead>
                
                    <?php foreach($final as $l){?>
                    <tr class="align-middle">
                        <td class="fw-bold"><?php echo $l["emp_no"];?></td>
                        <td ><?php echo $l["first_name"];?></td>
                        <td><?php echo $l["last_name"];?></td>
                        <td><a href="fiche.php?numero=<?php echo $l["emp_no"] ; ?>">Voir la fiche</a></td>
                    </tr>                    <?php }?>
                
                
            </table>
        </div>
</body>
</html>