    <!-- Additional Scripts -->
    <script>
        // Verify JS execution
        document.cookie = 'js_verified=1; path=/; SameSite=Strict';
        
        // Log fingerprint hash for debugging (remove in production)
        if (window.FortressFingerprint) {
            console.log('Fingerprint loaded successfully');
        }
        
        // Log behavioral tracker status
        if (window.getBehavioralFingerprint) {
            console.log('Behavioral tracker loaded successfully');
        }
    </script>
</body>
</html>
