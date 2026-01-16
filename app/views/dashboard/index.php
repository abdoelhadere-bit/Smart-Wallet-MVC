<h1><?= htmlspecialchars($title) ?></h1>

<ul>
  <li>Total revenus : <?= htmlspecialchars(number_format((float)$totalIncomes, 2)) ?> DH</li>
  <li>Total dépenses : <?= htmlspecialchars(number_format((float)$totalExpenses, 2)) ?> DH</li>
  <li>Solde : <?= htmlspecialchars(number_format((float)$balance, 2)) ?> DH</li>
</ul>

<p>
  <a href="?url=income/index">Revenus</a> |
  <a href="?url=expense/index">Dépenses</a> |
  <a href="?url=category/index">Catégories</a> |
  <a href="?url=auth/logout">Logout</a>
</p>
