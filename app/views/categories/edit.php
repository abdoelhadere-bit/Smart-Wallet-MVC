<h1>Modifier catégorie</h1>

<?php if (!empty($error)): ?>
  <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="?url=category/update">
  <input type="hidden" name="id" value="<?= (int)$category->getId() ?>">

  <label>Nom</label><br>
  <input name="name" value="<?= htmlspecialchars($category->getName()) ?>"><br><br>
  <select name="type" required>
      <option value="income" <?= $category->getType()==='income'?'selected':'' ?>>Income</option>
      <option value="expense" <?= $category->getType()==='expense'?'selected':'' ?>>Expense</option>
  </select>

  <button type="submit">Mettre à jour</button>
</form>

<p><a href="?url=category/index">← Retour</a></p>
