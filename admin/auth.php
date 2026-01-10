<?php
session_start();

if (!isset($_SESSION['token']) || $_SESSION['token'] === '') {
    header("Location: ../login.html");
    exit;
}
