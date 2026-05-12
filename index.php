<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php include("./client/commonFiles.php") ?>
   <title>Discuss Project</title>
</head>

<body>
   <?php
   session_start();
   include("./client/header.php");

   $isLoggedIn = isset($_SESSION['user']);

   if (isset($_GET['signup']) && !$isLoggedIn) {

      include("./client/signup.php");

   } else if (isset($_GET['login']) && !$isLoggedIn) {

      include("./client/login.php");

   } else if (isset($_GET['ask']) && $isLoggedIn) {
      include("./client/ask.php");

   } else if(isset($_GET['q_id'])) {
      $q_id = $_GET['q_id'];
      include("./client/question_details.php");
   } else if (isset($_GET['c_id'])) {
      $c_id = $_GET['c_id'];
      include('client/questions.php');

   } else if (isset($_GET['u_id'])) {
      $u_id = $_GET['u_id'];
      include('client/questions.php');
   } else if (isset($_GET['latest'])) {
      include('client/questions.php');
   } else if (isset($_GET['search'])) {
      $search = $_GET['search'];
      include('client/questions.php');
   } else {
      // echo "<h2 class='text-center mt-5'>Welcome to Discuss Website</h2>";
      // echo $_SESSION['user']['user_id'];
      include('client/questions.php');
      
      
   }
   ?>
</body>

</html>