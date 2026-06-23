<?php

require_once "Database.php";

class Product extends Database
{


    public function store($request)
    {
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "INSERT INTO `Products`(`product_name`, `price`, `quantity`) VALUES ('$product_name','$price','$quantity')";

        if ($this->conn->query($sql)) {
            header("location:../views/dashboard.php");
            exit;
        } else {
            die("Error creating the product: " . $this->conn->error);
        }
    }


    public function getAllProducts()
    {
        $sql = "SELECT * FROM Products";

        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die('Error retrieving all productss: ' . $this->conn->error);
        }
    }

    public function deleteProduct($id)
    {



        $sql = "DELETE FROM Products WHERE id = $id";

        if ($this->conn->query($sql)) {
            header("location:../views/dashboard.php");
            exit;
        } else {
            die("Error deleting the product: " . $this->conn->error);
        }
    }

    public function addProduct($request)
    {

        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "INSERT INTO `Products`( `product_name`, `price`, `quantity`) VALUES ('$product_name',$price, $quantity)";


        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error creating the product: " . $this->conn->error);
        }
    }

    public function getProduct($id)
    {

        $sql = "SELECT * FROM `Products` WHERE id = $id";
        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die("Error getting the product: " . $this->conn->error);
        }
    }


    public function editProduct($request, $id)
    {
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "UPDATE `Products` SET `product_name`='$product_name',`price`='$price',`quantity`='$quantity' WHERE id = $id";

        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error editing the product: " . $this->conn->error);
        }
    }


    public function adjustStock($request, $id)
    {
       $buy_quantity = $request['buy_quantity'];
        
        $sql = "UPDATE products SET quantity ='$buy_quantity' WHERE id = '$id'";
        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error in adjusting stock: " . $this->conn->error);
        }
    }
}
