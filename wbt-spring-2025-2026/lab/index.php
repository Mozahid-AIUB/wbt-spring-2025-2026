<?php

echo "1. Rectangle <br>";

$length = 10;
$width = 5;

$area = $length * $width;
$perimeter = 2 * ($length + $width);

echo "Length = ".$length."<br>";
echo "Width = ".$width."<br>";
echo "Area = ".$area."<br>";
echo "Perimeter = ".$perimeter."<br><br>";


echo "2. VAT <br>";

$amount = 1000;
$vat = ($amount * 15) / 100;

echo "Amount = ".$amount."<br>";
echo "VAT = ".$vat."<br><br>";


echo "3. Odd or Even <br>";

$num = 7;

if($num % 2 == 0)
{
    echo $num." is Even <br><br>";
}
else
{
    echo $num." is Odd <br><br>";
}


echo "4. Largest Number <br>";

$a = 10;
$b = 25;
$c = 15;

if($a > $b && $a > $c)
{
    echo "Largest is ".$a."<br><br>";
}
else if($b > $a && $b > $c)
{
    echo "Largest is ".$b."<br><br>";
}
else
{
    echo "Largest is ".$c."<br><br>";
}


echo "5. Odd Numbers <br>";

for($i = 10; $i <= 100; $i++)
{
    if($i % 2 != 0)
    {
        echo $i." ";
    }
}

echo "<br><br>";


echo "6. Search Array <br>";

$arr = array(10,20,30,40,50);
$search = 30;

$found = 0;

for($i=0; $i<count($arr); $i++)
{
    if($arr[$i] == $search)
    {
        $found = 1;
    }
}

if($found == 1)
{
    echo "Found <br><br>";
}
else
{
    echo "Not Found <br><br>";
}


echo "7. Pattern <br>";

for($i=1; $i<=3; $i++)
{
    for($j=1; $j<=$i; $j++)
    {
        echo "* ";
    }
    echo "<br>";
}

echo "<br>";

for($i=3; $i>=1; $i--)
{
    for($j=1; $j<=$i; $j++)
    {
        echo $j." ";
    }
    echo "<br>";
}

echo "<br>";

$ch = 'A';

for($i=1; $i<=3; $i++)
{
    for($j=1; $j<=$i; $j++)
    {
        echo $ch." ";
        $ch++;
    }
    echo "<br>";
}

?>