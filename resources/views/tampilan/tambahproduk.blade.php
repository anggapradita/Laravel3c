<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 10px;
        }
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <img src="https://www.bsi.ac.id/themes/bsi-frontend/images/logo-bsi.png" alt="Logo BSI" class="img-fluid" style="max-width: 100px;">
                    <h5 class="text-white mt-2">Universitas Bina Sarana Informatika</h5>
                </div>
                <div class="card shadow-lg">
                    <div class="card-header text-white py-4">
                        <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Tambah Produk</h4>
                    </div>
                    <div class="card-body p-5">
                        <form action="{{ route('products.store') }}" method="POST" novalidate>
                            @csrf
                            
                            <div class="mb-3">
                                <label for="txtnama" class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('txtnama') is-invalid @enderror" 
                                       id="txtnama" 
                                       name="txtnama" 
                                       value="{{ old('txtnama') }}" 
                                       placeholder="Masukkan nama produk"
                                       required>
                                @error('txtnama')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="txtdeskripsi" class="form-label fw-bold">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('txtdeskripsi') is-invalid @enderror" 
                                          id="txtdeskripsi" 
                                          name="txtdeskripsi" 
                                          rows="4"
                                          placeholder="Masukkan deskripsi produk"
                                          required>{{ old('txtdeskripsi') }}</textarea>
                                @error('txtdeskripsi')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="txtharga" class="form-label fw-bold">Harga <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" 
                                                   class="form-control @error('txtharga') is-invalid @enderror" 
                                                   id="txtharga" 
                                                   name="txtharga" 
                                                   value="{{ old('txtharga') }}" 
                                                   step="0.01"
                                                   placeholder="0"
                                                   required>
                                            @error('txtharga')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="txtstok" class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                        <input type="number" 
                                               class="form-control @error('txtstok') is-invalid @enderror" 
                                               id="txtstok" 
                                               name="txtstok" 
                                               value="{{ old('txtstok') }}" 
                                               min="0"
                                               placeholder="0"
                                               required>
                                        @error('txtstok')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <button type="reset" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
