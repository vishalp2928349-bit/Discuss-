<div class="container">
    <h2 class="heading">Ask A Question</h2>

<form action="./server/requests.php" method="post">
    <div class="offset-sm-3 col-6 margin-bottom-15">
     <label for="exampleInputEmail1" class="form-label">Question Title</label>
     <input type="text" name="title" class="form-control" id="title" placeholder="Enter your question" required>
  </div>
  
  <div class="offset-sm-3 col-6 margin-bottom-15">
     <label for="exampleInputEmail1" class="form-label">Question Descriptiion</label>
     <textarea type="text" name="description" class="form-control" id="description" placeholder="Quetion Description" required></textarea>
  </div>

  <?php
  include("category.php");
  ?>

  <div class="offset-sm-3 col-6">
  <button type="submit" name="ask" class="btn btn-primary">Submit</button>
  </div>
</form>
</div>