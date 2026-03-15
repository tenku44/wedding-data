<?php

if (isset($_GET['cat']) && !empty($_GET['cat']) && isset($_GET['venue_id'])) {
    $catValue = $_GET['cat'];
    $venue_id = $_GET['venue_id'];

    fetchSubmenuData($catValue, $venue_id);
}

function fetchSubmenuData($category, $id) {

    require_once "db_connect.php";

    switch ($category) {
        case 'catering':
            $query = "SELECT * FROM `catering` WHERE venue_id = $id";
            break;
        case 'reviews':
            $query = "SELECT DISTINCT venue.name, (SELECT AVG(score) FROM venue_review_score WHERE venue_id = venue.venue_id) AS avg_score, venue.venue_id FROM `venue` LEFT JOIN `venue_review_score` ON venue.venue_id = `venue_review_score`.`venue_id`;";
            break;
        case 'charts':
            $query = "SELECT * FROM `venue_booking`";
    }

    $result = $conn->query($query);
    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
}
?>