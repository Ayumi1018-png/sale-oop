<?php
require '../classes/Product.php';

$product = new Product;

$product->adjustStock($_POST,$_GET['id']);



?>