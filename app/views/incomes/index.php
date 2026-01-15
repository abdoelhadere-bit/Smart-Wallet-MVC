<h1>Mes revenus</h1>

<p><a href="?url=income/create">+ Ajouter un revenu</a></p>

<?php if (empty($incomes)): ?>
  <p>Aucun revenu.</p>
<?php else: ?>
  <ul>
    <?php foreach ($incomes as $i): ?>
      <li>
        <?= htmlspecialchars($i->getLabel()) ?> :
        <?= htmlspecialchars((string)$i->getAmount()) ?> DH
        <a href="?url=income/delete&id=<?= (int)$i->getId() ?>"
           onclick="return confirm('Supprimer ?')">Supprimer</a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
