<?php
// functions/api.php
require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if($action == 'add_to_cart') {
        $product_id = (int)$_POST['product_id'];
        $qty = (int)$_POST['quantity'];

        // Get product details
        $stmt = $conn->prepare("SELECT * FROM produk WHERE id = :id");
        $stmt->execute(['id' => $product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if($product) {
            if(!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if(isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $qty;
                if($_SESSION['cart'][$product_id]['quantity'] > $product['stock']) {
                    $_SESSION['cart'][$product_id]['quantity'] = $product['stock'];
                }
            } else {
                $_SESSION['cart'][$product_id] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $qty,
                    'stock' => $product['stock']
                ];
            }
        }
        
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';
        header("Location: " . $referer);
        exit;
    }

    if($action == 'update_cart') {
        $product_id = (int)$_POST['product_id'];
        $qty = (int)$_POST['quantity'];

        if(isset($_SESSION['cart'][$product_id])) {
            if($qty > 0 && $qty <= $_SESSION['cart'][$product_id]['stock']) {
                $_SESSION['cart'][$product_id]['quantity'] = $qty;
            }
        }
        
        header("Location: ../pages/cart.php");
        exit;
    }

    if($action == 'remove_from_cart') {
        $product_id = (int)$_POST['product_id'];
        if(isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        header("Location: ../pages/cart.php");
        exit;
    }

    if($action == 'checkout') {
        if(!isset($_SESSION['user_id']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header("Location: ../index.php");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $address = $_POST['address'];
        $payment_method = $_POST['payment_method'];
        $cart = $_SESSION['cart'];

        $total_price = 15000; // base with shipping
        foreach($cart as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }

        try {
            $conn->beginTransaction();

            $stmt = $conn->prepare("INSERT INTO transaksi (user_id, total_price, status, address, payment_method) VALUES (:uid, :total, 'pending', :addr, :pay)");
            $stmt->execute([
                'uid' => $user_id,
                'total' => $total_price,
                'addr' => $address,
                'pay' => $payment_method
            ]);
            
            $transaksi_id = $conn->lastInsertId();

            $stmt_detail = $conn->prepare("INSERT INTO detail_transaksi (transaksi_id, produk_id, quantity, price) VALUES (:tid, :pid, :qty, :price)");
            $stmt_update_stock = $conn->prepare("UPDATE produk SET stock = stock - :qty WHERE id = :pid");

            foreach($cart as $pid => $item) {
                $stmt_detail->execute([
                    'tid' => $transaksi_id,
                    'pid' => $pid,
                    'qty' => $item['quantity'],
                    'price' => $item['price']
                ]);

                $stmt_update_stock->execute([
                    'qty' => $item['quantity'],
                    'pid' => $pid
                ]);
            }

            $conn->commit();
            
            // Clear cart
            unset($_SESSION['cart']);

            echo "<script>alert('Pesanan berhasil dibuat!'); window.location.href='../index.php';</script>";
            exit;
            
        } catch(Exception $e) {
            $conn->rollBack();
            echo "Failed: " . $e->getMessage();
        }
    }
}
?>
