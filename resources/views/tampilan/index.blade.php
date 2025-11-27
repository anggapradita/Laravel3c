<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 shadow-2xl">
        <div class="container mx-auto px-4 py-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">
                        <i class="fas fa-boxes mr-3"></i>Manajemen Produk
                    </h1>
                    <p class="text-blue-100">Kelola inventori produk Anda dengan mudah</p>
                </div>
                <img src="https://www.bsi.ac.id/themes/bsi-frontend/images/logo-bsi.png" alt="Logo BSI" class="h-16">
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <!-- Button Tambah Produk -->
        <div class="mb-8 flex justify-end">
            <a href="{{ route('products.create') }}" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform transition hover:scale-105 duration-200">
                <i class="fas fa-plus mr-2"></i>Tambah Produk Baru
            </a>
        </div>

        <!-- Products Section -->
        @if($products->count() > 0)
            <!-- Table View for Desktop -->
            <div class="hidden md:block bg-white rounded-xl shadow-2xl overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Nama Produk</th>
                            <th class="px-6 py-4 text-left font-semibold">Deskripsi</th>
                            <th class="px-6 py-4 text-left font-semibold">Harga</th>
                            <th class="px-6 py-4 text-left font-semibold">Stok</th>
                            <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($products as $product)
                        <tr class="hover:bg-blue-50 transition duration-200">
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $product->title }}</td>
                            <td class="px-6 py-4 text-gray-600 max-w-xs truncate">{{ $product->description }}</td>
                            <td class="px-6 py-4 font-bold text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->stock }} unit
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('products.edit',$product->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition duration-200 inline-flex items-center gap-2">
                                        <i class="fas fa-edit"></i>Edit
                                    </a>
                                    <form action="{{ route('products.destroy',$product->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus?')" class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg transition duration-200 inline-flex items-center gap-2">
                                            <i class="fas fa-trash"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Card View for Mobile -->
            <div class="md:hidden space-y-4">
                @foreach($products as $product)
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-900">{{ $product->title }}</h3>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->stock }} unit
                        </span>
                    </div>
                    <p class="text-gray-600 mb-4">{{ $product->description }}</p>
                    <p class="text-2xl font-bold text-green-600 mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <div class="flex gap-2">
                        <a href="{{ route('products.edit',$product->id) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition duration-200 text-center font-semibold">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                        <form action="{{ route('products.destroy',$product->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg transition duration-200 font-semibold">
                                <i class="fas fa-trash mr-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl shadow-lg p-12 text-center border-2 border-dashed border-blue-300">
                <div class="mb-4">
                    <i class="fas fa-inbox text-6xl text-blue-400"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Data Produk</h3>
                <p class="text-gray-600 mb-6">Mulai dengan menambahkan produk pertama Anda</p>
                <a href="{{ route('products.create') }}" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transform transition hover:scale-105 duration-200">
                    <i class="fas fa-plus mr-2"></i>Tambah Produk
                </a>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center py-6 mt-12">
        <p>© 2025 Universitas Bina Sarana Informatika | Sistem Manajemen Produk</p>
    </footer>
</body>
</html>