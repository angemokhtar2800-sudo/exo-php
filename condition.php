<?php
echo "<h1>Les conditions</h1>";

/*
3.1. Vérification de l'âge 
*/
$age = 20;
if ($age >= 18) {
    echo "Vous êtes majeur<br>";
} else {
    echo "Vous êtes mineur<br>";
}
echo "<hr>";

/*
3.2. Catégorisation de l'âge :
*/
if ($age < 12) {
    echo "Vous êtes un enfant<br>";
} elseif ($age >= 12 && $age <= 17) {
    echo "Vous êtes un adolescent<br>";
} else {
    echo "Vous êtes un adulte<br>";
}
echo "<hr>";

/*
3.3. Vérification du sexe :
*/
$sexe = "homme";
if ($sexe === "homme") {
    echo "Bienvenue, Monsieur !<br>";
} elseif ($sexe === "femme") {
    echo "Bienvenue, Madame !<br>";
} else {
    echo "Bienvenue !<br>";
}
echo "<hr>";

/*
3.4. Combinaison de conditions :
*/
if ($sexe === "femme" && $age >= 18) {
    echo "Vous êtes une femme majeure<br>";
} elseif ($sexe === "homme" && $age < 18) {
    echo "Vous êtes un homme mineur<br>";
} elseif ($sexe === "femme" && $age < 18) {
    echo "Vous êtes une femme mineure<br>";
} elseif ($sexe === "homme" && $age >= 18) {
    echo "Vous êtes un homme majeur<br>";
} else {
    echo "Pas de correspondance<br>";
}
echo "<hr>";

/*
3.5. Simplification d'une condition :
*/
echo ($age >= 18) ? "Vous êtes majeur<br>" : "Vous êtes mineur<br>";
echo "<hr>";

/*
3.6. Affichage conditionnel :
*/
$connecte = true;
echo $connecte ? "Bienvenue !<br>" : "Veuillez-vous connecter<br>";
echo "<hr>";
