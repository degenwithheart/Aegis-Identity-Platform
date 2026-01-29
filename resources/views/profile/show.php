<?php include __DIR__ . '/../layouts/head.php'; ?>

<div class="enterprise-container">
    <div class="glass-panel" style="max-width: 800px; margin: 2rem auto;">
        <h1>My Profile</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div style="padding: 1rem; background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; border-radius: 0.5rem; margin-bottom: 1rem;">
                Profile updated successfully!
            </div>
        <?php endif; ?>
        
        <form method="POST" action="/profile/update">
            <div class="input-group">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" required>
            </div>
            
            <div class="input-group">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>" required>
            </div>
            
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
            </div>
            
            <div class="input-group">
                <label>Trust Score</label>
                <input type="text" class="form-control" value="<?= $user['trust_score'] ?? 50 ?>/100" disabled>
            </div>
            
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <button type="submit" class="btn-enterprise">Update Profile</button>
        </form>
        
        <div style="margin-top: 2rem;">
            <a href="/dashboard" style="color: var(--brand);">← Back to Dashboard</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
