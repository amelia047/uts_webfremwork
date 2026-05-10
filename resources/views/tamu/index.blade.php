<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - Dashboard</title>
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
            <i class="fas fa-book-open text-maroon-200"></i>
            <span>SISTEM BUKU TAMU</span>
        </div>
        <div class="flex gap-8 text-sm font-medium">
            <a href="{{ route('tamu.index') }}" class="hover:text-gray-300 transition border-b-2 border-white pb-1">DASHBOARD</a>
            <a href="{{ route('tamu.create') }}" class="hover:text-gray-300 transition">ENTRY DATA</a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-10 px-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            
            <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-white">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Daftar Kunjungan</h1>
                    <p class="text-sm text-gray-500 mt-1">Total tercatat: <span class="font-semibold text-gray-700">{{ $tamus->count() }} Tamu</span></p>
                </div>
                <a href="{{ route('tamu.create') }}" class="bg-[#800000] hover:bg-[#600000] text-white px-6 py-2.5 rounded-lg font-semibold text-sm transition-all flex items-center gap-2 shadow-sm">
                    <i class="fas fa-plus text-xs"></i> TAMBAH TAMU
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                            <th class="py-4 px-6 font-bold text-center w-16 border-b">No</th>
                            <th class="py-4 px-6 font-bold border-b">Nama Lengkap</th>
                            <th class="py-4 px-6 font-bold border-b">Instansi</th>
                            <th class="py-4 px-6 font-bold text-center border-b">Tanggal</th>
                            <th class="py-4 px-6 font-bold border-b">Keperluan</th>
                            <th class="py-4 px-6 font-bold border-b">Kontak</th>
                            <th class="py-4 px-6 font-bold text-center border-b">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                        @foreach($tamus as $key => $tamu)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 text-center text-gray-500">{{ $key + 1 }}</td>
                            <td class="py-4 px-6 font-semibold text-gray-900">{{ $tamu->nama }}</td>
                            <td class="py-4 px-6">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-building text-gray-300 text-xs"></i> {{ $tamu->instansi }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded text-[11px] font-bold">
                                    {{ date('d M Y', strtotime($tamu->tanggal_kunjungan)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="truncate block max-w-[200px]" title="{{ $tamu->keperluan }}">{{ $tamu->keperluan }}</span>
                            </td>
                            <td class="py-4 px-6 font-medium">{{ $tamu->nomor_kontak }}</td>
                            <td class="py-4 px-6">
                                <div class="flex justify-center gap-4">
                                    <a href="{{ route('tamu.edit', $tamu->id) }}" class="text-blue-600 hover:text-blue-800 transition" title="Edit Data">
                                        <i class="fas fa-edit text-lg"></i>
                                    </a>

                                    <form action="{{ route('tamu.destroy', $tamu->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Hapus Data">
                                            <i class="fas fa-trash-alt text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($tamus->isEmpty())
                <div class="py-20 text-center text-gray-400">
                    <i class="fas fa-folder-open text-4xl mb-3 opacity-20"></i>
                    <p class="text-sm">Belum ada data tamu tercatat.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>