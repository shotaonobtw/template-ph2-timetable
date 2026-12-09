<h1>自分の時間割</h1>

<p><a href="{{ url('/entries/create') }}">授業を登録する</a></p>

<table>
    <thead>
        <tr>
            <th>曜日</th>
            <th>時限</th>
            <th>授業名</th>
            <th>教室</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($entries as $entry)
        <tr>
            <td>{{ $entry->day }}</td>
            <td>{{ $entry->period }}</td>
            <td>{{ $entry->title }}</td>
            <td>{{ $entry->room }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4">まだ授業が登録されていません</td>
        </tr>
    @endforelse
</tbody>
</table>
