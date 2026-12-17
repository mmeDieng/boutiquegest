<?php
// Règles métier de BoutiqueGest

// Total d'une vente : somme des (prix x quantité)
function totalVente(array $lignes): int
{
    $total = 0;
    foreach ($lignes as $ligne) {
        if ($ligne['quantite'] <= 0) {
            throw new InvalidArgumentException('La quantité doit être positive');
        }
        if ($ligne['prix'] < 0) {
            throw new InvalidArgumentException('Le prix ne peut pas être négatif');
        }
        $total += $ligne['prix'] * $ligne['quantite'];
    }
    return $total;
}

// Nouveau stock après une vente
function retirerStock(int $stock, int $quantite): int
{
    if ($quantite <= 0) {
        throw new InvalidArgumentException('La quantité doit être positive');
    }
    if ($quantite > $stock) {
        throw new InvalidArgumentException('Stock insuffisant');
    }
    return $stock - $quantite;
}

// Alerte quand le stock atteint le seuil
function stockBas(int $stock, int $seuil): bool
{
    return $stock <= $seuil;
}
