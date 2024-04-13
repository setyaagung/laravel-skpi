<x-app title="Pengajuan SKPI">
    <div class="page-heading">
        <h3>Pengajuan SKPI</h3>
    </div>
    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="kegiatan-tab" data-bs-toggle="tab" href="#kegiatan" role="tab"
                            aria-controls="kegiatan" aria-selected="true">Kegiatan</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="prestasi-tab" data-bs-toggle="tab" href="#prestasi" role="tab"
                            aria-controls="prestasi" aria-selected="false">Prestasi</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="kompetensi-tab" data-bs-toggle="tab" href="#kompetensi" role="tab"
                            aria-controls="kompetensi" aria-selected="false">Kompetensi</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="kegiatan" role="tabpanel" aria-labelledby="kegiatan-tab">
                        <h5 class="card-title mt-4">Pengajuan Kegiatan</h5>
                        <table class="table table-striped" id="table3" style="font-size: 14px;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Tingkat</th>
                                    <th>Partisipasi</th>
                                    <th>Pengajuan</th>
                                    <th>Validasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kegiatans as $kegiatan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ Storage::url($kegiatan->file) }}" target="_blank">{{
                                            $kegiatan->judul }}</a>
                                    </td>
                                    <td>{{ $kegiatan->tingkat }}</td>
                                    <td>{{ $kegiatan->partisipasi }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $kegiatan->status_pengajuan }}</span>
                                    </td>
                                    <td>
                                        @if ($kegiatan->status_validasi == 'Tervalidasi')
                                        <span class="badge bg-success">{{ $kegiatan->status_validasi }}</span>
                                        @elseif($kegiatan->status_validasi == 'Menunggu Validasi')
                                        <span class="badge bg-info">{{ $kegiatan->status_validasi }}</span>
                                        @else
                                        <span class="badge bg-danger">{{ $kegiatan->status_validasi }}</span>
                                        @endif
                                    </td>
                                    <td></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="prestasi" role="tabpanel" aria-labelledby="prestasi-tab">
                        <h5 class="card-title mt-4">Pengajuan Prestasi</h5>
                        <table class="table table-striped" id="table4" style="font-size: 14px;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Tingkat</th>
                                    <th>Peringkat</th>
                                    <th>Pengajuan</th>
                                    <th>Validasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($prestasis as $prestasi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ Storage::url($prestasi->file) }}" target="_blank">{{
                                            $prestasi->judul }}</a>
                                    </td>
                                    <td>{{ $prestasi->tingkat }}</td>
                                    <td>{{ $prestasi->peringkat }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $prestasi->status_pengajuan }}</span>
                                    </td>
                                    <td>
                                        @if ($prestasi->status_validasi == 'Tervalidasi')
                                        <span class="badge bg-success">{{ $prestasi->status_validasi }}</span>
                                        @elseif($prestasi->status_validasi == 'Menunggu Validasi')
                                        <span class="badge bg-info">{{ $prestasi->status_validasi }}</span>
                                        @else
                                        <span class="badge bg-danger">{{ $prestasi->status_validasi }}</span>
                                        @endif
                                    </td>
                                    <td></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="kompetensi" role="tabpanel" aria-labelledby="kompetensi-tab">
                        <h5 class="card-title mt-4">Pengajuan Kompetensi</h5>
                        <table class="table table-striped" id="table5" style="font-size: 14px;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Bidang</th>
                                    <th>Penyelenggara</th>
                                    <th>Pengajuan</th>
                                    <th>Validasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kompetensis as $kompetensi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ Storage::url($kompetensi->file) }}" target="_blank">{{
                                            $kompetensi->judul }}</a>
                                    </td>
                                    <td>{{ $kompetensi->bidang }}</td>
                                    <td>{{ $kompetensi->penyelenggara }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $kompetensi->status_pengajuan }}</span>
                                    </td>
                                    <td>
                                        @if ($kompetensi->status_validasi == 'Tervalidasi')
                                        <span class="badge bg-success">{{ $kompetensi->status_validasi }}</span>
                                        @elseif($kompetensi->status_validasi == 'Menunggu Validasi')
                                        <span class="badge bg-info">{{ $kompetensi->status_validasi }}</span>
                                        @else
                                        <span class="badge bg-danger">{{ $kompetensi->status_validasi }}</span>
                                        @endif
                                    </td>
                                    <td></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>

<link rel="stylesheet" href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/table-datatable-jquery.css') }}">
<script src="{{ asset('assets/extensions/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('assets/static/js/pages/datatables.js') }}"></script>

<script>
    $(document).ready(function(){
        $('#table3').DataTable();
        $('#table4').DataTable();
        $('#table5').DataTable();
    });
</script>
