<?php
session_start();
// Agar session pehle se true hai toh false kar dega, aur false hai toh true
if(!isset($_SESSION['use_wallet']) || $_SESSION['use_wallet'] == false){
    $_SESSION['use_wallet'] = true;
} else {
    $_SESSION['use_wallet'] = false;
}
echo "success";
?>