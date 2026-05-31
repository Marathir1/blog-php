<?php
    session_start();
    $_SESSION['last_page'] = $_SERVER['PHP_SELF'];

    //GET POSTS FROM DATABASE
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
            //If everything is correct, load up to 10 most recent posts
            if($result = @$connection->query("SELECT * FROM `posts` `p` NATURAL JOIN `users` `u` ORDER BY `p`.`visible` DESC, `p`.`post_ID` DESC;"))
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
    catch(Exception $ex)
    {
        echo '<span style="color:red;">Błąd serwera!</span>';
        //echo '<br/>Informacja developerska: '.$ex;
    }
?>

<?php include_once 'scripts/header.php'; ?>
<!--    <link rel="stylesheet" type="text/css" href="styles/main.css">-->

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WZFFHF5PEF"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-WZFFHF5PEF');
    </script>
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


    <div class="main-content">
        <div class="articles">
            <?php
            for($i=1; $i<=3; $i++) {
                $vartitle = "tytul$i";
                $varcontent = "tresc$i";
                echo '
                        <article class=\"post\" id=\"post$i\">
                    <div class=\"post-header\">
                        <h2>';
                echo $$vartitle;
                echo '</h2>
                    </div>
                    <div class=\"post-content\">
                        <p>';
                echo $$varcontent;
                echo '
                        </p>
                        <p><a href="#" class="w3-button w3-black">Zobacz więcej...</a></p>
                    </div>
                </article>';

            }
            ?>
        </div>
    </div>


<!-- responsiveness of the entire page #2 -->
    </div>
    <div class="w3-col" style="width:20%"><p></p></div>
</div>
</body>
</html>