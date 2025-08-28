<?php
$originalList = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$oddNumbers = array_filter($originalList, function($number) {
    return $number % 2 !== 0;
});
print_r($oddNumbers);
?>
