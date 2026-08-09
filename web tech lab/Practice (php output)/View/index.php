<!DOCTYPE html>
<html lang="en">
<head>
    <title>php</title>
</head>
<body>
    <h1>php output practice</h1>
</body>
</html>
<?php
    $something = "Something";
    $nothing = "nothing is something"; 
    echo(strlen("Shihab")); // 6
    echo "<br>";
    echo(str_contains($something, "thi")); // 1
    echo(str_contains($something, "a")); // false ->>> this will show nothing(blank) on output
    echo "<br>";
    var_dump($something); // string(9) "Something" ->>> datatype(length) "---"
    echo "<br>";
    echo(str_starts_with($nothing, "no")); // 1
    echo "<br>";
    echo(str_starts_with($nothing, "is")); // false ->>> this will show nothing(blank) on output
    echo str_ends_with($nothing, "thing"); // 1
    echo "<br>";
    echo strtoupper("hmmm"); // HMMM
    echo "<br>";
    echo strtolower("HMhM"); //hmhm
    echo "<br>";
    echo str_replace("nothing", "Something", $nothing); // Something is something
    echo "<br>";
    echo $nothing; // nothing is something
    echo "<br>";
    echo strrev($nothing); //gnihtemos si gnihton
    echo "<br>";
    $name = " Shihab Uddin Bhuiyan      .  ";
    echo trim($name);
    echo "<br>";
?>