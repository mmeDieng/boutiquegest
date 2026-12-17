
<?php

require_once __DIR__ . '/../src/metier.php';

// Test 1 : Calcul du total d'une vente
assert(totalVente([
    ['prix' => 2000, 'quantite' => 3]
]) === 6000);

// Test 2 : Retrait du stock
assert(retirerStock(20, 5) === 15);

// Test 3 : Vérification du stock bas
assert(stockBas(5, 10) === true);

// Test 4 : Stock supérieur au seuil
assert(stockBas(20, 10) === false);

echo "Tous les tests sont réussis !\n";
