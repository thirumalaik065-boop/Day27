<?php

// 1. Multiple variables - Single line
$name = "Thiru";
$age = 22;
$course = "PHP";

echo "Single Line Output: ";
echo $name . " " . $age . " " . $course;

echo "<br>";

// 2. Multiple variables - Different lines
echo "Different Line Output:<br>";
echo $name; echo  "<br>";
echo $age; echo  "<br>";
echo $course; echo  "<br>";

?>
<!-- 3. Variable Value Change -->git add README.md
echo "<br>After Change: " . $number;


?>

<!-- 4. Concatenation -->
<?php

$firstName = "Thiru";
$lastName = "K";

$fullName = $firstName . " " . $lastName;

echo "<br>Full Name: " . $fullName;

?>

<!-- 5.Number Calculation (Add, Sub, Mul, Div) -->
<?php

$a = 20;
$b = 5;

echo "<br>Addition: " . ($a + $b) ;echo  "<br>";
echo "Subtraction: " . ($a - $b); echo  "<br>";
echo "Multiplication: " . ($a * $b); echo  "<br>";
echo "Division: " . ($a / $b); echo  "<br>";

?>

<!-- 6. Type Checking for All Data Types -->
<?php

$name = "Hello";
$age = 100;
$height = 10.5;
$true_or_false = true;

var_dump($name); echo  "<br>";
var_dump($age); echo  "<br>";
var_dump($height); echo  "<br>";
var_dump($true_or_false); echo  "<br>";

?>