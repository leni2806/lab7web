<?php
$nama_hari = date("l");

if ($nama_hari == "Monday") {
    echo "Senin";
} elseif ($nama_hari == "Tuesday") {
    echo "Selasa";
} else {
    echo "Rabu";
}
?>