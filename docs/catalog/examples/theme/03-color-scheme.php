<?php
/**
 * @title Colour schemes
 * @description colorScheme loads a palette after the Basecoat CSS: the bundled gentelella (Gentelella v4) or gentelella-classic (Gentelella 1.x), or the path of your own stylesheet. It only overrides the colour tokens (light and dark); colorSchemeExtras adds the scheme's optional rules (radius, font, active sidebar item, top bar, tables). Set it per view as here, or app-wide with Configure::write('BasecoatTheme', ['colorScheme' => 'gentelella', 'colorSchemeExtras' => true]); 'colorScheme' => 'basecoat' (or false) keeps Basecoat's own colours. Try every scheme with the selector in the header of this catalog.
 * @preview false
 */
$this->Theme->setConfig([
    'colorScheme' => 'gentelella', // or 'gentelella-classic', 'basecoat', 'brand' (your webroot/css/brand.css)
    'colorSchemeExtras' => true,
]);
echo $this->Theme->css();
