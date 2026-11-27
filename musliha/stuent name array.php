<doctype html>
<html>
<head>
<title>student names</title>
</head>
<body>
<h2>STUDENT NAMES ARRAY</h2>
<?php
$name=["anu","rohan","saju","maalu","kukku"];
$t=$name;
echo "<h3>displaying using print_r()</h3>";
print_r($name);
echo"<br><br>";
echo"<h3>sorting using asrot()</h3>";
asort($name);
print_r($name);
echo"<h3>sorting using arsort()</h3>";
arsort($name);
print_r($name);
?>
</body>
</html>