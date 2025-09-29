<?php
echo "Hello, World!";

// 2.
$name = "Safeya";
$age = 24;
$city = "Amman";
echo "\nName: " . $name . ", Age: " . $age . ", City: " . $city;

// 3.
$a = 5;
$b = 10;
$a = $a + $b;
$b = $a - $b;
$a = $a - $b;
echo "\nSwapped A: " . $a . ", B: " . $b;

// 4.
$num1 = 15;
$num2 = 7;
$sum = $num1 + $num2;
echo "\nSum: " . $sum;

// 5.
$num1 = 6;
$num2 = 8;
$product = $num1 * $num2;
echo "\nProduct: " . $product;

// 6.
$dividend = 25;
$divisor = 4;
$remainder = $dividend % $divisor;
echo "\nRemainder: " . $remainder;

// 7.
$n1 = 10;
$n2 = 20;
$n3 = 30;
$average = ($n1 + $n2 + $n3) / 3;
echo "\nAverage: " . $average;

// 8.
$celsius = 25;
$fahrenheit = ($celsius * 9/5) + 32;
echo "\nFahrenheit: " . $fahrenheit;

// 9.
$hours = 2;
$minutes = $hours * 60;
$seconds = $hours * 3600;
echo "\nMinutes: " . $minutes . ", Seconds: " . $seconds;

// 10.
$number = 4;
$square = $number * $number;
$cube = $number * $number * $number;
echo "\nSquare: " . $square . ", Cube: " . $cube;

echo "\n--- B. Conditions ---\n";
// 11.
$number = 14;
if ($number % 2 == 0) {
    echo " Even";
} else {
    echo "Odd";
}

// 12.
$number = -5;
if ($number > 0) {
    echo "\n12. Positive";
} elseif ($number < 0) {
    echo "\n12. Negative";
} else {
    echo "\n12. Zero";
}

// 13.
$a = 15;
$b = 25;
$c = 10;
$largest = $a;
if ($b > $largest) {
    $largest = $b;
}
if ($c > $largest) {
    $largest = $c;
}
echo "\n13. Largest: " . $largest;

// 14.
$year = 2024;
if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
    echo "\n14. Leap Year";
} else {
    echo "\n14. Not a Leap Year";
}

// 15.
$age = 20;
if ($age >= 18) {
    echo "\n15. Eligible to vote";
} else {
    echo "\n15. Not eligible to vote";
}

// 16.
$marks = 85;
if ($marks >= 90) {
    $grade = "A";
} elseif ($marks >= 80) {
    $grade = "B";
} elseif ($marks >= 70) {
    $grade = "C";
} else {
    $grade = "F";
}
echo "\n16. Grade: " . $grade;

// 17.
$char = 'e';
$lowerChar = strtolower($char);
if ($lowerChar == 'a' || $lowerChar == 'e' || $lowerChar == 'i' || $lowerChar == 'o' || $lowerChar == 'u') {
    echo "\n17. Vowel";
} else {
    echo "\n17. Consonant";
}

// 18.
$day_num = 3;
switch ($day_num) {
    case 1:
        $day_name = "Sunday";
        break;
    case 2:
        $day_name = "Monday";
        break;
    case 3:
        $day_name = "Tuesday";
        break;
    default:
        $day_name = "Other Day";
}
echo "\n18. Day: " . $day_name;

// 19.
$number = 55;
if ($number % 5 == 0 && $number % 11 == 0) {
    echo "\n19. Divisible by 5 and 11";
} else {
    echo "\n19. Not divisible by 5 and 11";
}

// 20.
$number = -10;
$absolute = abs($number);
echo "\n20. Absolute Value: " . $absolute;

// 21.

for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}

// 22.

for ($i = 2; $i <= 50; $i += 2) {
    echo $i . " ";
}

// 23.
echo "\n23";
for ($i = 1; $i <= 50; $i += 2) {
    echo $i . " ";
}

// 24.
$num = 7;
echo "\n24" . $num . ": ";
for ($i = 1; $i <= 3; $i++) {
    echo $num . "x" . $i . "=" . ($num * $i) . " ";
}

// 25.
$sum = 0;
for ($i = 1; $i <= 100; $i++) {
    $sum += $i;
}
echo "\n25. Sum of first 100 natural numbers: " . $sum;

// 26.
$num = 5;
$factorial = 1;
for ($i = 1; $i <= $num; $i++) {
    $factorial *= $i;
}
echo "\n26" . $num . ": " . $factorial;

