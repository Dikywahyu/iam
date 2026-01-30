<!DOCTYPE html>
<html>

<head>
    <title>Cetak Surat</title>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
        }

        .content {
            margin-top: 20px;
        }

        table {
            width: 100%;
            margin-top: 10px;
        }

        td {
            vertical-align: top;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>UNIVERSITAS CIPTA WACANA</h2>
        <p>Sidoarjo, Jawa Timur</p>
    </div>

    <div style="text-align: center;">
        <h3><u>{{ strtoupper($nama_surat) }}</u></h3>
        <p>Nomor: {{ $nomor_surat }}</p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
        <table>
            <tr>
                <td width="150">Nama Mahasiswa</td>
                <td>:</td>
                <td>{{ $nama_user }}</td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td>{{ $nim ?? '-' }}</td>
            </tr>
        </table>

        <p>Telah mengajukan permohonan dengan detail data sebagai berikut:</p>
        <table border="0">
            @foreach($isi_data as $key => $value)
            <tr>
                <td width="150" style="text-transform: capitalize;">{{ str_replace('_', ' ', $key) }}</td>
                <td width="10">:</td>
                <td>{{ $value }}</td>
            </tr>
            @endforeach
        </table>

        <p style="margin-top: 30px;">Demikian surat ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
    </div>

    <div style="float: right; width: 200px; margin-top: 50px; text-align: center;">
        <p>Sidoarjo, {{ date('d F Y') }}</p>
        <p>Admin Akademik</p>
        <br><br><br>
        <p><b>( _________________ )</b></p>
    </div>
</body>

</html>