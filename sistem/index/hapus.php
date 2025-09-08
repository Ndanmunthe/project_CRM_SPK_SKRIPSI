<?php
$cek 	= substr($_GET['id'], 0, 3);

if ($cek == "KRY") {
	// Delete related records from other tables
	$sql_messages = "DELETE FROM messages WHERE sender_id = '" . $_GET['id'] . "' OR receiver_id = '" . $_GET['id'] . "'";
	$query_messages = mysqli_query($server, $sql_messages);

	// Delete records from the login and karyawan tables
	$sql_login = "DELETE FROM login WHERE id_user = '" . $_GET['id'] . "'";
	$query_login = mysqli_query($server, $sql_login);

	$sql_karyawan = "DELETE FROM karyawan WHERE id_karyawan = '" . $_GET['id'] . "'";
	$query_karyawan = mysqli_query($server, $sql_karyawan);

	if ($query_messages && $query_login && $query_karyawan) {
		header("location:?page=karyawan");
	}
} else if ($cek == "U_M") {
	// Delete related records from other tables
	$sql_messages = "DELETE FROM messages WHERE sender_id = '" . $_GET['id'] . "' OR receiver_id = '" . $_GET['id'] . "'";
	$query_messages = mysqli_query($server, $sql_messages);

	// Delete records from the login and member tables
	$sql_login = "DELETE FROM login WHERE id_user = '" . $_GET['id'] . "'";
	$query_login = mysqli_query($server, $sql_login);

	$sql_member = "DELETE FROM member WHERE id_member = '" . $_GET['id'] . "'";
	$query_member = mysqli_query($server, $sql_member);

	if ($query_messages && $query_login && $query_member) {
		header("location:?page=member");
	}
} else if ($cek == "MSK") {
	$sql 	= "DELETE FROM kategori_musik WHERE id_kategori_musik='" . $_GET['id'] . "'";
	$query	= mysqli_query($server, $sql);

	if ($query) {
		header("location:?page=kategori-musik");
	}
} else if ($cek == "OLG") {
	$sql 	= "DELETE FROM kategori_olahraga WHERE id_kategori_olahraga='" . $_GET['id'] . "'";
	$query	= mysqli_query($server, $sql);

	if ($query) {
		header("location:?page=kategori-olahraga");
	}
} else if ($cek == "EVN") {
	$sql 	= "DELETE FROM promo WHERE id_promo='" . $_GET['id'] . "'";
	$query	= mysqli_query($server, $sql);

	if ($query) {
		header("location:?page=promo");
	}
} else if ($cek == "CAR") {
	$sql 	= "DELETE FROM kendaraan WHERE id_kendaraan='" . $_GET['id'] . "'";
	$query	= mysqli_query($server, $sql);

	if ($query) {
		header("location:?page=kendaraan");
	}
} else if ($cek == "PRD") {
	$sql 	= "DELETE FROM produk WHERE id_produk='" . $_GET['id'] . "'";
	$query	= mysqli_query($server, $sql);

	if ($query) {
		header("location:?page=produk");
	}
}
