<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Character Builder</title>
    <style>
        :root { color-scheme: light dark; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; margin: 0; padding: 2rem; }
        .container { max-width: 720px; margin: 0 auto; }
        .card { background: rgba(255,255,255,0.04); border: 1px solid rgba(0,0,0,0.08); border-radius: 12px; padding: 1.25rem; }
        h1 { margin-top: 0; font-size: 1.5rem; }
        form { display: grid; gap: 1rem; }
        label { font-weight: 600; }
        input[type="text"], select { width: 100%; padding: 0.6rem 0.7rem; border: 1px solid #ccc; border-radius: 8px; background: inherit; color: inherit; }
        button { padding: 0.7rem 1rem; border: 0; border-radius: 8px; background: #2563eb; color: white; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .errors { border: 1px solid #ef4444; background: rgba(239,68,68,0.1); padding: 0.75rem 1rem; border-radius: 8px; }
        .errors ul { margin: 0.5rem 0 0; padding-left: 1.1rem; }
        .footer { margin-top: 1rem; color: #6b7280; font-size: 0.9rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Create Your Character</h1>

        @if ($errors->any())
            <div class="errors">
                <strong>There were some problems with your input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('character.store') }}">
            @csrf

            <div>
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required minlength="2" maxlength="30" placeholder="e.g. Arin" />
            </div>

            <div>
                <label for="class">Class</label>
                <select id="class" name="class" required>
                    <option value="">-- Select a class --</option>
                    @foreach ($classes as $key => $class)
                        <option value="{{ $key }}" @selected(old('class') === $key)>{{ $class['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <button type="submit">Create Character</button>
            </div>
        </form>
        <div class="footer">Warrior, Mage, and Archer have predefined stats.</div>
    </div>
</div>
</body>
</html>
