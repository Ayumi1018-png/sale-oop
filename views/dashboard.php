<?php
session_start();

require '../classes/Product.php';

$product = new Product;
$all_products = $product->getAllProducts();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashborad</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
    <nav class="navbar navbar-expand" style="margin-bottom: 80px; ">
        <div class="container-fluid">
            <a href="dashboard.php" class="navbar-brand text-start"><i class="fa-solid fa-house fs-3"></i>
            </a>
            <div class="navbar-nav mx-auto">
                <span class="navbar-text text-secondary ">Welcome, <?= $_SESSION['username'] ?></span>
            </div>
            <div class="navbar-nav">
                <form action="../actions/logout.php" method="post" class="d-flex ms-2">
                    <button type="submit" class="text-danger bg-transparent border-0"><i class="fa-solid fa-user-xmark fs-3"></i></button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container w-50">
        <div class="row justify-content-center mb-3">
            <div class="col">
                <h2 class="mb-0">Product List</h2>
            </div>
            <div class="col text-end">
                <a href="add-product.php"><i class="fa-solid fa-plus text-info fs-3 pt-2"></i></a>
            </div>
        </div>


        <table class="table table-hover align-middle">
            <?php
            if ($all_products->num_rows == 0) {
            ?>
                <div class="row my-auto mx-auto bg-dark text-danger text-center " style="min-height: 300px;">
                    <p class="mt-5 display-6 mb-0"> No Records Found</p>
                    <i class="fa-regular fa-circle-xmark fa-8x d-block mx-auto mt-0"></i>
                </div>

            <?php
            } else {
            ?>
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($product = $all_products->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td><?= $product['product_name'] ?></td>
                            <td><?= $product['price'] ?></td>
                            <td><?= $product['quantity'] ?></td>
                            <td>
                                <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-warning"><i class="fa-solid fa-pen "></i></a>

                            </td>

                            <td>
                                <form action="../actions/delete-product.php?id=<?= $product['id'] ?>" method="post">

                                <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>

                            </td>

                            <td>
                                <a href="buy-product.php?id=<?= $product['id'] ?>" class="btn btn-success"><i class="fa-solid fa-cash-register"></i></a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>

            <?php
            }
            ?>
        </table>

    </main>

</body>

</html>