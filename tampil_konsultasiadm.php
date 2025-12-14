<div class="card">
  <div class="card-header bg-primary text-white border-dark"><strong>Basis Hasil Konsultasi</strong></div>
  <div class="card-body">
    <table class="table table-bordered table-striped table-hover" id="myTable">
    <thead>
      <tr>
        <th width="30px">No.</th>
        <th width="170px">Tanggal</th>
        <th width="600px">Nama Client</th>
        <th width="150px"></th>
      </tr>
    </thead>
    <tbody>
    <?php
        $no=1;
        $sql = "SELECT * FROM konsultasi ORDER BY tanggal ASC";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()) {
    ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['tanggal']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td align="center">
                <a class="btn btn-primary" href="?page=konsultasiadm&action=detail&id=<?php echo $row['id_konsultasi']; ?>">
                    <i class="fas fa-list"></i>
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