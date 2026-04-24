<?php
session_start(); // 開啟 session（之後購物車會用到）
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"> <!-- 避免中文亂碼 -->
    <title>商品選購</title>
</head>
<body>

<h2>商品選購</h2> <!-- 標題 -->

<form action="save.php" method="post"> <!-- 表單送到 save.php -->
    
    商品：
    <select name="product"> <!-- 下拉選單 -->
        <option value="apple">蘋果</option> <!-- value 是送給 PHP 的值 -->
        <option value="banana">香蕉</option>
        <option value="orange">橘子</option>
    </select>

    數量：
    <input type="number" name="qty" value="1" min="1"> 
    <!-- 輸入數量，預設1，最小1 -->

    <input type="submit" value="加入購物車"> <!-- 送出 -->
</form>

<br>

<a href="cart.php">查看購物車</a> <!-- 連到購物車頁 -->

</body>
</html>