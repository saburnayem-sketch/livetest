<?php
// ✅ Function to add two variables and return the result
function addNumbers($a, $b) {
    return $a + $b;

}
// ✅ Function to check if a number is even or odd using conditional statements
function checkEven($num) {
    if ($num % 2 == 0) {
        return "Even";
    } else {
        return "Odd";
    }
}
//sum both variable number
$sum = addNumbers(10, 5); 
echo "Sum: $sum<br>";

echo "Sum is: " . checkEven($sum) . "<br>";

?>
