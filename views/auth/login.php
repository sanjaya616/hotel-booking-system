<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="auth-container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; background: var(--cream);">
    <div class="auth-card" style="background: white; padding: 3rem; max-width: 400px; width: 100%; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 2rem; text-align: center;">Welcome Back</h2>
        <?php if (!empty($error)): ?>
            <div style="background: #fee; color: #c00; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="/granbell-system/public/auth/login">
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email</label>
                <input type="email" name="email" id="email" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
                <input type="password" name="password" id="password" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <button type="submit" style="width: 100%; background: var(--terracotta); color: white; border: none; padding: 0.9rem; font-size: 1rem; border-radius: 4px; cursor: pointer;">Sign In</button>
        </form>
        <p style="text-align: center; margin-top: 2rem;">
            Don't have an account? <a href="/granbell-system/public/auth/register" style="color: var(--terracotta);">Register</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>