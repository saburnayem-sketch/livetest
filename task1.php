<?php
//Comment per step where which one add by requierment 
// ✅ Define constants with name an pi by key and its vale is given next

define("PI", 3.1416);
define("APP_NAME", "PHP Basics Test");

echo APP_NAME . "<br><br>";
// ✅ Declare variables  add two variable number

$num1 = 12;
$num2 = 8;


// ✅ Perform arithmetic operations show there operator by their working process

$add = $num1 + $num2;
$sub = $num1 - $num2;
$mul = $num1 * $num2;
$div = $num1 / $num2;


// ✅ Print results using printf just add some text with variable which use as operator

printf("Addition Result: %d<br>", $add);
printf("Subtraction Result: %d<br>", $sub);
printf("Multiplication Result: %d<br>", $mul);
printf("Division Result: %.2f<br><br>", $div);


// ✅ Conditional statements uuse if elseif and else as conditional statement


if ($num1 > $num2) {
    echo "$num1 is greater than $num2.<br>";
} elseif ($num1 < $num2) {
    echo "$num2 is greater than $num1.<br>";
} else {
    echo "Both numbers are equal.<br>";
}

// ✅ Ternary operator for even/odd everything divided by 2 and Remainder 0 it show even otherwise odd
echo ($add % 2 == 0) ? "The sum ($add) is even.<br>" : "The sum ($add) is odd.<br>";

printf("<br>Example use of constant PI: %.4f", PI);

?>
