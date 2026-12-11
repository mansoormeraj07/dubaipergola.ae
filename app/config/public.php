<?php
/**
 * Public, non-secret site settings that are safe to commit (they appear in the page source anyway).
 * A non-empty value here fills in the matching setting when config.php leaves it empty,
 * so verification tokens, the GA4 ID and the IndexNow key deploy with the code.
 */
return [
    'analytics' => [
        'ga4_id'            => 'G-9QFPTLJZ2W',
        'gsc_verification'  => '',
        'bing_verification' => '2725906AF4D955A384011A9A158DD5C8',
    ],
    // Also committed as public/a077fe73754d3dd1e7f514c13e3dbfab.txt (static) for IndexNow (Bing, Yandex, Seznam, Naver).
    'indexnow_key' => 'a077fe73754d3dd1e7f514c13e3dbfab',
];
