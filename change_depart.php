<?php
include("fonction.php");

$num=$_GET["num"];

$actuel=get_depart_actuel($num);
$departements=get_departments();

if(isset($_GET["erreur"])){
?>
<p style="color:red">
    La date du nouveau département doit être
    postérieure à la date du département actuel.
</p>
<?php
}
?>
<h2>Changement de département</h2>

<p>
    Département actuel :
    <?php echo $actuel["dept_name"]; ?>
</p>

<p>
    Date début :
    <?php echo $actuel["from_date"]; ?>
</p>

<form action="traitement2.php" method="GET">

    <input type="hidden" name="num"
           value="<?php echo $num; ?>">

    <select name="departement">

        <?php
        foreach($departements as $d){

            if($d["dept_no"] != $actuel["dept_no"]){
        ?>

            <option value="<?php echo $d["dept_no"]; ?>">
                <?php echo $d["dept_name"]; ?>
            </option>

        <?php
            }
        }
        ?>

    </select>

    <br><br>

    <input type="date" name="debut" required>

    <br><br>

    <input type="submit" value="Changer">

</form>