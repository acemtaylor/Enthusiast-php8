<?php
// This file is included by the other pages and shows nothing when opened directly
if (basename($_SERVER['SCRIPT_FILENAME']) === 'footer.php') {
    die();
}
?>
    </div>

    <div id="sidebar">
        <h2>Stats</h2>
        <p>
            Joined: <?= $joined_approved ?> (<?= $joined_pending ?> pending)<br>
            Owned: <?= $owned_current ?> (<?= $owned_upcoming ?> upcoming)<br>
            Affiliates: <?= $affiliates_collective ?><br>
            Members: <?= $collective_total_fans_approved ?> (<?= $collective_total_fans_pending ?> pending)
        </p>

        <h2>Random joined</h2>
        <p>
            <?php if (count($joined_random) > 0) { ?>
                <a href="<?= $joined_random['url'] ?>">
                    <?php if ($joined_random['imagefile'] != '') { ?>
                        <img src="<?= $site_joined_images . rawurlencode($joined_random['imagefile']) ?>" alt=""><br>
                    <?php } ?>
                    <?= $joined_random['subject'] ?></a><br>
                <?= $joined_random['desc'] ?>
            <?php } else { ?>
                None yet
            <?php } ?>
        </p>
    </div>

    <div id="footer">
        <?php include ENTH_PATH . 'show_credits.php'; // please do not remove the credit link ?>
    </div>
</div>
</body>
</html>
