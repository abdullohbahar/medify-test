<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        @page {
            margin: 100px 25px;
        }

        header{
            position:fixed;
            top: -60px;
            left: 0px;
            right: 0px;
            height: 50px;
        }
        footer{
            position:fixed;
            top: -60px;
            left: 0px;
            right: 0px;
            height: 50px;
        }
    </style>
</head>
<body>
    <header></header>

    <footer>
        {{ now()->toDayDateTimeString() }}
    </footer>

    <main>
        <table style="margin-bottom: 30px">
            <tr>
                <th>Kode</th>
                <td>:</td>
                <td>{{$data->kode}}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>:</td>
                <td>{{$data->nama}}</td>
            </tr>
        </table>
        
        <b>List Item Yang Memiliki Kategori {{ $data->nama }}</b>
        <table class="table table-bordered" border="1" style="margin-top: 10px; width: 100%">
            <tr>
                <td><b>Nama</b></td>
            </tr>
            @foreach ($data->masterItems as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                </tr>
            @endforeach
        </table>
    </main>
</body>
</html>