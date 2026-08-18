$(document).ready(function () {
	$('#example').DataTable();
	$('#examples').DataTable();
	$('#tbljumlahmonev').DataTable();
	$('.js-example-basic-single').select2();
	$('.js-select2').select2();
	

	$('#tblkaryawan').DataTable({
	columns: [
      { width: "5%" }, // No
      { width: "30%" }, // nama
      { width: "20%" }, // ttl
      { width: "15%" }, // pendidikan
      { width: "10%" }, // status
      { width: "20%" }, // action
			
	],
	});
	
	$('#tblkonsumen').DataTable({
	columns: [
      { width: "5%" }, // No
      { width: "15%" }, // kode
      { width: "20%" }, // nama
      { width: "15%" }, // nohp
      { width: "15%" }, // alamat
      { width: "15%" }, // keterangan
      { width: "15%" }, // action
			
	],
	});
	
	$('#tblekspedisi').DataTable({
	columns: [
      { width: "5%" }, // No
      { width: "10%" }, // no rit
      { width: "20%" }, // kendaraan
      { width: "15%" }, // driver
      { width: "18%" }, // konsumen
      { width: "15%" }, // tglberangkat
      { width: "17%" }, // action
			
	],
	});
	
	$('#tblpembayaran').DataTable({
	columns: [
      { width: "5%" }, // No
      { width: "10%" }, // no rit
      { width: "14%" }, // kendaraan
      { width: "15%" }, // konsumen
      { width: "15%" }, // driver
      { width: "14%" }, // tglberangkat
      { width: "13%" }, // tglberangkat
      { width: "14%" }, // action
			
	],
	});

	$('#tblinvoice').DataTable({
	columns: [
      { width: "5%" }, // No
      { width: "10%" }, // no rit
      { width: "14%" }, // tglberangkat
      { width: "15%" }, // keberangkat
      { width: "15%" }, // totalbiaya
      { width: "14%" }, // status
      { width: "13%" }, // tglberangkat
      { width: "14%" }, // action
			
	],
	});
	
	

});

function editablekaryawan(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editId").val(exp[0]);
	$("#editNamakar").val(exp[1]);
	$("#editTempat").val(exp[2]);
	$("#editTanggal").val(exp[3]);
	$("#editJekel").val(exp[4]);
	$("#editPendidikan").val(exp[5]);
	$("#editNohp").val(exp[6]);
	$("#editAlamat").val(exp[7]);
	$("#editBagian").val(exp[8]);
	$("#editStatus").val(exp[9]);
}

function editablekendaraan(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editId").val(exp[0]);
	$("#editKendaraan").val(exp[1]);
	$("#editNopol").val(exp[2]);
	$("#editNostnk").val(exp[3]);
	$("#editWarna").val(exp[4]);
	$("#editKapasitas").val(exp[5]);
	$("#editIdJenis").val(exp[6]);
}

function editableuser(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editId").val(exp[0]);
	$("#editIdkar").val(exp[1]);
	$("#editUsername").val(exp[2]);
	$("#editPassword").val(exp[3]);
	$("#editStatus").val(exp[4]);
	$("#editLevel").val(exp[5]);
}

function editablekomponen(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editId").val(exp[0]);
	$("#editNama").val(exp[1]);
}

function editablekonsumen(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editId").val(exp[0]);
	$("#editKode").val(exp[1]);
	$("#editNama").val(exp[2]);
	$("#editAlamat").val(exp[3]);
	$("#editNohp").val(exp[4]);
	$("#editKeterangan").val(exp[5]);
}

function editableekspedisi(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editId").val(exp[0]);
	$("#editIdkendaraan").val(exp[1]);
	$("#editIddriver").val(exp[2]);
	$("#editIdkonsumen").val(exp[3]);
	$("#editNorit").val(exp[4]);
	$("#editTglberangkat").val(exp[5]);
	$("#editAsal").val(exp[6]);
	$("#editStatus").val(exp[7]);
}

function editabledetailbayar(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editIdpembayaran").val(exp[0]);
	$("#editBayar").val(exp[1]);
	$("#editTgl").val(exp[2]);
}

function confirmlunas(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#confIddetail").val(exp[0]);
}

function editabledetailpengeluaran(param) {
	let data = $(param).data("id");
	let exp = data.split("~");
	$("#editIdpengeluaran").val(exp[0]);
	$("#editIdjenis").val(exp[1]);
	$("#editNominal").val(exp[2]);
	$("#editTgl").val(exp[3]);
}

function formatNumber(num)
{
	return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.")
}


