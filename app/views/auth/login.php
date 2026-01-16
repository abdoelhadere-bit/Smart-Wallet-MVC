<div class="mx-auto max-w-md">
  <div class="rounded-3xl bg-white/5 ring-1 ring-white/10 p-6 md:p-8">
    <div class="flex items-center gap-3">
      <div class="h-11 w-11 rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/25 flex items-center justify-center">
        <span class="text-emerald-200 font-bold">SW</span>
      </div>
      <div>
        <h1 class="text-xl font-semibold">Welcome back</h1>
        <p class="text-sm text-slate-400">Login to continue</p>
      </div>
    </div>

    <?php if (!empty($error)): ?>
      <div class="mt-5 rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/25 px-4 py-3 text-sm text-rose-200">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="?url=auth/login" class="mt-6 space-y-4">
      <div>
        <label class="text-sm text-slate-300">Email</label>
        <input
          type="email"
          name="email"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-emerald-500/40"
          placeholder="you@example.com"
        />
      </div>

      <div>
        <label class="text-sm text-slate-300">Password</label>
        <input
          type="password"
          name="password"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-emerald-500/40"
          placeholder="••••••••"
        />
      </div>

      <button
        type="submit"
        class="w-full rounded-xl bg-emerald-500/15 text-emerald-200 ring-1 ring-emerald-500/25 px-4 py-3 text-sm font-semibold hover:bg-emerald-500/20">
        Login
      </button>

      <p class="text-center text-sm text-slate-400">
        No account?
        <a class="text-emerald-200 hover:underline" href="?url=auth/showRegister">Create one</a>
      </p>
    </form>
  </div>
</div>
