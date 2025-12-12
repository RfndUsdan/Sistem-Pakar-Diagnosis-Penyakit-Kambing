<?php

$id_aturan=$_GET['id'];

// hapus basis aaturan 
$sql = "DELETE FROM basis_aturan WHERE id_aturan='$id_aturan'";
$conn->query($sql);

// hapus detail basis aaturan 
$sql = "DELETE FROM detail_basis_aturan WHERE id_aturan='$id_aturan'";
$conn->query($sql);



header("Location:?page=aturan");
$conn->close();
?>