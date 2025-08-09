<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><b>Data Layanan</b></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-folder-open"></i> Data Layanan
                            </h3>
                        </div>

                        <div class="card-body">
                            <a href="<?php echo base_url('dashboard/layanan_tambah'); ?>">
                                <button class="btn btn-sm btn-success">
                                    Tambah Layanan <i class="fas fa-plus"></i>
                                </button>
                            </a>
                            <hr>

                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th width="1%">No</th>
                                        <th>Tanggal</th>
                                        <th>Judul Layanan</th>
                                        <th>Deskripsi Singkat</th>
                                        <th>Kategori</th>
                                        <th width="10%">Gambar</th>
                                        <th>Status</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($layanan as $l) {
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= date('d/m/y H:i', strtotime($l->layanan_tanggal)); ?></td>
                                        <td><?= htmlspecialchars($l->layanan_judul); ?></td>
                                        <td><?= word_limiter(strip_tags($l->layanan_deskripsi), 10); ?></td>
                                        <td><?= $l->kategori_layanan_nama; // pastikan JOIN kategori di controller ?></td>
                                        <td>
                                            <img width="100%" class="img-responsive" src="<?= base_url('gambar/layanan/' . $l->layanan_gambar); ?>" alt="Gambar Layanan">
                                        </td>
                                        <td>
                                            <?php if ($l->layanan_status == "publish") {
                                                echo "<span class='badge badge-success'>Publish</span>";
                                            } else {
                                                echo "<span class='badge badge-danger'>Draft</span>";
                                            } ?>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('layanan/' . $l->layanan_slug); ?>" target="_blank">
                                                <button class="btn btn-sm btn-success"><i class="fa fa-eye"></i></button>
                                            </a>
                                            <a href="<?= base_url('dashboard/layanan_edit/' . $l->layanan_id); ?>">
                                                <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                                            </a>
                                            <a href="<?= base_url('dashboard/layanan_hapus/' . $l->layanan_id); ?>" onclick="return confirm('Yakin Hapus Layanan Ini?')">
                                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div><!-- /.card-body -->
                    </div><!-- /.card -->
                </div>
            </div>
        </div>
    </section>
</div>
