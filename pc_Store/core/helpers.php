<?php
function getrequestType(){
    return $_SERVER['REQUEST_METHOD'];
 }
function postMethod(){
    if (getrequestType()=="POST") {
        return true;
    }
    return false ;
}
function getMethod(){
    if (getrequestType()=="GET") {
        return true;
    }
    return false ;
}
?>