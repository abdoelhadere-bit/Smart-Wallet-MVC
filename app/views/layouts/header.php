<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Smart Wallet MVC</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100">
  <!-- Navbar -->
  <nav class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/70 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
      <a href="?url=dashboard/index" class="flex items-center gap-2">
        <div class="h-9 w-9 rounded-xl bg-emerald-500/15 ring-1 ring-emerald-500/30 flex items-center justify-center">
          <span class="text-emerald-300 font-bold">₿</span>
        </div>
        <div>
          <p class="text-sm font-semibold leading-4">Smart Wallet</p>
          <p class="text-xs text-slate-400">MVC • PostgreSQL</p>
        </div>
      </a>

      <div class="flex items-center gap-2">
        <a href="?url=dashboard/index" class="px-3 py-2 text-sm rounded-lg hover:bg-white/5">Dashboard</a>
        <a href="?url=income/index" class="px-3 py-2 text-sm rounded-lg hover:bg-white/5">Incomes</a>
        <a href="?url=expense/index" class="px-3 py-2 text-sm rounded-lg hover:bg-white/5">Expenses</a>
        <a href="?url=category/index" class="px-3 py-2 text-sm rounded-lg hover:bg-white/5">Categories</a>

        <?php if (!empty($_SESSION['user_id'])): ?>
          <a href="?url=auth/logout"
             class="ml-2 px-3 py-2 text-sm rounded-lg bg-rose-500/10 text-rose-200 ring-1 ring-rose-500/30 hover:bg-rose-500/15">
            Logout
          </a>
        <?php else: ?>
          <a href="?url=auth/showLogin"
             class="ml-2 px-3 py-2 text-sm rounded-lg bg-emerald-500/10 text-emerald-200 ring-1 ring-emerald-500/30 hover:bg-emerald-500/15">
            Login
          </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Main wrapper -->
  <main class="mx-auto max-w-6xl px-4 py-8">
