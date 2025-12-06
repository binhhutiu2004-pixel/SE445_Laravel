<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>RabbitMQ Log Viewer</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="refresh" content="5"> <!-- tự refresh mỗi 5s -->
    <style>
        body{font-family:system-ui,Segoe UI,Roboto,Arial;margin:20px;background:#f7f7f7;color:#111}
        header{margin-bottom:12px}
        pre{background:#0b0b0b;color:#e6e6e6;padding:12px;border-radius:6px;overflow:auto;max-height:80vh}
        .meta{color:#666;font-size:13px}
        a.button{display:inline-block;padding:6px 10px;background:#1b1b18;color:#fff;border-radius:4px;text-decoration:none}
    </style>
</head>
<body>
    <header>
        <h1>RabbitMQ Log Viewer</h1>
        <div class="meta">File: <code>storage/logs/rabbitmq.log</code>
            @if($modified)
                — last modified: {{ $modified }}
            @endif
        </div>
        <p><a class="button" href="{{ url()->current() }}">Refresh</a></p>
    </header>

    <main>
        <pre>{{ $log }}</pre>
    </main>
</body>
</html>
