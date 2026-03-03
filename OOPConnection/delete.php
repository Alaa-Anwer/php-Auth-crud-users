<?php
require "DB.php";

$db = DB::getInstance();

if (isset($_GET['id'])) {
    $db->delete("users", $_GET['id']);
    header("location:allusers.php");
    exit;
}
