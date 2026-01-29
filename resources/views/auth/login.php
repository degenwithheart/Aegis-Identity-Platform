<?php include __DIR__ . '/../layouts/head.php'; ?>

<div class="enterprise-container">
    <div class="glass-panel" style="max-width: 500px; margin: 4rem auto;">
        <h1>Login to Aegis Identity Platform</h1>
        
        <?php if (isset($_GET['error'])): ?>
            <div style="padding: 1rem; background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success'])): ?>
            <div style="padding: 1rem; background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="/login">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required autofocus>
            </div>
            
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <button type="submit" class="btn-enterprise">Login</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
            Don't have an account? <a href="/register" style="color: var(--brand);">Register here</a>
        </p>
        
        <div class="security-badge">
            🛡️ Protected by AI Defense
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
