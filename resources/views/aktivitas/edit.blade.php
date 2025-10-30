<body>
    @include('layouts.header')
    
    <div class="container mt-5 mb-5">
        <div class="page-title">
            EDIT AKTIVITAS
        </div>
        
        <div class="form-container">
            <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST" class="form-custom">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="nama_aktivitas" class="form-label">📝 Aktivitas</label>
                    <input type="text" class="form-custom-input" id="nama_aktivitas" name="nama_aktivitas" 
                           value="{{ $aktivitas->nama_aktivitas }}" required>
                </div>
                <div class="mb-4">
                    <label for="tanggal" class="form-label">📅 Tanggal</label>
                    <input type="date" class="form-custom-input" id="tanggal" name="tanggal" 
                           value="{{ $aktivitas->tanggal }}" required>
                </div>
                <div class="mb-4">
                    <label for="deskripsi" class="form-label">📋 Deskripsi</label>
                    <textarea class="form-custom-input" id="deskripsi" name="deskripsi" rows="4" required>{{ $aktivitas->deskripsi }}</textarea>
                </div>
                <div class="mb-4">
                    <label for="status" class="form-label">📊 Status</label>
                    <select class="form-custom-input" id="status" name="status" required>
                        <option value="1" {{ $aktivitas->status == 1 ? 'selected' : '' }}>Selesai</option>
                        <option value="0" {{ $aktivitas->status == 0 ? 'selected' : '' }}>Belum Selesai</option>
                    </select>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn-simpan">Update Aktivitas</button>
                </div>
            </form>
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
            font-size: 2.5rem; 
            font-weight: bold; 
            color: white; 
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-custom {
            background: rgba(99, 115, 189, 0.9);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            padding: 2.5rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .form-custom-input {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
        }

        .form-custom-input:focus {
            background: white;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
            transform: translateY(-2px);
            outline: none;
        }

        .form-custom-input::placeholder {
            color: #6b7280;
            opacity: 0.8;
        }

        .form-label {
            font-weight: 600;
            color: white;
            margin-bottom: 10px;
            font-size: 1.1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
            display: block;
        }

        .btn-simpan {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            padding: 14px 40px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
            cursor: pointer;
        }

        .btn-simpan:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.6);
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
        }

        .mb-4 {
            margin-bottom: 1.5rem;
        }

        .text-center {
            text-align: center;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .page-title {
                font-size: 2rem;
                margin-bottom: 30px;
            }
            
            .form-custom {
                padding: 2rem 1.5rem;
            }
            
            .form-container {
                max-width: 100%;
            }
        }
    </style>
</body>