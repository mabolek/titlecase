<?php

use Mabolek\Highlevel\Instruction\Configuration\FieldButton;

return new FieldButton(
    target: [
        'tt_content.header, tt_content.subheader',
        'pages.title, pages.nav_title, pages.seo_title, pages.og_title, pages.twitter_title, pages.fb_title'
    ],
    label: 'Convert to Title Case',
    icon: 'actions-bolt',
    callback: function (string $title): string {
        return mb_convert_case($title, MB_CASE_TITLE);
    }
);
