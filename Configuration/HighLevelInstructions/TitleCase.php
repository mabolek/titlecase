<?php

return new \Mabolek\Highlevel\Instruction\FieldButton\FieldButtonInstruction(
    'TitleCase',
    'Convert to Title Case',
    'actions-bolt',
    function (string $title): bool {
        return true;
    },
    [
        'title',
        'header',
        'heading',
        'subheader',
        'subheading',
        'nav_title',
        'seo_title',
        'og_title',
        'twitter_title',
        'fb_title'
    ],
    null,
    function (string $title): string {
        return mb_convert_case($title, MB_CASE_TITLE);
    }
);
