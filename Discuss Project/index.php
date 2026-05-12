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

   } else if (isset($_GET['ask'])) {
      include("./client/ask.php");

   } else {
      echo "<h2 class='text-center mt-5'>Welcome to Discuss Website</h2>";
   }
   ?>
</body>

</html>