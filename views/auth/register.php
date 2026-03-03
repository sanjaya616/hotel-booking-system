<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="auth-container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; background: var(--cream);">
    <div class="auth-card" style="background: white; padding: 3rem; max-width: 500px; width: 100%; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 2rem; text-align: center;">Create Account</h2>
        <?php if (!empty($errors)): ?>
            <div style="background: #fee; color: #c00; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem;">
                <?php foreach ($errors as $err): ?>
                    <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="/granbell-system/public/auth/register">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label for="first_name" style="display: block; margin-bottom: 0.5rem;">First Name</label>
                    <input type="text" name="first_name" id="first_name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div>
                    <label for="last_name" style="display: block; margin-bottom: 0.5rem;">Last Name</label>
                    <input type="text" name="last_name" id="last_name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                </div>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem;">Email</label>
                <input type="email" name="email" id="email" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem;">Password</label>
                <input type="password" name="password" id="password" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label for="phone" style="display: block; margin-bottom: 0.5rem;">Phone (optional)</label>
                <input type="text" name="phone" id="phone" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label for="country" style="display: block; margin-bottom: 0.5rem;">Country (optional)</label>
                <input type="text" name="country" id="country" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <button type="submit" style="width: 100%; background: var(--terracotta); color: white; border: none; padding: 0.9rem; font-size: 1rem; border-radius: 4px; cursor: pointer;">Register</button>
        </form>
        <p style="text-align: center; margin-top: 2rem;">
            Already have an account? <a href="/granbell-system/public/auth/login" style="color: var(--terracotta);">Sign In</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>