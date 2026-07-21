<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IAA Smart Campus Navigation - Institute of Accountancy Arusha</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        #map {
            height: 100vh;
            width: 100%;
            z-index: 1;
        }
        
        /* Glassmorphism base styles */
        .glass {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }
        
        .glass-dark {
            background: rgba(30, 64, 124, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }
        
        .search-container {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
            width: 350px;
            padding: 20px;
            border-radius: 15px;
            color: #1e40af;
        }
        
        .navigation-info {
            position: absolute;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
            width: 350px;
            padding: 20px;
            border-radius: 15px;
            color: #1e40af;
            display: none;
        }
        
        .control-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .voice-btn {
            background: rgba(30, 64, 124, 0.8);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            transition: all 0.3s;
        }
        
        .voice-btn:hover {
            background: rgba(30, 64, 124, 0.95);
            transform: scale(1.1);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.5);
        }
        
        .voice-btn.active {
            background: rgba(34, 197, 94, 0.8);
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
        }
        
        .search-results {
            max-height: 300px;
            overflow-y: auto;
            margin-top: 10px;
        }
        
        .search-result-item {
            padding: 12px;
            margin-bottom: 8px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            color: #1e40af;
        }
        
        .search-result-item:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 16px 0 rgba(31, 38, 135, 0.2);
        }
        
        .search-result-item:last-child {
            margin-bottom: 0;
        }
        
        .building-popup {
            min-width: 200px;
        }
        
        .user-location-marker {
            background: rgba(30, 64, 124, 0.9);
            border: 3px solid rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            box-shadow: 0 4px 16px 0 rgba(31, 38, 135, 0.4);
        }
        
        .route-info {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 12px;
            border-radius: 10px;
            margin-top: 10px;
            color: #1e40af;
        }
        
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border-radius: 10px;
            margin-top: 10px;
        }
        
        .spinner-border {
            width: 1rem;
            height: 1rem;
            border-color: rgba(30, 64, 124, 0.8);
            border-right-color: transparent;
        }
        
        /* Form controls with glassmorphism */
        .form-control {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #1e40af;
            border-radius: 10px;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(30, 64, 124, 0.6);
            box-shadow: 0 0 0 0.2rem rgba(30, 64, 124, 0.25);
            color: #1e40af;
        }
        
        .form-control::placeholder {
            color: rgba(30, 64, 124, 0.6);
        }
        
        /* Buttons with glassmorphism */
        .btn-primary {
            background: rgba(30, 64, 124, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 10px;
        }
        
        .btn-primary:hover {
            background: rgba(30, 64, 124, 0.95);
            transform: translateY(-2px);
            box-shadow: 0 4px 16px 0 rgba(31, 38, 135, 0.3);
        }
        
        .btn-outline-secondary {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #1e40af;
            border-radius: 10px;
        }
        
        .btn-outline-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: rgba(251, 191, 36, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 10px;
        }
        
        .btn-warning:hover {
            background: rgba(251, 191, 36, 0.95);
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: rgba(34, 197, 94, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 10px;
        }
        
        .btn-success:hover {
            background: rgba(34, 197, 94, 0.95);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: rgba(239, 68, 68, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 10px;
        }
        
        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.95);
            transform: translateY(-2px);
        }
        /* Recommendation map tooltip */
        .rec-map-tooltip {
            background: rgba(15,23,42,0.95) !important;
            border: 1px solid rgba(99,102,241,0.4) !important;
            color: #f1f5f9 !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            font-size: 0.75rem !important;
            box-shadow: 0 4px 16px rgba(0,0,0,0.4) !important;
            backdrop-filter: blur(10px);
        }
        .rec-map-tooltip::before {
            border-top-color: rgba(99,102,241,0.4) !important;
        }

        /* Push FAB button down so it doesn't overlap the rec FAB */
        #recFab {
            bottom: 90px;
        }

        /* Ensure chat FAB and rec FAB don't overlap — rec moves up */
        #recFab {
            bottom: 160px !important;
        }

        .chat-fallback-fab {
            position: fixed;
            left: 20px;
            bottom: 20px;
            z-index: 4000;
            width: 58px;
            height: 58px;
            border-radius: 18px;
            border: none;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(99,102,241,0.55);
            cursor: pointer;
        }

        .chat-fallback-panel {
            position: fixed;
            left: 20px;
            bottom: 90px;
            width: min(360px, calc(100vw - 32px));
            max-height: 70vh;
            background: rgba(15, 23, 42, 0.95);
            color: white;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.35);
            z-index: 4001;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .chat-fallback-header {
            padding: 12px 14px;
            background: rgba(99,102,241,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }

        .chat-fallback-messages {
            padding: 12px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-height: 160px;
            max-height: 44vh;
        }

        .chat-fallback-bubble {
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 0.9rem;
            line-height: 1.4;
            max-width: 90%;
        }

        .chat-fallback-bubble.user {
            align-self: flex-end;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
        }

        .chat-fallback-bubble.bot {
            align-self: flex-start;
            background: rgba(255,255,255,0.1);
        }

        .chat-fallback-input-row {
            display: flex;
            gap: 8px;
            padding: 10px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .chat-fallback-input-row input {
            flex: 1;
            border: none;
            border-radius: 10px;
            padding: 10px 12px;
            outline: none;
        }

        .chat-fallback-input-row button {
            border: none;
            border-radius: 10px;
            padding: 10px 12px;
            background: #6366f1;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Main Map Container -->
    <div id="map"></div>
    
    <!-- Search Container -->
    <div class="search-container glass">
        <h5 class="mb-3">
            <i class="fas fa-search"></i> Find Location
        </h5>
        <div class="input-group">
            <input type="text" class="form-control" id="searchInput" placeholder="Search buildings, classrooms...">
            <button class="btn btn-outline-secondary" type="button" id="clearSearchBtn" title="Clear Search">
                <i class="fas fa-times"></i>
            </button>
            <button class="btn btn-primary" type="button" id="searchBtn">
                <i class="fas fa-search"></i>
            </button>
        </div>
        
        <div class="search-results" id="searchResults"></div>
        <div class="loading-spinner" id="loadingSpinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
    
    <!-- Navigation Info -->
    <div class="navigation-info glass" id="navigationInfo">
        <h6 class="mb-3">
            <i class="fas fa-route"></i> Navigation Information
        </h6>
        <div id="routeDetails"></div>
        <div class="mt-3">
            <button class="btn btn-outline-light btn-sm" onclick="window.location.href='admin/login.php'">
                <i class="fas fa-user-shield"></i> Login
            </button>
            <button class="btn btn-sm btn-success" id="startVoiceBtn">
                <i class="fas fa-volume-up"></i> Voice Navigation
            </button>
            <button class="btn btn-sm btn-danger" id="clearRouteBtn">
                <i class="fas fa-times-circle"></i> Clear Route
            </button>
        </div>
    </div>
    
    <!-- Coordinate Info -->
    <div class="navigation-info glass" id="coordInfo" style="display: none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">
                <i class="fas fa-map-pin"></i> Coordinate Capture
            </h6>
            <button class="btn btn-sm btn-outline-secondary" id="closeCoordBtn" title="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="coordDetails">
            <p class="mb-2"><strong>Mode:</strong> <span id="coordMode" class="badge bg-warning">Inactive</span></p>
            <p class="mb-2"><strong>Instructions:</strong> Click "Get Coords" button, then click anywhere on the map</p>
            <div id="capturedCoords" style="display: none;">
                <div class="alert alert-info">
                    <strong>Last Clicked Coordinates:</strong><br>
                    <code id="coordDisplay"></code><br>
                    <small class="text-muted">Click to copy to clipboard</small>
                </div>
                <div class="mt-2">
                    <button class="btn btn-sm btn-primary" id="copyCoordsBtn">
                        <i class="fas fa-copy"></i> Copy Coordinates
                    </button>
                    <button class="btn btn-sm btn-secondary" id="disableCoordBtn">
                        <i class="fas fa-stop"></i> Disable Capture
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Control Buttons -->
    <div class="control-buttons">
        <button class="voice-btn" id="voiceBtn" title="Voice Commands">
            <i class="fas fa-microphone"></i>
        </button>
        <button class="voice-btn" id="locationBtn" title="Center on My Location">
            <i class="fas fa-crosshairs"></i>
        </button>
        <button class="btn btn-success" id="useDeviceBtn" title="Use device location now" style="width: auto; padding: 10px 15px; border-radius: 5px;">
            <i class="fas fa-location-arrow"></i> Use device location now
        </button>
        <button class="btn btn-warning" id="coordBtn" title="Get Coordinates" style="width: auto; padding: 10px 15px; border-radius: 5px;">
            <i class="fas fa-map-pin"></i> Get Coords
        </button>
        <a href="admin/login.php" class="btn btn-primary" title="Login" style="width: auto; padding: 10px 15px; border-radius: 5px;">
            <i class="fas fa-user-shield"></i> Login
        </a>
    </div>

    <button id="chatFallbackFab" class="chat-fallback-fab" title="Open campus assistant">
        <i class="fas fa-robot"></i>
    </button>

    <div id="chatFallbackPanel" class="chat-fallback-panel" style="display: none;">
        <div class="chat-fallback-header">
            <span><i class="fas fa-robot"></i> Campus Assistant</span>
            <button id="chatFallbackClose" class="btn btn-sm btn-outline-light"><i class="fas fa-times"></i></button>
        </div>
        <div id="chatFallbackMessages" class="chat-fallback-messages"></div>
        <div class="chat-fallback-input-row">
            <input id="chatFallbackInput" type="text" placeholder="Ask about buildings or directions" />
            <button id="chatFallbackSend">Send</button>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="assets/js/app.js?v=20260708-2"></script>
    <!-- Campus Recommendation Engine -->
    <script src="assets/js/recommendation-engine.js?v=20260708-2"></script>
    <!-- IAA Campus AI Chatbot -->
    <script src="assets/js/chatbot.js?v=20260708-2"></script>
    <script>
        function initializeCampusFeatures() {
            if (window.__campusFeaturesInitialized) {
                return;
            }
            window.__campusFeaturesInitialized = true;

            const tryInit = () => {
                if (typeof CampusChatbot !== 'undefined' && !window._chatbot) {
                    window.ensureCampusChatbot();
                }

                if (!window._campusNav) {
                    return false;
                }

                if (typeof CampusRecommendationEngine !== 'undefined' && !window._recEngine) {
                    window._recEngine = new CampusRecommendationEngine(
                        window._campusNav ? window._campusNav.map : null,
                        window._campusNav || null
                    );
                }

                if (window._recEngine && window._recEngine.nav !== window._campusNav) {
                    window._recEngine.nav = window._campusNav || null;
                }

                if (window._chatbot && window._chatbot.nav !== window._campusNav) {
                    window._chatbot.nav = window._campusNav || null;
                }

                return true;
            };

            if (tryInit()) {
                return;
            }

            let attempts = 0;
            const interval = window.setInterval(() => {
                attempts += 1;
                if (tryInit() || attempts >= 20) {
                    window.clearInterval(interval);
                }
            }, 250);
        }

        document.addEventListener('DOMContentLoaded', initializeCampusFeatures);
        window.addEventListener('load', initializeCampusFeatures);
        window.setTimeout(() => {
            if (typeof window.ensureCampusChatbot === 'function') {
                window.ensureCampusChatbot();
            }
        }, 750);

        function openFallbackChat() {
            const panel = document.getElementById('chatFallbackPanel');
            const messages = document.getElementById('chatFallbackMessages');
            if (!panel || !messages) return;
            panel.style.display = 'flex';
            if (!messages.dataset.ready) {
                messages.innerHTML = '';
                const intro = document.createElement('div');
                intro.className = 'chat-fallback-bubble bot';
                intro.textContent = 'Hello! I can help you find buildings, directions, and campus facilities.';
                messages.appendChild(intro);
                messages.dataset.ready = '1';
            }
            const input = document.getElementById('chatFallbackInput');
            if (input) setTimeout(() => input.focus(), 100);
        }

        function closeFallbackChat() {
            const panel = document.getElementById('chatFallbackPanel');
            if (panel) panel.style.display = 'none';
        }

        function sendFallbackChatMessage() {
            const input = document.getElementById('chatFallbackInput');
            const messages = document.getElementById('chatFallbackMessages');
            if (!input || !messages) return;
            const text = input.value.trim();
            if (!text) return;

            const userBubble = document.createElement('div');
            userBubble.className = 'chat-fallback-bubble user';
            userBubble.textContent = text;
            messages.appendChild(userBubble);
            input.value = '';

            const lower = text.toLowerCase();
            let reply = 'I can help with campus directions, buildings, and facilities.';
            if (lower.includes('building') || lower.includes('where')) {
                reply = 'Try searching for a building in the search box, or use the location button to center on your current position.';
            } else if (lower.includes('direction') || lower.includes('route')) {
                reply = 'Select a destination on the map and I can help you navigate there.';
            } else if (lower.includes('library')) {
                reply = 'The library is available on campus; use the search tool to find it quickly.';
            } else if (lower.includes('cafeteria') || lower.includes('food')) {
                reply = 'You can find campus dining areas from the map and nearby facilities panel.';
            }

            const botBubble = document.createElement('div');
            botBubble.className = 'chat-fallback-bubble bot';
            botBubble.textContent = reply;
            messages.appendChild(botBubble);
            messages.scrollTop = messages.scrollHeight;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const fab = document.getElementById('chatFallbackFab');
            const closeBtn = document.getElementById('chatFallbackClose');
            const sendBtn = document.getElementById('chatFallbackSend');
            const input = document.getElementById('chatFallbackInput');

            if (fab) fab.addEventListener('click', openFallbackChat);
            if (closeBtn) closeBtn.addEventListener('click', closeFallbackChat);
            if (sendBtn) sendBtn.addEventListener('click', sendFallbackChatMessage);
            if (input) {
                input.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        sendFallbackChatMessage();
                    }
                });
            }

            const existingChatFab = document.getElementById('chatFab');
            if (existingChatFab) {
                existingChatFab.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    openFallbackChat();
                });
            }
        });

        window.openFallbackChat = openFallbackChat;
        window.closeFallbackChat = closeFallbackChat;
        window.sendFallbackChatMessage = sendFallbackChatMessage;
    </script>
</body>
</html>
