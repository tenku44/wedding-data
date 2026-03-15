<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST["date"];
    $party_size = $_POST["partysize"];
    $cater_grade = $_POST["cgrade"];
    $vName = $_POST["vname"];
    $sort_by = $_POST['sort-by'];
    $include_avg_score = isset($_POST['include-avg-score']) && $_POST['include-avg-score'] == 'yes';

    $query = "SELECT DISTINCT venue.*";

    if ($include_avg_score) {
        $query .= ", (SELECT AVG(score) FROM venue_review_score WHERE venue_id = venue.venue_id) AS avg_score";
    }

    if (!empty($cater_grade)) {
        $query .= ", catering.grade AS catering_grade";
    }
    $query .= " FROM `venue`";

    $joins = [];

    if (!empty($cater_grade)) {
        $joins[] = " INNER JOIN `catering` ON venue.venue_id = catering.venue_id AND grade = $cater_grade";
    }

    if ($include_avg_score) {
        $joins[] = "LEFT JOIN `venue_review_score` ON venue.venue_id = `venue_review_score`.`venue_id`";
    }

    if (!empty($joins)) {
        $query .= " " . implode(" ", $joins);
    }

    $query .= " WHERE 1=1";

    if (!empty($party_size)) {
        $query .= " AND capacity >= $party_size";
    }
    
    if (!empty($vName)) {
        $search_name = '%' . $vName . '%';
        $query .= " AND name LIKE '$search_name'";
    }

    if (!empty($date)) {
        $query .= " AND venue.venue_id NOT IN (
                        SELECT venue_id
                        FROM venue_booking
                        WHERE booking_date = '$date'
                    )";
    }


    switch ($sort_by) {
        case 'name_asc':
            $query .= " ORDER BY name ASC";
            break;
        case 'name_desc':
            $query .= " ORDER BY name DESC";
            break;
        case 'capacity_asc':
            $query .= " ORDER BY capacity ASC";
            break;
        case 'capacity_desc':
            $query .= " ORDER BY capacity DESC";
            break;
        case 'wkdp_asc':
            $query .= " ORDER BY weekday_price ASC";
            break;
        case 'wkdp_dsc':
            $query .= " ORDER BY weekday_price DESC";
            break;
        case 'wknd_asc':
            $query .= " ORDER BY weekend_price ASC";
            break;
        case 'wknd_dsc':
            $query .= " ORDER BY weekend_price DESC";
            break;
    }

    echo "$query" . "<br>";


    $result = $conn->query($query);

    if ($result->num_rows == 0) {
        echo "<div>";
        echo "<p>There were no results.</p>";
        echo "<div>";
    }
    else {
        $rows = array();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        foreach ($rows as $row) {
            echo "<a href='venuepage.php?venue_id=" . $row["venue_id"] . "'>";
            echo "<div class='venue-box'>";

            echo "<h4 style='display:inline'>Venue ID:</h4> " . $row["venue_id"] . "<br>";
            echo "<p>Name: " . $row["name"] . "</p>";
            echo "<p>Capacity: " . $row["capacity"] . "</p>";
            echo "<p>Weekend Price: " . $row["weekend_price"] . "</p>";
            echo "<p>Weekday Price: " . $row["weekday_price"] . "</p>";

            if (!empty($cater_grade)) {
                echo "<p>Grade: " . $row["catering_grade"]  . "</p>";

            }

            if (!empty($include_avg_score)) {
                echo "<p>Average Rating: " . $row["avg_score"] . "</p>";
            }
            echo "</div>";
            echo "</a>";
        }
    }

    $conn->close();
    $conn = null;
    $result = null;

    exit();
}
?>
</body>
</html>