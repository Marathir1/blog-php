<?php
    session_start();
    // If user shouldn't be here or is logged in, redirect to previous page

    if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'])
    {
        // If user shouldn't be here, redirect to previous page
        if(isset($_SESSION['last_page']))
            header('Location: '.$_SESSION['last_page']);
        else
            header('Location: index.php');
    }

    // Process form and register new user
    // Validate input from registration form
    if(isset($_POST['email']))
    {
        $valid_input = true;

        if(strlen($_POST['login'])<5 || strlen($_POST['login'])>20)
        {
            $valid_input = false;
            $_SESSION['err_login'] = "Nick musi posiadać od 5 do 20 znaków!";
        }
        if(!ctype_alnum($_POST['login']))
        {
            $valid_input = false;
            $_SESSION['err_login'] = "Nick musi składać się tylko ze znaków alfanumerycznych! (bez polskich znaków)";
        }
        //Email validation
        $email = $_POST['email'];
        $emailB = filter_var($email, FILTER_SANITIZE_EMAIL);
        if(!filter_var($emailB, FILTER_VALIDATE_EMAIL) || $emailB!=$email)
        {
            $valid_input = false;
            $_SESSION['err_email'] = "Wprowadź poprawny adres e-mail!";
        }

        if(!ctype_alnum($_POST['login']))
        {
            $valid_input = false;
            $_SESSION['err_login'] = "Nick musi składać się tylko ze znaków alfanumerycznych! (bez polskich znaków)";
        }
        if($_POST['pass1'] != $_POST['pass2'])
        {
            $valid_input = false;
            $_SESSION['err_pass1'] = "Wpisane hasła muszą być identyczne!";
        }
        if(strlen($_POST['pass1'])<8 || strlen($_POST['pass1'])>30)
        {
            $valid_input = false;
            $_SESSION['err_pass1'] = "Hasło musi posiadać od 8 do 30 znaków!";
        }
        if(!$_POST['accept'])
        {
            $valid_input = false;
            $_SESSION['err_accept'] = "Musisz zaakceptować regulamin!";
        }

        // Check CAPTCHA with secret key
        $secret_key = "6LfAseYdAAAAADltJ0AxKpqu3_vRgoulmOKRQ00V";
        $check_captcha = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST[
                'g-recaptcha-response']);
        $response = json_decode($check_captcha);

        if(!$response->success)
        {
            $valid_input = false;
            $_SESSION['err_captcha'] = "Potwierdź, że nie jesteś botem!";
        }

        // Hash a password
        $pass_hash = password_hash($_POST['pass1'], PASSWORD_DEFAULT);

        // --- If everything correct
        if($valid_input)
        {
            // Hash a password
            $pass_hash = password_hash($_POST['pass1'], PASSWORD_DEFAULT);

            require_once "connect.php";
            mysqli_report(MYSQLI_REPORT_STRICT);

            try
            {
                $connection = new mysqli($host, $db_user, $db_password, $db_name);

                if($connection->connect_errno!=0) //0- connection success
                {
                    throw new Exception(mysqli_connect_errno());
                }
                else
                {
                    //does email already exist in db?
                    $result = $connection->query("SELECT user_ID FROM users WHERE email='$email'");
                    if(!$result)
                        throw new Exception($connection->error);
                    if($result->num_rows>0)
                    {
                        $valid_input = false;
                        $_SESSION['err_email'] = "Ten adres e-mail jest już zajęty!";
                    }
                    //does username already exist in db?
                    $login = $_POST['login'];
                    $result = $connection->query("SELECT user_ID FROM users WHERE username='$login'");
                    if(!$result)
                        throw new Exception($connection->error);
                    if($result->num_rows>0)
                    {
                        $valid_input = false;
                        $_SESSION['err_login'] = "Ten login jest już zajęty!";
                    }

                    if($valid_input)
                    {
                        //If everything is correct, insert new user into database
                        if($_POST['adult'])
                            $adult=1;
                        if($connection->query("INSERT INTO `users` VALUES (NULL,'$login','$pass_hash','$email','$adult','Not_Verified');"))
                        {
                            // Redirect to previous page
                            if(isset($_SESSION['last_page']))
                                header('Location: '.$_SESSION['last_page']);
                            else
                                header('Location: index.php');
                        }
                        else
                        {
                            throw new Exception($connection->error);
                        }
                    }

                    $connection->close();
                }

            }
            catch(Exception $ex)
            {
                echo '<span style="color:red;">Błąd serwera! Przepraszamy i zachęcamy do rejestracji w innym terminie!</span>';
                //echo '<br/>Informacja developerska: '.$ex;
            }
        }
    }


?>

<?php include_once 'scripts/header.php'; ?>
    <!--    <link rel="stylesheet" type="text/css" href="styles/main.css">-->
    <style>
        .error {
            color:red;
        }
    </style>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

<header style="background-color: black; height: 5em; color: white; font-size: 2em; text-align: center;">
    wrewrwrwr
</header>
<!-- responsiveness of the entire page #1 -->
<div class="w3-row">
    <div class="w3-col" style="width:20%"><p></p></div>
    <div class="w3-col" style="width:60%"><p></p>

        <!--    navigation bar -->
        <?php include "nav-bar.php"; ?>

        <h3>Rejestracja</h3>

        <fieldset id="signin-fieldset">
            <form name="form" method="post">
                <p><strong>Login</strong>: <input name="login" type="text" maxlength="50" required></p>
                <?php if(isset($_SESSION['err_login']))
                {
                    echo '<div class="error">'.$_SESSION['err_login'].'</div>';
                    unset($_SESSION['err_login']);
                } ?>
                <p><strong>E-mail</strong>: <input name="email" type="email" maxlength="50" required></p>
                <?php if(isset($_SESSION['err_email']))
                {
                    echo '<div class="error">'.$_SESSION['err_email'].'</div>';
                    unset($_SESSION['err_email']);
                } ?>
                <p><strong>Hasło</strong>: <input name="pass1" type="password" maxlength="50" required></p>
                <?php if(isset($_SESSION['err_pass1']))
                {
                    echo '<div class="error">'.$_SESSION['err_pass1'].'</div>';
                    unset($_SESSION['err_pass1']);
                } ?>
                <p><strong>Powtórz hasło</strong>: <input name="pass2" type="password" maxlength="40" required></p>
                <p><label><input name="adult" type="checkbox"> Jestem pełnoletni(-a)*</label></p>
                <p><label><input name="accept" type="checkbox" required> Akceptuję regulamin serwisu</label></p>
                <?php if(isset($_SESSION['err_accept']))
                {
                    echo '<div class="error">'.$_SESSION['err_accept'].'</div>';
                    unset($_SESSION['err_accept']);
                } ?>
                <div class="g-recaptcha" data-sitekey="6LfAseYdAAAAAElH6U0gNBu3f_Rgfovb2USA3s3z"></div>
                <?php if(isset($_SESSION['err_captcha']))
                {
                    echo '<div class="error">'.$_SESSION['err_captcha'].'</div>';
                    unset($_SESSION['err_captcha']);
                } ?>
                <p><input type="submit" value="Zarejestruj się"></p>
            </form>
        </fieldset>
        *-opcjonalne
        <p><a class="link" href="signin-form.php">Masz już konto?</a></p>
        <br/>



        <!-- responsiveness of the entire page #2 -->
    </div>
    <div class="w3-col" style="width:20%"><p></p></div>
</div>
</body>
</html>