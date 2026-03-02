<?php

echo "<h1>Math function</h1>";
//1, abs() - returns the absolute value of a number
$number = -10;
echo "abs($number) = " . abs($number) . "<br>";
//2, round() - rounds a floating-point number to the nearest integer
$number = 4.6;
echo "round($number) = " . round($number) . "<br>";
//3, ceil() - rounds a number up to the nearest integer
$number = 4.2; 
echo "ceil($number) = " . ceil($number) . "<br>";
//4, floor() - rounds a number down to the nearest integer
$number = 4.8;
echo "floor($number) = " . floor($number) . "<br>";
//5, pow() - returns the result of raising a number to a power
$base = 2;
$exp =3;
echo "pow($base, $exp) = " . pow($base, $exp) . "<br>";
//6, sqrt() - returns the square root of a number
$number = 16;
echo "sqrt($number) = " . sqrt($number) . "<br>";
//7, max() - returns the highest value among the arguments
echo "max(1,5,3) = " . max(1,5,3) . "<br>";
echo "min(1,5,3) = " . min(1,5,3) . "<br>"; 

echo "round(1.100) = " . round(1.100) . "<br>";

echo "<h2>String function</h2>";
//1, strlen() - returns the length of a string
$str =" hello worlds";
echo"string('$str') = " . strlen($str) . "<br>";
//2, strtoupper() - converts a string to uppercase
echo "strtoupper('$str') = " . strtoupper($str) . "<br>";
//3, strtolower() - converts a string to lowercase
echo "strtolower('$str') = " . strtolower($str) . "<br>";


$str3 = "apple.banna.orange";
//4, explode() - splits a string into an array based on a delimiter
$fruits = explode(".", $str3);
echo "explode('.', '$str3') = ";
echo "<br>"; 

$joined = implode(" - ", $fruits);
echo "implode(' - ', fruits) = " . $joined . "<br>";

echo "strrev('$str') = " . strrev($str) . "<br>";

?>