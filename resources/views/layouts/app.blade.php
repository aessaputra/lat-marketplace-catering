<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Marketplace Katering')</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 520px; margin: 2rem auto; padding: 0 1rem; color: #1f2937; }
        label { display: block; margin-top: .75rem; font-weight: 600; }
        input, select { width: 100%; padding: .5rem; margin-top: .25rem; border: 1px solid #d1d5db; border-radius: .375rem; box-sizing: border-box; }
        button { margin-top: 1rem; padding: .6rem 1rem; border: 0; border-radius: .375rem; background: #2563eb; color: #fff; font-weight: 600; cursor: pointer; }
        a { color: #2563eb; }
        .errors { margin-top: 1rem; padding: .75rem; border: 1px solid #fca5a5; border-radius: .375rem; background: #fef2f2; color: #991b1b; }
        .errors ul { margin: 0; padding-left: 1.25rem; }
    </style>
</head>
<body>
@yield('content')
</body>
</html>
