<div class="mx-auto max-w-md">
  <div class="rounded-3xl bg-white/5 ring-1 ring-white/10 p-6 md:p-8">
    <div class="flex items-center gap-3">
      <div class="h-11 w-11 rounded-2xl bg-sky-500/10 ring-1 ring-sky-500/25 flex items-center justify-center">
        <span class="text-sky-200 font-bold">+</span>
      </div>
      <div>
        <h1 class="text-xl font-semibold">Create account</h1>
        <p class="text-sm text-slate-400">Start tracking your money</p>
      </div>
    </div>

    <?php if (!empty($error)): ?>
      <div class="mt-5 rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/25 px-4 py-3 text-sm text-rose-200">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="?url=auth/register" class="mt-6 space-y-4">
      <div>
        <label class="text-sm text-slate-300">Name</label>
        <input
          name="name"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-sky-500/40"
          placeholder="Your name"
        />
      </div>

      <div>
        <label class="text-sm text-slate-300">Email</label>
        <input
          type="email"
          name="email"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-sky-500/40"
          placeholder="you@example.com"
        />
      </div>

      <div>
        <label class="text-sm text-slate-300">Password</label>
        <input
          type="password"
          name="password"
          required
          class="mt-2 w-full rounded-xl bg-slate-950/40 ring-1 ring-white/10 px-4 py-3 text-sm outline-none focus:ring-sky-500/40"
          placeholder="••••••••"
        />
        <p class="mt-2 text-xs text-slate-500">Use a strong password.</p>
      </div>

      <button
        type="submit"
        class="w-full rounded-xl bg-sky-500/15 text-sky-200 ring-1 ring-sky-500/25 px-4 py-3 text-sm font-semibold hover:bg-sky-500/20">
        Register
      </button>

      <p class="text-center text-sm text-slate-400">
        Already have an account?
        <a class="text-sky-200 hover:underline" href="?url=auth/showLogin">Login</a>
      </p>
    </form>
  </div>
</div>
