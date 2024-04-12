<x-app title="Daftar Pengajuan">
    <div class="page-heading">
        <h3>Daftar Pengajuan</h3>
    </div>
    <div class="page-content">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Informasi</h5>
                <hr>
            </div>
            <div class="card-body" style="font-size: 14px;">
                <ol style="margin-top: -30px;">
                    <li>Arti dari status ajuan berikut :</li>
                    <ul>
                        <li><b>Pengajuan Baru</b>, mahasiswa baru saja melakukan pengajuan SKPI dan menunggu pengajuan
                            diverifikasi admin baak;</li>
                        <li><b>Revisi Pengajuan</b>, pengajuan SKPI dikembalikan dan harus direvisi;</li>
                        <li><b>Menunggu Validasi</b>, mahasiswa baru saja melakukan pengajuan/revisi dan menunggu
                            pengajuan diverifikasi dan divalidasi admin baak;</li>
                        <li><b>Tervalidasi</b>, pengajuan SKPI diterima dan sudah divalidasi oleh admin baak;</li>
                        <li><b>Ditolak</b>, pengajuan SKPI ditolak (perhatikan komentar pada <b>Histori Ajuan</b>)</li>
                    </ul>
                    <li>Pada <b>Timeline Ajuan</b> (2 dots), mahasiswa hanya dapat melakukan
                        edit ajuan apabila :</li>
                    <ul>
                        <li>Baru saja mengirim pengajuan baru;</li>
                        <li>pengajuan dikembalikan;</li>
                        <li>Baru saja mengirim revisi ajuan</li>
                    </ul>
                    <li>Setelah mengirim revisi ajuan, status pada <b>Timeline Ajuan</b> akan menjadi <i
                            class="font-bold">Menunggu Validasi</i></li>
                    <li>Di dalam <b>Histori Ajuan</b> urutan komentar dari bawah keatas</li>
                    <li>komentar terbaru ada di urutan paling atas</li>
                    <li><b>Judul</b> yang dituliskan oleh mahasiswa adalah yang akan ditampilkan pada cetakan
                        transkrip SKPI (Surat Keterangan Pendamping Ijazah), oleh karena itu diharapkan judul diketik
                        tidak terlalu panjang dan menggunakan ejaan kata yang benar</li>
                </ol>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="m-v-xs">
                            <label class="font-bold text-lg">{{ $mahasiswa->nim }}</label>
                            <br><label class="">{{ strtoupper($mahasiswa->nama) }}</label>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="m-v-xs">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="m-v-xs text-center">
                            <label class="text-muted">Total SKP tervalidasi :</label>
                            <br><label class="font-bold text-lg">42</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="bi bi-clipboard-fill"></i><span class="text-dark" style="font-size: 14px;"> Daftar
                    Pengajuan</span>
            </div>
            <div class="card-body">
                <p class="bg-primary text-white text-center p-2" style="font-size: 14px;font-weight: bold;">Kegiatan</p>

                @foreach ($kegiatans as $kegiatan)
                <div class="card border-primary mb-2 shadow-sm">
                    <div class="card-body">
                        <div class="status">
                            @if ($kegiatan->status_validasi == 'Tervalidasi')
                            <span class="badge bg-success p-2"><i class="bi bi-check-circle-fill"></i>{{
                                $kegiatan->status_validasi
                                }}</span>
                            <span class="badge bg-success p-2"><i class="bi bi-check-circle-fill"></i> {{
                                \Carbon\Carbon::parse($kegiatan->updated_at)->isoFormat('D MMMM Y') }}</span>
                            @else
                            <span class="badge bg-info p-2"><i class="bi bi-send-fill"></i> {{
                                $kegiatan->status_pengajuan
                                }}</span>
                            <span class="badge bg-info p-2"><i class="bi bi-send-fill"></i> {{
                                \Carbon\Carbon::parse($kegiatan->updated_at)->isoFormat('D MMMM Y') }}</span>
                            @endif
                        </div>
                        <hr>
                        <div class="row" style="font-size: 14px;">
                            <div class="col-sm-8 col-md-10">
                                <div class="row mb-1">
                                    <div class="col-sm-3">Tanggal Pengajuan</div>
                                    <div class="col-sm-9">{{\Carbon\Carbon::parse($kegiatan->created_at)->isoFormat('D
                                        MMMM Y') }}</div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Judul Kegiatan</div>
                                    <div class="col-sm-9"><b>{{ $kegiatan->judul }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Tingkat</div>
                                    <div class="col-sm-9"><b>{{ strtoupper($kegiatan->tingkat) }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Partisipasi</div>
                                    <div class="col-sm-9"><b>{{ strtoupper($kegiatan->partisipasi) }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Penyelenggara</div>
                                    <div class="col-sm-9"><b>{{ strtoupper($kegiatan->penyelenggara) }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Tahun</div>
                                    <div class="col-sm-9"><b>{{ $kegiatan->tahun }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">File</div>
                                    <div class="col-sm-9">
                                        <a href="{{  Storage::url($kegiatan->file) }}" class="btn btn-sm btn-danger"
                                            target="_blank"><i class="bi bi-file-pdf-fill"></i>
                                            File / Dok</a>
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">URL</div>
                                    <div class="col-sm-9"><b>{{ $kegiatan->url }}</b></div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2">
                                @if ($kegiatan->status_validasi != 'Tervalidasi')
                                <a href="" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-fill"></i>
                                    Edit</a>
                                <form action="{{ route('pengajuan-kegiatan.destroy',$kegiatan->id) }}" class="d-inline"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini ?')"><i
                                            class="bi bi-x"></i></button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <p class="bg-primary text-white text-center p-2 mt-3" style="font-size: 14px; font-weight: bold;">
                    Prestasi
                </p>
                @foreach ($prestasis as $prestasi)
                <div class="card border-primary mb-2 shadow-sm">
                    <div class="card-body">
                        <div class="status">
                            @if ($prestasi->status_validasi == 'Tervalidasi')
                            <span class="badge bg-success p-2"><i class="bi bi-check-circle-fill"></i>{{
                                $prestasi->status_validasi
                                }}</span>
                            <span class="badge bg-success p-2"><i class="bi bi-check-circle-fill"></i> {{
                                \Carbon\Carbon::parse($prestasi->updated_at)->isoFormat('D MMMM Y') }}</span>
                            @else
                            <span class="badge bg-info p-2"><i class="bi bi-send-fill"></i> {{
                                $prestasi->status_pengajuan
                                }}</span>
                            <span class="badge bg-info p-2"><i class="bi bi-send-fill"></i> {{
                                \Carbon\Carbon::parse($prestasi->updated_at)->isoFormat('D MMMM Y') }}</span>
                            @endif
                        </div>
                        <hr>
                        <div class="row" style="font-size: 14px;">
                            <div class="col-sm-8 col-md-10">
                                <div class="row mb-1">
                                    <div class="col-sm-3">Tanggal Pengajuan</div>
                                    <div class="col-sm-9">{{\Carbon\Carbon::parse($prestasi->created_at)->isoFormat('D
                                        MMMM Y') }}</div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Judul Prestasi</div>
                                    <div class="col-sm-9"><b>{{ $prestasi->judul }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Tingkat</div>
                                    <div class="col-sm-9"><b>{{ strtoupper($prestasi->tingkat) }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Peringkat</div>
                                    <div class="col-sm-9"><b>{{ strtoupper($prestasi->peringkat) }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Penyelenggara</div>
                                    <div class="col-sm-9"><b>{{ strtoupper($prestasi->penyelenggara) }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">Tahun</div>
                                    <div class="col-sm-9"><b>{{ $prestasi->tahun }}</b></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">File</div>
                                    <div class="col-sm-9">
                                        <a href="{{  Storage::url($prestasi->file) }}" class="btn btn-sm btn-danger"
                                            target="_blank"><i class="bi bi-file-pdf-fill"></i>
                                            File / Dok</a>
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-sm-3">URL</div>
                                    <div class="col-sm-9"><b>{{ $prestasi->url }}</b></div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2">
                                @if ($prestasi->status_validasi != 'Tervalidasi')
                                <a href="" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-fill"></i>
                                    Edit</a>
                                <form action="{{ route('pengajuan-prestasi.destroy',$prestasi->id) }}" class="d-inline"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini ?')"><i
                                            class="bi bi-x"></i></button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                <p class="bg-primary text-white text-center p-2 mt-3" style="font-size: 14px; font-weight: bold;">
                    Kompetensi
                </p>
            </div>
        </div>
    </div>
</x-app>
