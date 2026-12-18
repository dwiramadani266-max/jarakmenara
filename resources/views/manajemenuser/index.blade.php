@extends('layouts.admin')

@section('title', 'Daftar Admin - Manajemen Akun')

@push('styles')
<style>
    /* Override typography plugin & browser defaults */
    .admin-table td,
    .admin-table td span,
    .admin-table td a,
    .admin-table td a:visited,
    .admin-table td a:link,
    .admin-table td a:hover {
        color: inherit;
    }
    .admin-table .col-email,
    .admin-table .col-email span {
        color: #374151 !important; /* gray-700 */
        text-decoration: none !important;
    }
    .admin-table .col-name {
        color: #111827 !important; /* gray-900 */
    }
    .admin-table .col-date,
    .admin-table .col-date span {
        color: #374151 !important; /* gray-700 */
    }
    .admin-table thead th {
        color: #1f2937 !important; /* gray-800 */
    }
</style>
@endpush

@section('content')
<div class="max-w-6xl mx-auto">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 bg-white p-6 rounded-xl shadow-xs border border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="p-3 bg-[#1a3e72]/10 text-[#1a3e72] rounded-xl shadow-xs">
                <i class="fas fa-users-cog text-2xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Daftar Admin</h1>
                <p class="text-sm font-normal text-gray-500 mt-1">Kelola akun administrator sistem secara terpusat</p>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-lg shadow-xs transition-all border border-gray-300" style="background-color: #ffffff !important; color: #374151 !important; text-decoration: none !important;">
                <i class="fas fa-arrow-left text-xs" style="color: #6b7280 !important;"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('admin.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold rounded-lg shadow-md hover:opacity-95 transition-all shrink-0" style="background-color: #1a3e72 !important; color: #ffffff !important; text-decoration: none !important;">
                <i class="fas fa-plus text-xs" style="color: #ffffff !important;"></i>
                <span style="color: #ffffff !important;">Tambah Admin</span>
            </a>
        </div>
    </div>

    <!-- Notification Banner Alerts -->
    @if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-3 shadow-xs auto-dismiss">
        <i class="fas fa-check-circle text-emerald-600 text-lg shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium flex items-center gap-3 shadow-xs auto-dismiss">
        <i class="fas fa-exclamation-circle text-red-600 text-lg shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <!-- Card Container Table -->
    <div class="bg-white rounded-xl shadow-xs border border-gray-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200/80">
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-gray-800 uppercase tracking-wider">Nama</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-gray-800 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-gray-800 uppercase tracking-wider">Dibuat</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-gray-800 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($admins as $admin)
                    <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                        <!-- Nama + Initial Avatar -->
                        <td class="col-name px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#1a3e72]/10 text-[#1a3e72] font-bold text-sm flex items-center justify-center border border-[#1a3e72]/20 shrink-0 shadow-xs">
                                    {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                                </div>
                                <span class="text-base font-bold text-gray-900">{{ $admin->name }}</span>
                            </div>
                        </td>

                        <!-- Email -->
                        <td class="col-email px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <i class="far fa-envelope text-gray-400 shrink-0 text-sm"></i>
                                <span class="text-sm font-normal text-gray-700">{{ $admin->email }}</span>
                            </div>
                        </td>

                        <!-- Dibuat -->
                        <td class="col-date px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <i class="far fa-calendar-alt text-gray-400 shrink-0 text-sm"></i>
                                <span class="text-sm text-gray-700">{{ $admin->created_at ? $admin->created_at->format('d-m-Y') : '-' }}</span>
                            </div>
                        </td>

                        <!-- Aksi -->
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.edit', $admin) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-amber-700 bg-amber-50 rounded-lg hover:bg-amber-100 border border-amber-200/80 transition-all shadow-xs" title="Edit Admin">
                                    <i class="fas fa-pencil-alt text-xs"></i>
                                    Edit
                                </a>

                                @if($admins->count() > 1)
                                <form action="{{ route('admin.destroy', $admin) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus admin ini?')" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-700 bg-red-50 rounded-lg hover:bg-red-100 border border-red-200/80 transition-all shadow-xs" title="Hapus Admin">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                        Hapus
                                    </button>
                                </form>
                                @else
                                <button class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-gray-400 bg-gray-100 rounded-lg border border-gray-200 cursor-not-allowed opacity-60" disabled title="Minimal harus ada 1 admin">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                    Hapus
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="p-3.5 bg-gray-100 rounded-full text-gray-400 mb-3 border border-gray-200">
                                    <i class="fas fa-user-slash text-2xl"></i>
                                </div>
                                <p class="text-base font-bold text-gray-800">Belum ada data admin</p>
                                <p class="text-xs font-medium text-gray-500 mt-1">Klik tombol '+ Tambah Admin' di atas untuk menambahkan akun baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Auto hide alert setelah 3 detik
    setTimeout(() => {
        document.querySelectorAll('.auto-dismiss').forEach(alert => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
</script>
@endpush