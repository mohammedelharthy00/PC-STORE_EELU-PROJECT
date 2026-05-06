<?php
function sessionStor($key,$value){
    $_SESSION[$key]=$value;
}  

function sessionRemove($key){
   if(isset($_SESSION[$key])){
    unset($_SESSION[$key]);
    session_destroy();
   }
}


?>
