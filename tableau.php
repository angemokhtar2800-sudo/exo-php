<?php
echo "<h1>Les tableaux</h1>";
/*
2.1. Tableau indexé :
*/

$couleurs = ["rouge", "vert", "bleu"];
print_r($couleurs);
echo $couleurs[0] . "<br>";
$couleurs[1] = "jaune";
$couleurs[] = "violet";
unset($couleurs[2]);
print_r($couleurs);
echo "<hr>";
/*
2.2. Tableau associatif :
*/
$personne = [
    "nom" => "John",
    "âge" => 30,
    "ville" => "Grenoble"
];
print_r($personne);
echo $personne["nom"] . "<br>";
$personne["âge"] = 35;
$personne["pays"] = "France";
unset($personne["ville"]);
print_r($personne);
echo "<br>";

/*
2.3. Parcours de tableaux :
*/
foreach ($couleurs as $couleur) {
    echo "Couleur : " . $couleur . "<br>";
}
foreach ($personne as $cle => $valeur) {
    echo ucfirst($cle) . " : " . $valeur . "<br>";
}
echo "<hr>";
/*
2.4. Tableaux multidimensionnels
*/
$famille = [
    [
        "nom" => "Dupont",
        "âge" => 43,
        "relation" => "Père"
    ],
    [
        "nom" => "Jeanet",
        "âge" => 48,
        "relation" => "Mère"
    ],
    [
        "nom" => "John",
        "âge" => 15,
        "relation" => "Fils"
    ]
];
foreach ($famille as $personne) {
    foreach ($personne as $cle => $valeur) {
        echo ucfirst($cle) . " : " . $valeur . "<br>";
    }
    echo "<br>";
}

for ($i = 0; $i < count($famille); $i++) {
    for ($j = 0; $j < count($famille[$i]); $j++) {
        $cles = array_keys($famille[$i]);
        $cle = $cles[$j];
        $valeur = $famille[$i][$cle];
        echo ucfirst($cle) . " : " . $valeur . "<br>";
    }
    echo "<br>";
}
echo "<hr>";
