<?php
// Dev-only router for `php -S`.
// Emulates the blog .htaccess /post/{slug} route. Run with:
//   php -S 127.0.0.1:8001 -t blog blog/router.php
$path = parse_url( $_SERVER[ 'REQUEST_URI' ], PHP_URL_PATH );

if ( preg_match( '#^/post/([a-z0-9-]+)/?$#', $path, $m ) ) {
    $_GET[ 'slug' ] = $m[ 1 ];
    require __DIR__ . '/post.php';
    return true;
}

if ( $path !== '/' && !is_file( __DIR__ . $path ) && !is_dir( __DIR__ . $path ) ) {
    if ( is_file( __DIR__ . $path . '.php' ) ) {
        require __DIR__ . $path . '.php';
        return true;
    }
}

return false;
