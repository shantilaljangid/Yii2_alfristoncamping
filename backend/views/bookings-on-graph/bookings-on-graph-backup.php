<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $totalBookingsPerYear array */
/* @var $totalPersonsPerYear array */

$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js', ['position' => \yii\web\View::POS_HEAD]);
$this->title = 'Show Persons on Graph';
$this->registerCssFile("@web/css/booking-graph.css");

?>

<h1><?= Html::encode($this->title) ?></h1>

<!-- Date Picker -->
<label for="start_bar_chart_date">Start Date</label>
<input type="date" id="start_bar_chart_date">
<label for="end_bar_bar_chart_date">End Date</label>
<input type="date" id="end_bar_bar_chart_date">
<button onclick="updateCharts()" class="btn btn-primary">Update Charts</button>
<!-- Charts -->
<div id="chartWrapper">
    <div class="chartContainer full-width">
        <canvas id="dailyTotalChart"></canvas>
    </div>

    <div class="pie-chart-wrapper">
        <div class="chartContainer">
            <canvas id="bookingChart"></canvas>
        </div>

        <div class="chartContainer">
            <canvas id="personsChart"></canvas>
        </div>
        <canvas id="myChart" class="chart-small"></canvas>
    </div>
</div>
    <div>
        <canvas id="dailyTotalChart"></canvas>
    </div>


<?php
/** @var array $totalDailyGroupsForLast30Days */
$totalDailyGroupsForLast30DaysFormatted = [];
foreach($totalDailyGroupsForLast30Days as $record){
    $totalDailyGroupsForLast30DaysFormatted[$record['day']] = $record['total'];
}

$dailyTotalData = json_encode($totalDailyGroupsForLast30DaysFormatted);
$totalBookingsPerYearFormatted = [];
foreach($totalBookingsPerYear as $booking){
    $totalBookingsPerYearFormatted[$booking['year']] = $booking['total'];
}

$totalPersonsPerYearFormatted = [];
foreach($totalPersonsPerYear as $person){
    $totalPersonsPerYearFormatted[$person['year']] = $person['total'];
}

$bookingsData = json_encode($totalBookingsPerYearFormatted);
$personsData = json_encode($totalPersonsPerYearFormatted);
?>

<script>
    // Parse the PHP arrays to JavaScript
    // Parse the PHP array to JavaScript
    var dailyTotalData = <?= $dailyTotalData ?> || {};

    var ctxDailyTotal = document.getElementById('dailyTotalChart').getContext('2d');
    var dailyTotalLabels = Object.keys(dailyTotalData);
    var dailyTotalValues = Object.values(dailyTotalData);

    new Chart(ctxDailyTotal, {
        type: 'bar',
        data: {
            labels: dailyTotalLabels,
            datasets: [{
                data: dailyTotalValues,
                backgroundColor: '#60BD68'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                yAxes: [{ ticks: { beginAtZero: true } }]
            }
        }
    });
    var bookingsData = <?= $bookingsData ?> || {};
    var personsData = <?= $personsData ?> || {};

    var ctxBookings = document.getElementById('bookingChart').getContext('2d');
    var ctxPersons = document.getElementById('personsChart').getContext('2d');

    var bookingsLabels = Object.keys(bookingsData);
    var bookingsValues = Object.values(bookingsData);
    var personsLabels = Object.keys(personsData);
    var personsValues = Object.values(personsData);

    new Chart(ctxBookings, {
        type: 'doughnut',
        data: {
            labels: bookingsLabels,
            datasets: [{
                data: bookingsValues,
                backgroundColor: [
                    '#4D4D4D',
                    '#5DA5DA',
                    '#FAA43A',
                    '#60BD68',
                    '#F17CB0',
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { position: 'top', },
        }
    });

    new Chart(ctxPersons, {
        type: 'doughnut',
        data: {
            labels: personsLabels,
            datasets: [{
                data: personsValues,
                backgroundColor: [
                    '#4D4D4D',
                    '#5DA5DA',
                    '#FAA43A',
                    '#60BD68',
                    '#F17CB0',
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { position: 'top', },
        }
    });

    // Create the updateCharts function, you can modify this according to your needs.
    function updateCharts() {
        var start_date = document.getElementById('start_bar_chart_date').value;
        var end_date = document.getElementById('end_bar_bar_chart_date').value;

        if (!start_date || !end_date) {
            alert('Please select both start and end dates');
            return;
        }

        // Log the selected dates to the console.
        console.log('Start Date:', start_date);
        console.log('End Date:', end_date);

        // Replace this segment with your chart update code, this is where you should
        // add the code that updates your charts based on the selected dates.
        // ...
    }

    window.onload = function() {
        var today = new Date();
        var thirtyDaysAgo = new Date();
        thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);

        // Formatting Date to 'yyyy-mm-dd'
        var endDateDefault = today.toISOString().substring(0, 10);
        var startDateDefault = thirtyDaysAgo.toISOString().substring(0, 10);

        // Setting default values
        document.getElementById('end_bar_bar_chart_date').value = endDateDefault;
        document.getElementById('start_bar_chart_date').value = startDateDefault;

        // Call the updateCharts function
        updateCharts();
    };
</script>