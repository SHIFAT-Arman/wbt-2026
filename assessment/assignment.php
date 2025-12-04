<?php

// 1
$rect_length = 10;
$rect_width = 5;
echo "Area of Rectangle: " . ($rect_length * $rect_width) . "<br>";
echo "Perimeter of Rectangle: " .  (2 * ($rect_length + $rect_width)) . "<br>";

//2: vat value
$vat_amount = 0.15;
$price_excl_vat = 200;
echo "VAT Amount: " . ($price_excl_vat * $vat_amount) . "<br>";

//3: even or odd
$input_number = 4;
if ($input_number % 2 == 0) {
    echo "Number is even <br>";
} else {
    echo "Number is Odd <br>";
}

//4: find largest of three number
$a = 10;
$b = 20;
$c = 30;
$max = 0;
if ($a > $b) {
    $max = $a;
} elseif ($b > $c) {
    $max = $b;
} else {
    $max = $c;
}
echo "Maxmiumm of $a, $b, $c is: $max <br>";

//5: all odd from 10 to 100
echo "Odd numbers: ";
for ($i = 10; $i <= 100; $i++) {
    if ($i % 2 != 0) {
        echo $i . ", ";
    }
}

echo "<br>";

//6: searching from array
$my_array = [10, 20,30,40,50,11];
$search_element = 11;
for ($i = 0; $i < count($my_array); $i++) {
    if ($my_array[$i] == $search_element) {
        echo "Element found at index: " . $i;
    }
}
echo "<br>";
//7.a star pattern printing
$rows = 3;
for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
    echo "<br>";
}

echo "<br>";

//7.b number pattern printing
for ($i = $rows; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    echo "<br>";
}
echo "<br>";
// 7.c alphabet
$char = 'A';
for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $char . " ";
        $char++;
    }
    echo "<br>";
}
?>
