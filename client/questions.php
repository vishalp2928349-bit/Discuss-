<div class="container">
    <div class="row">

        <div class="col-8">
            <h1 class="heading">Questions</h1>
            <?php
            include("./common/config.php");

            if (isset($_GET['c_id'])) {

                $c_id = $_GET['c_id'];

                $query = "SELECT * FROM `question`
              WHERE `que_category_id` = $c_id";

            } else if (isset($_GET['u_id'])) {

                $u_id = $_GET['u_id'];

                $query = "SELECT * FROM `question`
              WHERE `user_id` = $u_id";

            } else if (isset($_GET['latest'])) {

                $query = "SELECT * FROM `question`
              ORDER BY `question_id` DESC";

            } else if (isset($_GET['search'])) {

                $search = $_GET['search'];

                $query = "SELECT * FROM `question`
              WHERE `que_title`
              LIKE '%$search%'";

            } else {

                $query = "SELECT * FROM `question`";
            }

            $result = $conn->query($query);

            foreach ($result as $row) {

                $title = $row['que_title'];
                $q_id = $row['question_id'];

                echo "<div class='row question-list'>
            <h4 class='my-question'>
            <a href='?q_id=$q_id'>$title</a>";

                if (isset($u_id)) {
                    echo "<a href='./server/requests.php?delete=$q_id'>Delete</a>";
                }

                echo "</h4></div>";
            }
            ?>
    </div>
    <div class="col-4">
        <?php
        include('category_list.php');
        ?>
    </div>
    </div>
</div>