<?php
function required($input)
{
    if (empty($input)) {
        return true;
    }
    return false;
}
function isNotString($input) {
    return preg_match('~[0-9]~', $input);
}
function english_only($input) {
    return !preg_match("/^[a-zA-Z]+$/", $input);
}
function minInput($input, $length)
{
    if (strlen($input) < $length) {
        return true;
    }
    return false;
}
function isNumber($input) {
    return is_numeric($input); 
}
function maxInput($input, $length)
{
    if (strlen($input) > $length) {
        return true;
    }
    return false;
}
function emailInput($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    }
    return false;
}
