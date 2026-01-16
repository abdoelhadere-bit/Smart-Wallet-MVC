<h1>Ajouter une dépense</h1>

<?php if (!empty($error)): ?>
  <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="?url=expense/store">
  <label>Catégorie</label><br>
  <select name="category_id" required>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int)$c->getId() ?>">
        <?= htmlspecialchars($c->getName()) ?>
      </option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Montant</label><br>
  <input type="number" step="0.01" name="amount" required><br><br>

  <label>Label</label><br>
  <input name="label"><br><br>

  <button type="submit">Enregistrer</button>
</form>
