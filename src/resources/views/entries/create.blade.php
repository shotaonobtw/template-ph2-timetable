<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>授業の新規登録</title>
</head>
<body>
    <h1>授業の新規登録</h1>

    <form method="POST" action="{{ url('/entries') }}">
        @csrf

        <p>
            <label for="day">曜日</label>
            <select id="day" name="day">
                <option value="1">月曜日</option>
                <option value="2">火曜日</option>
                <option value="3">水曜日</option>
                <option value="4">木曜日</option>
                <option value="5">金曜日</option>
            </select>
        </p>

        <p>
            <label for="period">時限</label>
            <select id="period" name="period">
                @for ($period = 1; $period <= 6; $period++)
                    <option value="{{ $period }}">{{ $period }}限</option>
                @endfor
            </select>
        </p>

        <p>
            <label for="title">授業名</label>
            <input type="text" id="title" name="title">
        </p>

        <p>
            <label for="room">教室（任意）</label>
            <input type="text" id="room" name="room">
        </p>

        <button type="submit">登録する</button>
    </form>
</body>
</html>
