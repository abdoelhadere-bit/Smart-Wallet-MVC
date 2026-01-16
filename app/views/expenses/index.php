<div class="flex items-center justify-between">
  <div>
    <h1 class="text-2xl font-semibold">Expenses</h1>
    <p class="mt-1 text-sm text-slate-400">All your expense transactions</p>
  </div>
  <a href="?url=expense/create"
     class="rounded-xl bg-rose-500/10 text-rose-200 ring-1 ring-rose-500/25 px-4 py-2 text-sm hover:bg-rose-500/15">
    + Add Expense
  </a>
</div>

<div class="mt-6 grid gap-4 md:grid-cols-2">
  <?php if (empty($expenses)): ?>
    <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5 text-slate-400">
      No expenses recorded.
    </div>
  <?php else: ?>
    <?php foreach ($expenses as $e): ?>
      <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5 flex items-center justify-between">
        <div>
          <p class="font-semibold"><?= htmlspecialchars($e->getLabel()) ?></p>
          <p class="text-xs text-slate-400 mt-1">
            Amount: <?= number_format($e->getAmount(), 2) ?> DH
          </p>
        </div>

        <a href="?url=expense/delete&id=<?= (int)$e->getId() ?>"
           onclick="return confirm('Delete this expense?')"
           class="px-3 py-1.5 text-xs rounded-lg bg-rose-500/10 text-rose-200 hover:bg-rose-500/15 ring-1 ring-rose-500/20">
          Delete
        </a>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
