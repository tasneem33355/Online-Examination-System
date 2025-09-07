
<?php 
    session_start();

    function successMessage($msgText) {
        ECHO "
            <div class='alert alert-success'>
                $msgText
            </div>
        ";
    }

    function failureMessage($msgText) {
        ECHO "
            <div class='alert alert-danger'>
                $msgText
            </div>
        ";
    }

    function redirectTo($url='', $noOfSecs=0) {

        header("refresh:$noOfSecs; url={$url}");
    }

function isLogged() {
        if(isset($_SESSION['userLogged']) && $_SESSION['userLogged'] === true) {
            return true;
        } else {
            return false;
        }
    }

    function adminIsLogged() {
        if(isset($_SESSION['adminLogged']) && $_SESSION['adminLogged'] === true) {
            return true;
        } else {
            return false;
        }
    }

