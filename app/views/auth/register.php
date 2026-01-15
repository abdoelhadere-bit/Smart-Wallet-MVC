<h1>Register</h1>

<?php if (!empty($error)): ?>
  <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="?url=auth/register">
  <label>Name</label><br>
  <input name="name" required><br><br>

  <label>Email</label><br>
  <input type="email" name="email" required><br><br>

  <label>Password</label><br>
  <input type="password" name="password" required><br><br>

  <button type="submit">Register</button>
</form>

<p><a href="?url=auth/showLogin">J'ai déjà un compte</a></p>
