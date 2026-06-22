<?php

include("fonction.php");

$num=$_GET["num"];
$new=$_GET["departement"];
$debut=$_GET["debut"];

$actuel=get_depart_actuel($num);

if($debut <= $actuel["from_date"]){

    header(
        "Location:change_depart.php?num=$num&erreur=1"
    );
    exit;
}

add_new_depart($num,$new,$debut);

header(
    "Location:fiche.php?numero=$num"
);
exit;