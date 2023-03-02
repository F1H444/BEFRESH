<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF</title>
    <style>
        table,
        th,
        td {
            border: 1px solid;
            text-align: center;
        }
        table tbody tr td ul {
            list-style: none;
        }
    </style>
</head>

<body style="padding: 20px;">
    <h1 style="text-align: center;">MANVEY BAKERY</h1>
    <h2 style="text-align: center; color: #813c3c;">Rating User</h2>
    <table style="width: 100%; ">
        <thead>
            <th style="padding: 10px; background-color: skyblue;">No.</th>
            <th style="padding: 10px; background-color: skyblue;">Nama Produk</th>
            <th style="padding: 10px; background-color: skyblue;">User</th>
            <th style="padding: 10px; background-color: skyblue;">Rating</th>
        </thead>
        <tbody>
            @foreach ($produks as $produk)
                <tr>
                    <td style="padding: 5px;">{{ $loop->iteration }}</td>
                    <td style="padding: 5px;">
                        {{ $produk->nama }}
                    </td>
                    <td style="padding: 5px;">{{ $produk->user }}</td>
                    <td style="padding: 5px;">{{ $produk->rating }} / 5</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
