<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Character</title>
    <style>
        :root { color-scheme: light dark; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; margin: 0; padding: 2rem; }
        .container { max-width: 720px; margin: 0 auto; }
        .card { background: rgba(255,255,255,0.04); border: 1px solid rgba(0,0,0,0.08); border-radius: 12px; padding: 1.25rem; }
        h1 { margin-top: 0; font-size: 1.5rem; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem 1rem; }
        .label { color: #6b7280; }
        .back { display: inline-block; margin-bottom: 1rem; text-decoration: none; color: #2563eb; }
        .stats { display: grid; gap: 0.4rem; margin-top: 0.5rem; }
        .stat { padding: 0.5rem 0.75rem; border: 1px solid #e5e7eb; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="{{ route('character.create') }}">← Create another</a>
    <div class="card">
        <h1>Character Created</h1>
        <div class="grid">
            <div class="label">Name</div>
            <div>{{ $character['name'] }}</div>

            <div class="label">Class</div>
            <div>{{ $character['className'] }}</div>
        </div>
        <div class="stats">
            <div class="stat"><strong>LIFE:</strong> {{ $character['stats']['LIFE'] }}</div>
            <div class="stat"><strong>ATK:</strong> {{ $character['stats']['ATK'] }}</div>
            <div class="stat"><strong>DEF:</strong> {{ $character['stats']['DEF'] }}</div>
        </div>
        <p style="margin-top:1rem">Total characters so far: <strong>{{ $total }}</strong></p>
    </div>
</div>
</body>
</html>
