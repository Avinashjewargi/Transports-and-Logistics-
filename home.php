<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5; /* Light gray background for the entire page */
        }
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .card-body {
            background-color: #ffffff; /* White background for card body */
            border-radius: 10px;
        }
        .card-title {
            color: #333; /* Darker text color for contrast */
        }
        .btn-primary {
            background-color: #007bff; /* Bootstrap primary color */
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3; /* Darker shade for hover effect */
        }
    </style>
</head>
<body>
    <?php
    include './navbar.php';

    if (isset($_POST['username']) && isset($_POST['password']) &&
        $_POST['username'] == "admin" && $_POST['password'] == "1234") {
        ?>
        <div class="container mt-5">
            <h2 class="text-center mb-4">Service Dashboard</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Each card represents a record -->
                <div class="col">
                    <div class="card text-center h-100 border-light shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Transport Records</h5>
                            <a href="./trans_rec.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center h-100 border-light shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Driver Records</h5>
                            <a href="./dri_rec.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center h-100 border-light shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Route Records</h5>
                            <a href="./ro_rec.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center h-100 border-light shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Assignment Records</h5>
                            <a href="./ass_rec.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center h-100 border-light shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Trucking Records</h5>
                            <a href="./tru_rec.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center h-100 border-light shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Customer Records</h5>
                            <a href="./cus_rec.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center h-100 border-light shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Shipment Records</h5>
                            <a href="./shi_rec.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } else {
        ?>
        <div class="container mt-5">
            <div class="alert alert-danger text-center" role="alert">
                Invalid username or password
            </div>
        </div>
        <?php
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
