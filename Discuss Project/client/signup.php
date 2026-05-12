<div class="container">
    <h2 class="heading">Sign Up</h2>

<form action="./server/requests.php" method="post">
    <div class="offset-sm-3 col-6 margin-bottom-15">
     <label for="exampleInputEmail1" class="form-label">User Name</label>
     <input type="text" name="u_name" class="form-control" id="u_name" placeholder="Enter your name" required>
  </div>
  <div class="offset-sm-3 col-6 margin-bottom-15">
    <label for="u_email" class="form-label">Email</label>
    <input type="email" name="u_email" class="form-control" id="u_email" aria-describedby="emailHelp" placeholder="abc@gmail.com" required>
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="offset-sm-3 col-6 margin-bottom-15">
    <label for="u_password" class="form-label">Password</label>
    <input type="password" name="u_password" class="form-control" id="u_password" required>
  </div>
  <div class="offset-sm-3 col-6">
  <button type="submit" name="signup" class="btn btn-primary">Sign Up</button>
  </div>
</form>
</div>