<body>
    @include('layouts.header')
    
    <div class="container mt-5">
        
        <div style="text-align: center; font-size: 2rem; font-weight: bold; color: white; font-family: Arial, sans-serif; margin-bottom: 40px;">
            DETAIL AKTIVITAS
        </div>
        <table class="table table-border" border=1>
            <thead>
                <tr>
                    <th>Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
    <tr>
        <td>{{ $aktivitas->nama_aktivitas }}</td>
        <td>{{ $aktivitas->deskripsi }}</td>
        <td>{{ \Carbon\Carbon::parse($aktivitas->tanggal)->format('d-m-Y') }}</td>
        <td>
            @if($aktivitas->status == 1)
                <span class="badge bg-success">✅ Selesai</span>
            @else
                <span class="badge bg-warning">⏳ Belum Selesai</span>
            @endif
        </td>
    </tr>
    <style>
    body {
            background: 
                linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.678);
        text-align: center;
        border-radius: 8px;
        overflow: hidden;
    }

    .table th {
        background-color: #4A90E2;
        color: white;
        padding: 15px;
        text-align: center;
        font-weight: bold;
    }

    .table td {
        padding: 15px;
        border-bottom: 1px solid #dee2e6;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        align: center;
        font-size: 0.9rem;
        font-weight: bold;
    }

    .bg-success {
        background-color: #28a745 !important;
    }

    .bg-warning {
        background-color: #ffc107 !important;
        color: #212529;
    }
    </style>
</body>