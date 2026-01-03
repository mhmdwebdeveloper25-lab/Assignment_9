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
?>