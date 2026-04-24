<?php
$product = $_GET['product']; 
// 從網址取得 product 參數，例如 delete.php?product=apple → $product = "apple"

setcookie("cart[$product]", "", time() - 3600); 
// 把 cart[商品名稱] 這個 cookie 設為過期（1小時前），達到「刪除該商品」的效果

header("Location: cart.php"); 
// 刪除後導回購物車頁面

exit(); 
// 停止程式執行，避免後面有其他輸出
?>