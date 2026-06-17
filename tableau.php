<?php
include("fonction.php");
$resultat=get_nombre_salaire();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>nombre d employee et salaire moyen</h1>
    <table>
        <tr>
            <td>emploi</td>
            <td>nombre d employee</td>
            <td>salaire moyen</td>
        </tr>
        <?php
    foreach($resultat as $l){?>
        <tr>
            <td><?php echo $l["emploi"];?></td>
            <td><?php echo $l["nombre"];?></td> 
            <td><?php echo $l["salaire"];?></td>
        </tr>
    <?php }?>
    </table>
</body>
</html>