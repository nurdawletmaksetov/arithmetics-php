<?php
//Arithmetic operators 
// + - * / ** %

$x = 10;
$y = 3;
$z = null;

//  $z = $x + $y;
//  $z = $x - $y;
//  $z = $x * $y; 
// $z = $x / $y;
// $z = $x ** $y;
$z = $x % $y;

// echo $z;

// Increment and Decrement operators
// ++, --

$counter = 0;

// $counter = $counter + 1;

// $counter--;
// $counter++;

// $counter += 4;
$counter -= 10;

// echo $counter;

// Operator precedence
// ()
// **
// * / %
// + -

$total = 1 + 2 - 3 * 4 / 5 ** 6;
echo $total;
?>