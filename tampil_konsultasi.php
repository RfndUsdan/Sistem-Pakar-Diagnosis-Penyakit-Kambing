<?php
date_default_timezone_set("Asia/Jakarta");

if(isset($_POST['proses'])){
    // ambil data dari form
    $nama=$_POST['nama'];
    $tgl=date("Y/m/d");

    // ambil id konsultasi
    $sql = "INSERT INTO konsultasi VALUES (Null, '$tgl', '$nama')";
    mysqli_query($conn,$sql);

    //proses simpan idgejala
    $id_gejala=$_POST['id_gejala'];

    // proses ambil data konsultasi
    $sql = "SELECT * FROM konsultasi ORDER BY id_konsultasi DESC";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $id_konsultasi=$row['id_konsultasi'];

    // simpan detail konsultasi
    $jumlah = count($id_gejala);
    $i=0;
    while($i < $jumlah){
        $id_gejalanya=$id_gejala[$i];
        $sql = "INSERT INTO detail_konsultasi VALUES ($id_konsultasi, '$id_gejalanya')";
        mysqli_query($conn,$sql);
        $i++;
    }

    // ambil data dari table penyakit utk dicek di basis aturan
    $sql = "SELECT*FROM penyakit";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {

        $id_penyakit = $row['id_penyakit'];
        $jyes=0;

        // cari jumlah gejala di basis aturan by penyakit
        $sql2 = "SELECT COUNT(id_penyakit) AS jml_gejala
                FROM basis_aturan INNER JOIN detail_basis_aturan 
                ON basis_aturan.id_aturan=detail_basis_aturan.id_aturan
                WHERE id_penyakit='$id_penyakit'";
        $result2 = $conn->query($sql2);
        $row2 = $result2->fetch_assoc();
        $jml_gejala=$row2['jml_gejala'];

        // cari gejala pd basis aturan
        $sql3 = "SELECT id_penyakit, id_gejala
                FROM basis_aturan INNER JOIN detail_basis_aturan 
                ON basis_aturan.id_aturan=detail_basis_aturan.id_aturan
                WHERE id_penyakit='$id_penyakit'";
        $result3 = $conn->query($sql3);
        while($row3 = $result3->fetch_assoc()) {

            $id_gejalanya=$row3['id_gejala'];

            // membandingkan apakah konsultasi sesuai
            $sql4 = "SELECT id_gejala FROM detail_konsultasi 
                WHERE id_konsultasi='$id_konsultasi' AND id_gejala='$id_gejalanya'";
            $result4 = $conn->query($sql4);
            if ($result4->num_rows > 0) {
                $jyes+=1;
            }

        }

        // cari persentase
        if($jml_gejala>0){
            $peluang = round(($jyes/$jml_gejala)*100,2);
        }else{
            $peluang = 0;
        }

        // simpan data detail penyakit
        if($peluang>0){
            $sql = "INSERT INTO detail_penyakit VALUES ($id_konsultasi, '$id_penyakit', '$peluang')";
            mysqli_query($conn,$sql);
        }

        header("Location:?page=konsultasi&action=hasil&id_konsultasi=$id_konsultasi");

        
    }
}


?>

<div class="row">
    <div class="col-sm-12">
        <form action="" method="POST" name ="Form" onsubmit="return validasiForm()">
            <div class="card border-dark">
                <div class="card">
                <div class="card-header bg-primary text-white border-dark"><strong>Konsultasi Penyakit Kambing</strong></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="">Nama Client</label>
                        <input type="text" class="form-control" name="nama" maxlength="50" required>

                    </div>

                    <!-- table data gejala -->
                    <div class="form-group">
                        <label for="">Pilih gejala-gejala kambing client</label>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="50px"></th>
                                    <th width="30px">No.</th>
                                    <th width="500px">Nama Gejala</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $no=1;
                                    $sql = "SELECT*FROM gejala ORDER BY id_gejala ASC";
                                    $result = $conn->query($sql);
                                    while($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td align="center"><input type="checkbox" class="check-item" name="<?php echo 'id_gejala[]'; ?>" value="<?php echo $row['id_gejala']; ?>"></td>
                                    <td><?php echo $no++;?></td>
                                    <td><?php echo $row['nm_gejala']; ?></td>
                                </tr>
                                    <?php
                                        }
                                        $conn->close();
                                    ?>
                            </tbody>
                        </table>
                    </div>

                    <input class="btn btn-primary" type="submit" name="proses" value="Proses">
                </div>
            </div>
        </form>
    </div>
</div>


<script type="text/javascript">
    function validasiForm()
    {
       
        // validasi gejala yg belum dipilih
        var checkbox=document.getElementsByName('<?php echo 'id_gejala[]'; ?>');

        var IsChecked=false;

        for(var i=0; i<checkbox.length;i++){
            if(checkbox[i].checked){
                IsChecked = true;
                break;
            }
        }

        // jika belum ada yg dicek
        if(!IsChecked){
            alert('Pilih minimal 1 gejala');
            return false;
        }

        return true;

    }
</script>