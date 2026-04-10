<?php
// Array of students
$students = [
    ["name" => "Sanjana", "age" => 18, "grade" => "A"],
    ["name" => "Ravi", "age" => 17, "grade" => "B"],
    ["name" => "Anita", "age" => 18, "grade" => "A+"],
    ["name" => "Suresh", "age" => 19, "grade" => "B+"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Content Example</title>
    <style>
        body { font-family: Arial; }

        /* Card style */
        .card {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px;
            width: 150px;
            display: inline-block;
            border-radius: 8px;
            box-shadow: 2px 2px 5px gray;
        }
    </style>
</head>
<body>

<h2>1. HTML List </h2>
<ul>
    <?php
    foreach($students as $student) {
        echo "<li>" . $student["name"] . "</li>";
    }
    ?>
</ul>

<h2>2. HTML Table</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Grade</th>
    </tr>

    <?php
    foreach($students as $student) {
        echo "<tr>";
        echo "<td>" . $student["name"] . "</td>";
        echo "<td>" . $student["age"] . "</td>";
        echo "<td>" . $student["grade"] . "</td>";
        echo "</tr>";
    }
    ?>
</table>

<h2>3. Card Layout</h2>
<?php
foreach($students as $student) {
    echo "<div class='card'>";
    echo "<h3>" . $student["name"] . "</h3>";
    echo "<p>Age: " . $student["age"] . "</p>";
    echo "<p>Grade: " . $student["grade"] . "</p>";
    echo "</div>";
}
?>

</body>
</html>