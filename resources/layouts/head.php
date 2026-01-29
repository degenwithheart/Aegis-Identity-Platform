<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Aegis Identity Platform' ?></title>
    
    <!-- Security Headers -->
    <meta http-equiv="X-Frame-Options" content="DENY">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    
    <!-- Styles -->
    <link rel="stylesheet" href="/css/enterprise.css">
    
    <!-- CRITICAL: Load fingerprint FIRST (must execute before any tracking) -->
    <script src="/js/fingerprint.js"></script>
    
    <!-- THEN load behavioral tracker -->
    <script src="/js/behavioral-tracker.js"></script>
</head>
<body>
