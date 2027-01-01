<?php include 'header.php'; ?>

<h2>Joined fanlistings</h2>
<p>Last joined: <?= !empty($joined_newest['added']) ? date('F j, Y', strtotime($joined_newest['added'])) : 'nothing yet' ?></p>

<?php
$show_list = true; // true: list of categories, false: dropdown
include ENTH_PATH . 'show_joined.php';

include 'footer.php';
