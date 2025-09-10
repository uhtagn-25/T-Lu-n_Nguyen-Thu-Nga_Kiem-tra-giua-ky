<?php
function tinh_trung_binh($arr) {
    $count = count($arr);
    if ($count == 0) {
        return null; // tránh chia cho 0
    }
    $sum = array_sum($arr);
    return $sum / $count;
}

// Ví dụ
$nums = [2, 4, 6, 8, 10];
echo "Trung bình cộng = " . tinh_trung_binh($nums);
?>