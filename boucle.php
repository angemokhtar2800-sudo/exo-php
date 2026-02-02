<?php
echo "<h1>Les boucles</h1>";
/*
4.1. Boucle for :
*/
$nombre = 3;
for ($i = 1; $i <= 10; $i++) {
    $produit = $nombre * $i;
    echo $nombre . " x " . $i . " = " . $produit . "<br>";
}
echo "<hr>";

/*
4.2. Boucle while :
*/
$score = 0;
while ($score < 20) {
    $lancer = rand(1, 6);
    $score += $lancer;
    echo "Lancer de dé : " . $lancer . " | Score actuel : " . $score . "<br>";
}
echo "Vous avez atteint ou dépassé 20 points !<br>";
echo "<hr>";

/*
4.3. Boucle do...while :
*/
$nombre_utilisateur = 0;
do {
    $nombre_utilisateur = rand(-6, 7); 
    echo "Vous avez saisi : " . $nombre_utilisateur . "<br>";
    if ($nombre_utilisateur <= 0) {
        echo "Erreur : Veuillez saisir un nombre positif.<br>";
    }
} while ($nombre_utilisateur <= 0);
echo "Merci, vous avez saisi un nombre positif : " . $nombre_utilisateur . "<br>";
echo "<hr>";

?>
