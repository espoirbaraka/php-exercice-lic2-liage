<?php
$age = 18;
$sexe = "Masculin";
echo "J'ai $age ans et je suis $sexe";

if($age > 0 && $age <=2 ){
    echo "Vous êtes bebe";
}elseif($age >2 && $age  < 18){
    echo "Vous êtes mineur";
} else{
    echo "Vous êtes majeur";
}

?>