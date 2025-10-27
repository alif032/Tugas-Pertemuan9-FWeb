<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">
            <a href="{{ route('product-create') }}">
                <button class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Add Product Data
                </button>
            </a>

            {{-- ✅ Form Search --}}
            <form method="GET" action="{{ route('product-index') }}" class="flex items-center mt-4 mb-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari produk..." 
                    class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button type="submit"
                    class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Cari
                </button>
            </form>

            <table class="min-w-full border border-collapse border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 border border-gray-200">ID</th>
                        <th class="px-4 py-2 border border-gray-200">Product Name</th>

                        {{-- ✅ Sorting tiap kolom --}}
                        <th class="px-4 py-2 border border-gray-200">
                            <a href="{{ route('product-index', ['sortBy' => 'unit', 'sortOrder' => request('sortOrder') == 'asc' ? 'desc' : 'asc']) }}" class="text-blue-600 hover:underline">
                                Unit
                            </a>
                        </th>
                        <th class="px-4 py-2 border border-gray-200">
                            <a href="{{ route('product-index', ['sortBy' => 'type', 'sortOrder' => request('sortOrder') == 'asc' ? 'desc' : 'asc']) }}" class="text-blue-600 hover:underline">
                                Type
                            </a>
                        </th>
                        <th class="px-4 py-2 border border-gray-200">
                            <a href="{{ route('product-index', ['sortBy' => 'information', 'sortOrder' => request('sortOrder') == 'asc' ? 'desc' : 'asc']) }}" class="text-blue-600 hover:underline">
                                Information
                            </a>
                        </th>
                        <th class="px-4 py-2 border border-gray-200">
                            <a href="{{ route('product-index', ['sortBy' => 'qty', 'sortOrder' => request('sortOrder') == 'asc' ? 'desc' : 'asc']) }}" class="text-blue-600 hover:underline">
                                Qty
                            </a>
                        </th>
                        <th class="px-4 py-2 border border-gray-200">
                            <a href="{{ route('product-index', ['sortBy' => 'producer', 'sortOrder' => request('sortOrder') == 'asc' ? 'desc' : 'asc']) }}" class="text-blue-600 hover:underline">
                                Producer
                            </a>
                        </th>

                        <th class="px-4 py-2 border border-gray-200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $item)
                        <tr class="bg-white">
                            <td class="px-4 py-2 border border-gray-200">{{ $item->id }}</td>

                            {{-- ✅ Klik nama produk menuju detail --}}
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-detail', $item->id) }}" 
                                   class="text-blue-600 hover:underline">
                                    {{ $item->product_name }}
                                </a>
                            </td>

                            <td class="px-4 py-2 border border-gray-200">{{ $item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->type }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->information }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->qty }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->producer }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-edit', $item->id) }}" 
                                   class="px-2 text-blue-600 hover:text-blue-800">Edit</a>

                                <button class="px-2 text-red-600 hover:text-red-800" 
                                        onclick="confirmDelete('{{ route('product-destroy', $item->id) }}')">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-2 text-center text-gray-500 border border-gray-200">
                                Produk tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ✅ Pagination --}}
            <div class="mt-4">
                {{ $products->appends(['search' => request('search')])->links() }}
            </div>
        </div>
    </div>

    {{-- ✅ SweetAlert Notifikasi --}}
    @if (session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if (session('error'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

    {{-- ✅ Konfirmasi Hapus --}}
    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</x-app-layout>
