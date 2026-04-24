<?php
session_start(); // 開啟 session（雖然這裡主要用 cookie，但可能其他頁會用到）

$product = $_POST['product']; 
// 從表單取得商品名稱（例如 apple）

$qty = $_POST['qty']; 
// 從表單取得數量（例如 2）

$_SESSION['product'] = $product; 
// 把商品暫存在 session（通常用於除錯或顯示，不是主要購物車）

$_SESSION['qty'] = $qty; 
// 把數量暫存在 session

if (isset($_COOKIE['cart'][$product])) { 
    // 如果 cookie 裡已經有這個商品（例如之前已加入過）
    
    $qty += $_COOKIE['cart'][$product]; 
    // 把「舊數量 + 新數量」→ 做累加
}

setcookie("cart[$product]", $qty, time() + 3600); 
// 把商品存進 cookie
// key = cart[商品名稱]
// value = 數量
// 過期時間 = 1小時後

header("Location: cart.php"); 
// 加入後跳轉到購物車頁

exit(); 
// 結束程式
?>