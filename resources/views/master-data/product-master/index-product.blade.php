<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-500">
                    {{ session('success') }}
                </div>
            @elseif(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-500">
                    {{ session('error') }}
                </div>
            @endif
            
            <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button type="submit" class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Cari</button>
            </form>

            <a href="{{ route('product-create')}}">
                <button class="px-6 py-4 mb-6 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg 
                    hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Add product data
                </button>
            </a>

            <a href="{{ route('product-export-excel')}}">
                <button class="px-6 py-4 mb-6 ml-1 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg 
                    hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export ke Excel
                </button>
            </a>

            <a href="{{ route('product-export-pdf')}}">
                <button class="px-6 py-4 mb-6 ml-1 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg 
                    hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export PDF
                </button>
            </a>

            <a href="{{ route('product-export-jpg')}}">
                <button class="px-6 py-4 mb-6 ml-1 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg 
                    hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export JPG
                </button>
            </a>

            <table class="min-w-full border border-collapse border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">ID</th>
                        
                        <!-- Product Name -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            @php
                                $currentSort = request('sort');
                                $currentDirection = request('direction');
                                $column = 'product_name';
                                
                                // Tentukan state berikutnya
                                if ($currentSort == $column && $currentDirection == 'asc') {
                                    $nextDirection = 'desc';
                                } elseif ($currentSort == $column && $currentDirection == 'desc') {
                                    $nextDirection = null; // kembali ke default
                                } else {
                                    $nextDirection = 'asc';
                                }
                                
                                // Buat URL
                                if ($nextDirection === null) {
                                    $sortUrl = route('product-index', array_merge(request()->except(['sort', 'direction'])));
                                } else {
                                    $sortUrl = route('product-index', array_merge(request()->all(), 
                                    ['sort' => $column, 'direction' => $nextDirection]));
                                }
                            @endphp
                            <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                Product Name
                                <span class="ml-2">
                                    @if($currentSort == $column && $currentDirection == 'asc')
                                        <!-- Icon Panah Bawah (ASC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 
                                            1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($currentSort == $column && $currentDirection == 'desc')
                                        <!-- Icon Panah Atas (DESC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 
                                            1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <!-- Icon Default (Panah Atas Bawah) -->
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 
                                            0l4-4m-4 4l-4-4"/>
                                        </svg>
                                    @endif
                                </span>
                            </a>
                        </th>
                        
                       <!-- Unit -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            @php
                                $column = 'unit';
                                if ($currentSort == $column && $currentDirection == 'asc') {
                                    $nextDirection = 'desc';
                                } elseif ($currentSort == $column && $currentDirection == 'desc') {
                                    $nextDirection = null;
                                } else {
                                    $nextDirection = 'asc';
                                }
                                $sortUrl = $nextDirection === null ? route('product-index', array_merge(request()->except
                                (['sort', 'direction']))) : route('product-index', array_merge(request()->all(), 
                                ['sort' => $column, 'direction' => $nextDirection]));
                            @endphp
                            <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                Unit
                                <span class="ml-2">
                                    @if($currentSort == $column && $currentDirection == 'asc')
                                        <!-- Icon Panah Bawah (ASC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4
                                            4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($currentSort == $column && $currentDirection == 'desc')
                                        <!-- Icon Panah Atas (DESC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1
                                             1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                         <!-- Icon Default (Panah Atas Bawah) -->
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 
                                            0l4-4m-4 4l-4-4"/>
                                        </svg>
                                    @endif
                                </span>
                            </a>
                        </th>

                        
                        <!-- type -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            @php
                                $column = 'type';
                                if ($currentSort == $column && $currentDirection == 'asc') {
                                    $nextDirection = 'desc';
                                } elseif ($currentSort == $column && $currentDirection == 'desc') {
                                    $nextDirection = null;
                                } else {
                                    $nextDirection = 'asc';
                                }
                                $sortUrl = $nextDirection === null ? route('product-index', array_merge(request()->except
                                (['sort', 'direction']))) : route('product-index', array_merge(request()->all(), 
                                ['sort' => $column, 'direction' => $nextDirection]));
                            @endphp
                            <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                Type
                                <span class="ml-2">
                                    @if($currentSort == $column && $currentDirection == 'asc')
                                        <!-- Icon Panah Bawah (ASC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 
                                            4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($currentSort == $column && $currentDirection == 'desc')
                                        <!-- Icon Panah Atas (DESC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 
                                            0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                         <!-- Icon Default (Panah Atas Bawah) -->
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 
                                            0l4-4m-4 4l-4-4"/>
                                        </svg>
                                    @endif
                                </span>
                            </a>
                        </th>
                        
                        <!-- Information -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            @php
                                $column = 'information';
                                if ($currentSort == $column && $currentDirection == 'asc') {
                                    $nextDirection = 'desc';
                                } elseif ($currentSort == $column && $currentDirection == 'desc') {
                                    $nextDirection = null;
                                } else {
                                    $nextDirection = 'asc';
                                }
                                $sortUrl = $nextDirection === null ? route('product-index', array_merge(request()->except
                                (['sort', 'direction']))) : route('product-index', array_merge(request()->all(),
                                 ['sort' => $column, 'direction' => $nextDirection]));
                            @endphp
                            <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                Information
                                <span class="ml-2">
                                    @if($currentSort == $column && $currentDirection == 'asc')
                                        <!-- Icon Panah Bawah (ASC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 
                                            4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($currentSort == $column && $currentDirection == 'desc')
                                        <!-- Icon Panah Atas (DESC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 
                                             0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                         <!-- Icon Default (Panah Atas Bawah) -->
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 
                                            0l4-4m-4 4l-4-4"/>
                                        </svg>
                                    @endif
                                </span>
                            </a>
                        </th>

                        <!-- qty -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            @php
                                $column = 'qty';
                                if ($currentSort == $column && $currentDirection == 'asc') {
                                    $nextDirection = 'desc';
                                } elseif ($currentSort == $column && $currentDirection == 'desc') {
                                    $nextDirection = null;
                                } else {
                                    $nextDirection = 'asc';
                                }
                                $sortUrl = $nextDirection === null ? route('product-index', array_merge(request()->except
                                (['sort', 'direction']))) : route('product-index', array_merge(request()->all(),
                                 ['sort' => $column, 'direction' => $nextDirection]));
                            @endphp
                            <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                Qty
                                <span class="ml-2">
                                    @if($currentSort == $column && $currentDirection == 'asc')
                                        <!-- Icon Panah Bawah (ASC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 
                                            4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($currentSort == $column && $currentDirection == 'desc')
                                        <!-- Icon Panah Atas (DESC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 
                                            1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                         <!-- Icon Default (Panah Atas Bawah) -->
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 
                                            0l4-4m-4 4l-4-4"/>
                                        </svg>
                                    @endif
                                </span>
                            </a>
                        </th>

                        <!-- Producer -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            @php
                                $column = 'producer';
                                if ($currentSort == $column && $currentDirection == 'asc') {
                                    $nextDirection = 'desc';
                                } elseif ($currentSort == $column && $currentDirection == 'desc') {
                                    $nextDirection = null;
                                } else {
                                    $nextDirection = 'asc';
                                }
                                $sortUrl = $nextDirection === null ? route('product-index', array_merge(request()->except
                                (['sort', 'direction']))) : route('product-index', array_merge(request()->all(),
                                 ['sort' => $column, 'direction' => $nextDirection]));
                            @endphp
                            <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                Producer
                                <span class="ml-2">
                                    @if($currentSort == $column && $currentDirection == 'asc')
                                        <!-- Icon Panah Bawah (ASC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 
                                            4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($currentSort == $column && $currentDirection == 'desc')
                                        <!-- Icon Panah Atas (DESC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 
                                            1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                         <!-- Icon Default (Panah Atas Bawah) -->
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 
                                            0l4-4m-4 4l-4-4"/>
                                        </svg>
                                    @endif
                                </span>
                            </a>
                        </th>

                        <!-- Supplier name -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            @php
                                $column = 'supplier';
                                if ($currentSort == $column && $currentDirection == 'asc') {
                                    $nextDirection = 'desc';
                                } elseif ($currentSort == $column && $currentDirection == 'desc') {
                                    $nextDirection = null;
                                } else {
                                    $nextDirection = 'asc';
                                }
                                $sortUrl = $nextDirection === null ? route('product-index', array_merge(request()->except
                                (['sort', 'direction']))) : route('product-index', array_merge(request()->all(),
                                 ['sort' => $column, 'direction' => $nextDirection]));
                            @endphp
                            <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                Supplier Name
                                <span class="ml-2">
                                    @if($currentSort == $column && $currentDirection == 'asc')
                                        <!-- Icon Panah Bawah (ASC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 
                                            4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($currentSort == $column && $currentDirection == 'desc')
                                        <!-- Icon Panah Atas (DESC) -->
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 
                                            1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                         <!-- Icon Default (Panah Atas Bawah) -->
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 
                                            0l4-4m-4 4l-4-4"/>
                                        </svg>
                                    @endif
                                </span>
                            </a>
                        </th>
                        
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="bg-white">
                            <td class="px-4 py-2 border border-gray-200">{{ $item->id }}</td>
                            <td class="px-4 py-2 border border-gray-200 hover:text-blue-500 hover:underline">
                                <a href="{{ route('product-detail', $item->id) }}">
                                    {{ $item->product_name }}
                                </a>
                            </td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->type }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->information }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->qty }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->producer }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->supplier->supplier_name ?? '-' }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-edit', $item->id) }}"
                                    class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                                <button class="px-2 text-red-600 hover:text-red-800"
                                    onclick="confirmDelete('{{ route('product-deleted', $item->id) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-4 text-center text-2xl font-bold text-red-600">No Products found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
 
            <div class="mt-4">
                {{ $data->appends(['search' => request('search'), 'sort' => request('sort'), 'direction' => request('direction')])->links() }}
            </div>
        </div>
    </div>
    
    <script>
        function confirmDelete(deleteUrl) {
            console.log(deleteUrl);
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                
                let csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                
                let methodInput = document.createElement('input');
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