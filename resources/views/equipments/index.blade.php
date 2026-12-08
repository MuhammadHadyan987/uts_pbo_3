@foreach ($equipments as $item)
<tr>
<td>{{ $item->code }}</td>
<td>{{ $item->name }}</td>
<td>{{ $item->category->name }}</td>
<td>{{ $item->condition }}</td>
</tr>
@endforeach