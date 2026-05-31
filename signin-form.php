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

?>

<?php include 'scripts/header.php'; ?>

    <!--    <link rel="stylesheet" type="text/css" href="styles/main.css">-->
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
        <?php include_once "nav-bar.php"; ?>

        <h3>Logowanie</h3>

        <fieldset id="signin-fieldset">
            <form name="form" method="post" action="signin-verify.php">
                <p><strong>Login</strong>: <input name="login" type="text" maxlength="40" required></p>
                <p><strong>Hasło</strong>: <input name="password" type="password" maxlength="40" required></p>
                <p><input type="submit" value="Zaloguj się"></p>
            </form>
            <p><a class="link" href="register-form.php">Nie masz jeszcze konta?</a></p>
        </fieldset>
        <br/>
        <?php if(isset($_SESSION['err_message']))
        {
            $message = $_SESSION['err_message'];
            echo '<p><span style="color:red;">'.$message.'</span></p>';
            unset($_SESSION['err_message']);
        } ?>


        <!-- responsiveness of the entire page #2 -->
    </div>
    <div class="w3-col" style="width:20%"><p></p></div>
</div>
</body>
</html>