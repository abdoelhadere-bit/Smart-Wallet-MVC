<h1>Mes dépenses</h1>

<p><a href="?url=expense/create">+ Ajouter une dépense</a></p>

<?php if (empty($expenses)): ?>
  <p>Aucune dépense.</p>
<?php else: ?>
  <ul>
    <?php foreach ($expenses as $e): ?>
      <li>
        <?= htmlspecialchars($e->getLabel()) ?> :
        <?= htmlspecialchars((string)$e->getAmount()) ?> DH
        <a href="?url=expense/delete&id=<?= (int)$e->getId() ?>"
           onclick="return confirm('Supprimer ?')">Supprimer</a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
