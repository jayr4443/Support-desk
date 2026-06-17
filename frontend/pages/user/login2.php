<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login - IT Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --maroon-primary: #7d1d3f;
            --maroon-secondary: #a0244a;
            --maroon-light: #b83d63;
            --dark-gray: #2c3038;
            --medium-gray: #3a3f48;
            --light-gray: #6c757d;
            --accent-gold: #ffa726;
        }

        /* Page Background */
        body {
            background: linear-gradient(135deg, var(--dark-gray) 0%, var(--medium-gray) 50%, var(--maroon-primary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 25% 25%, rgba(125, 29, 63, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(44, 48, 56, 0.15) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            25% {
                transform: translate(-10px, -10px) rotate(1deg);
            }

            50% {
                transform: translate(10px, -20px) rotate(-1deg);
            }

            75% {
                transform: translate(-5px, 10px) rotate(0.5deg);
            }
        }

        /* Main container */
        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 1100px;
            gap: 60px;
        }

        /* Info panel */
        .info-panel {
            flex: 1;
            color: white;
            max-width: 480px;
        }

        .info-panel h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #fff 0%, rgba(255, 255, 255, 0.8) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .info-panel p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 32px;
            opacity: 0.9;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            font-size: 1rem;
            opacity: 0.9;
        }

        .feature-list li i {
            color: var(--accent-gold);
            margin-right: 12px;
            font-size: 1.2rem;
        }

        /* Login Card */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            padding: 48px 36px;
            animation: slideUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--maroon-primary), var(--accent-gold), var(--maroon-secondary));
        }

        .logo-section {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-container {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--maroon-primary), var(--maroon-secondary));
            border-radius: 20px;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(125, 29, 63, 0.3);
        }

        .logo-container i {
            font-size: 2.2rem;
            color: white;
        }

        .login-card h2 {
            color: var(--dark-gray);
            font-weight: 700;
            margin: 0 0 8px 0;
            font-size: 1.8rem;
        }

        .login-card .subtitle {
            color: var(--light-gray);
            margin-bottom: 32px;
            font-size: 0.95rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 8px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 16px 20px;
            height: 54px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(248, 249, 250, 0.8);
        }

        .form-control:focus {
            border-color: var(--maroon-primary);
            box-shadow: 0 0 0 4px rgba(125, 29, 63, 0.1);
            background: white;
            transform: translateY(-1px);
        }

        /* Password Input Group */
        .input-group {
            position: relative;
        }

        .input-group .form-control {
            padding-right: 60px;
        }

        .input-group .btn {
            position: absolute;
            right: 2px;
            top: 50%;
            transform: translateY(-50%);
            height: 50px;
            width: 50px;
            border: none;
            background: transparent;
            color: var(--light-gray);
            border-radius: 10px;
            z-index: 3;
            transition: all 0.3s ease;
        }

        .input-group .btn:hover {
            color: var(--maroon-primary);
            background: rgba(125, 29, 63, 0.05);
        }

        /* Login Button */
        .btn-login {
            background: linear-gradient(135deg, var(--maroon-primary), var(--maroon-secondary));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 16px 24px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            height: 54px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(125, 29, 63, 0.4);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e9ecef;
        }

        .login-footer p {
            color: var(--light-gray);
            font-size: 0.85rem;
            margin: 0;
        }

        .system-status {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #28a745;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                opacity: 1;
            }
        }

        .system-status span {
            font-size: 0.8rem;
            color: var(--light-gray);
        }

        /* Animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                gap: 40px;
                padding: 20px;
            }

            .info-panel {
                text-align: center;
                max-width: 100%;
            }

            .info-panel h1 {
                font-size: 2.2rem;
            }

            .login-card {
                padding: 36px 24px;
                margin: 0;
            }

            .form-control {
                height: 50px;
                padding: 14px 18px;
            }

            .btn-login {
                height: 50px;
            }

            .input-group .btn {
                height: 46px;
                width: 46px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 16px;
            }

            .info-panel {
                display: none;
            }

            .login-card {
                border-radius: 20px;
                padding: 32px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Info Panel -->
        <div class="info-panel">
            <h1>Ticketing System</h1>
            <p>Streamline your IT operations with our comprehensive ticketing system. Manage incidents, track resolutions, and maintain seamless communication with your team.</p>

            <ul class="feature-list">
                <li><i class="bi bi-shield-check"></i> Secure ticket management</li>
                <li><i class="bi bi-graph-up"></i> Real-time analytics & reporting</li>
                <li><i class="bi bi-people"></i> Team collaboration tools</li>
                <li><i class="bi bi-clock"></i> 24/7 system monitoring</li>
                <li><i class="bi bi-gear"></i> Automated workflow processes</li>
            </ul>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <div class="logo-section">
                <div class="logo-container">
                    <i class="bi bi-headset"></i>
                </div>
                <h2>Welcome Back</h2>
                <p class="subtitle">Sign in to access your IT dashboard</p>
            </div>

            <form action="#" method="post" autocomplete="off">
                <div class="form-group">
                    <label class="form-label" for="txt_username">Username</label>
                    <input id="txt_username" name="username" class="form-control" type="text" required autofocus placeholder="Enter your username">
                </div>

                <div class="form-group">
                    <label class="form-label" for="txt_password">Password</label>
                    <div class="input-group">
                        <input id="txt_password" name="password" class="form-control" type="password" required placeholder="Enter your password">
                        <button class="btn" type="button" id="togglePassword" aria-label="Toggle password visibility" tabindex="-1">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <button class="btn-login" type="submit" id="btn_login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Sign In
                </button>
            </form>

            <div class="login-footer">
                <p>TechSupport v1.0.0</p>
                <div class="system-status">
                    <div class="status-dot"></div>
                    <span>All systems operational</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const pass = document.getElementById('txt_password');
            const btn = document.getElementById('togglePassword');
            const icon = btn.querySelector('i');

            btn.addEventListener('click', function() {
                if (pass.type === 'password') {
                    pass.type = 'text';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                } else {
                    pass.type = 'password';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                }
            });

            // Add loading state to login button
            const loginBtn = document.getElementById('btn_login');
            const form = loginBtn.closest('form');

            form.addEventListener('submit', function(e) {
                loginBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Signing In...';
                loginBtn.disabled = true;
            });
        })();
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="service/ajax_manager.js"></script>
    <!-- <script src="../../../frontend/assets/js/user_js/login.js"></script> -->
    <script src="frontend/assets/js/user_js/login.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Your global toast file -->
    <script src="frontend/assets/js/toast.js"></script>
</body>

</html>