<div class="flex items-center justify-between">
  <div>
    <h1 class="text-2xl font-semibold">Incomes</h1>
    <p class="mt-1 text-sm text-slate-400">All your income transactions</p>
  </div>
  <a href="?url=income/create"
     class="rounded-xl bg-emerald-500/10 text-emerald-200 ring-1 ring-emerald-500/25 px-4 py-2 text-sm hover:bg-emerald-500/15">
    + Add Income
  </a>
</div>

<div class="mt-6 grid gap-4 md:grid-cols-2">
  <?php if (empty($incomes)): ?>
    <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5 text-slate-400">
      No incomes recorded.
    </div>
  <?php else: ?>
    <?php foreach ($incomes as $i): ?>
      <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5 flex items-center justify-between">
        <div>
          <p class="font-semibold"><?= htmlspecialchars($i->getLabel()) ?></p>
          <p class="text-xs text-slate-400 mt-1">
            Amount: <?= number_format($i->getAmount(), 2) ?> DH
          </p>
        </div>
        <div class="flex gap-3">
        <a href="?url=income/edit&id=<?= (int)$i->getId() ?>"
           class="px-3 py-1.5 text-xs rounded-lg bg-white/5 hover:bg-white/10 ring-1 ring-white/10">
          Edit
        </a>

        <a href="?url=income/delete&id=<?= (int)$i->getId() ?>"
           onclick="return confirm('Delete this income?')"
           class="px-3 py-1.5 text-xs rounded-lg bg-rose-500/10 text-rose-200 hover:bg-rose-500/15 ring-1 ring-rose-500/20">
          Delete
        </a>
    </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
