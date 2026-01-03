<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($purpose) }} OTP - HisabPOS Mobile App</title>
    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark: #5a67d8;
            --secondary-color: #764ba2;
            --success-color: #48bb78;
            --warning-color: #ed8936;
            --danger-color: #f56565;
            --light-bg: #f7fafc;
            --dark-text: #2d3748;
            --gray-text: #718096;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            line-height: 1.6;
            color: var(--dark-text);
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
        }

        .email-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 30px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.3;
        }

        .app-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .app-icon {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .app-name {
            color: white;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .app-tagline {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
        }

        .purpose-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-top: 15px;
            backdrop-filter: blur(10px);
        }

        /* Content Styles */
        .content {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 15px;
        }

        .user-name {
            color: var(--primary-color);
        }

        .intro-text {
            color: var(--gray-text);
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.7;
        }

        /* OTP Card */
        .otp-card {
            background: linear-gradient(135deg, var(--light-bg) 0%, #edf2f7 100%);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .otp-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .otp-label {
            color: var(--gray-text);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            margin-bottom: 15px;
            display: block;
        }

        .otp-code {
            font-family: 'Courier New', Monaco, monospace;
            font-size: 48px;
            font-weight: 800;
            letter-spacing: 8px;
            color: var(--dark-text);
            margin: 15px 0;
            padding: 10px;
            background: white;
            border-radius: 8px;
            display: inline-block;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .otp-code::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(102, 126, 234, 0.1) 100%);
            pointer-events: none;
        }

        .otp-timer {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff5f5;
            color: var(--danger-color);
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin-top: 20px;
        }

        .timer-icon {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Instructions */
        .instructions {
            margin: 30px 0;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .step {
            background: var(--light-bg);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--primary-color);
        }

        .step-number {
            display: inline-block;
            width: 28px;
            height: 28px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .step-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark-text);
        }

        .step-desc {
            color: var(--gray-text);
            font-size: 14px;
            line-height: 1.5;
        }

        /* Security Notice */
        .security-notice {
            background: #fffaf0;
            border: 1px solid #feebc8;
            border-left: 4px solid #ed8936;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
        }

        .security-title {
            color: #c05621;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .security-list {
            list-style: none;
            padding-left: 0;
        }

        .security-list li {
            padding: 5px 0;
            color: #744210;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .security-list li::before {
            content: '⚠️';
            flex-shrink: 0;
        }

        /* Footer */
        .footer {
            background: var(--light-bg);
            padding: 25px;
            text-align: center;
            border-top: 1px solid var(--border-color);
        }

        .support-info {
            color: var(--gray-text);
            font-size: 14px;
            margin-bottom: 15px;
        }

        .support-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .support-link:hover {
            text-decoration: underline;
        }

        .company-info {
            color: #a0aec0;
            font-size: 13px;
            margin-top: 20px;
            line-height: 1.5;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            color: var(--gray-text);
            text-decoration: none;
            font-size: 13px;
        }

        .social-link:hover {
            color: var(--primary-color);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .content {
                padding: 30px 20px;
            }

            .otp-code {
                font-size: 36px;
                letter-spacing: 6px;
            }

            .steps-grid {
                grid-template-columns: 1fr;
            }

            .app-name {
                font-size: 24px;
            }
        }

        /* Dark mode support for email clients */
        @media (prefers-color-scheme: dark) {
            .email-container {
                background: #1a202c;
            }

            .greeting,
            .section-title,
            .step-title {
                color: #e2e8f0;
            }

            .intro-text,
            .step-desc {
                color: #a0aec0;
            }

            .otp-card {
                background: #2d3748;
                border-color: #4a5568;
            }

            .otp-code {
                background: #4a5568;
                color: #e2e8f0;
            }

            .footer {
                background: #2d3748;
                border-color: #4a5568;
            }
        }
    </style>
</head>
<body>
<div class="email-wrapper">
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="app-brand">
                <div class="app-icon">📱</div>
                <div>
                    <div class="app-name">HisabPOS</div>
                    <div class="app-tagline">Mobile Business Management</div>
                </div>
            </div>
            <div class="purpose-badge">
                @switch($purpose)
                    @case('login')
                        🔐 Login Verification
                        @break
                    @case('registration')
                        📝 Account Registration
                        @break
                    @case('password_reset')
                        🔄 Password Reset
                        @break
                    @default
                        🔒 Account Verification
                @endswitch
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <h1 class="greeting">Hello <span class="user-name">{{ $user->name ?? 'Valued User' }}</span>,</h1>

            <p class="intro-text">
                @switch($purpose)
                    @case('login')
                        You're attempting to log in to your HisabPOS Mobile App. Use the verification code below to complete your login.
                        @break
                    @case('registration')
                        Welcome to HisabPOS! To activate your account and start managing your business on the go, please verify your email using the code below.
                        @break
                    @case('password_reset')
                        You've requested to reset your HisabPOS account password. Use the verification code below to proceed with password reset.
                        @break
                    @default
                        You've requested to verify your identity for the HisabPOS Mobile App. Use the OTP below to complete your verification.
                @endswitch
            </p>

            <!-- OTP Card -->
            <div class="otp-card">
                <span class="otp-label">Your One-Time Password</span>
                <div class="otp-code">{{ $otp }}</div>
                <div class="otp-timer">
                    <span class="timer-icon">⏳</span>
                    <span>Expires in: {{ $expiryTime }}</span>
                </div>
            </div>

            <!-- Instructions -->
            <div class="instructions">
                <h3 class="section-title">📋 How to Use This Code</h3>
                <div class="steps-grid">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div class="step-title">Open HisabPOS App</div>
                        <p class="step-desc">Launch the HisabPOS mobile application on your device</p>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-title">Enter Verification Code</div>
                        <p class="step-desc">Go to the verification screen and enter the 6-digit code above</p>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-title">Complete Process</div>
                        <p class="step-desc">Submit the code to complete your {{ $purpose }} process</p>
                    </div>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="security-notice">
                <div class="security-title">🔒 Security Information</div>
                <ul class="security-list">
                    <li>This code will expire after {{ $expiryTime }}</li>
                    <li>Never share this code with anyone</li>
                    <li>HisabPOS team will never ask for your OTP</li>
                    <li>If you didn't request this, please ignore this email</li>
                </ul>
            </div>

            <p class="intro-text" style="text-align: center; font-style: italic;">
                Need help? Contact our support team for immediate assistance.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="support-info">
                Having trouble with verification?
                <a href="mailto:support@hisabpos.com?subject=OTP%20Verification%20Help" class="support-link">
                    Contact Support
                </a>
            </p>
            <p class="support-info">
                This is an automated message. Please do not reply to this email.
            </p>

            <div class="social-links">
                <a href="https://hisabpos.com" class="social-link">Website</a>
                <a href="https://hisabpos.com/help" class="social-link">Help Center</a>
                <a href="https://hisabpos.com/privacy" class="social-link">Privacy Policy</a>
            </div>

            <p class="company-info">
                © {{ date('Y') }} HisabPOS. All rights reserved.<br>
                Smart Business Solutions | Made for Entrepreneurs
            </p>
        </div>
    </div>

    <!-- Optional: Delivery note for email clients -->
    <div style="text-align: center; color: #a0aec0; font-size: 12px; margin-top: 10px;">
        This email was sent to {{ $user->email ?? 'you' }} for HisabPOS account security.
    </div>
</div>
</body>
</html>
