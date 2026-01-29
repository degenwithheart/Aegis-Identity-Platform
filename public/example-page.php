<?php
/**
 * EXAMPLE PAGE - Shows how to integrate all AI defense features
 */
require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\AIDefense\Honeypot;

$honeypot = new Honeypot();
?>

<?php include __DIR__ . '/../resources/layouts/head.php'; ?>

<div class="enterprise-container">
    <div class="glass-panel">
        <h1>Aegis Identity Platform - AI Protected</h1>
        <p>This page demonstrates all AI defense features in action.</p>
        
        <h2>Registration Form (with AI Defense)</h2>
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
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <!-- HONEYPOT FIELDS (invisible to humans, visible to bots) -->
            <?= $honeypot->generateFields() ?>
            
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <button type="submit" class="btn-enterprise">Register (AI Protected)</button>
        </form>
        
        <div class="security-badge">
            🛡️ Protected by 6 AI Defense Systems
        </div>
    </div>
</div>

<?php include __DIR__ . '/../resources/layouts/footer.php'; ?>
