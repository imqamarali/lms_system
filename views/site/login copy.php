<?php

use yii\helpers\Url;
use yii\widgets\ActiveForm;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Online Quran Academy - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0f4c29 0%, #1a7a4a 50%, #0f4c29 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    /* Animated Background Pattern */
    body::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image:
            repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255, 255, 255, .03) 35px, rgba(255, 255, 255, .03) 70px);
        animation: backgroundMove 20s linear infinite;
    }

    @keyframes backgroundMove {
        0% {
            background-position: 0 0;
        }

        100% {
            background-position: 100px 100px;
        }
    }

    .container {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 450px;
        padding: 20px;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        overflow: hidden;
        backdrop-filter: blur(10px);
    }

    .login-header {
        background: linear-gradient(135deg, #0f4c29 0%, #1a7a4a 100%);
        padding: 40px 30px;
        text-align: center;
        position: relative;
    }

    .login-header::after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 20px solid transparent;
        border-right: 20px solid transparent;
        border-top: 20px solid #1a7a4a;
    }

    .logo-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .logo-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: #ffd700;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 215, 0, 0.3);
    }

    .academy-title {
        font-family: 'Amiri', serif;
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        margin: 0;
        letter-spacing: 1px;
    }

    .academy-subtitle {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.9);
        margin-top: 8px;
        font-weight: 300;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .login-body {
        padding: 50px 35px 35px;
    }

    .welcome-text {
        text-align: center;
        margin-bottom: 30px;
    }

    .welcome-text h3 {
        font-size: 22px;
        color: #0f4c29;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .welcome-text p {
        font-size: 14px;
        color: #666;
        font-weight: 300;
    }

    .quran-verse {
        text-align: center;
        margin-bottom: 25px;
        padding: 15px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        border-left: 4px solid #0f4c29;
    }

    .quran-verse p {
        font-family: 'Amiri', serif;
        font-size: 16px;
        color: #0f4c29;
        font-style: italic;
        margin: 0;
        line-height: 1.6;
    }

    .quran-verse small {
        display: block;
        margin-top: 8px;
        font-size: 11px;
        color: #666;
        font-family: 'Poppins', sans-serif;
    }

    .input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }

    .input-group i.icon {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #0f4c29;
        font-size: 16px;
        margin-top: 14px;
    }

    .input-group .toggle-password {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #0f4c29;
        font-size: 16px;
        margin-top: 14px;
        transition: color 0.3s;
    }

    .input-group .toggle-password:hover {
        color: #1a7a4a;
    }

    .form-control {
        width: 100%;
        padding: 14px 45px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s;
        background: #fff;
    }

    .form-control:focus {
        outline: none;
        border-color: #0f4c29;
        box-shadow: 0 0 0 3px rgba(15, 76, 41, 0.1);
    }

    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #0f4c29 0%, #1a7a4a 100%);
        color: white;
        border: none;
        font-size: 16px;
        font-weight: 600;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 10px;
        box-shadow: 0 4px 15px rgba(15, 76, 41, 0.3);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(15, 76, 41, 0.4);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .error-message {
        background: #fee;
        border-left: 4px solid #c33;
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 14px;
        color: #c33;
    }

    .footer-text {
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
        color: #999;
    }

    .islamic-pattern {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 100px;
        color: rgba(255, 215, 0, 0.1);
        z-index: 0;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .container {
            padding: 10px;
        }

        .login-body {
            padding: 40px 25px 25px;
        }

        .academy-title {
            font-size: 24px;
        }

        .quran-verse p {
            font-size: 14px;
        }
    }

    /* Loading animation */
    .btn-login.loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .btn-login.loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-card">
            <!-- Header Section -->
            <div class="login-header">
                <div class="logo-container">
                    <div class="logo-icon">
                        <i class="fas fa-quran"></i>
                    </div>
                </div>
                <h1 class="academy-title">Online Quran Academy</h1>
                <p class="academy-subtitle">Learning Management System</p>
                <i class="fas fa-mosque islamic-pattern"></i>
            </div>

            <!-- Body Section -->
            <div class="login-body">
                <div class="welcome-text">
                    <h3>Welcome Back!</h3>
                    <p>Please login to access your account</p>
                </div>

                <!-- Quran Verse -->
                <div class="quran-verse">
                    <p>"Read! In the Name of your Lord who created"</p>
                    <small>- Surah Al-Alaq (96:1)</small>
                </div>

                <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
                <?php endif; ?>

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                    'action' => Url::to(['site/login']),
                    'options' => ['class' => 'login-form', 'method' => 'post']
                ]); ?>

                <div class="input-group">
                    <label for="form-username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <i class="fas fa-user icon"></i>
                    <?= $form->field($model, 'username')->textInput([
                        'placeholder' => 'Enter your username',
                        'class' => 'form-control',
                        'id' => 'form-username',
                        'required' => true,
                        'autocomplete' => 'username'
                    ])->label(false) ?>
                </div>

                <div class="input-group">
                    <label for="form-password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <i class="fas fa-lock icon"></i>
                    <span class="toggle-password" onclick="togglePassword()" title="Show/Hide Password">
                        <i id="eye-icon" class="fas fa-eye"></i>
                    </span>
                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Enter your password',
                        'class' => 'form-control',
                        'id' => 'form-password',
                        'required' => true,
                        'autocomplete' => 'current-password'
                    ])->label(false) ?>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>

                <?php ActiveForm::end(); ?>

                <div class="footer-text">
                    <p>© <?= date('Y') ?> Online Quran Academy. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById('form-password');
        const icon = document.getElementById('eye-icon');
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    }

    // Loading state on form submit
    document.getElementById('login-form').addEventListener('submit', function() {
        const btn = document.getElementById('loginBtn');
        btn.classList.add('loading');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
    });

    // Security features (optional - comment out for development)
    /*
    document.addEventListener("contextmenu", function(e) {
        e.preventDefault();
    });
    
    document.addEventListener("keydown", function(e) {
        if (
            (e.ctrlKey && (e.key === "u" || e.key === "U" || e.key === "c" || e.key === "C")) ||
            e.key === "F12"
        ) {
            e.preventDefault();
        }
    });
    */
    </script>
</body>

</html>