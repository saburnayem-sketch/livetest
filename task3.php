<?php
// ✅ Create an array of fruits 
$fruits = array("Apple", "Banana", "Orange");
// ✅ Loop through display fruit
echo "List of Fruits:<br>";
foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}
// ✅ Write the array to a text file named fruits.txt
$file = "fruits.txt"; // File name
$handle = fopen($file, "w");
// Write each fruit on a new line
foreach ($fruits as $fruit) {
    fwrite($handle, $fruit . "\n");
}

fclose($handle);
//read file content and display
echo "<br>Contents of fruits.txt:<br>";
$readData = file_get_contents($file);
echo nl2br($readData); 

?>
