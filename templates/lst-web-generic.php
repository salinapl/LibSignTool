<?php snippet('lst-layout', slots: true) ?>
    <?php slot('lstHeader') ?>
        <style>
            html, body {
                margin: 0;
                padding: 0;
                overflow: hidden; /* Prevents double scrollbars */
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            iframe {
                position: fixed;
                inset: 0; /* Shorthand for top: 0; right: 0; bottom: 0; left: 0; */
                width: 100%;
                height: 100%;
                border: none;
                scrollbar-width: none;
            }
        </style>
    <?php endslot() ?>
    <?php slot() ?>
        <iframe src="<?= $page->embed()->toUrl() ?>"></iframe>
    <?php endslot() ?>
<?php endsnippet() ?>