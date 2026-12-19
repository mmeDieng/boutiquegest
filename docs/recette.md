# Recette - BoutiqueGest

## 1. Résultats des cas
| N° | Cas | Résultat |
|----|-----|----------|
| 1 | Connexion correcte | Échoué (fonction absente) |
| 2 | Mauvais mot de passe | Échoué (fonction absente) |
| 3 | Ajout d'un produit | Échoué (fonction absente) |
| 4 | Produit sans nom | Échoué (fonction absente) |
| 5 | Entrée de 10 produits | Échoué (fonction absente) |
| 6 | Quantité négative | Échoué (fonction absente) |
| 7 | Vente de 2 sur 10 | Réussi |
| 8 | Alerte au seuil | Réussi |

## 2. Anomalies
| ID | Étapes | Obtenu | Attendu | Gravité | Priorité | Responsable | Statut |
|----|--------|--------|---------|---------|----------|-------------|--------|
| A1 | Se connecter | Aucune connexion | Connexion réussie | Bloquante | Haute | Sokhna Khady Dieng | Ouverte |
| A2 | Ajouter un produit | Aucune fonction | Produit enregistré | Majeure | Haute | Sokhna Khady Dieng | Ouverte |
| A3 | Saisir une entrée en stock | Aucune fonction | Stock augmenté | Majeure | Moyenne | Sokhna Khady Dieng | Ouverte |

## 3. Procès-verbal de recette
- Cas exécutés : 8. Réussis : 2. Échoués : 6.
- Anomalies ouvertes : 3.
- Décision : refusée. Raison : 6 cas sur 8 échouent, car la connexion, la gestion des produits et les entrées en stock ne sont pas développées.
- Signatures : Sokhna Khady Dieng, Mbene Gningue, Ndeye Fatim Faye, Khadidiatou Ndour