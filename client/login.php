<div class="container">
<h2 class="heading">Login</h2>

<form method="post" action="./server/requests.php">

<div class="offset-sm-3 col-6 margin-bottom-15">
<label class="form-label">Email</label>
<input type="email" class="form-control" name="u_email" placeholder="abc@gmail.com">
</div>

<div class="offset-sm-3 col-6 margin-bottom-15">
<label class="form-label">Password</label>
<input type="password" class="form-control" name="u_password">
</div>

<div class="offset-sm-3 col-6 margin-bottom-15">
<button type="submit" name="login" class="btn btn-primary">Login</button>
</div>

<div class="offset-sm-3 col-6 margin-bottom-15">
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['error'])) {
    echo "<p class='form-control' style='color:red;'>".$_SESSION['error']."</p>";
    unset($_SESSION['error']);
}
?>
</div>
</form>
</div>
