<!DOCTYPE html>
<html>
<head>
    <title>buoi 2</title>
</head>
<body>



<?php
// $str[strlen($str)-1] nghĩa là lấy ký tự cuối cùng của chuỗi $str.
// strlen($str) trả về độ dài chuỗi, -1 là vị trí cuối (vì chỉ số bắt đầu từ 0).
// Ví dụ: "Hello World!" có độ dài 12, ký tự cuối là $str[11].
$str = "Hello World!";
$result = rtrim($str, $str[strlen($str)-1]);
echo "Chuỗi sau khi loại bỏ ký tự cuối: "  $result;
?>



</body>
</html>