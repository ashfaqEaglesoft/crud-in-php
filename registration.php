<!DOCTYPE html>
<html lang="en">
  <?php include_once('includes/config.php'); ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
    body {
      background: linear-gradient(135deg, #71b7e6, #9b59b6);
      min-height: 100vh;
    }
    .card {
      border-radius: 1rem;
    }
</style>
</head>
<body>
  <?php include_once('includes/nav.php'); ?>
  

<section class="vh-150 d-flex align-items-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6 col-xl-5">

        <div class="card shadow-lg">
          <div class="card-body p-5">

            <h2 class="text-center mb-4 fw-bold">Create Account</h2>
            <p class="text-center text-muted mb-4">Join us today 🚀</p>

            <form action="" method="POST">

              <!-- Name -->
              <div class="form-outline mb-4">
                <input type="text" name="name" class="form-control form-control-lg" required />
                <label class="form-label">Your Name</label>
              </div>

              <!-- Email -->
              <div class="form-outline mb-4">
                <input type="email" name="email" class="form-control form-control-lg" required />
                <label class="form-label">Your Email</label>
              </div>

              <!-- Password -->
              <div class="form-outline mb-4">
                <input type="password" name="pass" class="form-control form-control-lg" required />
                <label class="form-label">Password</label>
              </div>

              <!-- Repeat Password -->
              <div class="form-outline mb-4">
                <input type="password" name="rpass" class="form-control form-control-lg" required />
                <label class="form-label">Repeat Password</label>
              </div>

              <!-- Terms -->
              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" required>
                <label class="form-check-label">
                  I agree to the <a href="#">Terms of Service</a>
                </label>
              </div>

              <!-- Button -->
              <div class="d-grid mb-3">
                <button type="submit" name="register"
                  class="btn btn-success btn-lg">
                  Register
                </button>
              </div>

              <p class="text-center text-muted mb-0">
                Already have an account?
                <a href="login.php" class="fw-bold text-success">Login here</a>
              </p>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>


 
</body>
</html>

<?php 
if (isset($_POST['register'])) {

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['pass'];
    $rpass = $_POST['rpass'];

    // simple password check
    if ($pass !== $rpass) {
        echo "<script>alert('Passwords do not match');</script>";
        exit;
    }

    $query = "INSERT INTO reg (name, email, pass, rpass) 
              VALUES ('$name', '$email', '$pass', '$rpass')";

    $data = mysqli_query($con, $query);

    if ($data) {
        echo "<script>alert('Data inserted successfully');</script>";
    } else {
        echo "Failed: " . mysqli_error($con);
    }
}
?>
