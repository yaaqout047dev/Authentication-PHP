<?php include "../../inc/header.php" ?>

<div class="container mt-5">


    <div class="container">
          <h2>Profile</h2>
  <div class="row">
    <div class="col-8 mx-auto">
      <h2>Name :  <?php echo $_SESSION['auth'][0]; ?></h2>
      <h3>Email : <?php echo $_SESSION['auth'][1]; ?></h3>
    </div>
  </div>
</div>
  
</div>

<?php include "../../inc/footer.php" ?>