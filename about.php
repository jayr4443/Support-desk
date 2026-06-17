<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="frontend/assets/img/help-desk.png">
    <title>About - CBK IT Ticketing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated particles background */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            animation: float-particle 20s infinite ease-in-out;
        }

        .particle:nth-child(1) { width: 80px; height: 80px; top: 10%; left: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 60px; height: 60px; top: 60%; left: 80%; animation-delay: 2s; }
        .particle:nth-child(3) { width: 100px; height: 100px; top: 80%; left: 10%; animation-delay: 4s; }
        .particle:nth-child(4) { width: 40px; height: 40px; top: 30%; left: 70%; animation-delay: 1s; }
        .particle:nth-child(5) { width: 70px; height: 70px; top: 50%; left: 40%; animation-delay: 3s; }

        @keyframes float-particle {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
            25% { transform: translate(30px, -30px) scale(1.1); opacity: 0.5; }
            50% { transform: translate(-20px, 20px) scale(0.9); opacity: 0.3; }
            75% { transform: translate(20px, 10px) scale(1.05); opacity: 0.4; }
        }

        .container {
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        /* Main card with glassmorphism */
        .about-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px) saturate(180%);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .about-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
        }

        /* Header with gradient */
        .card-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
            border: none;
            color: white;
            padding: 2rem 2rem 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: shimmer 8s infinite linear;
        }

        @keyframes shimmer {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .header-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .emoji-icon {
            font-size: 3.5rem;
            display: inline-block;
            animation: bounce-slow 3s infinite ease-in-out;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            50% { transform: translateY(-10px) rotate(5deg); }
        }

        .card-header h4 {
            font-size: 2rem;
            font-weight: 700;
            margin: 1rem 0 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
        }

        .card-header p {
            font-size: 0.95rem;
            opacity: 0.95;
            margin: 0;
        }

        /* Body styling */
        .card-body {
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
        }

        .info-grid {
            display: grid;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 12px;
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
        }

        .info-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .info-icon i {
            color: white;
            font-size: 1.2rem;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 0.85rem;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.05rem;
            color: #333;
            font-weight: 500;
        }

        /* Description section */
        .description-section {
            background: linear-gradient(135deg, #e0e7ff 0%, #fce7f3 100%);
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .description-section h5 {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .description-section p {
            color: #555;
            line-height: 1.7;
            margin: 0;
        }

        /* Contact card */
        .contact-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1.5rem;
            border-radius: 16px;
            color: white;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(102, 126, 234, 0.4);
        }

        .contact-card h5 {
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .contact-card p {
            margin-bottom: 1rem;
            opacity: 0.95;
            line-height: 1.6;
        }

        .contact-email {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .contact-email:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(5px);
            border-color: rgba(255, 255, 255, 0.5);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem 0;
            margin-top: auto;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            position: relative;
            z-index: 1;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card-header h4 {
                font-size: 1.6rem;
            }

            .emoji-icon {
                font-size: 2.5rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .info-item {
                padding: 0.875rem;
            }
        }

        @media (max-width: 576px) {
            .about-card {
                margin: 1rem;
            }

            .card-header {
                padding: 1.5rem 1.5rem 1.25rem;
            }

            .info-icon {
                width: 36px;
                height: 36px;
            }

            .info-icon i {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Animated background particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="container py-5 flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="card about-card shadow-lg w-100" style="max-width: 700px;">
            <div class="card-header">
                <div class="header-content">
                    <div class="emoji-icon">💼</div>
                    <h4>CBK IT Ticketing System</h4>
                    <p>Streamlining IT Operations Excellence</p>
                </div>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-code-slash"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Version</div>
                            <div class="info-value">1.0.0.0</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Developer</div>
                            <div class="info-value">Joshua G. Rolloque</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Position</div>
                            <div class="info-value">System Support / Programmer Associate</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Release Year</div>
                            <div class="info-value">2026</div>
                        </div>
                    </div>
                </div>

                <div class="description-section">
                    <h5><i class="bi bi-info-circle-fill"></i> About the System</h5>
                    <p>
                        The CBK IT Ticketing System is designed to streamline IT operations, manage incidents effectively,
                        track resolutions efficiently, and maintain seamless communication between the IT team and users.
                        Built with modern technologies to ensure reliability and user satisfaction.
                    </p>
                </div>

                <div class="contact-card">
                    <h5><i class="bi bi-envelope-heart-fill"></i> Get in Touch</h5>
                    <p>
                        Have questions, suggestions, or need support? We're here to help! Reach out to our IT team for any assistance.
                    </p>
                    <a href="mailto:ITTEAM@cobankiat.com.ph" class="contact-email">
                        <i class="bi bi-send-fill"></i>
                        ITTEAM@cobankiat.com.ph
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <i class="bi bi-c-circle"></i> 2026 CBK IT Ticketing. All rights reserved.
    </footer>
</body>

</html>