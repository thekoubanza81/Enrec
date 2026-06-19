<?php
  $Maida=new PDO('mysql:host=localhost;dbname=org','root','');
 $Resq="INSERT INTO `enseignants` (`Num`, `Nom`, `Prenom`, `Sexe`, `DateNais`, `LieuNais`, `Nationalite`) VALUES (NULL, '".$_POST['Nom']."', '".$_POST['Prenom']."', '".$_POST['Sexe']."', '".$_POST['DateNaiss']."', '".$_POST['LieuNaiss']."', '".$_POST['Nationalite']."');";
 $Maida->exec($Resq);
echo "enregistré";
?>
