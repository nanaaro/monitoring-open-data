@extends('partials.app')

@section('title', 'Monitoring')

@section('content')
<div class="total-data-container">
            <h4 class="total-data">Total Data:</h4>
            <p class="total" id="total-count">{{ $resources->total() }}</p>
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
