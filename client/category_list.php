
    <div >
            <h1 class="heading">Categories</h1>
        <?php
            include("./common/config.php");
        $query = "SELECT * FROM `category`";
        $result = $conn->query($query);
        foreach($result as $row) {
            $name = ucfirst($row['name']);
            $c_id = $row['id'];
            echo  "<div class='row question-list'>
                <h4><a href='?c_id=$c_id'>$name</a></h4>
            </div>";
        }
        ?>
    </div>
