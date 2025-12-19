<?
    if(isset($_SESSION["code"]) == false) exit;
    if(isset($_POST["code"]) == false) exit;
    unset($_SESSION['preuser']);

    if($_SESSION["code"] == $_POST["code"]) {
        $_SESSION['preuser'];
    }
?>