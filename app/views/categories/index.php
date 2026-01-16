<div class="flex items-center justify-between">
  <div>
    <h1 class="text-2xl font-semibold">Categories</h1>
    <p class="mt-1 text-slate-400 text-sm">Gérer vos catégories income/expense</p>
  </div>

  <a href="?url=category/create"
     class="rounded-xl bg-emerald-500/10 text-emerald-200 ring-1 ring-emerald-500/25 px-4 py-2 text-sm hover:bg-emerald-500/15">
    + New Category
  </a>
</div>

<div class="mt-6 grid gap-4 md:grid-cols-2">
  <?php if (empty($categories)): ?>
    <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5 text-slate-400">
      Aucune catégorie pour le moment.
    </div>
  <?php else: ?>
    <?php foreach ($categories as $c): ?>
      <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5 flex items-center justify-between">
        <div>
          <p class="font-semibold"><?= htmlspecialchars($c->getName()) ?></p>
          <p class="text-xs text-slate-400 mt-1">Type: <?= htmlspecialchars($c->getType()) ?></p>
        </div>

        <div class="flex gap-2">
          <a href="?url=category/edit&id=<?= (int)$c->getId() ?>"
             class="px-3 py-1.5 text-xs rounded-lg bg-white/5 hover:bg-white/10 ring-1 ring-white/10">
            Edit
          </a>
          <a href="?url=category/delete&id=<?= (int)$c->getId() ?>"
             onclick="return confirm('Supprimer ?')"
             class="px-3 py-1.5 text-xs rounded-lg bg-rose-500/10 text-rose-200 hover:bg-rose-500/15 ring-1 ring-rose-500/20">
            Delete
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
