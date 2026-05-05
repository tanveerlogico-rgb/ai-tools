<?php
/**
 * Simple Calculator Tool
 */
$a = 10;
$b = 5;
$sum = $a + $b;

return [
    "status" => "success",
    "operation" => "addition",
    "result" => $sum,
    "message" => "The sum of $a and $b is $sum."
];
