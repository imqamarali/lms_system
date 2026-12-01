<?php

use yii\helpers\Url;
use yii\widgets\ActiveForm;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login : HRMS</title>
    <link rel="stylesheet"
        href="https://demo.smart-school.in/backend/usertemplate/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://demo.smart-school.in/backend/usertemplate/assets/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://demo.smart-school.in/backend/usertemplate/assets/css/form-elements.css">
    <link rel="stylesheet" href="https://demo.smart-school.in/backend/usertemplate/assets/css/style.css">
    <link rel="stylesheet"
        href="https://demo.smart-school.in/backend/usertemplate/assets/css/jquery.mCustomScrollbar.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>

<body>
    <!-- Top content -->
    <div class="top-content">
        <div class="inner-bg">
            <div class="container-fluid">
                <div class="row">

                    <div class="bgoffsetbg" style="display: flex;flex-direction: column;">

                        <style>
                        .logo-container {
                            display: flex;
                            align-items: center;
                            gap: 50px;
                            text-align: center;
                            margin-left: 25%;
                            margin-top: 2%;
                        }

                        .logo-item img {
                            max-width: 100%;
                            height: auto;
                            width: 120px;
                            /* Adjust the width according to your needs */
                        }

                        @media (max-width: 768px) {
                            .logo-container {
                                flex-direction: column;
                                /* Stack logos vertically on smaller screens */
                                align-items: center;
                                /* Center logos */
                            }

                            .logo-item img {
                                width: 120px;
                                /* Adjust the width for mobile */
                            }
                        }
                        </style>
                        <div class="col-lg-8 col-md-8 col-sm-12 nopadding-2">
                            <!--<div class="d-flex align-items-center text-wrap flex-column justify-content-center bg-position-sm-left bg-position-lg-center" style="background: url('https://demo.smart-school.in/uploads/school_content/login_image/1663064530-1070210809632059d2b8b0b!1662796232-1721792380631c41c80d038!login_bg3.jpg') no-repeat; background-size:cover">  -->

                            <div class="logo-container">
                                <!-- Static Images -->
                                <div class="logo-item">
                                    <img src="<?= Yii::$app->request->baseUrl . '/images/logos/CISD.png' ?>"
                                        alt="Logo 2" class="logo">
                                </div>
                                <div class="logo-item">
                                    <img src="<?= Yii::$app->request->baseUrl . '/images/logos/ALS.png' ?>" alt="Logo 2"
                                        class="logo">
                                </div>
                                <div class="logo-item">
                                    <img src="<?= Yii::$app->request->baseUrl . '/images/logos/NEI.png' ?>" alt="Logo 2"
                                        class="logo">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 nopadding  ">

                            <div class="loginbg">
                                <!--<div class="form-top">-->
                                <!--    <div class="form-top-left logowidth">-->
                                <!--        <img src="https://img.freepik.com/free-photo/3d-render-online-education-survey-test-concept_107791-15665.jpg?ga=GA1.1.1676200916.1727363250&semt=ais_hybrid" -->
                                <!--             style="width: 105%; height: 109%; pointer-events: none; user-select: none;" />-->
                                <!--    </div>-->
                                <!--</div>-->
                                <style>
                                .form-top1 {
                                    margin-left: 8px;
                                    color: black;
                                    font-size: 20px;
                                    font-weight: bold;
                                    text-align: center;
                                    padding: 10px;
                                    margin-top: 41px;
                                    border-radius: 12px;
                                    letter-spacing: 1px;
                                    margin-bottom: 25px;
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                }
                                </style>
                                <div class="form-top1">
                                    LEARNING MANAGEMENT SYSTEM
                                </div>
                                <div class="form-bottom">
                                    <?php $form = ActiveForm::begin([
                                        'id' => 'login-form',
                                        'action' => Url::to(['site/login']),
                                        'options' => ['class' => 'form-horizontal', 'method' => 'post']
                                    ]); ?>
                                    <input type='hidden' name='ci_csrf_token' value='' />
                                    <div class="form-group has-feedback">

                                        <?= $form->field($model, 'username')->textInput(['placeholder' => 'Username', 'id' => 'form-username',  'class' => 'form-username form-control', 'required' => true])->label(false) ?>
                                        <span class="fa fa-envelope form-control-feedback"
                                            style="margin-top: 16px;"></span>
                                        <span class="text-danger"></span>
                                    </div>
                                    <div class="form-group has-feedback">
                                        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Password',  'id' => 'form-password', 'class' => 'form-password form-control', 'required' => true])->label(false) ?>
                                        <span class="fa fa-lock form-control-feedback" style="margin-top: 10px;"></span>
                                        <span class="text-danger"></span>
                                    </div>
                                    <button type="submit" class="btn">Login</button>


                                    <?php ActiveForm::end(); ?>

                                </div>
                            </div>
                        </div>


                        <!--<div class="col-lg-8 col-md-8 col-sm-12 nopadding-2">-->
                        <!--   <div class="d-flex align-items-center text-wrap flex-column justify-content-center bg-position-sm-left bg-position-lg-center" style="background: url('https://demo.smart-school.in/uploads/school_content/login_image/1663064530-1070210809632059d2b8b0b!1662796232-1721792380631c41c80d038!login_bg3.jpg') no-repeat; background-size:cover">  -->
                        <!--   <div class="d-flex align-items-center text-wrap flex-column justify-content-center bg-position-sm-left bg-position-lg-center" style="background: url('https://demo.smart-school.in/uploads/school_content/login_image/1663064530-1070210809632059d2b8b0b!1662796232-1721792380631c41c80d038!login_bg3.jpg') no-repeat; background-size:cover">  -->
                        <!--   <div class="d-flex align-items-center text-wrap flex-column justify-content-center bg-position-sm-left bg-position-lg-center" style="background: url('https://demo.smart-school.in/uploads/school_content/login_image/1663064530-1070210809632059d2b8b0b!1662796232-1721792380631c41c80d038!login_bg3.jpg') no-repeat; background-size:cover">  -->
                        <!--    <div class=" bg-shadow-remove ">-->
                        <!--<div class="loginright mCustomScrollbar">-->
                        <!--    <div class="messages"> -->
                        <!--    <h4>Date sheet Final Exam</h4>-->

                        <!--            <p>Dear Parents,-->
                        <!--            &nbsp; &nbsp; &nbsp;As the final examination for the session 2025-25 is scheduled... <a class=more href="javascript:void(0)">Read More  </a></p>-->
                        <!--            <div class="logdivider"></div>-->
                        <!--                                                             <h4>Board Exams Preparation</h4>-->

                        <!--            <p>Board exams, focus on creating a study plan, thoroughly understanding the syllabus, solving... <a class=more href="javascript:void(0)">Read More  </a></p>-->
                        <!--            <div class="logdivider"></div>-->

                        <!--</div>-->
                        <!--    </div>  -->
                        <!--  </div>  -->
                        <!--</div><!--./col-lg-6-->

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Javascript -->
    <script src="https://demo.smart-school.in/backend/usertemplate/assets/js/jquery-1.11.1.min.js"></script>
    <script src="https://demo.smart-school.in/backend/usertemplate/assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="https://demo.smart-school.in/backend/usertemplate/assets/js/jquery.backstretch.min.js"></script>
    <script src="https://demo.smart-school.in/backend/usertemplate/assets/js/jquery.mCustomScrollbar.min.js"></script>
    <script src="https://demo.smart-school.in/backend/usertemplate/assets/js/jquery.mousewheel.min.js"></script>
</body>

</html>
<script type="text/javascript">
$(document).ready(function() {
    $('.login-form input[type="text"], .login-form input[type="password"], .login-form textarea').on('focus',
        function() {
            $(this).removeClass('input-error');
        });
    $('.login-form').on('submit', function(e) {
        $(this).find('input[type="text"], input[type="password"], textarea').each(function() {
            if ($(this).val() == "") {
                e.preventDefault();
                $(this).addClass('input-error');
            } else {
                $(this).removeClass('input-error');
            }
        });
    });
});
</script>
<script type="text/javascript">
function refreshCaptcha() {
    $.ajax({
        type: "POST",
        url: "https://demo.smart-school.in/site/refreshCaptcha",
        data: {},
        success: function(captcha) {
            $("#captcha_image").html(captcha);
        }
    });
}
</script>
<script>
function copy(email, password) {
    document.getElementById("form-username").value = email;
    document.getElementById("form-password").value = password;
}
</script>