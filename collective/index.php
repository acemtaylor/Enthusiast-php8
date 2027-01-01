<?php include 'header.php'; ?>

<h2>Welcome</h2>
<p>Hello! This is my fanlisting collective. Edit <code>index.php</code> to change this text.</p>

<h2>Newest</h2>
<p>
    Owned:
    <?php if (count($owned_newest) > 0) { ?>
        <a href="<?= $owned_newest['url'] ?>"><?= $owned_newest['title'] != '' ? $owned_newest['title'] . ': ' : '' ?><?= $owned_newest['subject'] ?></a>
    <?php } else { ?>
        none yet
    <?php } ?>
    <br>
    Joined:
    <?php if (count($joined_newest) > 0) { ?>
        <a href="<?= $joined_newest['url'] ?>"><?= $joined_newest['subject'] ?></a>
    <?php } else { ?>
        none yet
    <?php } ?>
</p>

<?php include 'footer.php'; ?>
