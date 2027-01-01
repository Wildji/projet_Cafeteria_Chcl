<?php
date_default_timezone_set('America/Port-au-Prince');

// Enregistre une vente. $quantites = [produit_id => quantité]. Retourne l'id de la vente.
function enregistrerVente(PDO $pdo, int $caissierId, array $quantites): int
{
    if (!$quantites) {
        throw new DomainException('La vente doit contenir au moins un produit.');
    }
    ksort($quantites); // même ordre de verrouillage pour tous les caissiers
    $pdo->beginTransaction();
    try {
        // FOR UPDATE bloque la ligne jusqu'à la fin de la transaction (RG-31).
        $lire = $pdo->prepare('SELECT nom, prix, quantite_stock, disponible FROM produits WHERE id = ? FOR UPDATE');
        $lignes = [];
        $total = 0; // en gourdes
        foreach ($quantites as $id => $quantite) {
            $lire->execute([$id]);
            $p = $lire->fetch();
            if (!$p || !$p['disponible']) {
                throw new DomainException('Un produit choisi n’est plus disponible.');
            }
            if ($quantite > $p['quantite_stock']) {
                throw new DomainException("Stock insuffisant pour « {$p['nom']} » : {$p['quantite_stock']} disponible(s).");
            }
            $sous_total = (int) round($p['prix'] ) * $quantite;
            
            $lignes[] = [$id, $quantite, $p['prix'], $total];
        }
        $pdo->prepare('INSERT INTO ventes (numero_ticket, date_heure, id_utilisateur, total) VALUES (?,?,?,?)')
            ->execute([bin2hex(random_bytes(8)), date('Y-m-d H:i:s'), $caissierId, $total]);
        $venteId = (int) $pdo->lastInsertId();
        // Numéro définitif, construit à partir de l'identifiant (RG-24).
        $pdo->prepare('UPDATE ventes SET numero_ticket = ? WHERE id = ?')
            ->execute([sprintf('T-%s-%06d', date('Y'), $venteId), $venteId]);
        $ligne = $pdo->prepare('INSERT INTO lignes_vente (id_ligne_vente, id_produit, quantite, prix_unitaire, sous_total) VALUES (?,?,?,?,?)');
        $stock = $pdo->prepare('UPDATE produits SET quantite_stock = quantite_stock - ? WHERE id = ?');
        foreach ($lignes as [$id, $quantite, $prix, $sousTotal]) {
            $ligne->execute([$venteId, $id, $quantite, $prix, $sousTotal]);
            $stock->execute([$quantite, $id]);
        }
        $pdo->commit();
        return $venteId;
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }
}
