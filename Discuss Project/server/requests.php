<?php
include("../common/config.php");

session_start();

if (isset($_POST['signup'])) {

    $username = $_POST['u_name'];
    $user_email = $_POST['u_email'];
    $user_pass = $_POST['u_password'];

    $user = $conn->prepare("INSERT INTO users (username, user_email, user_password) 
                            VALUES (?, ?, ?)");
    $user->bind_param("sss", $username, $user_email, $user_pass);


    $result = $user->execute();
    if ($result) {

        $_SESSION['user'] = [
            'username' => $username,
            'user_email' => $user_email
        ];
        header("location: /discuss");
    } else {
        echo "Not Registered";
    }
} else if (isset($_POST['login'])) {
    // print_r($_POST);
   $user_email = $_POST['u_email'];
    $user_pass = $_POST['u_password'];

    $query = "SELECT * FROM users 
              WHERE user_email = '$user_email' 
              AND user_password = '$user_pass'";

    $result = $conn->query($query);

    if ($result->num_rows == 1) {

        foreach ($result as $row) {
            $username = $row['username'];
        }

        $_SESSION['user'] = [
            'username' => $username,
            'user_email' => $user_email
        ];

        header("location: /discuss");
        exit();

    } else {

        $_SESSION['error'] = "Invalid email or password!";
        header("location: /client/login.php");
        exit();
    }
} else if (isset($_GET['logout'])) {
    session_unset();
    header("location: /discuss");
} else if (isset($_POST['ask'])) {
    print_r($_POST); 
}
?>