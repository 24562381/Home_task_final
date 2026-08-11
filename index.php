<?php

echo strlen("Sakib");

echo str_word_count("PHP is easy to learn");

var_dump(str_contains("I am learning PHP", "PHP"));

echo strpos("Hello PHP", "PHP");

echo strtoupper("hello php");

echo strtolower("HELLO PHP");

echo str_replace("Java", "PHP", "I like Java");

echo strrev("Hello");

echo trim("   Hello PHP   ");

print_r(explode(",", "PHP,Java,C++"));

echo implode(", ", ["PHP", "Java", "C++"]);

echo substr("Hello PHP", 6, 3);


var_dump(is_int(10));

var_dump(is_float(10.5));

var_dump(is_nan(NAN));

var_dump(is_numeric("123"));


echo round(10.6);


define("SITE_NAME", "My PHP Website");

echo SITE_NAME;


echo date("Y-m-d");

echo date("H:i:s");


$timestamp = strtotime("tomorrow");

echo date("Y-m-d", $timestamp);


echo time();


date_default_timezone_set("Asia/Dhaka");

echo date("Y-m-d H:i:s");


echo date_default_timezone_get();


$user = [
    "name" => "Sakib",
    "age" => 20,
    "student" => true
];

$json = json_encode($user);

echo $json;


$json = '{"name":"Sakib","age":20}';

$user = json_decode($json, true);

echo $user["name"];


$fruits = array("Apple", "Banana", "Mango");

print_r($fruits);


$user = [
    "name" => "Sakib",
    "age" => 20,
    "country" => "Bangladesh"
];

print_r(array_keys($user));


$array1 = ["Apple", "Banana"];

$array2 = ["Mango", "Orange"];

$result = array_merge($array1, $array2);

print_r($result);


$fruits = ["Apple", "Banana"];

array_push($fruits, "Mango");

print_r($fruits);


$numbers = [1, 2, 3, 4, 5];

$reversed = array_reverse($numbers);

print_r($reversed);


$fruits = ["Apple", "Banana", "Mango"];

echo sizeof($fruits);

echo count($fruits);


$numbers = [50, 10, 30, 20, 40];

sort($numbers);

print_r($numbers);

?>