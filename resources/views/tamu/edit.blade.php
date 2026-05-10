<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - Edit Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-[#800000] text-white py-5 px-10 flex justify-between items-center shadow-md">
        <div class="text-xl font-bold tracking-tight flex items-center gap-3">
            <i class="fas fa-book-open"></i>
            <span>SISTEM BUKU TAMU</span>
        </div>
        <div class="flex gap-8 text-sm font-medium text-gray-300">
            <a href="{{ route('tamu.index') }}" class="hover:text-white transition">DASHBOARD</a>
            <span>/</span>
            <span class="text-white border-b-2 border-white pb-1">EDIT DATA</span>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto py-12 px-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            
            <div class="p-8 border-b border-gray-100 bg-gray-50">
                <h1 class="text-2xl font-bold text-gray-800">Perbarui Data Tamu</h1>
                <p class="text-sm text-gray-500 mt-1">Ubah informasi tamu yang diperlukan, lalu simpan perubahan.</p>
            </div>

            <form action="{{ route('tamu.update', $tamu->id) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $tamu->nama) }}" required 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#800000] focus:border-[#800000] outline-none transition"
                        placeholder="Contoh: Budi Santoso">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Instansi Asal</label>
                        <input type="text" name="instansi" value="{{ old('instansi', $tamu->instansi) }}" required 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#800000] focus:border-[#800000] outline-none transition"
                            placeholder="PT. Maju Bersama">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $tamu->tanggal_kunjungan) }}" required 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#800000] focus:border-[#800000] outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keperluan / Tujuan</label>
                    <textarea name="keperluan" rows="3" required 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#800000] focus:border-[#800000] outline-none transition"
                        placeholder="Sebutkan tujuan kunjungan Anda...">{{ old('keperluan', $tamu->keperluan) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Kontak (WA/HP)</label>
                    <input type="text" name="nomor_kontak" value="{{ old('nomor_kontak', $tamu->nomor_kontak) }}" required 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#800000] focus:border-[#800000] outline-none transition"
                        placeholder="0812xxxxxx">
                </div>

                <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
                    <button type="submit" 
                        class="bg-[#800000] hover:bg-[#600000] text-white px-8 py-3 rounded-lg font-bold transition-all flex items-center gap-2 shadow-sm">
                        <i class="fas fa-check-circle"></i> SIMPAN PERUBAHAN
                    </button>
                    <a href="{{ route('tamu.index') }}" 
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-8 py-3 rounded-lg font-semibold transition-all text-center">
                        BATAL
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>