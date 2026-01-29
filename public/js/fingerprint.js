/**
 * Generate unique browser fingerprints
 */
(function() {
    'use strict';
    
    // Main fingerprint generation function
    window.generateFingerprint = function() {
        const fingerprint = {
            timestamp: Date.now(),
            canvas: getCanvasFingerprint(),
            webgl: getWebGLFingerprint(),
            audio: getAudioFingerprint(),
            screen: getScreenFingerprint(),
            navigator: getNavigatorFingerprint(),
            fonts: getFontFingerprint(),
            timezone: getTimezoneFingerprint(),
            plugins: getPluginFingerprint(),
            storage: getStorageFingerprint(),
            hardware: getHardwareFingerprint()
        };
        
        return fingerprint;
    };

    // Canvas fingerprinting (most reliable)
    function getCanvasFingerprint() {
        try {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            
            canvas.width = 280;
            canvas.height = 60;
            
            // Draw complex pattern
            ctx.textBaseline = 'top';
            ctx.font = '16px "Arial"';
            ctx.textBaseline = 'alphabetic';
            ctx.fillStyle = '#f60';
            ctx.fillRect(125, 1, 62, 20);
            
            ctx.fillStyle = '#069';
            ctx.fillText('FortressFP🔒123', 2, 15);
            
            ctx.fillStyle = 'rgba(102, 204, 0, 0.7)';
            ctx.fillText('FortressFP🔒123', 4, 17);
            
            // Draw shapes
            ctx.beginPath();
            ctx.arc(50, 30, 20, 0, Math.PI * 2, true);
            ctx.closePath();
            ctx.fill();
            
            // Add gradient
            const gradient = ctx.createLinearGradient(0, 0, 280, 0);
            gradient.addColorStop(0, 'red');
            gradient.addColorStop(0.5, 'green');
            gradient.addColorStop(1, 'blue');
            ctx.fillStyle = gradient;
            ctx.fillRect(0, 40, 280, 20);
            
            // Get data URL
            const dataURL = canvas.toDataURL();
            
            // Hash it for storage efficiency
            return hashString(dataURL);
        } catch (e) {
            return 'canvas_error';
        }
    }

    // WebGL fingerprinting
    function getWebGLFingerprint() {
        try {
            const canvas = document.createElement('canvas');
            const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
            
            if (!gl) return 'webgl_unsupported';
            
            const debugInfo = gl.getExtension('WEBGL_debug_renderer_info');
            
            return {
                vendor: gl.getParameter(gl.VENDOR),
                renderer: gl.getParameter(gl.RENDERER),
                version: gl.getParameter(gl.VERSION),
                shadingLanguageVersion: gl.getParameter(gl.SHADING_LANGUAGE_VERSION),
                unmaskedVendor: debugInfo ? gl.getParameter(debugInfo.UNMASKED_VENDOR_WEBGL) : 'unknown',
                unmaskedRenderer: debugInfo ? gl.getParameter(debugInfo.UNMASKED_RENDERER_WEBGL) : 'unknown',
                maxTextureSize: gl.getParameter(gl.MAX_TEXTURE_SIZE),
                maxVertexAttributes: gl.getParameter(gl.MAX_VERTEX_ATTRIBS),
                maxViewportDims: gl.getParameter(gl.MAX_VIEWPORT_DIMS),
                supportedExtensions: gl.getSupportedExtensions()
            };
        } catch (e) {
            return 'webgl_error';
        }
    }

    // Audio context fingerprinting
    function getAudioFingerprint() {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return 'audio_unsupported';
            
            const context = new AudioContext();
            const oscillator = context.createOscillator();
            const analyser = context.createAnalyser();
            const gainNode = context.createGain();
            const scriptProcessor = context.createScriptProcessor(4096, 1, 1);
            
            gainNode.gain.value = 0; // Mute
            
            oscillator.type = 'triangle';
            oscillator.frequency.value = 10000;
            
            oscillator.connect(analyser);
            analyser.connect(scriptProcessor);
            scriptProcessor.connect(gainNode);
            gainNode.connect(context.destination);
            
            oscillator.start(0);
            
            const fingerprint = {
                sampleRate: context.sampleRate,
                state: context.state,
                maxChannelCount: context.destination.maxChannelCount,
                numberOfInputs: scriptProcessor.numberOfInputs,
                numberOfOutputs: scriptProcessor.numberOfOutputs,
                channelCount: scriptProcessor.channelCount
            };
            
            // Cleanup
            oscillator.stop();
            scriptProcessor.disconnect();
            gainNode.disconnect();
            analyser.disconnect();
            context.close();
            
            return fingerprint;
        } catch (e) {
            return 'audio_error';
        }
    }

    // Screen fingerprinting
    function getScreenFingerprint() {
        return {
            width: screen.width,
            height: screen.height,
            availWidth: screen.availWidth,
            availHeight: screen.availHeight,
            colorDepth: screen.colorDepth,
            pixelDepth: screen.pixelDepth,
            orientation: screen.orientation ? screen.orientation.type : 'unknown',
            angle: screen.orientation ? screen.orientation.angle : 0,
            innerWidth: window.innerWidth,
            innerHeight: window.innerHeight,
            outerWidth: window.outerWidth,
            outerHeight: window.outerHeight,
            devicePixelRatio: window.devicePixelRatio || 1
        };
    }

    // Navigator fingerprinting
    function getNavigatorFingerprint() {
        return {
            userAgent: navigator.userAgent,
            language: navigator.language,
            languages: navigator.languages || [],
            platform: navigator.platform,
            hardwareConcurrency: navigator.hardwareConcurrency || 0,
            deviceMemory: navigator.deviceMemory || 0,
            maxTouchPoints: navigator.maxTouchPoints || 0,
            vendor: navigator.vendor,
            vendorSub: navigator.vendorSub,
            product: navigator.product,
            productSub: navigator.productSub,
            cookieEnabled: navigator.cookieEnabled,
            doNotTrack: navigator.doNotTrack,
            onLine: navigator.onLine
        };
    }

    // Font detection fingerprinting
    function getFontFingerprint() {
        const baseFonts = ['monospace', 'sans-serif', 'serif'];
        const testFonts = [
            'Arial', 'Verdana', 'Times New Roman', 'Courier New',
            'Georgia', 'Palatino', 'Garamond', 'Bookman', 'Comic Sans MS',
            'Trebuchet MS', 'Impact', 'Lucida Console'
        ];
        
        const testString = 'mmmmmmmmmmlli';
        const testSize = '72px';
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        
        const baselines = {};
        baseFonts.forEach(baseFont => {
            ctx.font = testSize + ' ' + baseFont;
            baselines[baseFont] = ctx.measureText(testString).width;
        });
        
        const detected = [];
        testFonts.forEach(font => {
            let detected_font = false;
            baseFonts.forEach(baseFont => {
                ctx.font = testSize + ' ' + font + ',' + baseFont;
                const width = ctx.measureText(testString).width;
                if (width !== baselines[baseFont]) {
                    detected_font = true;
                }
            });
            if (detected_font) {
                detected.push(font);
            }
        });
        
        return detected;
    }

    // Timezone fingerprinting
    function getTimezoneFingerprint() {
        const date = new Date();
        return {
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            timezoneOffset: date.getTimezoneOffset(),
            locale: Intl.DateTimeFormat().resolvedOptions().locale,
            calendar: Intl.DateTimeFormat().resolvedOptions().calendar || 'unknown',
            numberingSystem: Intl.DateTimeFormat().resolvedOptions().numberingSystem || 'unknown'
        };
    }

    // Plugin fingerprinting
    function getPluginFingerprint() {
        const plugins = [];
        for (let i = 0; i < navigator.plugins.length; i++) {
            const plugin = navigator.plugins[i];
            plugins.push({
                name: plugin.name,
                description: plugin.description,
                filename: plugin.filename,
                version: plugin.version
            });
        }
        return plugins;
    }

    // Storage fingerprinting
    function getStorageFingerprint() {
        const storage = {
            localStorage: false,
            sessionStorage: false,
            indexedDB: false
        };
        
        try {
            storage.localStorage = !!window.localStorage;
            if (storage.localStorage) {
                localStorage.setItem('test', 'test');
                localStorage.removeItem('test');
            }
        } catch (e) {
            storage.localStorage = false;
        }
        
        try {
            storage.sessionStorage = !!window.sessionStorage;
            if (storage.sessionStorage) {
                sessionStorage.setItem('test', 'test');
                sessionStorage.removeItem('test');
            }
        } catch (e) {
            storage.sessionStorage = false;
        }
        
        try {
            storage.indexedDB = !!window.indexedDB;
        } catch (e) {
            storage.indexedDB = false;
        }
        
        return storage;
    }

    // Hardware fingerprinting
    function getHardwareFingerprint() {
        return {
            cpuClass: navigator.cpuClass || 'unknown',
            oscpu: navigator.oscpu || 'unknown',
            platform: navigator.platform,
            hardwareConcurrency: navigator.hardwareConcurrency || 0,
            deviceMemory: navigator.deviceMemory || 0
        };
    }

    // Simple string hashing function
    function hashString(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            const char = str.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash; // Convert to 32-bit integer
        }
        return Math.abs(hash).toString(36);
    }

    // Generate and store fingerprint on page load
    document.addEventListener('DOMContentLoaded', function() {
        const fingerprint = window.generateFingerprint();
        const hash = hashString(JSON.stringify(fingerprint));
        
        // Store in cookie
        document.cookie = 'fp_hash=' + hash + '; path=/; max-age=31536000; SameSite=Strict';
        
        // Store in session storage
        try {
            sessionStorage.setItem('fingerprint', JSON.stringify(fingerprint));
            sessionStorage.setItem('fingerprint_hash', hash);
        } catch (e) {
            console.warn('Session storage unavailable');
        }
        
        // Send to server
        fetch('/api/fingerprint-register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                hash: hash,
                fingerprint: fingerprint
            })
        }).catch(function(error) {
            console.warn('Failed to register fingerprint:', error);
        });
        
        console.log('Fortress Fingerprint generated:', hash);
    });

    // Export for testing
    window.FortressFingerprint = {
        generate: window.generateFingerprint,
        hash: function(fp) { return hashString(JSON.stringify(fp)); }
    };

})();
