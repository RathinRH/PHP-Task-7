<?php

echo "<h3>Comparison Operators & Datatype Check</h3>";

// Case 1
$a = 'raj';
$b = "raj";

echo "<b>Case 1:</b><br>";
echo "\$a == \$b : " . var_export($a == $b, true) . "<br>";
echo "\$a === \$b : " . var_export($a === $b, true) . "<br>";
echo "\$a != \$b : " . var_export($a != $b, true) . "<br>";
echo "Datatype of a: " . gettype($a) . "<br>";
echo "Datatype of b: " . gettype($b) . "<br><br>";

// Case 2
$a = 90;
$b = 34;

echo "<b>Case 2:</b><br>";
echo "\$a > \$b : " . var_export($a > $b, true) . "<br>";
echo "\$a < \$b : " . var_export($a < $b, true) . "<br>";
echo "\$a >= \$b : " . var_export($a >= $b, true) . "<br>";
echo "\$a <= \$b : " . var_export($a <= $b, true) . "<br>";
echo "\$a == \$b : " . var_export($a == $b, true) . "<br>";
echo "Datatype of a: " . gettype($a) . "<br>";
echo "Datatype of b: " . gettype($b) . "<br>";

echo "<hr>";

echo "<h3>Logical Operators</h3>";

// Logical case 1
$a = 14;
$b = 40;

echo "<b>Logical Case 1:</b><br>";
echo "AND (&&): " . var_export($a > 10 && $b > 30, true) . "<br>";
echo "OR (||): " . var_export($a > 20 || $b > 30, true) . "<br>";
echo "NOT (!): " . var_export(!($a > 10), true) . "<br><br>";

// Logical case 2
$a = -2;
$b = 70;

echo "<b>Logical Case 2:</b><br>";
echo "AND (&&): " . var_export($a > 0 && $b > 50, true) . "<br>";
echo "OR (||): " . var_export($a > 0 || $b > 50, true) . "<br>";
echo "NOT (!): " . var_export(!($a > 0), true) . "<br>";

?>
