<?php include __DIR__ . '/../layouts/head.php'; ?>

<div class="enterprise-container">
    <div class="glass-panel">
        <h1>Dashboard</h1>
        <p>Welcome back, <?= htmlspecialchars($_SESSION['user_full_name'] ?? 'User') ?>!</p>
        
        <div class="admin-grid" style="margin-top: 2rem;">
            <div class="glass-panel">
                <h3>Total Users</h3>
                <p style="font-size: 2rem; font-weight: 700; color: var(--brand);">
                    <?= $stats['total_users'] ?? 0 ?>
                </p>
            </div>
            
            <div class="glass-panel">
                <h3>Session Duration</h3>
                <p style="font-size: 2rem; font-weight: 700; color: var(--success);">
                    <?= gmdate("H:i:s", $stats['session_duration'] ?? 0) ?>
                </p>
            </div>
            
            <div class="glass-panel">
                <h3>Trust Score</h3>
                <p style="font-size: 2rem; font-weight: 700; color: var(--brand);">
                    <?= $stats['trust_score'] ?? 50 ?>/100
                </p>
            </div>
        </div>
        
        <div style="margin-top: 2rem;">
            <a href="/profile" class="btn-enterprise" style="width: auto; display: inline-block;">View Profile</a>
            <a href="/logout" class="btn-enterprise" style="width: auto; display: inline-block; background: var(--danger);">Logout</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
