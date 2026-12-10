<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Warga RT 05/11</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 12mm 18mm;

            @bottom-right {
                content: "Halaman " counter(page) " dari " counter(pages);
                font-family: Arial, sans-serif;
                font-size: 8pt;
                color: #555;
            }
        }

        body {
            color: #222;
            font-family: Arial, sans-serif;
            font-size: 9pt;
            margin: 0;
        }

        .report-header {
            border-bottom: 2px solid #333;
            margin-bottom: 18px;
            padding-bottom: 10px;
            text-align: center;
        }

        .report-header h1 {
            font-size: 16pt;
            margin: 0 0 4px;
        }

        .report-header p {
            margin: 3px 0;
        }

        .resident-record {
            break-inside: avoid;
            margin-bottom: 16px;
            page-break-inside: avoid;
        }

        .resident-record h2 {
            background: #e9eef5;
            border: 1px solid #888;
            font-size: 11pt;
            margin: 0;
            padding: 6px 8px;
        }

        table {
            border-collapse: collapse;
            margin: 0 0 10px;
            table-layout: fixed;
            width: 100%;
        }

        thead {
            display: table-header-group;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 5px 7px;
            text-align: left;
            vertical-align: top;
            word-break: break-word;
        }

        thead th {
            background: #f0f3f7;
            font-size: 9pt;
        }

        tbody th {
            width: 28%;
        }

        td {
            white-space: pre-line;
        }

        tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .empty-data {
            color: #555;
            padding: 20px;
            text-align: center;
        }

        @media screen {
            body {
                margin: 20px auto;
                max-width: 900px;
                padding: 0 18px;
            }
        }

        @media print {
            .resident-record {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <header class="report-header">
        <h1>Laporan Data Warga RT 05/11</h1>
        <p>Sistem Informasi Kependudukan</p>
        <p>Tanggal ekspor: {{ $exportedAt->format('d-m-Y H:i') }}</p>
    </header>

    @forelse ($records as $index => $record)
        <section class="resident-record">
            <h2>
                Warga {{ $index + 1 }}:
                {{ $record['Data Pribadi']['Nama Lengkap'] }}
            </h2>

            @foreach ($sections as $sectionName => $fields)
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">{{ $sectionName }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fields as $field)
                            <tr>
                                <th>{{ $field }}</th>
                                <td>{{ $record[$sectionName][$field] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </section>
    @empty
        <p class="empty-data">Belum ada data warga.</p>
    @endforelse
</body>
</html>
