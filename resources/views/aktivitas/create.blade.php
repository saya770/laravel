<body>
    @include('layouts.header')

    <div class="container mt-5">
        <div class="form-container">
            <div class="card form-custom">
                <div class="card-body">
                   <form action="{{ route('aktivitas.store') }}" method="POST">
@csrf
    <div class="mb-4">
        <label for="nama_aktivitas" class="form-label">📝 Aktivitas</label>
        <input type="text" class="form-control form-custom-input" id="nama_aktivitas" 
               name="nama_aktivitas" required placeholder="Masukkan nama aktivitas">
    </div>
    
    <div class="mb-4">
        <label for="tanggal" class="form-label">📅 Tanggal</label>
        <input type="date" class="form-control form-custom-input" id="tanggal" 
               name="tanggal" required>
    </div>
    
    <div class="mb-4">
        <label for="deskripsi" class="form-label">📋 Deskripsi</label>
        <textarea class="form-control form-custom-input" id="deskripsi" 
                  name="deskripsi" rows="4" required placeholder="Masukkan deskripsi aktivitas"></textarea>
    </div>

    <div class="mb-4">
    <label for="status" class="form-label">📊 Status</label>
    <select class="form-control form-custom-input" id="status" name="status" required>
        <option value="">Pilih Status</option>
        <option value="1">Selesai</option>
        <option value="0">Belum Selesai</option>
    </select>
</div>

    <button type="submit" class="btn btn-simpan">💾 SIMPAN</button>
    <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary ms-2">BATAL</a>
</form>
                </div>
            </div>
        </div>
    </div>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            text-align: center; 
            font-size: 2rem; 
            font-weight: bold; 
            color: white; 
            margin-bottom: 40px;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-custom {
            background: rgba(99, 115, 189, 0.8);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin: 10;
            animation: fadeInUp 0.8s ease-out;
        }

        .form-custom .card-body {
            padding: 2rem;
        }

        .form-custom-input {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #e9ecef;
            margin-bottom: 15px;
            margin-top: 5px;
            width: 100%;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-custom-input:focus {
            background: white;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
            transform: translateY(-2px);
        }

        .form-custom-input::placeholder {
            color: #6b7280;
            opacity: 0.8;
        }

        .form-label {
            font-weight: 600;
            color: white;
            margin-bottom: 8px;
            font-size: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .btn-simpan {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
            margin-top: 10px;
        }

        .btn-simpan:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.6);
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
        }
    </style>
</head>
</body>
