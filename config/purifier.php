<?php

return [
    'encoding' => 'UTF-8',
    'finalize' => true,
    'ignoreNonStrings' => false,
    'cachePath' => storage_path('app/purifier'),
    'cacheFileMode' => 0755,
    'settings' => [
        'default' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'p,br,b,strong,i,em,u,s,a[href|title],img[src|alt|width|height],ul,ol,li,blockquote,h2,h3,h4,span[style]',
            'CSS.AllowedProperties' => 'color',
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => false,
            'URI.AllowedSchemes' => ['http' => true, 'https' => true],
        ],
        'yahoo360' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'p,br,b,strong,i,em,u,s,a[href|title],img[src|alt|width|height],ul,ol,li,blockquote,h2,h3,h4,span[style]',
            'CSS.AllowedProperties' => 'color',
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => false,
            'URI.AllowedSchemes' => ['http' => true, 'https' => true],
            'HTML.TargetBlank' => true,
            'HTML.Nofollow' => true,
        ],
    ],
];
