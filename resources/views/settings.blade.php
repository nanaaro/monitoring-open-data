@extends('partials.app')

@section('title', 'Monitoring')

@section('content')

<!-- Toolbar -->
<div class="toolbar flex items-center gap-3 p-3">

    <!-- Kategori-->
    <form action="{{ route('apisources.index') }}" method="GET" class="flex items-center gap-2">
        <select name="organization_id"
            class="w-[730px] h-7 border border-gray-300 rounded-lg pl-2 pr-8 text-sm custom-input"
            onchange="this.form.submit()">
            <option value="">Nama OPD</option>
            @foreach($names as $api)
                <option value="{{ $api->organization_id }}"
                    {{ request('organization_id') == $api->organization_id ? 'selected' : '' }}>
                    {{ $api->name }}
                </option>
            @endforeach
        </select>
    </form>
    <!-- Template -->
    <button type="button"
        onclick="window.location='{{ route('apisources.template') }}'"
        class="h-7 px-2 flex items-center bg-[#62bfed] text-white text-sm font-semibold rounded-lg shadow-md transition">
        <svg width="18" height="18" fill="currentColor" class="mr-1"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 590 590">
            <path
                d="M128 128C128 92.7 156.7 64 192 64L341.5 64C358.5 64 374.8 70.7 386.8 82.7L493.3 189.3C505.3 201.3 512 217.6 512 234.6L512 512C512 547.3 483.3 576 448 576L192 576C156.7 576 128 547.3 128 512L128 128zM336 122.5L336 216C336 229.3 346.7 240 360 240L453.5 240L336 122.5zM303 505C312.4 514.4 327.6 514.4 336.9 505L400.9 441C410.3 431.6 410.3 416.4 400.9 407.1C391.5 397.8 376.3 397.7 367 407.1L344 430.1L344 344C344 330.7 333.3 320 320 320C306.7 320 296 330.7 296 344L296 430.1L273 407.1C263.6 397.7 248.4 397.7 239.1 407.1C229.8 416.5 229.7 431.7 239.1 441L303.1 505z" />
        </svg>
        Template
    </button>

    <!-- Import -->
    <form id="importForm" action="{{ route('apisources.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" id="fileInput" name="file" class="hidden"
            onchange="document.getElementById('importForm').submit();">
        <button type="button" onclick="document.getElementById('fileInput').click();"
            class="h-7 px-2 flex items-center bg-red-600 text-white text-sm font-semibold rounded-lg shadow-md transition">
            <svg width="18" height="18" fill="currentColor" class="mr-1"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 580 580">
                <path
                    d="M352 173.3L352 384C352 401.7 337.7 416 320 416C302.3 416 288 401.7 288 384L288 173.3L246.6 214.7C234.1 227.2 213.8 227.2 201.3 214.7C188.8 202.2 188.8 181.9 201.3 169.4L297.3 73.4C309.8 60.9 330.1 60.9 342.6 73.4L438.6 169.4C451.1 181.9 451.1 202.2 438.6 214.7C426.1 227.2 405.8 227.2 393.3 214.7L352 173.3zM320 464C364.2 464 400 428.2 400 384L480 384C515.3 384 544 412.7 544 448L544 480C544 515.3 515.3 544 480 544L160 544C124.7 544 96 515.3 96 480L96 448C96 412.7 124.7 384 160 384L240 384C240 428.2 275.8 464 320 464zM464 488C477.3 488 488 477.3 488 464C488 450.7 477.3 440 464 440C450.7 440 440 450.7 440 464C440 477.3 450.7 488 464 488z">
                </path>
            </svg>
            Import
        </button>
    </form>
</div>

<div class="col-lg-6 grid-margin stretch-card top-0">
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>No.</th>
              <th>Nama OPD</th>
              <th>API</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="resource-table">
            @foreach($api_sources as $api)
                <tr>
                    <td>{{ $loop->iteration + $api_sources->firstItem() - 1 }}</td>
                    <td style="text-align: start">{{ $api->name }}</td>
                    <td style="text-align: start">{{ $api->api_url }}</td>
                    <td class="text-center">
                        <form action="{{ route('apisources.syncById', $api->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <button type="submit"
                                class="h-7 px-2 flex items-center bg-[#22c55e] text-white text-sm font-semibold rounded-lg shadow-md transition">
                                <svg width="15" height="15" fill="currentColor" class="mr-1"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 590 590">
                                    <path
                                        d="M129.9 292.5C143.2 199.5 223.3 128 320 128C373 128 421 149.5 455.8 184.2C456 184.4 456.2 184.6 456.4 184.8L464 192L416.1 192C398.4 192 384.1 206.3 384.1 224C384.1 241.7 398.4 256 416.1 256L544.1 256C561.8 256 576.1 241.7 576.1 224L576.1 96C576.1 78.3 561.8 64 544.1 64C526.4 64 512.1 78.3 512.1 96L512.1 149.4L500.8 138.7C454.5 92.6 390.5 64 320 64C191 64 84.3 159.4 66.6 283.5C64.1 301 76.2 317.2 93.7 319.7C111.2 322.2 127.4 310 129.9 292.6zM573.4 356.5C575.9 339 563.7 322.8 546.3 320.3C528.9 317.8 512.6 330 510.1 347.4C496.8 440.4 416.7 511.9 320 511.9C267 511.9 219 490.4 184.2 455.7C184 455.5 183.8 455.3 183.6 455.1L176 447.9L223.9 447.9C241.6 447.9 255.9 433.6 255.9 415.9C255.9 398.2 241.6 383.9 223.9 383.9L96 384C87.5 384 79.3 387.4 73.3 393.5C67.3 399.6 63.9 407.7 64 416.3L65 543.3C65.1 561 79.6 575.2 97.3 575C115 574.8 129.2 560.4 129 542.7L128.6 491.2L139.3 501.3C185.6 547.4 249.5 576 320 576C449 576 555.7 480.6 573.4 356.5z" />
                                </svg>
                                Sync
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Pagination harus di luar table -->
<div class="pagination-container">
    <nav aria-label="Pagination">
        {{-- Previous --}}
        @if ($api_sources->onFirstPage())
            <span class="pagination-btn" aria-disabled="true">&#10094;</span>
        @else
            <a href="{{ $api_sources->previousPageUrl() }}" class="pagination-btn" title="Previous Page">&#10094;</a>
        @endif

        {{-- Numbers --}}
        @for ($page = 1; $page <= $api_sources->lastPage(); $page++)
            <a href="{{ $api_sources->url($page) }}"
               class="pagination-btn {{ $page == $api_sources->currentPage() ? 'active' : '' }}">
               {{ $page }}
            </a>
        @endfor

        {{-- Next --}}
        @if ($api_sources->hasMorePages())
            <a href="{{ $api_sources->nextPageUrl() }}" class="pagination-btn" title="Next Page">&#10095;</a>
        @else
            <span class="pagination-btn" aria-disabled="true">&#10095;</span>
        @endif
    </nav>
</div>
    </div>
  </div>
</div>

@endsection
