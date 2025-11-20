@extends('partials.app')

@section('title', 'Monitoring')

@section('content')
<div class="flex items-center justify-between mb-1">
<div class="total-data-container px-5 ">
            <h4 class="total-data leading-none">Total Data:</h4>
            <p class="total leading-none" id="total-count">{{ $resources->total() }}</p>
</div>

    <a href="{{ route('monitoring.export', request()->query()) }}"
        class="h-7 px-2 flex items-center bg-green-600 text-white text-sm font-semibold rounded-lg shadow-md transition mr-8 mt-2">
        <svg width="18" height="18" fill="currentColor" class="mr-1"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 580 580">
            <path
                d="M352 96C352 78.3 337.7 64 320 64C302.3 64 288 78.3 288 96L288 306.7L246.6 265.3C234.1 252.8 213.8 252.8 201.3 265.3C188.8 277.8 188.8 298.1 201.3 310.6L297.3 406.6C309.8 419.1 330.1 419.1 342.6 406.6L438.6 310.6C451.1 298.1 451.1 277.8 438.6 265.3C426.1 252.8 405.8 252.8 393.3 265.3L352 306.7L352 96zM160 384C124.7 384 96 412.7 96 448L96 480C96 515.3 124.7 544 160 544L480 544C515.3 544 544 515.3 544 480L544 448C544 412.7 515.3 384 480 384L433.1 384L376.5 440.6C345.3 471.8 294.6 471.8 263.4 440.6L206.9 384L160 384zM464 440C477.3 440 488 450.7 488 464C488 477.3 477.3 488 464 488C450.7 488 440 477.3 440 464C440 450.7 450.7 440 464 440z">
            </path>
        </svg>
        Download
    </a>
</div>

<!-- Toolbar -->
<div class="toolbar flex items-center gap-3 p-3">
    <form id="filterForm" method="GET" action="{{ route('monitoring.index') }}" class="flex items-center gap-3 w-full">

        <!-- Filter Periode -->
        <div id="calendarWrapper"class="relative min-w-[200px] flex items-center border border-gray-300 rounded-lg bg-white h-8 px-3 custom-input">
            <button id="btnCalendar" type="button" class="flex items-center gap-2 w-full text-left text-sm">
                <i class="fa fa-calendar-o"></i>
                <span id="calendarLabel" class="truncate">{{ $periodeLabel }}</span>
            </button>
            <input type="text" id="datepicker" name="created" class="hidden" value="{{ request('created') }}">

            @if(request('created'))
                <a href="{{ route('monitoring.index', request()->except('created')) }}"
                   class="absolute right-2 text-gray-500 hover:text-red-500">
                    <i class="fa fa-times"></i>
                </a>
            @endif
        </div>

        <!-- Dropdown OPD -->
        <div class="flex-1 min-w-[200px]">
            <select name="organization_id"
                class="w-full h-8 border border-gray-300 rounded-lg px-3 text-sm custom-input"
                onchange="this.form.submit()">
                <option value="">Nama OPD</option>
                @foreach($organizations as $org)
                    <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                        {{ $org->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Search -->
        <div class="relative flex-1 max-w-[200px]">
            <input type="text" name="search"
                class="w-full h-8 border border-gray-300 rounded-lg px-3 text-sm custom-input"
                placeholder="Cari..."
                value="{{ request('search') }}"
                onkeydown="if(event.key === 'Enter'){ this.form.submit(); }">
            @if(request('search'))
                <a href="{{ route('monitoring.index', request()->except('search')) }}"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-red-500">
                    <i class="fa fa-times"></i>
                </a>
            @endif
        </div>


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
              <th>Judul Dataset</th>
              <th>Tanggal Dibuat</th>
              <th>Terakhir Diperbarui</th>
              <th>Format File</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="resource-table">
            @foreach($resources as $res)
            <tr>
                <td>{{ $loop->iteration + $resources->firstItem() - 1 }}</td>
                <td style="text-align: start">{{ $res->dataset->organization->title ?? '-' }}</td>
                <td style="text-align: start">{{ $res->name }}</td>
                <td>{{ $res->created ? $res->created->format('d-m-Y H:i') : '-' }}</td>
                <td>{{ $res->last_modified ? $res->last_modified->format('d-m-Y H:i') : '-' }}  </td>
                <td>{{ $res->format }}</td>
                <td>
                    <a href="{{ route('monitoring.show', $res->id) }}"
                    class="aksi aksi-complete">Detail</a>
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>


      {{-- Pagination --}}
     <div class="pagination-container">
    <nav aria-label="Pagination">
        {{-- Previous --}}
        @if ($resources->onFirstPage())
            <span class="pagination-btn" aria-disabled="true">&#10094;</span>
        @else
            <a href="{{ $resources->previousPageUrl() }}" class="pagination-btn" title="Previous Page">&#10094;</a>
        @endif

        {{-- Numbers with ellipsis --}}
        @php
            $current = $resources->currentPage();
            $last = $resources->lastPage();
            $start = max(1, $current - 2);
            $end = min($last, $current + 2);
        @endphp

        {{-- Always show first 2 pages --}}
        @for ($page = 1; $page <= min(2, $last); $page++)
            @if ($page == $current)
                <a href="#" class="pagination-btn active" aria-current="page">{{ $page }}</a>
            @else
                <a href="{{ $resources->url($page) }}" class="pagination-btn">{{ $page }}</a>
            @endif
        @endfor

        {{-- Ellipsis before current range --}}
        @if ($start > 3)
            <span class="pagination-btn">…</span>
        @endif

        {{-- Middle range (around current page) --}}
        @for ($page = $start; $page <= $end; $page++)
            @if ($page > 2 && $page < $last - 1) {{-- biar ga dobel sama first/last --}}
                @if ($page == $current)
                    <a href="#" class="pagination-btn active" aria-current="page">{{ $page }}</a>
                @else
                    <a href="{{ $resources->url($page) }}" class="pagination-btn">{{ $page }}</a>
                @endif
            @endif
        @endfor

        {{-- Ellipsis after current range --}}
        @if ($end < $last - 2)
            <span class="pagination-btn">…</span>
        @endif

        {{-- Always show last 2 pages --}}
        @for ($page = max($last - 1, 3); $page <= $last; $page++)
            @if ($page == $current)
                <a href="#" class="pagination-btn active" aria-current="page">{{ $page }}</a>
            @else
                <a href="{{ $resources->url($page) }}" class="pagination-btn">{{ $page }}</a>
            @endif
        @endfor

        {{-- Next --}}
        @if ($resources->hasMorePages())
            <a href="{{ $resources->nextPageUrl() }}" class="pagination-btn" title="Next Page">&#10095;</a>
        @else
            <span class="pagination-btn" aria-disabled="true">&#10095;</span>
        @endif
    </nav>
</div>

    </div>
  </div>
</div>

@endsection
