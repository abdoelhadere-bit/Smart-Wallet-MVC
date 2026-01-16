<div class="mx-auto max-w-2xl">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold">Edit Category</h1>
      <p class="mt-1 text-sm text-slate-400">Update category information</p>
    </div>
    <a href="?url=category/index" class="text-sm text-slate-300 hover:text-white">← Back</a>
  </div>

  <div class="mt-6 rounded-3xl bg-white/5 ring-1 ring-white/10 p-6 md:p-8">
    <form method="POST" action="?url=category/update" class="grid gap-4">
      <input type="hidden" name="id" value="<?= (int)$category->getId() ?>">

      <div>
        <label class="text-sm text-slate-300">Category name</label>
        <input
          name="name"
          value="<?= htmlspecialchars($category->getName()) ?>"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-sky-500/40"
        />
      </div>

      <div>
        <label class="text-sm text-slate-300">Type</label>
        <select
          name="type"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-sky-500/40"
        >
          <option value="income" <?= $category->getType()==='income'?'selected':'' ?>>Income</option>
          <option value="expense" <?= $category->getType()==='expense'?'selected':'' ?>>Expense</option>
        </select>
      </div>

      <div class="flex justify-end gap-2 pt-2">
        <a href="?url=category/index"
           class="rounded-xl px-4 py-3 text-sm ring-1 ring-white/10 bg-white/5 hover:bg-white/10">
          Cancel
        </a>
        <button type="submit"
          class="rounded-xl px-4 py-3 text-sm font-semibold bg-sky-500/15 text-sky-200 ring-1 ring-sky-500/25 hover:bg-sky-500/20">
          Update Category
        </button>
      </div>
    </form>
  </div>
</div>
