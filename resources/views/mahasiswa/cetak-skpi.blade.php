<x-app title="Cetak SKPI">
    <div class="page-heading">
        <h3>Cetak SKPI</h3>
    </div>
    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <label class="text-xs text-muted" style="font-size: 13px;">NIM</label><br>
                        <label class="text-md">{{ $mahasiswa->nim }}</label><br><br>
                        <label class="text-xs text-muted" style="font-size: 13px;">Nama Mahasiswa</label><br>
                        <label class="text-md">{{ strtoupper($mahasiswa->nama) }}</label><br><br>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-xs text-muted" style="font-size: 13px;">Kelas</label><br>
                        <label class="text-md">{{ $mahasiswa->kelas }}</label><br><br>
                        <label class="text-xs text-muted" style="font-size: 13px;">Program Studi</label><br>
                        <label class="text-md">{{ $mahasiswa->program_studi }}</label><br><br>
                    </div>
                </div>
                <div class="alert alert-warning">
                    <i class="fa fa-frown-o"></i> <span class="">Anda belum dapat mengakses menu ini jika total nilai
                        SKP
                        yang anda peroleh <b>kurang dari 75</b></span>
                </div>
            </div>
        </div>
    </div>
</x-app>
