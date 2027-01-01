<?php include 'header.php'; ?>

<h2>Upcoming fanlistings</h2>

<?php
$status = 'upcoming'; // current, upcoming or pending
$show_list = true; // true: list of categories, false: dropdown
include ENTH_PATH . 'show_owned.php';

include 'footer.php';
