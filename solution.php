<?php

// 1.
function printFun():void {
    echo "Hi from void function";
}
printFun();
echo "<hr>";

// 2.
function printFullName($first_name, $last_name):void {
    echo "$first_name $last_name";
}
printFullName("Mohammad", "Sleiman");
echo "<hr>";

// 3.
function printNumbers(...$numbers):void {
    foreach ($numbers as $number) {
        echo "$number ";
    }
}
printNumbers(1, 2, 3, 4, 5);
echo "<hr>";

// 4.
function printMessage($message = "Hello, Guest!"):void {
    echo $message;
}
printMessage();
echo "<hr>";

// 5.
function printSentence($name, $age, $city):void {
    echo "$name is $age years old and lives $city.";
}
printSentence(age:25, city:"Beirut", name:"Samy");
echo "<hr>";

// 6.
function multiplication($n1, $n2):void {
        echo "$n1 x $n2 = ".($n1 * $n2);
}
multiplication(1, 5);
echo "<hr>";

// 7.
function printOddNumber($isOdd):void {
    if ($isOdd%2 == 0) {
        return;
    }
    echo "$isOdd is odd number";
}
printOddNumber(2);

?>