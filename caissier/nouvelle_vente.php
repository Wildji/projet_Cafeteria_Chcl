<?php
require '../includes/auth.php';
require '../includes/fonctions.php';
require '../includes/fonctions_ventes.php';
require '../config/database.php';
exigerRole('caissier');

$erreur = '';
$saisie = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $saisie = is_array($_POST['qte'] ?? null) ? $_POST['qte'] : [];
    $quantites = [];
    foreach ($saisie as $id => $valeur) {
        if ($valeur === '' || $valeur === '0') {
            continue; // produit non choisi
        }
        $q = is_string($valeur) ? lireEntier($valeur) : null;
        if ($q === null) {
            $erreur = 'Chaque quantité doit être un entier positif.';
            break;
        }
        if ($q > 0) {
            $quantites[(int) $id] = $q;
        }
    }
    if ($erreur === '') {
        try {
            $venteId = enregistrerVente($pdo, (int) $_SESSION['user_id'], $quantites);
            header("Location: ticket.php?id=$venteId");
            exit;
        } catch (DomainException $ex) {
            $erreur = $ex->getMessage();
        }
    }
}
$produits = $pdo->query('SELECT id, nom, prix, quantite_stock FROM produits WHERE disponible = 1 ORDER BY nom')->fetchAll();

$titre = 'Nouvelle vente';
require '../includes/header.php';
?>
<?php if ($erreur): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>
<p>Saisissez une quantité pour ajouter un produit ; videz la case pour le retirer.</p>
<form method="post">
  <input type="hidden" name="csrf" value="<?= jetonCsrf() ?>">
  <div class="defile"><table>
    <tr><th>Produit</th><th>Prix</th><th>En stock</th><th>Quantité</th></tr>
    <?php foreach ($produits as $p): ?>
    <tr>
      <td><?= e($p['nom']) ?></td>
      <td><?= formaterPrix($p['prix']) ?></td>
      <td><?= (int) $p['quantite_stock'] ?></td>
      <td><input type="number" min="0" max="<?= (int) $p['quantite_stock'] ?>" name="qte[<?= $p['id'] ?>]"
        data-prix="<?= e($p['prix']) ?>" aria-label="Quantité de <?= e($p['nom']) ?>"
        value="<?= e(is_string($saisie[$p['id']] ?? null) ? $saisie[$p['id']] : '') ?>"
        <?= $p['quantite_stock'] == 0 ? 'disabled' : '' ?>></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <p><strong>Total : <span id="total">0,00</span> HTG</strong></p>
  <button>Valider la vente</button>
</form>
<script>
const champs = document.querySelectorAll('[data-prix]');
function majTotal() {
  let total = 0;
  champs.forEach(c => total += c.dataset.prix * (c.value || 0));
  document.getElementById('total').textContent = total.toFixed(2).replace('.', ',');
}
champs.forEach(c => c.addEventListener('input', majTotal));
majTotal();
</script>
<?php require '../includes/footer.php'; ?>
