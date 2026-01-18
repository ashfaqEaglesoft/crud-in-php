<?php
include_once('includes/config.php');

$id = $_GET['id'];

$query = "SELECT * FROM reg WHERE id = $id";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update User</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">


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

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">

      <div class="card shadow-lg">
        <div class="card-body p-5">

          <h3 class="text-center fw-bold mb-4">Update User</h3>

          <form method="POST">

            <!-- Name -->
            <div class="form-outline mb-4">
              <input type="text" name="name" class="form-control form-control-lg"
                     value="<?= htmlspecialchars($row['name']); ?>" required>
              <label class="form-label">Name</label>
            </div>

            <!-- Email -->
            <div class="form-outline mb-4">
              <input type="email" name="email" class="form-control form-control-lg"
                     value="<?= htmlspecialchars($row['email']); ?>" required>
              <label class="form-label">Email</label>
            </div>

            <!-- Password -->
            <div class="form-outline mb-4">
              <input type="text" name="pass" class="form-control form-control-lg"
                     value="<?= htmlspecialchars($row['pass']); ?>" required>
              <label class="form-label">Password</label>
            </div>

            <!-- Repeat Password -->
            <div class="form-outline mb-4">
              <input type="text" name="rpass" class="form-control form-control-lg"
                     value="<?= htmlspecialchars($row['rpass']); ?>" required>
              <label class="form-label">Repeat Password</label>
            </div>

            <!-- Buttons -->
            <div class="d-grid gap-2">
              <button type="submit" name="update" class="btn btn-success btn-lg">
                Update
              </button>
              <a href="display.php" class="btn btn-secondary">
                Back
              </a>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>

<?php
// UPDATE LOGIC
if (isset($_POST['update'])) {

  $name  = $_POST['name'];
  $email = $_POST['email'];
  $pass  = $_POST['pass'];
  $rpass = $_POST['rpass'];

  if ($pass !== $rpass) {
    echo "<script>alert('Passwords do not match');</script>";
    exit;
  }

  $updateQuery = "
    UPDATE reg 
    SET name='$name', email='$email', pass='$pass', rpass='$rpass'
    WHERE id=$id
  ";

  if (mysqli_query($con, $updateQuery)) {
    echo "<script>
      alert('Data updated successfully');
      window.location.href='display.php';
    </script>";
  } else {
    echo "Update Failed: " . mysqli_error($con);
  }
}
?>
