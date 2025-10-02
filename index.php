<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chess Board</title>
    <style>
        table {
            border-collapse: collapse;
            width: 270px;
            height: 270px;
        }
        td {
            width: 30px;
            height: 30px;
        }
        .black {
            background-color: #000000;
        }
        .white {
            background-color: #FFFFFF;
        }
    </style>
</head>
<body>

<table>
    <?php
        for ($row = 0; $row < 9; $row++) {
            echo "<tr>";
            for ($col = 0; $col < 9; $col++) {
                $class = (($row + $col) % 2 == 0) ? 'white' : 'black';
                echo "<td class='$class'></td>";
            }
            echo "</tr>";
        }
    ?>
</table>

</body>
</html>
