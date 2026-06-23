<?php
require '../classes/Product.php';

$product = new Product;
$get_product = $product->getProduct($_GET['id']);






?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <nav class="navbar navbar-expand" style="margin-bottom: 80px; ">
        <div class="container-fluid">
            <a href="dashboard.php" class="navbar-brand text-start"><i class="fa-solid fa-house fs-3"></i>
            </a>
            <div class="navbar-nav">
                <form action="../actions/logout.php" method="post" class="d-flex ms-2">
                    <button type="submit" class="text-danger bg-transparent border-0"><i class="fa-solid fa-user-xmark fs-3"></i></button>
                </form>
            </div>
        </div>
    </nav>

        <main>
    <div class="container w-25 mx-auto mt-5">
        <form action="../actions/edit-product.php?id=<?= $get_product['id'] ?>" method="post">
        <div class="row text-center">
            <h1 class="text-warning mb-3 fw-bold" ><i class="fa-solid fa-pen-to-square"></i> Edit Product</h1>
        </div>
        <div class="mb-3">
            <label for="product-name" class="form-label text-secondary">Product Name</label>
            <input type="text" name="product_name" id="product-name" class="form-control w-100" required autofocus value="<?= $get_product['product_name'] ?>">
        </div>
        <div class="mb-5">
            <div class="row">
                <div class="col">
                    <label for="price" class="form-label text-secondary">Price</label>
                    <div class="input-group">
                        <div class="input-group-text text-secondary">$</div>
                    <input type="number" name="price" id="price" class="form-control " required value="<?= $get_product['price'] ?>">
                    </div>
                </div>
                <div class="col">
                    <label for="quantity" class="form-label text-secondary">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="<?= $get_product['quantity'] ?>">
                </div>
            </div>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-warning w-100">Edit</button>
        </div>
        </form>
    </div>
    </main>

</body>

</html>