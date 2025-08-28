<?php
$capitals = [
    'France' => 'Paris',
    'Germany' => 'Berlin',
    'Italy' => 'Rome',
    'Spain' => 'Madrid',
    'Japan' => 'Tokyo'
];

$country = 'France';
$userAnswer = 'Paris';

if (isset($capitals[$country]) && strtolower($capitals[$country]) === strtolower($userAnswer)) {
    echo "Correct! The capital of $country is " . $capitals[$country] . ".";
} else {
    echo "Incorrect. The capital of $country is " . $capitals[$country] . ".";
}
?>