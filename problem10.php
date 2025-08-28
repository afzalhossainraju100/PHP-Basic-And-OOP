<?php
function isPalindrome($word) {
    $reversed = strrev($word);
    return $word === $reversed;
}
echo isPalindrome("radar") ? "Palindrome" : "Not a palindrome";
?>