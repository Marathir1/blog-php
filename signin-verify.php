<?php

    session_start();

    if(!isset($_POST['login']) || !isset($_POST['password']))
    {
        header('Location: index.php');
        exit();
    }

    require_once "connect.php";

    $connection = @new mysqli($host, $db_user, $db_password, $db_name);

    if($connection->connect_errno!=0)
    {
        echo "Error: ".$connection->connect_errno;
    }
    else
    {
        $login = $_POST['login'];
        $password = $_POST['password'];

        $login = htmlentities($login, ENT_QUOTES, "UTF-8");


//        $sql = "SELECT * FROM users WHERE username='$login' AND password='$password'";

        if($result = @$connection->query(
            sprintf("SELECT * FROM users WHERE username='%s'",
                mysqli_real_escape_string($connection, $login))))
        {
            $num_users = $result->num_rows;
            if($num_users>0)
            {
                $row = $result->fetch_assoc()

                if(password_verify($password, $row['password']))
                {
                    $_SESSION['user_ID'] = $row['user_ID'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['adult'] = $row['adult'];
                    $_SESSION['permission'] = $row['permission'];
                    $_SESSION['logged_in'] = true;

                    unset($_SESSION['err_message']);
                    $result->close();

                    // Go to page before signin-form/register-form
                    if (isset($_SESSION['last_page']))
                        header('Location: ' . $_SESSION['last_page']);
                    else
                        header('Location: index.php');
                }
                else
                {
                    $_SESSION['err_message'] = "Wprowadzono błędne dane!";
                    header('Location: signin-form.php');
                }
            }
            else
            {
                $_SESSION['err_message'] = "Wprowadzono błędne dane!";
                header('Location: signin-form.php');
            }
        }



        $connection->close();
    }

?>


