<?php
$conn = mysqli_connect("localhost", "root", "","pc_store");
if (!$conn) {
    die("conection failed " . mysqli_connect_error());
}