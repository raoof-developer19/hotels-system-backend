<?php

return [
    'title' => 'Hotel Management System API',
    'description' => 'API documentation for the Hotel Management System',
    'base_url' => env('APP_URL'),

    'routes' => [
        [
            'match' => [
                'prefixes' => ['api/*'],
                'domains' => ['*'],
            ],
            'include' => [],
            'exclude' => [],
            'apply' => [
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ],
        ],
    ],

    'type' => 'laravel',

    'static' => [
        'output_path' => 'public/docs',
        'assets_path' => 'public/vendor/scribe',
    ],

    'auth' => [
        'enabled' => true,
        'default' => true,
        'in' => 'bearer',
        'name' => 'token',
        'use_headers' => true,
    ],

    'database_connections_to_translate' => [],

    'strategies' => [
        'metadata' => [
            \Knuckles\Scribe\Extracting\Strategies\Metadata\GetFromDocBlocks::class,
        ],
        'urlParameters' => [
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromLaravelAPI::class,
        ],
        'queryParameters' => [
            \Knuckles\Scribe\Extracting\Strategies\QueryParameters\GetFromQueryParamTag::class,
        ],
        'headers' => [
            \Knuckles\Scribe\Extracting\Strategies\Headers\GetFromRouteRules::class,
            \Knuckles\Scribe\Extracting\Strategies\Headers\GetFromHeaderTag::class,
        ],
        'bodyParameters' => [
            \Knuckles\Scribe\Extracting\Strategies\BodyParameters\GetFromFormRequest::class,
            \Knuckles\Scribe\Extracting\Strategies\BodyParameters\GetFromBodyParamTag::class,
        ],
        'responses' => [
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseResponseAttributes::class,
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseTransformerTags::class,
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseApiResourceTags::class,
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseResponseTag::class,
        ],
        'responseFields' => [
            \Knuckles\Scribe\Extracting\Strategies\ResponseFields\GetFromResponseFieldTag::class,
        ],
    ],

    'fractal' => [
        'serializer' => 'League\Fractal\Serializer\DataArraySerializer',
    ],

    'route_group_titles' => [
        'api/auth' => 'Authentication',
        'api/dashboard' => 'Dashboard',
        'api/tenants' => 'Tenants',
        'api/hotels' => 'Hotels',
        'api/room-types' => 'Room Types',
        'api/rooms' => 'Rooms',
        'api/guests' => 'Guests',
        'api/bookings' => 'Bookings',
        'api/payments' => 'Payments',
        'api/receipts' => 'Receipts',
        'api/subscriptions' => 'Subscriptions',
        'api/profile' => 'Profile',
    ],

    'examples' => [
        'responses' => true,
        'models' => false,
    ],

    'try_it_out' => [
        'enabled' => true,
        'base_url' => env('APP_URL'),
        'use_csrf' => false,
    ],
];