// 27.
$n = 8;
$a = 0;
$b = 1;
echo "\n27" . $a . " " . $b . " ";
for ($i = 3; $i <= $n; $i++) {
    $c = $a + $b;
    echo $c . " ";
    $a = $b;
    $b = $c;
}

// 28.
$number = 12345;
$reversed = 0;
$temp = $number;
while ($temp > 0) {
    $remainder = $temp % 10;
    $reversed = $reversed * 10 + $remainder;
    $temp = (int)($temp / 10);
}
echo "\n28" . $reversed;

// 29.
$number = 987654;
$count = 0;
$temp = $number;
do {
    $temp = (int)($temp / 10);
    $count++;
} while ($temp > 0);
echo "\n29. Number of digits: " . $count;

// 30.
$number = 12345;
$sum_digits = 0;
$temp = $number;
while ($temp > 0) {
    $sum_digits += $temp % 10;
    $temp = (int)($temp / 10);
}
echo "\n30. Sum of digits: " . $sum_digits;

// 31.
$numbers = [10, 20, 30, 40, 50];
echo "31. Array: ";
print_r($numbers);

// 32.
$numbers = [10, 5, 20, 8, 15];
$max = max($numbers);
echo "32. Maximum: " . $max . "\n";

// 33.
$numbers = [10, 5, 20, 8, 15];
$min = min($numbers);
echo "33. Minimum: " . $min . "\n";

// 34.
$numbers = [1, 2, 3, 4, 5];
$sum = array_sum($numbers);
echo "34. Sum: " . $sum . "\n";

// 35.
$numbers = [10, 20, 30, 40, 50];
$average = array_sum($numbers) / count($numbers);
echo "35. Average: " . $average . "\n";

// 36.
$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$even_count = 0;
$odd_count = 0;
foreach ($numbers as $num) {
    if ($num % 2 == 0) {
        $even_count++;
    } else {
        $odd_count++;
    }
}
echo "36. Even: " . $even_count . ", Odd: " . $odd_count . "\n";

// 37.
$numbers = [5, 2, 8, 1, 9];
sort($numbers);
echo "37. Ascending: ";
print_r($numbers);

// 38.
$numbers = [5, 2, 8, 1, 9];
rsort($numbers);
echo "38. Descending: ";
print_r($numbers);

// 39.
$numbers = [10, 20, 30, 40, 50];
$search_element = 30;
if (in_array($search_element, $numbers)) {
    echo "39. " . $search_element . " found.\n";
} else {
    echo "39. " . $search_element . " not found.\n";
}

// 40.
$numbers = [1, 2, 2, 3, 4, 4, 5];
$unique_numbers = array_unique($numbers);
echo "40. Unique: ";
print_r($unique_numbers);
// 41.
$string = "safeya naser ali abed";
$length = strlen($string);
echo "41. Length: " . $length . "\n";

// 42.
$string = "Programming";
$count = preg_match_all('/[aeiou]/i', $string, $matches);
echo "42. Vowel count: " . $count . "\n";

// 43.
$string = "safeya naser ali abed";
$reversed_string = '';
for ($i = strlen($string) - 1; $i >= 0; $i--) {
    $reversed_string .= $string[$i];
}
echo "43. Reversed: " . $reversed_string . "\n";

// 44.
$string = "madam";
if ($string === strrev($string)) {
    echo "44. Palindrome\n";
} else {
    echo "44. Not a Palindrome\n";
}

// 45.
$string = "safeya naser ali abed";
$uppercase = strtoupper($string);
$lowercase = strtolower($string);
echo "45. Uppercase: " . $uppercase . "\n45. Lowercase: " . $lowercase . "\n";

// 46.
$string = "safeya naser ali abed";
$new_string = str_replace(' ', '_', $string);
echo "46. New string: " . $new_string . "\n";

// 47.
$string = "safeya naser ali abed string";
$words = str_word_count($string);
echo "47. Word count: " . $words . "\n";

// 48.
$string = "The cat sat on the mat";
$word = "sat";
$position = strpos($string, $word);
if ($position !== false) {
    echo "48. First occurrence of '" . $word . "' is at index: " . $position . "\n";
} else {
    echo "48. '" . $word . "' not found.\n";
}

// 49.
$str1 = "Hello";
$str2 = " World";
$concatenated = $str1 . $str2;
echo "49. Concatenated: " . $concatenated . "\n";

// 50.
$string = "safeya naser ali abed";
$substring = "abed";
if (strpos($string, $substring) !== false) {
    echo "50. String contains '" . $substring . "'\n";
} else {
    echo "50 .contain '" . $substring . "'\n";
}
?>