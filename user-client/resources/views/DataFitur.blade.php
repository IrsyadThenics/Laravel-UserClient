<div>
    <!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Fitur</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($fitur as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item['nama'] }}</td> {{-- Key 'nama' dari JSON Postman --}}
                <!--<td>
                    <a href="{{ url('/fitur/'.$item['id']) }}">Detail</a>
                </td>-->
            </tr>
            @empty
            <tr>
                <td colspan="3">Data kosong atau Backend tidak merespon.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>