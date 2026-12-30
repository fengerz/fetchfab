<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    /*
    | Список маршрутов, к которым применим CORS
    |
    | routes не из этого списка браузер не сможет использовать кросс-доменно:
    | Laravel просто не отдаст CORS-заголовки. Поэтому здесь перечислены все
    | маршруты Fortify/Sanctum, которые вызывает SPA.
    */
    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
        'login',
        'logout',
        'register',
        'forgot-password',
        'reset-password',
        'user/*',
    ],

    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ALLOWED_ORIGINS', 'http://localhost:5173'))
    ))),

    /*
    | Регулярные шаблоны origins. Нужны, если origins много (например,
    | предрелизные поддомены).
    */
    'allowed_origins_patterns' => array_filter(
        array_map('trim', explode(',', (string) env('CORS_ALLOWED_ORIGINS_PATTERNS', '')))
    ),

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_headers' => [
        'Accept',
        'Authorization',
        'Content-Type',
        'X-Requested-With',
        'X-CSRF-TOKEN',
        'X-XSRF-TOKEN',
    ],

    /*
    | Заголовки, доступные из fetch. Пагинация читается из тела ответа
    | (IMeta), заголовки вроде X-Pagination фронтом не используются,
    | поэтому список пуст.
    */
    'exposed_headers' => [],

    /*
    | Сколько секунд браузер кеширует preflight-ответ. 0 заставлял браузер
    | слать OPTIONS перед каждым POST/PUT.
    */
    'max_age' => (int) env('CORS_MAX_AGE', 3600),

    /*
    | Обязательно true: SPA ходит в API с credentials: "include"
    | сессионная cookie и XSRF-TOKEN без этого не долетают.
    */
    'supports_credentials' => true,

];
