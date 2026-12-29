<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand">my commerce</a>
        <a href="login.php" class="btn btn-warning">Login</a>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">Our Products</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">

                <h4 class="">mobile</h4>
                <h5 class="">$15000</h5>
                <a href="order.php?product=mobile" class="btn btn-primary">buy now</a>
                </div>
            </div>
        </div>

       <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">

                <h4 class="">laptop</h4>
                <h5 class="">$45000</h5>
                <a href="order.php?product=laptop" class="btn btn-primary">buy now</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">

                <h4 class="">headphone</h4>
                <h5 class="">$2000</h5>
                <a href="order.php?product=headphone" class="btn btn-primary">buy now</a>
                </div>
            </div>
        </div>

    </div>
</div>
    
</body>
</html>