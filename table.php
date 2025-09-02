<?php
$students = [
    ['stdNo' => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', 'stdGAP' => 88.7],
    ['stdNo' => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com', 'stdGAP' => 78.5],
    ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10007', 'stdName' => 'Mohammed Ahmed', 'stdEmail' => 'mohamed@gmail.com', 'stdGAP' => 98.7]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Table</title>
    <style>
        /* Page background */
        body {
            font-family: Arial, sans-serif;
            background-color: #C1CEF5; /* light background */
        }

        /* Headings outside the table */
        h2, p {
            text-align: center;
            color: #a475d0ff; /* purple/moove for outside text */
        }

        /* Table styles */
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
            background-color: #ffffff;
            color: #808080;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ccc;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        th {
            background-color: #5f68daff;
            padding: 12px 20px;
            text-align: center;
            border: 1px solid #ccc;
            color: #ffffff;
        }

        td {
            padding: 12px 20px;
            text-align: center;
            border: 1px solid #ccc;
            transition: background-color 0.3s ease;
            color: #808080;
        }

        /* Highlight entire row on hover */
        tbody tr:hover {
            background-color: #E6E6FA;
            cursor: pointer;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            background-color: #5861e2ff; /* same as header */
            color: #ffffff;
            padding: 10px 20px;
            margin: 10px 5px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #4a54cc; /* slightly darker on hover */
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .button-container {
            text-align: center;
            margin-bottom: 20px;
        }

    </style>
</head>
<body>

<h2>Students Data</h2>

<div class="button-container">
    <button class="btn">Search Student</button>
    <button class="btn">Add Student</button>
</div>

<table>
    <thead>
        <tr>
            <th>Student No</th>
            <th>Name</th>
            <th>Email</th>
            <th>GPA</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $student) : ?>
        <tr>
            <td><?php echo $student['stdNo']; ?></td>
            <td><?php echo $student['stdName']; ?></td>
            <td><?php echo $student['stdEmail']; ?></td>
            <td><?php echo $student['stdGAP']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p>Total Students: <?php echo count($students); ?></p>

</body>
</html>
