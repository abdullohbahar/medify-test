<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Nama Items</th>
            <th>Nama Supplier</th>
            <th>Harga</th>
            <th>Laba</th>
            <th>Harga Jual</th>
        </tr>
    </thead>
    <tbody>
        @php
         $no = 1;   
        @endphp
        @foreach ($masterItems as $item)
        <tr>
            <td> {{ $no++ }}</td>
            <td>
                @foreach ($item->itemCategory as $itemCategory)
                    {{ $itemCategory->nama }} @if (!$loop->last), @endif
                @endforeach
            </td>
            <td> {{ $item->nama }}</td>
            <td> {{ $item->supplier }}</td>
            <td> {{ $item->harga }}</td>
            <td> {{ $item->laba }}</td>
            <td> {{$item->harga_beli + $item->harga_beli * $item->laba / 100 }}</td>
        </tr>
        @endforeach
    </tbody>
</table>