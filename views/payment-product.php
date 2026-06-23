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
    <title>Payment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../assets/css/style.css">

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
            <form action="../actions/payment.php?id=<?=$get_product['id']  ?>" > method="post">
                <div class="row text-center">
                    <h1 class="text-success mb-3 fw-bold"><i class="fa-solid fa-cash-register"></i> Payment</h1>
                </div>
                <div class="mb-3">
                    <label for="product-name" class="form-label text-secondary">Product Name</label>
                    <input type="text" name="product_name" id="product-name" class="form-control w-100 fw-bold buy-product-form" required value="<?= $get_product['product_name'] ?>">
                </div>
                <div class="mb-3">
                    <div class="row">
                        <div class="col">
                            <label for="price" class="form-label buy-label text-secondary">Price</label>
                            <div class="buy-price-form">
                                <p class="price-icon mb-0 fw-bold pt-6">$</p>
                                <input type="number" name="price" id="price" class="form-control buy-product-form fw-bold" required value="<?= $get_product['price'] ?>">
                            </div>
                        </div>
                        <div class="col">
                            <label for="buy-quantity" class="form-label text-secondary">Buy Quantity</label>
                            <input type="number" name="buy_quantity" id="buy-quantity" class="form-control buy-product-form fw-bold" value="<?= $get_product['quantity'] ?>">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label text-secondary">Buy Quantity</label>
                    <input type="number" name="buy_quantity" id="buy-quantity" class="form-control w-75 mx-auto" required>

                    <h2 class="display-6 fw-bold"><?= $_POST['buy_quantity'] ?></h2>
                    <input type="hidden" name="buy_quantity" value="<?= $_POST['buy_quantity'] ?>">
                    <div id="buy-quantity-help" class="form-text text-danger">
                        Maximum of <?= $get_product['quantity'] ?>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label small text-secondary">Payment</label>
                        <div class="col-md-8 mx-auto">
                            <div class="input-group mb-3">
                                <span class="input-group-text fw-bold" id="price-tag">$</span>
                                <input type="number" name="payment" id="payment" class="form-control form-control-lg text-center fw-bold text-danger" min="<?= $get_product['price'] * $_POST['buy_quantity'] ?>" max="<?= $get_product['price'] * $_POST['buy_quantity'] ?>">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="pay_product" class="btn btn-success w-100">Pay</button>
                    </div>
            </form>
        </div>
    </main>



</body>

</html>