@extends('partials.app')

@section('title', 'Monitoring')

@section('content')

<div class="dataset-section">
    <!-- Kolom kiri -->
    <div class="dataset-left">
        <img src="{{ asset('css/assets/diskominfo.png') }}" alt="Logo" class="dataset-logo">
        <h5 class="nama-odp"> Dinas Komunikasi dan Informatika</h5>
        <div class="dataset-buttons">
            <button class="btn detail">
                <i class="fas fa-code"></i> Lihat JSON
            </button>
            <button class="btn detail">
                <i class="fas fa-download"></i> Unduh Sekarang
            </button>
        </div>
    </div>

    <!-- Kolom kanan -->
    <div class="dataset-right">
        <h2 class="dataset-title">
            {{ $resource->name }}
        </h2>
        <p class="dataset-desc">
            Total keseluruhan lembaga penyiaran yang didirikan oleh pemerintah daerah (provinsi/kabupaten/kota) dan berstatus sebagai lembaga publik non-komersial.
        </p>

        <h4 class="dataset-component">Komponen:</h4>
        <ul>
            <li> periode_data: Penjelasan Periode Data (1 Tahun Sekali)</li>
            <li> tahun: Tahun investasi</li>
            <li> jenis_investasi: Jenis investasi PMA dan PMDN</li>
            <li> nilai_investasi: Nilai investasi dalam 1 tahun. PMA dalam $ dan PMDN dalam Rp</li>
            <li> persentase: Perbandingan persentase tiap tahun</li>
        </ul>

        <div class="tag-container">
            <div class="tag-section">
                <h4>Topik:</h4>
                <span class="tag">Penanaman Modal</span>
            </div>

            <div class="tag-section">
                <h4>Tag:</h4>
                <span class="tag">Perkembangan</span>
                <span class="tag">Penanaman Modal</span>
                <span class="tag">PMA</span>
                <span class="tag">PMDN</span>
            </div>
        </div>

        <h4 class="dataset-metadata">Metadata:</h4>
        <ul class="data-list">
            <li>Metadata Dibuat: 17 Februari 2025</li>
            <li>Metadata Diperbarui: 27 Februari 2025</li>
            <li>Filedata Diperbarui: 25 Februari 2025</li>
            <li>Sifat Data: Terbuka</li>
            <li>Jadwal Pemutakhiran: 1 Tahun Sekali</li>
            <li>Ukuran: Persentase</li>
            <li>Satuan: Persen</li>
            <li>Kontak: pusdatinpmptsp@jawatengah.go.id</li>
            <li>Sumber Data:<br>Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</li>
        </ul>
    </div>
</div>
>

<div class="col-lg-6 grid-margin stretch-card top-0">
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
</div>

@endsection
