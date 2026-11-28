<?php

/**
 * Extension Manager configuration for "trackd_analytics" (modelled on the Mignuti Chatbot extension).
 */
$EM_CONF['trackd_analytics'] = [
    'title' => 'trackd.one Analytics',
    'description' => 'Cookieless web analytics for TYPO3: adds the trackd.one tracking script (no cookies, no local storage, no fingerprinting, EU-hosted) via TypoScript — no template editing.',
    'category' => 'fe',
    'author' => 'Mignuti Media',
    'author_email' => 'trackdone@mignuti.com',
    'author_company' => 'Mignuti Media',
    'state' => 'stable',
    'version' => '1.1.1',
    'constraints' => [
        'depends' => [
            'typo3' => '11.5.0-14.3.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
