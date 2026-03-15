<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="venuepage.js"></script>

<?php

require_once "db_connect.php";

if (isset($_GET['venue_id'])) {

    $venue_id = $_GET['venue_id'];

    $default_query = "SELECT DISTINCT venue.*, (SELECT AVG(score) FROM venue_review_score WHERE venue_id = venue.venue_id) AS avg_score FROM `venue` LEFT JOIN `venue_review_score` ON venue.venue_id = `venue_review_score`.`venue_id` WHERE venue.venue_id = '$venue_id'";
    $venueInfo = $conn->query($default_query);
    $row = $venueInfo->fetch_assoc();

    if($row["licensed"] == 1) {
        $isLicensed = 'Yes';
    } else {
        $isLicensed = 'No';
    }

    echo "<h4 style='display:inline'>" . $row["name"] . "</h4> <br>";
    echo "<p class='idfield' id='$venue_id'>Venue ID: " . $row["venue_id"] . "</p>";
    echo "<p>Capacity: " . $row["capacity"] . "</p>";
    echo "<p>Weekend Price: " . $row["weekend_price"] . "</p>";
    echo "<p>Weekday Price: " . $row["weekday_price"] . "</p>";
    echo "<p>Average Rating: " . $row["avg_score"] . "</p>";
    echo "<p>Is Licensed? " . $isLicensed . "</p>";
    echo "<p>Coordinates: " . $row["latitude"] . ", " . $row["longitude"] . "</p>";
} else {

    echo "No venue ID specified.";
}
?>

<div class="container">
    <div class="tabbable">
        <div class="tablenav">
            <nav class="tablenav-tabs">

            <a href="#" id="catering">Catering Info</a>

            <a href="#" id="reviews">Reviews</a>

            <a href="#" id="charts">Charts</a>
            </nav>
        </div>
    </div>
    <div class="tab-content">
    </div>
</div>

</body>
</html>