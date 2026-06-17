<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="icon" type="image/png" href="frontend/assets/img/help-desk.png">
    <title>Login - IT Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="" rel="stylesheet">
    <link href="frontend/css/decoration/decoration.css" rel="stylesheet">
</head>

<body>
    <div id="themeDecorations"></div>
    <div class="login-container">
        <div id="themeSelectorWrapper" style="position: absolute; top: 10px; right: 10px; z-index: 9999; display: none;">
            <label for="themeSelector" style="color: white; font-size: 0.9em; margin-right: 6px;">Select Theme:</label>
            <select id="themeSelector" style="padding: 4px 8px;">
                <option value="">Auto (Based on Date)</option>
                <option value="christmas">🎄 Christmas</option>
                <option value="newYear">🎉 New Year</option>
                <option value="valentine">💖 Valentine</option>
                <option value="easter">✝️ Easter</option>
                <option value="halloween">🎃 Halloween</option>
                <option value="default">💼 Default</option>
            </select>
        </div>
        <div class="info-panel">
            <!-- <div class="theme-title" id="themeTitle">
                <i class="bi bi-headset"></i>
                <span>IT Ticketing System</span>
            </div> -->
            <h1>Ticketing System</h1>
            <p id="themeMessage">IT operations with our comprehensive ticketing system. Manage incidents, track resolutions, and maintain seamless communication with your team.</p>

            <ul class="feature-list">
                <li><i class="bi bi-heart-fill"></i> PASSION: We accomplish things with thirst for success not because we have to, but because we want to.</li>
                <li><i class="bi bi-check-circle-fill"></i> DISCIPLINE: We value structure and focus on working with goals, commitment and accountability.</li>
                <li><i class="bi bi-shield-lock-fill"></i> HONESTY: We work with transparency and earn trust that even without others looking, we serve what interests and benefits other people.</li>
                <li><i class="bi bi-emoji-smile-fill"></i> KINDESS: We always win hearts before minds and encourage human behavior by inspiring ourselves and others.</li>
                <li><i class="bi bi-lightbulb-fill"></i> INNOVATION: We continuously compete with ourselves instead of competing with others, ensuring that we always work synergistically to revolutionize the way everybody lives.</li>
            </ul>
        </div>

        <div class="login-card">
            <div class="logo-section">
                <div class="logo-container">
                    <img id="themeLogo" src="frontend/assets/img/imageCBK.png" alt="Theme Logo" class="theme-logo me-2">

                </div>
                <h2 id="welcomeText">Welcome Back</h2>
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

            <!-- Footer -->
            <footer class="text-center py-4 mt-4 bg-light border-top">
                <!-- CBK & Year -->
                <div class="mb-2">
                    <small>CBK © 2026 IT Ticketing</small>
                </div>
<!-- Quick Links -->
<div class="mb-2 d-flex justify-content-center align-items-center gap-3">
    <a href="https://cbkhardware.com/" target="_blank" class="text-decoration-none">CBK Website</a>
    <a href="about.php" target="_blank" class="text-decoration-none">About</a>
    <a href="faqs.php" target="_blank" class="text-decoration-none">FAQs</a>
</div>

                <!-- Contact -->
                <div class="mb-2">
                    <small>
                        Contact us: <a href="mailto:ITTEAM@cobankiat.com.ph">ITTEAM@cobankiat.com.ph</a>
                    </small>
                </div>

                <!-- Motto / Quote -->
                <div>
                    <small>“© 2026 CBK Hardware, All rights reserved. ”</small>
                </div>
            </footer>
            <!-- End Footer -->
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="service/ajax_manager.js"></script>
    <script src="frontend/assets/js/user_js/login.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="frontend/assets/js/toast.js"></script>
    <script>
        $(function() {
            const themeSelectorWrapper = $("#themeSelectorWrapper");
            const usernameInput = $("#txt_username");

            themeSelectorWrapper.hide();

            usernameInput.on("input", function() {
                const username = $(this).val().trim();

                if (!username) {
                    themeSelectorWrapper.hide();
                    return;
                }

                $.getJSON("backend/check_tier_prelogin.php", { username })
                    .done(function(data) {
                        const tier = (data && data.tier) ? String(data.tier).trim().toUpperCase() : "";
                        const isPrivileged = ["ADMIN", "SUPER ADMIN", "TIER 0", "TIER 3", "TIER 4"].includes(tier);
                        themeSelectorWrapper.toggle(isPrivileged);
                    })
                    .fail(function() {
                        themeSelectorWrapper.hide();
                    });
            });
        });
    </script>
</body>


<script src="frontend/css/theme/theme.js"></script>

</html>