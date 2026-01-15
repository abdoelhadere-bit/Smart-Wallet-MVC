<h1>Ajouter une catégorie</h1>

<?php if (!empty($error)): ?>
  <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="?url=category/store">
  <label>Nom</label><br>
  <input name="name" placeholder="ex: Food"><br><br>

  <label>Type</label><br>
    <select name="type" required>
      <option value="income">Income</option>
      <option value="expense">Expense</option>
    </select><br><br>

  <button type="submit">Enregistrer</button>
</form>

<p><a href="?url=category/index">← Retour</a></p>
