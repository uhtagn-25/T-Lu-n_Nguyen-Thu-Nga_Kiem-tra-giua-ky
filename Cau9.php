<?php
function in_chu_nhat_rong($rows = 5, $cols = 7) {
    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            echo '*';
        }
        echo PHP_EOL; // hoặc echo "<br>"; nếu in ra web
    }
}

// gọi hàm
in_chu_nhat_rong();
?>