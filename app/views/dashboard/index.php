<h1 class="text-2xl font-semibold">Dashboard</h1>
<p class="mt-1 text-slate-400">Résumé de vos finances</p>

<div class="mt-6 grid gap-4 md:grid-cols-3">
  <!-- Income Card -->
  <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5">
    <p class="text-sm text-slate-400">Total Incomes</p>
    <p class="mt-2 text-3xl font-semibold text-emerald-200">
      <?= htmlspecialchars(number_format((float)$totalIncomes, 2)) ?> DH
    </p>
    <div class="mt-4 h-1.5 w-full rounded-full bg-white/5">
      <div class="h-1.5 w-2/3 rounded-full bg-emerald-400/50"></div>
    </div>
  </div>

  <!-- Expense Card -->
  <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5">
    <p class="text-sm text-slate-400">Total Expenses</p>
    <p class="mt-2 text-3xl font-semibold text-rose-200">
      <?= htmlspecialchars(number_format((float)$totalExpenses, 2)) ?> DH
    </p>
    <div class="mt-4 h-1.5 w-full rounded-full bg-white/5">
      <div class="h-1.5 w-1/2 rounded-full bg-rose-400/50"></div>
    </div>
  </div>

  <!-- Balance Card -->
  <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5">
    <p class="text-sm text-slate-400">Balance</p>
    <p class="mt-2 text-3xl font-semibold text-sky-200">
      <?= htmlspecialchars(number_format((float)$balance, 2)) ?> DH
    </p>
    <p class="mt-2 text-xs text-slate-400">
      Revenus - Dépenses
    </p>
  </div>
</div>

<div class="mt-6 grid gap-4 md:grid-cols-2">
  <a href="?url=income/create" class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 p-5 hover:bg-emerald-500/15">
    <p class="text-sm text-emerald-200 font-semibold">+ Ajouter un revenu</p>
    <p class="mt-1 text-xs text-slate-400">Enregistrer un nouveau income</p>
  </a>

  <a href="?url=expense/create" class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 p-5 hover:bg-rose-500/15">
    <p class="text-sm text-rose-200 font-semibold">+ Ajouter une dépense</p>
    <p class="mt-1 text-xs text-slate-400">Enregistrer un nouvel expense</p>
  </a>
</div>
