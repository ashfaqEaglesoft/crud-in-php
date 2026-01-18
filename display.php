<!DOCTYPE html>
<html lang="en">
<?php include_once('includes/config.php'); ?>
<head>
    <meta charset="UTF-8">
    <title>User List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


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

<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-lg">
                <div class="card-body p-4">

                    <h3 class="text-center fw-bold mb-4">Registered Users</h3>

                    <div class="table-responsive">
                        
                        <table class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th>Repeat Password</th>
                                    <th>Action</th> 
                                </tr>
                            </thead>
                            <tbody>

                            <?php
                            $query = "SELECT * FROM reg";
                            $result = mysqli_query($con, $query);

                            if (mysqli_num_rows($result) > 0) {
                                $count = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <tr>
                                    <td><?= $count++; ?></td>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td><?= htmlspecialchars($row['pass']); ?></td>
                                    <td><?= htmlspecialchars($row['rpass']); ?></td>
<!-- update and delete row code  -->
                                <td>
                                <a href="update.php?id=<?= $row['id']; ?>" 
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="delete.php?id=<?= $row['id']; ?>" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this record?');">
                                    Delete
                                </a>
                                </td>



                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="5" class="text-danger fw-bold">
                                        No records found
                                    </td>
                                </tr>
                            <?php } ?>

                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-3">
                        <a href="registration.php" class="btn btn-success">
                            Add New User
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
