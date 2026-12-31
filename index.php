<?php
require 'connect.php';

$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "myDB";


  $sql = SELECT bus_name, seats, city_id
         FROM exam_bus
         INNER JOIN exam_city ON exam_bus = exam_city.city_id;) ;

<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
</head>
<body>

<h1>Buses</h1>

<a href="Exam_buses</a>

	<table>
  <tr>
    <th>exam_city</th>
    <th>exam_buses</th>
  </tr>
  <tr>
    <td>city_id</td>
    <td>city_name</td>
  </tr>
  <tr>
    <td>bus_name</td>
    <td>seats</td>
    <td>city_id</td>
  </tr>
</table>
 
$str = "exam_buses & exam_cities
echo htmlspecialchars($str, bus_name); 
echo "<br>";
echo htmlspecialchars($str, seats); 
echo "<br>";
echo htmlspecialchars($str, city_id); 
?>

}

</body>
</html>









