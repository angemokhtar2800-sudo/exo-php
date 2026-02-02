<?php

echo "<h1>Les variables</h1>";
/*1. Variables :
1.1. Déclaration des variables*/
$age = 19;
$taille = 1.78;
$nom = "Ait-Mohktar";
$est_majeur = true;

/*
1.2. Opérations arithmétiques :
*/
$a = 10;
$b = 5;
$somme = $a + $b;
$difference = $a - $b;
$produit = $a * $b;
$quotient = $a / $b;

/*
1.3. Opération de concaténation
*/

$phrase = "Je m'appelle " . $nom . " et j'ai " . $age . " ans.";

/*
1.4. Opérations d'affectation :
*/
$nom = "Ange";
$age += 3;
$taille -= 0.40;

/*
1.5. Conversion de types :
*/
$age_str = "19";
$age_int = intval($age_str);
var_dump($age_int);
$age_str2 = strval($age);
var_dump($age_str2);
echo "<hr>";
/*
1.6. Affichage des résultats :
*/
echo $phrase . "<br>";
echo "Somme : " . $somme . "<br>";
echo "Différence : " . $difference . "<br>";
echo "Produit : " . $produit . "<br>";
echo "Quotient : " . $quotient . "<br>";
var_dump($age);
var_dump($taille);
var_dump($nom);
var_dump($est_majeur);
