<div class="container">
    <div class="row">
    <h1 class="heading">Question</h1>
    <div class="col-8">
        <?php
            include('./common/config.php');
            $query = "SELECT * FROM `question` WHERE `question_id` = $q_id";
            $result = $conn->query($query);
            $row = $result->fetch_assoc();

            $title = $row['que_title'];
            $description = $row['que_description'];
            $category_id = $row['que_category_id'];

            echo "<h4 class='margin-bottom-15 question-title'>Question: ".$title."</h4>";
            echo "<p class='margin-bottom-15'>".$description."</p>";
            include('answer.php');
        ?>
        <form action="./server/requests.php" method="post">
            <input type="hidden" name="question_id" value="<?php echo $q_id; ?>">
            <textarea class="form-control margin-bottom-15" name="answer" id="" placeholder="Write your answer..."></textarea>
            <button class="btn btn-primary" >Submit</button>
        </form>
    </div>
    <div class="col-4">
        
        <?php
            $categoryQuery = "SELECT `name` FROM `category` WHERE `id` = $category_id";
            $categoryResult = $conn->query($categoryQuery);
            $categoryRow = $categoryResult->fetch_assoc();

            echo "<h1>".ucfirst($categoryRow['name'])."</h1>";

            $query = "SELECT * FROM `question` WHERE `que_category_id` = $category_id and `question_id` != $q_id";

            $result = $conn->query($query);
        
            foreach($result as $row) {
            $title = $row['que_title'];
            $q_id = $row['question_id'];
            echo  "<div class='row question-list'>
                <h4><a href='?q_id=$q_id'>$title</a></h4>
            </div>";
            }

        ?>
    </div>
    </div>
</div>