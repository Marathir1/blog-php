<?php
session_start();
// If user shouldn't be here or is logged in, redirect to previous page

if(!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'])
{
    // If user shouldn't be here, redirect to previous page
    if(isset($_SESSION['last_page']))
        header('Location: '.$_SESSION['last_page']);
    else
        header('Location: index.php');
}

    function bbkoduj($zrodlo)
    {
        $zrodlo = trim($zrodlo);
        $zrodlo = htmlspecialchars($zrodlo);
        $zrodlo = preg_replace("#\[b\](.*?)\[/b\]#si", "<b>\\1</b>", $zrodlo);
        $zrodlo = preg_replace("#\[i\](.*?)\[/i\]#si", "<i>\\1</i>", $zrodlo);
        $zrodlo = preg_replace("#\[u\](.*?)\[/u\]#si", "<u>\\1</u>", $zrodlo);
        $zrodlo = preg_replace("#\[big\](.*?)\[/big\]#si", "<big>\\1</big>", $zrodlo);
        $zrodlo = preg_replace("#\[p\](.*?)\[\/p\]#si", "<p>\\1</p>", $zrodlo);
        $zrodlo = preg_replace("#\[center\](.*?)\[\/center\]#si", "<center>\\1</center>", $zrodlo);
        $zrodlo = nl2br($zrodlo);
        return $zrodlo;
    }
    if(isset($_POST["tresc_posta"]))
    {
        $tresc = bbkoduj($_POST['tresc_posta']);

        $valid_input = true;
        if($valid_input)
        {
            require_once "connect.php";
            mysqli_report(MYSQLI_REPORT_STRICT);
            $connection = new mysqli($host, $db_user, $db_password, $db_name);
            $naglowek = $_POST["naglowek_posta"];

            $id_usera = $_SESSION['user_ID'];
            //If everything is correct, insert new post into database
            if($connection->query("INSERT INTO `posts` VALUES (NULL,'$naglowek','$tresc',NULL,0,NULL,'$id_usera');"))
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
            $connection->close();
        }
    }
?>

<?php include_once 'scripts/header.php'; ?>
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
        <?php include "nav-bar.php"; ?>

        <h3>Utwórz nowy post</h3>

        <fieldset>
            <form name="create-post" method="post">
                <p><strong>Nagłówek posta</strong>: <input name="naglowek_posta" type="text" maxlength="200" required></p>
                <p><strong>Treść posta</strong>: <input name="tresc_posta" type="text" maxlength="2000" required></p>
                <?php if(isset($_SESSION['err_post']))
                {
                    echo '<div class="error">'.$_SESSION['err_post'].'</div>';
                    unset($_SESSION['err_post']);
                } ?>
                <p><input type="submit" value="Podgląd"></p>
            </form>
        </fieldset>
        <br/>



        <!-- responsiveness of the entire page #2 -->
    </div>
    <div class="w3-col" style="width:20%"><p></p></div>
</div>
</body>
</html>