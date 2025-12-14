<div class="card">
  <div class="card-header bg-primary text-white border-dark"><strong>Halaman Data Penyakit</strong></div>
  <div class="card-body">
    <a class="btn btn-primary mb-2" href="?page=penyakit&action=tambah">Tambah</a>
    <table class="table table-bordered table-striped table-hover" id="myTable">
    <thead>
      <tr>
        <th width="30px">No.</th>
        <th width="170px">Nama Penyakit</th>
        <th width="600px">Keterangan</th>
        <th width="500px">Solusi</th>
        <th width="150px"></th>
      </tr>
    </thead>
    <tbody>
    <?php
        $no=1;
        $sql = "SELECT*FROM penyakit ORDER BY nm_penyakit ASC";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()) {
    ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nm_penyakit']; ?></td>
            <td><?php echo $row['keterangan']; ?></td>
            <td><?php echo $row['solusi']; ?></td>
            <td align="center">
                <a class="btn btn-warning" href="?page=penyakit&action=update&id=<?php echo $row['id_penyakit']; ?>">
                    <i class="fas fa-edit	"></i>
                </a>
                <a onclick="return confirm('Yakin menghapus data ini ?')" class="btn btn-danger" href="?page=penyakit&action=hapus&id=<?php echo $row['id_penyakit']; ?>">
                    <i class="fas fa-window-close"></i>
                </a>
            </td>
        </tr>
    <?php
    }
    $conn->close();
    ?>
   </tbody>
</table>
</div>
</div>