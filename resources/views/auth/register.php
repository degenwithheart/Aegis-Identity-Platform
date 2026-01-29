<?php include __DIR__ . '/../layouts/head.php'; ?>

<div class="enterprise-container">
    <div class="glass-panel" style="max-width: 600px; margin: 4rem auto;">
        <h1>Create Account</h1>
        
        <?php if (isset($_GET['error'])): ?>
            <div style="padding: 1rem; background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="/register">
            <div class="input-group">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            
            <div class="input-group">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="input-group">
                <label>Password (min 12 characters)</label>
                <input type="password" name="password" class="form-control" required minlength="12">
            </div>
            
            <!-- Honeypot Fields -->
            <?= $honeypot ?? '' ?>
            
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <button type="submit" class="btn-enterprise">Create Account</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
            Already have an account? <a href="/login" style="color: var(--brand);">Login here</a>
        </p>
        
        <div class="security-badge">
            🛡️ AI-Resistant Registration
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
