<h1>Ajouter une catégorie</h1>

<?php if (!empty($error)): ?>
  <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="?url=category/store">
  <label>Nom</label><br>
  <input name="name" placeholder="ex: Food"><br><br>

  <button type="submit">Enregistrer</button>
</form>

<p><a href="?url=category/index">← Retour</a></p>
