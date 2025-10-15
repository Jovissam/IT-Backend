<?php

use function PHPSTORM_META\map;

require("data.php");
function myfunction($population)
{
    return $population["population"];
}

$population = array_map("myfunction", $data);
$dept = implode(", ", array_map(function ($item) {
    return "'" . $item['dept'] . "'";
}, $data));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>graph</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
</head>

<body>
    <div class="">
        <canvas id="chart" style="width: 150px; height: 50px;"></canvas>
    </div>
    <script>
        let chartDisplay = document.getElementById("chart").getContext('2d');

        const chart = new Chart(chartDisplay, {
            type: 'line',
            data: {
                labels: [<?= $dept ?>],
                datasets: [{
                    label: 'departments',
                    data: [<?= implode(",", $population) ?>],
                    backgroundColor: ['red', 'blue', 'yellow', 'green'],
                }],
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        })
    </script>
</body>

</html>