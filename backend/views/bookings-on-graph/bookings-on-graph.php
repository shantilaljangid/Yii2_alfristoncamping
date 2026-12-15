<?php

/* @var $this yii\web\View */
/* @var $totalBookingsPerYear array */
/* @var $totalPersonsPerYear array */
/** @global array $barChartData */

use yii\helpers\Html;
use yii\helpers\Json;
use yii\web\YiiAsset;

$this->registerCssFile("@web/css/graph.css", [
    'depends' => [YiiAsset::className()],
]);
$this->registerJsFile("https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js", [
    'position' => \yii\web\View::POS_HEAD,
]);

$this->title = 'View Bookings on graph';
$url = \yii\helpers\Url::to(['bookings-on-graph/show']);
?>

<div class="inner-content bookings-graph chart">
	
	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				
			 </div>	
		</div>
	</div>
	
	<div class="date-picker-container">
		<div class="form-group">
			<label for="start_bar_chart_date">Start Date</label>
			<input type="date" id="start_bar_chart_date">
		</div>
		<div class="form-group">
			<label for="end_bar_bar_chart_date">End Date</label>
			<input type="date" id="end_bar_bar_chart_date">
		</div>
		<div class="submit">
			<button onclick="updateCharts()" class="btn btn-primary">Filter</button>
		</div>
	</div>
<!-- google charts -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
	function updateCharts() {
		// Get start and end date values
		var startDate = document.getElementById('start_bar_chart_date').value;
		var endDate = document.getElementById('end_bar_bar_chart_date').value;
		$.ajax({
			url: '<?= $url ?>',
			type: 'POST',
			data: {startDate: startDate, endDate: endDate},
			success: function(response) {
				
				// Handle success response
				drawCharts(response.barChartData)
			},
			error: function(xhr, status, error) {
				// Handle error
				console.error(xhr.responseText);
			}
		});
	}
	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(drawCharts);
    function drawCharts(barChartData = '') {

        if(barChartData==='')
        {
            var today = new Date();
            var twentyDaysLater = new Date();
            twentyDaysLater.setDate(today.getDate() + 20); // plus 20 days

            // Formatting Date to 'yyyy-mm-dd'
            var startDateDefault = today.toISOString().substring(0, 10);
            var endDateDefault = twentyDaysLater.toISOString().substring(0, 10);

            // Setting default values
            document.getElementById('start_bar_chart_date').value = startDateDefault;
            document.getElementById('end_bar_bar_chart_date').value = endDateDefault;
        }


		var dataBookingsPerYear = google.visualization.arrayToDataTable(<?php echo Json::htmlEncode($totalBookingsPerYear); ?>);


		var dataPersonsPerYear = google.visualization.arrayToDataTable(<?php echo Json::htmlEncode($totalPersonsPerYear); ?>);



		var bookingdata = google.visualization.arrayToDataTable(barChartData ? barChartData : <?php echo Json::htmlEncode($barChartData); ?>);

		var optionsBar = {
			title: 'APC BOOKING DATE',
			vAxis: {title: 'Person'},
			hAxis: {title: 'Date'},
			seriesType: 'bars',
			series: {5: {type: 'line'}}
		};
		
		var chart = new google.visualization.ComboChart(document.getElementById('booking_chart_div'));
		chart.draw(bookingdata, optionsBar);
		
		
		var optionsPie = {
			title: 'BOOKING WITH BOOKING COUNT',
			pieHole: 0.5  // pie hole Doughnut effect
		};
		var pieChart = new google.visualization.PieChart(document.getElementById('totalBookingsPerYear'));
		pieChart.draw(dataBookingsPerYear, optionsPie);  // Replace {title: 'Payments By Status'} with optionsPie

		 var optionsPiep = {
			title: 'BOOKING WITH PERSON COUNT',
			pieHole: 0.5  // pie hole Doughnut effect
		};
		var pieChart = new google.visualization.PieChart(document.getElementById('totalPersonsPerYear'));
		pieChart.draw(dataPersonsPerYear, optionsPiep);  // Replace {title: 'Payments By Status'} with optionsPie
	}
</script>

	<div class="chart-container">
		<div class="booking-chart">
			<div id="booking_chart_div" style="width:100%; height:500px"></div>
		</div>
		<div class="acp-booking">
			<div class="acp-chart" id="totalBookingsPerYear" style="width:50%; height:300px; margin: auto;"></div>
			<div class="acp-chart" id="totalPersonsPerYear" style="width:50%; height:300px; margin: auto;"></div>
		</div>
	</div>
</div>