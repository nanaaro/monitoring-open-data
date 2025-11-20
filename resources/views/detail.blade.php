@extends('partials.app')

@section('title', 'Monitoring')

@section('content')

<div class="dataset-section">
    <!-- Kolom kiri -->
    <div class="dataset-left">
        <img src="{{ 'https://data.jatengprov.go.id/uploads/group/' . $resource->dataset->organization->image_url }}" alt="Logo" class="dataset-logo">
        <h5 class="nama-odp"> {{ $resource->dataset->organization->title }} </h5>
        <div class="dataset-buttons">
            <a href="{{ $resource->url }}" class="btn detail" download>
                <i class="fas fa-download"></i> Unduh Sekarang
            </a>
        </div>
    </div>

    <!-- Kolom kanan -->
    <div class="dataset-right">
        <h2 class="dataset-title">
            {{ $resource->name }}
        </h2>
        <p class="dataset-desc">
            {{ $resource->description }}
        </p>

        <h4 class="dataset-metadata">Metadata:</h4>
        <ul class="data-list">
            <li>Data Dibuat: {{ $resource->created }}</li>
            <li>Sifat Data: {{ $resource->private == 0 ? 'Terbuka' : 'Terbatas' }}</li>
            <li>Data Diperbarui: {{ $resource->last_modified }}</li>
            <li>Ukuran: {{ $resource->size }}</li>
            <li>Metadata Diperbarui: {{ $resource->metadata_modified }}</li>
            <li>Format: {{ $resource->format}}</li>
        </ul>

        <h4 class="dataset-metadata">Author:</h4>
        <ul class="data-list">
            <li>Author: {{ $resource->dataset->author }}</li>
            <li>Kontak Author: {{ $resource->dataset->author_email }}</li>
    </div>
</div>


{{-- <div class="col-lg-6 grid-margin stretch-card top-0">
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>No.</th>
              <th>Nama Data</th>
              <th>Format</th>
              <th>Dibuat</th>
              <th>Diperbarui</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Jumlah Lembaga Penyiaran Publik Lokal</td>
              <td>csv</td>
              <td>11 November 2023</td>
              <td>11 Maret 2025</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination harus di luar table -->
      <div class="pagination-container">
        <nav aria-label="Pagination">
            <a href="#" class="pagination-btn" title="Previous Page">&#10094;</a>
            <a href="#" class="pagination-btn active" aria-current="page">1</a>
            <a href="#" class="pagination-btn">2</a>
            <a href="#" class="pagination-btn">3</a>
            <a href="#" class="pagination-btn">4</a>
            <a href="#" class="pagination-btn">5</a>
            <a href="#" class="pagination-btn" title="Next Page">&#10095;</a>
        </nav>
      </div>
        <div class="total-data-container">
            <h4 class="total-data">Total Data:</h4>
            <p class="total">2,156</p>
        </div>
    </div>
  </div>
</div> --}}

@endsection
