<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Browser tests</title>
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
        <script type="module" src="/browser-assets/app.js"></script>
    </head>
    <body>
        {{ $slot }}
    </body>
</html>
