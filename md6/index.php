<?php $md6Style = true; ?>
<?php include_once __DIR__ . "/../inc/header.php" ?>
<div class="container">
    <aside class="aside" id="aside">
        <ul>
            <?php if (file_exists(__DIR__ . '/ModuleWrap.php')): ?>
                <li class="link"><a href="./ModuleWrap.php">Module Project</a></li>
            <?php endif ?>
            <?php for ($dir = scandir(__DIR__ . "/content"), $i = 0; $i < count($dir); $i++): ?>
                <?php if (is_file(__DIR__ . "/content/" . $dir[$i])): ?>
                    <li class="link"><a onclick="LoadContent('<?= $dir[$i] ?>', 'content')"><?= $dir[$i] ?></a></li>
                <?php endif; ?>
            <?php endfor; ?>
        </ul>
    </aside>

    <div id="content" class="content">
    </div>
</div>

<?php include_once __DIR__ . "/../inc/footer.php" ?>