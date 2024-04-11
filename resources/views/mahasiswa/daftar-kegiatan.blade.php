<x-app title="Daftar Kegiatan">
    <div class="page-heading">
        <h3>Daftar Kegiatan</h3>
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
                    <li><b>Judul Kegiatan</b> yang dituliskan oleh mahasiswa adalah yang akan ditampilkan pada cetakan
                        transkrip SKPI (Surat Keterangan Pendamping Ijazah), oleh karena itu diharapkan judul diketik
                        tidak terlalu panjang dan menggunakan ejaan kata yang benar</li>
                </ol>
            </div>
        </div>
    </div>
</x-app>
