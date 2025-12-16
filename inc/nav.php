  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Employee Management</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="/task-7/index.php">Home</a>
          </li>
          <?php if(!isset($_SESSION['auth'])) : ?>
          <li class="nav-item">
            <a class="nav-link" href="/task-7/views/auth/register.php">Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/task-7/views/auth/login.php">Login</a>
          </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/task-7/views/auth/profile.php">Profile</a></li>
              <?php endif; ?>

              <?php if(isset($_SESSION['auth'])) : ?>
          <li class="nav-item">
            <a class="nav-link btn btn-danger logout-btn text-white px-3 mx-2" href="/task-7/views/auth/logout.php">Logout</a>
          </li>
            <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>