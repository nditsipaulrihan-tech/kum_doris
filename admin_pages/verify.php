<?php
if (!isset($_SESSION['name'])) {
  header("Location: ../admin.php");
  exit();
  }
  include('connection.php');
?>