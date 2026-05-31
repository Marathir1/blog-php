<?php
    echo '
        <nav class="w3-bar w3-black">
            <a href="index.php" class="w3-bar-item w3-button w3-mobile">Strona główna</a>
            <div class="w3-dropdown-hover w3-mobile">
                <button class="w3-button">Posty</button>
                <div class="w3-dropdown-content w3-bar-block w3-card-4">
                    <a href="#" class="w3-bar-item w3-button">Przeglądaj</a>';
            if(isset($_SESSION['permission']) && $_SESSION['permission']!='Not_Verified')
              echo '<a href="create-post.php" class="w3-bar-item w3-button">Utwórz post</a>';
    echo '            </div>
            </div>
            <div class="w3-dropdown-hover w3-mobile">
                <button class="w3-button">Konto</button>
                <div class="w3-dropdown-content w3-bar-block w3-card-4">';

                     if(isset($_SESSION['permission']) && $_SESSION['permission']=='Admin')
                         echo'
                    <a href="#" class="w3-bar-item w3-button">Panel Admina</a>';
                        if(!isset($_SESSION['username']))
                        echo '
                    <a href="signin-form.php" class="w3-bar-item w3-button">Logowanie</a>
                    <a href="register-form.php" class="w3-bar-item w3-button">Rejestracja</a>';
                        else echo '
                    <a href="signout.php" class="w3-bar-item w3-button">Wyloguj się</a>';

            echo '</div>
            </div>';
             echo '
            <a href="#" class="w3-bar-item w3-button w3-mobile">Kontakt</a>';
    if(isset($_SESSION['username'])) echo '
            <div class="w3-bar-item w3-mobile w3-right">'.$_SESSION['username'].'</div>';
    echo '</nav>';

?>