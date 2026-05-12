<div class="offset-sm-3 col-6 margin-bottom-15">
     <label for="category" class="form-label">Category</label>
     <select class="form-control" name="category" id="category">
        <option class="form-control" value="" >Select a Category</option>
        <?php
        include("./common/config.php");
        $query = "SELECT * FROM category";
        $result =$conn->query($query);
        foreach ($result as $row) {
            $id = $row['id'];
            $name = ucfirst($row['name']);
            echo "<option value=$id >$name</option>";
        }
        ?>
        <!-- <option class="form-control" value="coding">Coding</option> -->
     </select>
  </div>