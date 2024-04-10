<x-app title="Edit Mahasiswa">
    <div class="page-heading">
        <h3>Mahasiswa</h3>
    </div>
    <div class="page-content">
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-titl">Edit Mahasiswa</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Nama Lengkap</label>
                                    <input type="text" name="nama"
                                        class="form-control @error('nama')
                                        is-invalid
                                    @enderror"
                                        value="{{ $mahasiswa->nama }}" required>
                                    @error('nama')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">NIM</label>
                                    <input type="text" name="nim"
                                        class="form-control @error('nim')
                                        is-invalid
                                    @enderror"
                                        value="{{ $mahasiswa->nim }}" required>
                                    @error('nim')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Kelas</label>
                                    <select name="kelas"
                                        class="form-control @error('kelas')
                                            is-invalid
                                        @enderror"
                                        required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Pagi" {{ $mahasiswa->kelas == 'Pagi' ? 'selected' : '' }}>Pagi
                                        </option>
                                        <option value="Sore" {{ $mahasiswa->kelas == 'Sore' ? 'selected' : '' }}>Sore
                                        </option>
                                        <option value="Weekend" {{ $mahasiswa->kelas == 'Weekend' ? 'selected' : '' }}>
                                            Weekend
                                        </option>
                                    </select>
                                    @error('kelas')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Program Studi</label>
                                    <select name="program_studi"
                                        class="form-control @error('program_studi')
                                            is-invalid
                                        @enderror"
                                        required>
                                        <option value="">-- Pilih --</option>
                                        <option value="S1 - Akuntansi"
                                            {{ $mahasiswa->program_studi == 'S1 - Akuntansi' ? 'selected' : '' }}>S1 -
                                            Akuntansi</option>
                                        <option value="S1 - Manajemen"
                                            {{ $mahasiswa->program_studi == 'S1 - Manajemen' ? 'selected' : '' }}>S1 -
                                            Manajemen</option>
                                    </select>
                                    @error('program_studi')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="float-end mt-3">
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-secondary"><i
                                    class="bi bi-arrow-left"></i> Back</a>
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check"></i>
                                Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-app>
