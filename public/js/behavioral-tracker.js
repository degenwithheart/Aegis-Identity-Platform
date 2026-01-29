/**
 * Tracks user behavior to distinguish humans from bots
 */
(function() {
    'use strict';
    
    // Behavioral data store
    const behavioral = {
        mouseMovements: [],
        keyPresses: [],
        scrollEvents: [],
        clicks: [],
        touchEvents: [],
        focusEvents: [],
        startTime: Date.now(),
        pageLoadTime: 0
    };

    // Track page load performance
    window.addEventListener('load', function() {
        behavioral.pageLoadTime = Date.now() - behavioral.startTime;
    });

    // Track mouse movements with throttling
    let lastMouseMove = 0;
    document.addEventListener('mousemove', function(e) {
        const now = Date.now();
        if (now - lastMouseMove > 50) { // Throttle to every 50ms
            behavioral.mouseMovements.push({
                x: e.clientX,
                y: e.clientY,
                time: now,
                movementX: e.movementX || 0,
                movementY: e.movementY || 0
            });
            lastMouseMove = now;
            
            // Keep only last 100 movements
            if (behavioral.mouseMovements.length > 100) {
                behavioral.mouseMovements.shift();
            }
        }
    });

    // Track key presses for typing patterns
    let lastKeyPress = 0;
    let keyDownTime = {};
    
    document.addEventListener('keydown', function(e) {
        keyDownTime[e.key] = Date.now();
    });
    
    document.addEventListener('keyup', function(e) {
        const now = Date.now();
        const pressDuration = now - (keyDownTime[e.key] || now);
        const timeSinceLast = now - lastKeyPress;
        
        if (lastKeyPress > 0) {
            behavioral.keyPresses.push({
                interval: timeSinceLast,
                duration: pressDuration,
                key: e.key.length === 1 ? 'char' : e.key, // Don't log actual keys
                time: now
            });
        }
        
        lastKeyPress = now;
        delete keyDownTime[e.key];
        
        // Keep only last 50 key presses
        if (behavioral.keyPresses.length > 50) {
            behavioral.keyPresses.shift();
        }
    });

    // Track scroll behavior
    let lastScroll = 0;
    let scrollDirection = null;
    
    window.addEventListener('scroll', function() {
        const now = Date.now();
        if (now - lastScroll > 100) {
            const currentScroll = window.scrollY;
            const newDirection = currentScroll > (behavioral.scrollEvents[behavioral.scrollEvents.length - 1]?.position || 0) ? 'down' : 'up';
            
            behavioral.scrollEvents.push({
                position: currentScroll,
                direction: newDirection,
                time: now,
                speed: lastScroll > 0 ? (now - lastScroll) : 0
            });
            
            scrollDirection = newDirection;
            lastScroll = now;
            
            // Keep only last 30 scroll events
            if (behavioral.scrollEvents.length > 30) {
                behavioral.scrollEvents.shift();
            }
        }
    });

    // Track clicks with detailed information
    document.addEventListener('click', function(e) {
        behavioral.clicks.push({
            x: e.clientX,
            y: e.clientY,
            time: Date.now(),
            target: e.target.tagName,
            button: e.button
        });
        
        // Keep only last 20 clicks
        if (behavioral.clicks.length > 20) {
            behavioral.clicks.shift();
        }
    });

    // Track touch events (mobile detection)
    document.addEventListener('touchstart', function(e) {
        behavioral.touchEvents.push({
            touches: e.touches.length,
            time: Date.now()
        });
    });

    // Track focus/blur events
    window.addEventListener('focus', function() {
        behavioral.focusEvents.push({ type: 'focus', time: Date.now() });
    });
    
    window.addEventListener('blur', function() {
        behavioral.focusEvents.push({ type: 'blur', time: Date.now() });
    });

    // Calculate mouse entropy (randomness)
    function calculateMouseEntropy() {
        if (behavioral.mouseMovements.length < 10) return 0;
        
        let entropy = 0;
        let totalDistance = 0;
        
        for (let i = 1; i < behavioral.mouseMovements.length; i++) {
            const curr = behavioral.mouseMovements[i];
            const prev = behavioral.mouseMovements[i - 1];
            
            const dx = curr.x - prev.x;
            const dy = curr.y - prev.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            
            totalDistance += distance;
            
            // Calculate angle changes (human movements are not perfectly straight)
            if (i > 1) {
                const prevDx = prev.x - behavioral.mouseMovements[i - 2].x;
                const prevDy = prev.y - behavioral.mouseMovements[i - 2].y;
                const angle = Math.atan2(dy, dx) - Math.atan2(prevDy, prevDx);
                entropy += Math.abs(angle);
            }
        }
        
        return {
            avgDistance: totalDistance / behavioral.mouseMovements.length,
            totalEntropy: entropy,
            movements: behavioral.mouseMovements.length
        };
    }

    // Analyze typing pattern
    function analyzeTypingPattern() {
        if (behavioral.keyPresses.length < 5) {
            return { avgSpeed: 0, variance: 0, consistency: 0 };
        }
        
        const intervals = behavioral.keyPresses.map(k => k.interval);
        const durations = behavioral.keyPresses.map(k => k.duration);
        
        const avgInterval = intervals.reduce((a, b) => a + b, 0) / intervals.length;
        const avgDuration = durations.reduce((a, b) => a + b, 0) / durations.length;
        
        // Calculate variance (higher = more human-like)
        const intervalVariance = intervals.reduce((sum, val) => 
            sum + Math.pow(val - avgInterval, 2), 0) / intervals.length;
        
        // Calculate consistency score (lower = more human-like)
        const consistency = Math.sqrt(intervalVariance) / avgInterval;
        
        return {
            avgSpeed: avgInterval,
            avgDuration: avgDuration,
            variance: intervalVariance,
            consistency: consistency,
            samples: behavioral.keyPresses.length
        };
    }

    // Calculate human score (0-100)
    function calculateHumanScore() {
        let score = 0;
        let reasons = [];
        
        // Mouse movement analysis (30 points max)
        if (behavioral.mouseMovements.length > 10) {
            score += 10;
            reasons.push('Mouse movement detected');
            
            const entropy = calculateMouseEntropy();
            if (entropy.avgDistance > 5 && entropy.avgDistance < 500) {
                score += 10;
                reasons.push('Natural mouse movement speed');
            }
            if (entropy.totalEntropy > 1) {
                score += 10;
                reasons.push('Natural mouse path variance');
            }
        }
        
        // Keyboard analysis (25 points max)
        if (behavioral.keyPresses.length > 5) {
            const pattern = analyzeTypingPattern();
            
            if (pattern.variance > 100) {
                score += 10;
                reasons.push('Human-like typing variance');
            }
            if (pattern.avgSpeed > 50 && pattern.avgSpeed < 500) {
                score += 10;
                reasons.push('Natural typing speed');
            }
            if (pattern.consistency > 0.2) {
                score += 5;
                reasons.push('Inconsistent typing (human-like)');
            }
        }
        
        // Scroll behavior (15 points max)
        if (behavioral.scrollEvents.length > 3) {
            score += 10;
            reasons.push('Scroll interaction detected');
            
            // Check for varied scroll speeds (human-like)
            const speeds = behavioral.scrollEvents.map(s => s.speed);
            const avgSpeed = speeds.reduce((a, b) => a + b, 0) / speeds.length;
            const speedVariance = speeds.reduce((sum, val) => 
                sum + Math.pow(val - avgSpeed, 2), 0) / speeds.length;
            
            if (speedVariance > 100) {
                score += 5;
                reasons.push('Varied scroll speed');
            }
        }
        
        // Click behavior (15 points max)
        if (behavioral.clicks.length > 2) {
            score += 10;
            reasons.push('Click interaction detected');
            
            // Check if clicks are on different elements
            const uniqueTargets = new Set(behavioral.clicks.map(c => c.target));
            if (uniqueTargets.size > 2) {
                score += 5;
                reasons.push('Multiple interaction targets');
            }
        }
        
        // Time on page (10 points max)
        const timeOnPage = (Date.now() - behavioral.startTime) / 1000;
        if (timeOnPage > 3) {
            score += 5;
            reasons.push('Reasonable time on page');
        }
        if (timeOnPage > 10) {
            score += 5;
            reasons.push('Extended engagement');
        }
        
        // Touch events (mobile bonus - 5 points)
        if (behavioral.touchEvents.length > 0) {
            score += 5;
            reasons.push('Mobile touch detected');
        }
        
        return {
            score: Math.min(100, score),
            reasons: reasons,
            confidence: score >= 70 ? 'high' : score >= 40 ? 'medium' : 'low'
        };
    }

    // Generate complete behavioral fingerprint
    window.getBehavioralFingerprint = function() {
        const mouseEntropy = calculateMouseEntropy();
        const typingPattern = analyzeTypingPattern();
        const humanScore = calculateHumanScore();
        
        return {
            timestamp: Date.now(),
            sessionDuration: Date.now() - behavioral.startTime,
            pageLoadTime: behavioral.pageLoadTime,
            mouseEntropy: mouseEntropy,
            typingPattern: typingPattern,
            humanScore: humanScore,
            interactions: {
                mouseMovements: behavioral.mouseMovements.length,
                keyPresses: behavioral.keyPresses.length,
                scrolls: behavioral.scrollEvents.length,
                clicks: behavioral.clicks.length,
                touches: behavioral.touchEvents.length,
                focusChanges: behavioral.focusEvents.length
            },
            deviceInfo: {
                isMobile: 'ontouchstart' in window || navigator.maxTouchPoints > 0,
                hasTouch: behavioral.touchEvents.length > 0
            }
        };
    };

    // Send behavioral data to server (AJAX)
    function sendBehavioralData() {
        const fingerprint = window.getBehavioralFingerprint();
        
        // Only send if there's meaningful interaction
        if (fingerprint.interactions.mouseMovements > 5 || 
            fingerprint.interactions.keyPresses > 3) {
            
            fetch('/api/behavioral-tracking', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(fingerprint)
            }).catch(function(error) {
                console.warn('Failed to send behavioral data:', error);
            });
        }
    }

    // Auto-send behavioral data every 30 seconds
    setInterval(sendBehavioralData, 30000);

    // Send data before page unload
    window.addEventListener('beforeunload', function() {
        sendBehavioralData();
    });

    // Mark JavaScript as enabled
    document.cookie = 'js_verified=1; path=/; max-age=31536000; SameSite=Strict';

    console.log('Fortress Behavioral Tracker initialized');

})();
