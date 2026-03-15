<?php

if (isset($_GET['cat']) && !empty($_GET['param'])) {
    $catValue = $_GET['cat'];

    fetchSubmenuData($catValue);
}

function fetchSubmenuData($category) {

    require_once "db_connect.php";

    switch ($category) {
        case 'catering':
            $query = "SELECT DISTINCT venue.*";
            break;
        case 'reviews':
            $query = "SELECT DISTINCT venue.name, (SELECT AVG(score) FROM venue_review_score WHERE venue_id = venue.venue_id) AS avg_score FROM `venue` LEFT JOIN `venue_review_score` ON venue.venue_id = `venue_review_score`.`venue_id`;";
            break;
        case 'charts':
            $query = "SELECT * FROM `venue_booking`";
    }

    $result = $conn->query($query);
    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return json_encode($data);
}
?>