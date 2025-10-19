<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
    <body>
        <?php 
            include './navbar.php';
        ?>
    <div class="d-flex justify-content-center">
    <div class="card m-5" style="width:500px">
        <h3 class="card-header d-flex justify-content-center">Admin login</h3>
        <form class="card-body" action="./home.php" method="post">
            <label for="username">Username</label>
            <input type="text" class="form-control" required name="username"/>
            <label for="username">Password</label>
            <input type="password" class="form-control" required name="password"/>
            <div class="d-flex justify-content-end"><input type="submit" class="btn btn-success mt-2"/></div>
        </form>
    </div>
    </div>
    </body>
</html>