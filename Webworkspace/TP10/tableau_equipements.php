<div class="table-conteneur">
<table>
    <thead>
        <tr><th>ID</th><th>Nom</th><th>Catégorie</th><th>ID salle</th><th>Action</th></tr>
    </thead>
    <tbody>
    <!-- 4. Parcourir le résultat et générer les lignes HTML. -->
    <?php foreach ($equipements as $equipement): ?>
        <tr>
            <td><?= h($equipement['id_equipement']) ?></td>
            <td><?= h($equipement['nom_equipement']) ?></td>
            <td><?= h($equipement['categorie']) ?></td>
            <td><?= h($equipement['id_salle']) ?></td>
            <td><a href="modifier.php?id=<?= h($equipement['id_equipement']) ?>">Modifier</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$equipements): ?>
        <tr><td colspan="5">Aucun équipement trouvé.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
