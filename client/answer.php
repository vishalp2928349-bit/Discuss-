<div class="container">
    <div class="offset-sm-1">
        <h4>Answers: </h4>
        <?php
        $query = "SELECT DISTINCT answer FROM `answers` WHERE `que_id` = '$q_id'";
        $result = $conn->query($query);
        foreach($result as $row) {
            $answer = $row['answer'];

            echo "<div class='row'> <p class='answer-wrapper'>".$answer."</p></div>";
        }
        
        ?>
    </div>
</div>