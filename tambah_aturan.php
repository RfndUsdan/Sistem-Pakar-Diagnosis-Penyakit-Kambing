<?php

if(isset($_POST['simpan'])){

    // ambil data dari form
    $nm_penyakit=$_POST['nm_penyakit'];
	
    // validasi nama penyakit
    $sql = "SELECT basis_aturan.id_aturan,basis_aturan.id_penyakit,penyakit.nm_penyakit
                    FROM basis_aturan INNER JOIN 
                    penyakit ON  basis_aturan.id_penyakit=penyakit.id_penyakit WHERE nm_penyakit='$nm_penyakit'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong>Data basis aturan penyakit sudah tersedia</strong>
            </div>
        <?php
    }else{

        // ambil data peyakit
        $sql = "SELECT * FROM penyakit WHERE nm_penyakit='$nm_penyakit'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $id_penyakit=$row['id_penyakit'];

        // ambil id basis aturan
        $sql = "INSERT INTO basis_aturan VALUES (Null, '$id_penyakit')";
        mysqli_query($conn,$sql);


	    //proses simpan idgejala
        $id_gejala=$_POST['id_gejala'];

        // proses ambil data aturan
        $sql = "SELECT * FROM basis_aturan ORDER BY id_aturan DESC";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $id_aturan=$row['id_aturan'];

        // simpan detail basis aturan
        $jumlah = count($id_gejala);
        $i=0;
        while($i < $jumlah){
            $id_gejalanya=$id_gejala[$i];
            $sql = "INSERT INTO detail_basis_aturan VALUES ($id_aturan, '$id_gejalanya')";
            mysqli_query($conn,$sql);
            $i++;
        }
        header("Location:?page=aturan");
    }
}
?>

<div class="row">
    <div class="col-sm-12">
        <form action="" method="POST" name ="Form" onsubmit="return validasiForm()">
            <div class="card border-dark">
                <div class="card">
                <div class="card-header bg-primary text-white border-dark"><strong>Tambah Data Basis Aturan</strong></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="">Nama Penyakit</label>
                        <select class="form-control chosen" data-placeholder="Pilih Nama Penyakit" name="nm_penyakit">
                            <option value=""></option>
                            <?php
                                $sql = "SELECT * FROM penyakit ORDER BY nm_penyakit ASC";
                                $result = $conn->query($sql);
                                while($row = $result->fetch_assoc()) {
                            ?>
                                <option value="<?php echo $row['nm_penyakit']; ?>"><?php echo $row['nm_penyakit']; ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>

                    <!-- table data gejala -->
                    <div class="form-group">
                        <label for="">Pilih gejala-gejala berikut</label>
                        <table class="table table-bordered">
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

                    <input class="btn btn-primary" type="submit" name="simpan" value="Simpan">
                    <a class="btn btn-danger" href="?page=aturan">Batal</a>

                </div>
            </div>
        </form>
    </div>
</div>


<script type="text/javascript">
    function validasiForm()
    {
        // validasi nama penyakit
        var nm_penyakit = document.forms["Form"]["nm_penyakit"].value;

        if(nm_penyakit==""){
            alert("Pilih nama penyakit");
            return false;
        }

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