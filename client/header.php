<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand" href="./">
      <img src="./public/logo.png" alt="Logo" class="logo-img">
    </a>

    <!-- Toggle Button (for mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
        data-bs-target="#navbarSupportedContent" 
        aria-controls="navbarSupportedContent" 
        aria-expanded="false" 
        aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link active" href="./">Home</a>
        </li>

        <?php if (isset( $_SESSION['user']['username'])) { ?>
        <li class="nav-item">
          <a class="nav-link" href="./server/requests.php?logout=true">Logout(<?php echo ucfirst($_SESSION['user']['username']);?>)</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="?ask=true">Ask Question</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?u_id=<?php echo $_SESSION['user']['user_id'] ?>">My Questions</a>
        </li>
        <?php } ?>

        <?php if (!isset( $_SESSION['user']['username'])) { ?>

        <li class="nav-item">
          <a class="nav-link" href="?login=true">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?signup=true">Sign Up</a>
        </li>
        <?php } ?>

        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Category
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Programming</a></li>
            <li><a class="dropdown-item" href="#">Technology</a></li>
            <li><a class="dropdown-item" href="#">General</a></li>
          </ul>
        </li> -->

        <li class="nav-item">
          <a class="nav-link" href="?latest=true">Latest Question</a>
        </li>

      </ul>

      <!-- Search -->
      <form class="d-flex" action="">
        <input class="form-control me-2" name="search" type="search" placeholder="Search questions...">
        <button class="btn btn-primary" type="submit">Search</button>
      </form>

    </div>
  </div>
</nav>
