<?php

    session_start();
    $_SESSION['last_page'] = $_SERVER['PHP_SELF'];

    $post_title = "Squid Game - najnowszy hit!";
    $post_body = '1Najnowszy serial Netflixa pt "Squid Game" stał się ostatnio popularny na całym świecie i osiągnął niezwykłą oglądalność. Jest to tym bardziej zaskakujące, że aktorzy mówią po koreańsku...';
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


        <div class="main-content">
            <div class="articles">

                    <article id="post">
                <div class="post-header">
                    <h2><?php echo $post_title ?></h2>
                </div>
                <div class="post-content">
                    <p>
                    <?php echo $post_body ?>
                    </p>
                    <p><a href="#" class="w3-button w3-black">Zobacz więcej...</a></p>
                </div>
            </article>

            </div>

            <?php
            //Obsługa i walidacja danych z formularza
            $nickErr = $emailErr = $commErr = "";
            $nick = $email = $comment = "";
            $validInput = true;

            if($_SERVER["REQUEST_METHOD"] == "POST") {
                if(empty($_POST["nick"])) {
                    $nickErr = "<br/>Należy podać nick";
                    $validInput = false;
                }
                else {
                    $nick = test_input($_POST["nick"]);
                }
                if(empty($_POST["email"])) {
                    $emailErr = "<br/>Należy podać email";
                    $validInput = false;
                }
                else {
                    $email = test_input($_POST["email"]);
                }
                if(empty($_POST["commentText"])) {
                    $commErr = "<br/>Pole na komentarz nie może być puste";
                    $validInput = false;
                }
                else {
                    $comment = test_input($_POST["commentText"]);
                }
                /*//if valid then redirect
                 if($validInput) {
                     header('comments.php');
                     exit();
                 }
                */
            }
            //dla bezpieczenstwa danych
            function test_input($data) {
                $data = trim($data);
                $data = stripslashes($data);
                $data = htmlspecialchars($data);
                return $data;
            }?>

            <fieldset>
                <?php
                if(isset($_SESSION['loggeed_in'])) echo '
                <form name="comment-form" method="post" action="comments.php<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                    <p><strong>Treść komentarza</strong>: <input type="text" name="commentText" maxlength="500"></p>
                    <p><input type="submit" value="Utwórz komentarz"></p>
                </form> ';
                else
                    echo 'Zaloguj się, aby napisać komentarz.'
                ?>
            </fieldset>
        </div>


        <!-- responsiveness of the entire page #2 -->
    </div>
    <div class="w3-col" style="width:20%"><p></p></div>
</div>
</body>
</html>