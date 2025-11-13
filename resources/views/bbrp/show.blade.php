<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Data BBRP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 2em;
        }
        .content {
            padding: 30px;
        }
        .detail-item {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .detail-label {
            font-weight: 600;
            color: #667eea;
            margin-bottom: 5px;
            font-size: 14px;
            text-transform: uppercase;
        }
        .detail-value {
            font-size: 16px;
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
            margin-left: 10px;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .button-group {
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Detail Data BBRP</h1>
        </div>
        
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="detail-item">
                <div class="detail-label">ID</div>
                <div class="detail-value">{{ $item->id }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Nama</div>
                <div class="detail-value">{{ $item->nama ?? 'N/A' }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Deskripsi</div>
                <div class="detail-value">{{ $item->deskripsi ?? 'N/A' }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Dibuat Pada</div>
                <div class="detail-value">{{ $item->created_at ?? 'N/A' }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Diupdate Pada</div>
                <div class="detail-value">{{ $item->updated_at ?? 'N/A' }}</div>
            </div>

            <div class="button-group">
                <a href="{{ route('bbrp.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('bbrp.destroy', $item->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                </form>
                <a href="{{ route('bbrp.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
