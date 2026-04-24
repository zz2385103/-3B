<?php
session_start(); // 開啟 session，雖然這頁主要用 cookie，但如果整個系統還有 session，通常也會先啟動
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"> <!-- 設定編碼為 UTF-8，避免中文亂碼 -->
    <title>購物車</title> <!-- 瀏覽器分頁標題 -->
</head>
<body>

<h2>購物車內容</h2> <!-- 頁面主標題 -->

<table border="1"> <!-- 建立表格，border="1" 代表有框線 -->
    <tr> <!-- 表格第一列（標題列） -->
        <th>商品</th> <!-- 欄位標題：商品 -->
        <th>數量</th> <!-- 欄位標題：數量 -->
        <th>操作</th> <!-- 欄位標題：操作 -->
    </tr>

<?php
if (isset($_COOKIE['cart'])) { // 如果瀏覽器中有 cart 這個 cookie
    foreach ($_COOKIE['cart'] as $product => $qty) { // 逐一讀出 cart 裡的每個商品與數量
        echo "<tr>"; // 輸出一列表格
        echo "<td>$product</td>"; // 顯示商品名稱
        echo "<td>$qty</td>"; // 顯示商品數量
        echo "<td><a href='delete.php?product=$product'>刪除</a></td>"; 
        // 顯示刪除連結，點擊後會把商品名稱用 GET 傳到 delete.php
        echo "</tr>"; // 結束這一列
    }
} else {
    echo "<tr><td colspan='3'>購物車是空的</td></tr>"; 
    // 如果沒有 cart cookie，就顯示「購物車是空的」
    // colspan='3' 表示這格橫跨三欄
}
?>

</table> <!-- 表格結束 -->

<br> <!-- 換行 -->

<a href="add.php">繼續購物</a> <!-- 回到商品頁 add.php -->

</body>
</html>