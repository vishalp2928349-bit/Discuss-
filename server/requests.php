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
            'user_email' => $user_email,
            'user_id' => $user->insert_id
        ];
        header("location: /discuss");
    } else {
        echo "Not Registered";
    }
} else if (isset($_POST['login'])) {
    // print_r($_POST);
    $user_email = $_POST['u_email'];
    $user_pass = $_POST['u_password'];
    $username = "";
    $user_id = 0;

    $query = "SELECT * FROM users 
              WHERE user_email = ? 
              AND user_password = ?";

    $result = $conn->query($query);
    $stmt = $conn->prepare($query);

    $stmt->bind_param("ss", $user_email, $user_pass);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        foreach ($result as $row) {
            $username = $row['username'];
            $user_id = $row['id'];
        }

        $_SESSION['user'] = [
            'username' => $username,
            'user_email' => $user_email,
            'user_id' => $user_id
        ];

        header("location: /discuss");
        exit();

    } else {

        $_SESSION['error'] = "Invalid email or password!";
        header("location: /discuss/?login");
        exit();
    }
} else if (isset($_GET['logout'])) {
    session_unset();
    header("location: /discuss");
    exit();
} else if (isset($_POST['ask'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category'];
    $user_id = $_SESSION['user']['user_id'];

    $question = $conn->prepare("INSERT INTO question (que_title, que_description, que_category_id, user_id) 
                            VALUES (?, ?, ?, ?)");
    $question->bind_param("ssii", $title, $description, $category_id, $user_id);


    $result = $question->execute();

    if ($result) {

        header("location: /discuss");
    } else {
        echo "Not Submitted";
    }
} else if(isset($_POST['answer'])) {
    $answer = $_POST['answer'];
    $question_id = $_POST['question_id'];
    $user_id = $_SESSION['user']['user_id'];

    $question = $conn->prepare("INSERT INTO answers (answer, que_id, user_id) 
                            VALUES (?, ?, ?)");
    $question->bind_param("sii", $answer, $question_id, $user_id);
    $result = $question->execute();

    if ($result) {
        header("location: /discuss?q_id=$question_id ");
    } else {
        echo "Answer not submitted";
    }
} else if (isset($_GET['delete'])) {
    $q_id = $_GET['delete'];
    $query = "DELETE FROM `question` WHERE `question_id` = ?";
    $delete = $conn->prepare($query);
    $delete->bind_param('i' , $q_id);
    $result = $delete->execute();

    if ($result) {
        header("location: /discuss");
    } else {
        echo "Question not deleted";
    }
}
?>