<?php
/**
 * Catalog home used by CatalogBuilderTest.
 *
 * @var \Cake\View\View $this
 */
$this->assign('title', 'Overview');
// Like the real home page: its own header actions must not drop the colour scheme select
$this->start('header_actions');
echo '<button type="button" class="btn">Export</button>';
$this->end();
?>
<p><a href="components/index.html">Browse components</a></p>
