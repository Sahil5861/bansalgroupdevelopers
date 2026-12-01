<?php

/*
|--------------------------------------------------------------------------
| Rich text editor configuration
|--------------------------------------------------------------------------
| `profiles` is a WHITELIST of upload locations. The editor sends only the profile key
| (data-upload-directory="property"); the real folder is resolved here on the server,
| so a client can never choose an arbitrary path.
|
| To add a module: add a profile below, then use data-upload-directory="<key>".
*/
return [

    // Filesystem disk used for editor images (must be publicly reachable: run `php artisan storage:link`)
    'disk' => env('EDITOR_UPLOAD_DISK', 'public'),

    'max_size_kb' => 5120, // 5 MB (keep in sync with data-max-size on the front end)
    'mimes'       => ['jpg', 'jpeg', 'png', 'webp', 'avif'],

    'profiles' => [
        'default'  => ['directory' => 'editor'],
        'property' => ['directory' => 'properties/content'],
        'blog'     => ['directory' => 'blog/content'],
        'location' => ['directory' => 'locations/content'],
    ],

    /*
    | HTMLPurifier settings (package: stevebauman/purify). Whitelist only.
    | Images/links: http(s) (+ mailto/tel for links), relative URLs. No javascript:, data:, vbscript: ...
    */
    'purifier' => [
        'HTML.Doctype' => 'HTML 4.01 Transitional',
        'HTML.Allowed' => implode(',', [
            'p[style]', 'h1[style]', 'h2[style]', 'h3[style]', 'h4[style]', 'h5[style]', 'h6[style]',
            'blockquote[style]', 'pre', 'code', 'br', 'hr',
            'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'sup', 'sub',
            'ul', 'ol[start]', 'li[style]',
            'a[href|target|title]',
            'img[src|alt|title|width|height|style]',
        ]),
        'CSS.AllowedProperties' => 'text-align,float,display,width,height,max-width,margin,margin-left,margin-right,margin-top,margin-bottom',
        'CSS.MaxImgLength'      => null,
        'URI.AllowedSchemes'    => ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true],
        'Attr.AllowedFrameTargets' => ['_blank'],
        'HTML.TargetNoopener'   => true,
        'HTML.TargetNoreferrer' => true,
        'Attr.EnableID'         => false,
        'AutoFormat.RemoveEmpty' => false,
    ],
];
