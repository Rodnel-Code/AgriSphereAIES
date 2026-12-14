<?php
// Render only the placeholders needed by this page.
(static function (string $screen): void {
    $account = $screen < '03';
    $widths = ['01'=>1040, '01e'=>640, '01f'=>540, '02'=>680];
    $fields = ['01'=>2, '01a'=>1, '01b'=>3, '01c'=>6, '01d'=>2, '01e'=>6, '01f'=>5, '02'=>8];
    $bar = static function (string $type=''): void {
        echo '<span aria-hidden="true" class="sk-shape '.$type.'"></span>';
    };
    $form = static function (int $count, string $layout='') use ($bar): void { ?>
        <div class="sk-form">
            <?php $bar('sk-title'); $bar('sk-wide'); ?>
            <div class="sk-fields <?= $layout ?>">
                <?php for ($i=0; $i<$count; $i++): ?>
                    <div><?php if ($layout!=='sk-pin') $bar('sk-short'); $bar('sk-input'); ?></div>
                <?php endfor; ?>
            </div>
            <?php $bar('sk-action'); ?>
        </div>
    <?php };
    $table = static function (int $rows=8) use ($bar): void { ?>
        <div class="sk-table">
            <?php for ($i=0; $i<=$rows; $i++): ?>
                <div><?php $bar(); $bar(); $bar(); $bar('sk-pill'); ?></div>
            <?php endfor; ?>
        </div>
    <?php };
    $cards = static function (int $count) use ($bar): void { ?>
        <div class="sk-cards <?= $count===4?'sk-four':'' ?>">
            <?php for ($i=0; $i<$count; $i++): ?>
                <div><?php $bar('sk-wide'); $bar('sk-value'); $bar('sk-short'); ?></div>
            <?php endfor; ?>
        </div>
    <?php };
?>
<div id="page-skeleton" aria-hidden="true" class="<?= $account?'sk-account':'sk-app' ?>">
    <div class="sk-top"><?php $bar('sk-icon'); $bar('sk-brand'); $bar('sk-tools'); ?></div>
    <?php if ($account): ?>
        <div class="sk-center">
            <div class="sk-sheet <?= $screen==='01'?'sk-login':'' ?>" style="max-width:<?= $widths[$screen]??480 ?>px">
                <?php $form($fields[$screen], $screen==='01c'?'sk-pin':(in_array($screen,['01e','02'],true)?'sk-pair':''));
                if ($screen==='01') $bar('sk-picture'); ?>
            </div>
        </div>
    <?php else: ?>
        <div class="sk-shell">
            <div class="sk-nav">
                <?php $bar('sk-short'); for ($i=0;$i<9;$i++) $bar('sk-link'); ?>
            </div>
            <div class="sk-content">
                <div class="sk-banner"><?php $bar('sk-title');
                    if (in_array($screen,['04','06','10'],true)) $bar('sk-tabs'); ?>
                </div>
                <div class="sk-body">
                <?php if ($screen==='03'): ?>
                    <?php $bar('sk-section'); $cards(6); $bar('sk-section'); $cards(3); ?>
                <?php elseif ($screen==='07'): ?>
                    <div class="sk-split"><?php $form(4); $form(4); ?></div>
                    <?php $table(4); ?>
                <?php elseif (in_array($screen,['04','08','09'],true)): ?>
                    <?php if ($screen==='04') $cards(4); ?>
                    <div class="sk-split <?= $screen==='04'?'sk-order':'sk-detail' ?>">
                        <?php if ($screen==='04') $form(4); $table(); if ($screen!=='04') $form(4); ?>
                    </div>
                <?php else: ?>
                    <?php $bar('sk-filter'); $table($screen==='06'?5:9); if ($screen==='06') $cards(3); ?>
                <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php })((string)$page); ?>
