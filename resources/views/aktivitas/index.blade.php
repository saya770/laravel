<body>
    @include('layouts.header')
    
    <div class="container">
        <h1 class="page-title">AKTIVITAS</h1>
        
        <div class="header-actions">
            <a href="{{ route('aktivitas.create') }}" class="btn-add">
                <span class="icon-plus"></span>+ Tambah Aktivitas
            </a>
        </div>
        <div class="table-container">
        <table class="activity-table">
            <thead>
                 <tr>
                    <th width="25%">Aktivitas</th>
                    <th width="35%">Deskripsi</th>
                    <th width="15%">Tanggal</th>
                    <th width="15%">Status</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>
                        <div style="font-weight: bold; font-size: 1.1rem;">{{ $item->nama_aktivitas }}</div>
                    </td>
                    <td>
                        <div style="color: #666;">{{ Str::limit($item->deskripsi, 60) }}</div>
                    </td>
                    <td>
                        <div class="activity-date">
                            <span class="icon-calendar"></span>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                        </div>
                    </td>
                    <td>
                        @if($item->status == 1)
                            <div class="status-glow completed">
                                <div class="status-icon">✓</div>
                                <span class="status-text">Selesai</span>
                            </div>
                        @else
                            <div class="status-glow pending">
                                <div class="status-icon">⌛</div>
                                <span class="status-text">Pending</span>
                            </div>
                        @endif
                    </td>
                            <td>
                                    <div class="action-buttons">
                                    <a href="{{ route('aktivitas.show', $item->id) }}" class="btn-action btn-detail">Detail</a>
                                    <div class="action-group">
                                    <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn-action btn-edit">Edit</a>
                                    <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus aktivitas ini?')">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            </table>
        </div>
    </div>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: 
            linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
            url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        color: #333;
        line-height: 1.6;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 20px;
    }

    .page-title {
        text-align: center;
        font-size: 3rem;
        font-weight: bold;
        color: white;
        margin-bottom: 0px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        position: relative;
        padding-bottom: 10px;
    }

    .header-actions {
        margin-bottom: 10px;
    }

    .btn-add {
        background: linear-gradient(135deg, #4CAF50, #45a049);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
    }

    .btn-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
    }

    /* batas kolom */
    .table-container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        overflow: hidden;
        margin-bottom: 40px;
    }

    .activity-table {
        width: 100%;
        border-collapse: collapse;
    }

    .activity-table thead {
        background: #4A90E2;
    }

    .activity-table th {
        color: white;
        padding: 20px;
        text-align: center;
        font-weight: 600;
        font-size: 1.1rem;
        border-right: 1px solid rgba(255,255,255,0.3);
    }

    .activity-table th:last-child {
        border-right: none;
    }

    .activity-table td {
        padding: 20px;
        border-bottom: 1px solid #e0e0e0;
        border-right: 1px solid #e0e0e0;
        vertical-align: middle;
        text-align: center;
    }

    .activity-table td:last-child {
        border-right: none;
    }

    .activity-table tbody tr {
        transition: all 0.3s ease;
    }

    .activity-table tbody tr:hover {
        background: #f8f9fa;
    }

    .activity-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Status */
    .status-glow {
        display: inline-flex;
        align-items: center;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        border: 1px solid transparent;
    }

    .status-glow.completed {
        background: #10B981;
        color: white;
    }

    .status-glow.pending {
        background: #F59E0B;
        color: white;
    }

    .status-icon {
        margin-right: 6px;
        font-weight: bold;
        font-size: 0.9rem;
    }

    /* Tombol aksi */
    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
        justify-content: center;
    }

    .btn-action {
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.2s ease;
        text-align: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 70px;
        height: 32px;
    }

    .btn-detail {
        background: #4CAF50;
        color: white;
    }

    .btn-detail:hover {
        background: #45a049;
    }

    .btn-edit {
        background: #4A90E2;
        color: white;
    }

    .btn-edit:hover {
        background: #357abd;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #c82333;
    }

    .delete-form {
        display: inline;
        margin: 0;
    }

    /* Activity Date */
    .activity-date {
        background: #f8f9fa;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        color: #495057;
        display: inline-block;
        border: 1px solid #e0e0e0;
    }

    /* Stats */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 40px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        padding: 30px 20px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .stat-total { color: #4A90E2; }
    .stat-completed { color: #4CAF50; }
    .stat-pending { color: #33ff00; }
    .stat-today { color: #9C27B0; }

    .stat-label {
        color: #666;
        font-size: 1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
            margin-bottom: 30px;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .activity-table {
            min-width: 600px;
        }
        
        .stats-container {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 20px 15px;
        }
        
        .page-title {
            font-size: 1.8rem;
        }
        
        .btn-add {
            width: 100%;
            text-align: center;
        }
        
        .activity-table th,
        .activity-table td {
            padding: 15px 10px;
        }
    }
</style>
</body>