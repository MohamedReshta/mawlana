<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>التحقق من الرقم السري - مولانا ماركت</title>
    <style>
        * { box-sizing: border-box; }
        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            place-items: center;
            background: #f1f5f9;
            color: #172033;
            font-family: Tahoma, Arial, sans-serif;
        }
        .pin-card {
            width: min(100%, 390px);
            padding: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 40px rgba(15, 23, 42, .1);
        }
        h1 { margin: 0 0 8px; font-size: 22px; }
        p { margin: 0 0 22px; color: #64748b; line-height: 1.7; }
        label { display: block; margin-bottom: 8px; font-weight: 700; }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 20px;
            letter-spacing: .3em;
            text-align: center;
        }
        input:focus { border-color: #16a34a; outline: 3px solid #dcfce7; }
        .error { margin-top: 8px; color: #b91c1c; font-size: 14px; }
        button, .back {
            display: block;
            width: 100%;
            margin-top: 14px;
            padding: 11px;
            border: 0;
            border-radius: 8px;
            font: inherit;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }
        button { background: #15803d; color: #fff; font-weight: 700; }
        .back { color: #475569; }
    </style>
</head>
<body>
    <main class="pin-card">
        <h1>التحقق من الرقم السري</h1>
        <p>أدخل الرقم السري للمتابعة إلى لوحة التحكم أو تقييم رأس المال.</p>
        <form method="POST" action="{{ route('admin.access.verify') }}">
            @csrf
            <label for="pin">الرقم السري</label>
            <input id="pin" name="pin" type="password" inputmode="numeric" pattern="[0-9]{4}"
                maxlength="4" autocomplete="current-password" required autofocus>
            @error('pin')
                <div class="error" role="alert">{{ $message }}</div>
            @enderror
            <button type="submit">متابعة</button>
        </form>
        <a class="back" href="{{ route('pos.index') }}">العودة إلى نقطة البيع</a>
    </main>
</body>
</html>
