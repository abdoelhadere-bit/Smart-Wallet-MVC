<div class="mx-auto max-w-2xl">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold">Add Income</h1>
      <p class="mt-1 text-sm text-slate-400">Create a new income entry</p>
    </div>
    <a href="?url=income/index" class="text-sm text-slate-300 hover:text-white">← Back</a>
  </div>

  <div class="mt-6 rounded-3xl bg-white/5 ring-1 ring-white/10 p-6 md:p-8">
    <?php if (!empty($error)): ?>
      <div class="mb-5 rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/25 px-4 py-3 text-sm text-rose-200">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="?url=income/store" class="grid gap-4 md:grid-cols-2">
      <div class="md:col-span-2">
        <label class="text-sm text-slate-300">Category (Income)</label>
        <select
          name="category_id"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-emerald-500/40"
        >
          <?php if (empty($categories)): ?>
            <option value="">No income categories</option>
          <?php else: ?>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int)$c->getId() ?>"><?= htmlspecialchars($c->getName()) ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
        <p class="mt-2 text-xs text-slate-500">Create income categories from Categories page.</p>
      </div>

      <div>
        <label class="text-sm text-slate-300">Amount</label>
        <input
          type="number"
          step="0.01"
          name="amount"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-emerald-500/40"
          placeholder="0.00"
        />
      </div>

      <div>
        <label class="text-sm text-slate-300">Label</label>
        <input
          name="label"
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-emerald-500/40"
          placeholder="Salary, bonus..."
        />
      </div>

      <div class="md:col-span-2 flex items-center justify-end gap-2 pt-2">
        <a href="?url=income/index"
           class="rounded-xl px-4 py-3 text-sm ring-1 ring-white/10 bg-white/5 hover:bg-white/10">
          Cancel
        </a>
        <button type="submit"
          class="rounded-xl px-4 py-3 text-sm font-semibold bg-emerald-500/15 text-emerald-200 ring-1 ring-emerald-500/25 hover:bg-emerald-500/20">
          Save Income
        </button>
      </div>
    </form>
  </div>
</div>
