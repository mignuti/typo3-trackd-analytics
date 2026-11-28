<?php

declare(strict_types=1);

defined('TYPO3') or die();

// Static TypoScript template for "Include static (from extensions)" in the Template module. Must live in
// TCA/Overrides: addStaticFile() writes to $GLOBALS['TCA'], which is not loaded yet in ext_localconf.php.
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    'trackd_analytics',
    'Configuration/TypoScript',
    'trackd.one Analytics'
);
