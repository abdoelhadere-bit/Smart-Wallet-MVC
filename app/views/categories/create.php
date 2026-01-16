<div class="mx-auto max-w-2xl">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold">Add Category</h1>
      <p class="mt-1 text-sm text-slate-400">Create a new income or expense category</p>
    </div>
    <a href="?url=category/index" class="text-sm text-slate-300 hover:text-white">← Back</a>
  </div>

  <div class="mt-6 rounded-3xl bg-white/5 ring-1 ring-white/10 p-6 md:p-8">
    <?php if (!empty($error)): ?>
      <div class="mb-5 rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/25 px-4 py-3 text-sm text-rose-200">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="?url=category/store" class="grid gap-4">
      <div>
        <label class="text-sm text-slate-300">Category name</label>
        <input
          name="name"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-emerald-500/40"
          placeholder="Food, Salary..."
        />
      </div>

      <div>
        <label class="text-sm text-slate-300">Type</label>
        <select
          name="type"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-emerald-500/40"
        >
          <option value="income">Income</option>
          <option value="expense">Expense</option>
        </select>
      </div>

      <div class="flex justify-end gap-2 pt-2">
        <a href="?url=category/index"
           class="rounded-xl px-4 py-3 text-sm ring-1 ring-white/10 bg-white/5 hover:bg-white/10">
          Cancel
        </a>
        <button type="submit"
          class="rounded-xl px-4 py-3 text-sm font-semibold bg-emerald-500/15 text-emerald-200 ring-1 ring-emerald-500/25 hover:bg-emerald-500/20">
          Save Category
        </button>
      </div>
    </form>
  </div>
</div>
