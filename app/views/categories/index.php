<h1>Mes catégories</h1>

<p><a href="?url=category/create">+ Ajouter une catégorie</a></p>

<?php if (empty($categories)): ?>
  <p>Aucune catégorie pour le moment.</p>
<?php else: ?>
  <ul>
  <?php foreach ($categories as $c): ?>
    <li>
      <?= htmlspecialchars($c->getName()) ?>

      <a href="?url=category/edit&id=<?= (int)$c->getId() ?>">Modifier</a>

      <a href="?url=category/delete&id=<?= (int)$c->getId() ?>"
         onclick="return confirm('Supprimer ?')">Supprimer</a>
    </li>
  <?php endforeach; ?>
</ul>

<?php endif; ?>
