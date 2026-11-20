<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<meta name="description" content="Penyusutan Aset PDAM Bondowoso" />
	<title>Penyusutan | <?= isset($title) ? $title : 'Aset' ?></title>

	<link href="<?= base_url() ?>assets/img/logo_ijen_tirta.png" rel="icon">

	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<link rel="stylesheet" href="<?= base_url('assets') ?>/plugins/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="<?= base_url('assets') ?>/dist/css/adminlte.min.css?v=3.2.0">
	<link rel="stylesheet" href="<?= base_url('assets') ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" href="<?= base_url('assets') ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" href="<?= base_url('assets') ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
	<link href="<?= base_url() ?>assets/css/style_dashboard.css?v=<?= @filemtime(FCPATH . 'assets/css/style_dashboard.css') ?: '1' ?>" rel="stylesheet" />
	<link rel="stylesheet" href="<?= base_url() ?>assets/select2/select2.min.css" />
	<link rel="stylesheet" href="<?= base_url() ?>assets/select2/select2-bootstrap-5-theme.min.css" />

	<style>
		#btn-up {
			position: fixed;
			width: 40px;
			height: 40px;
			border-radius: 50%;
			bottom: 20px;
			right: 20px;
			cursor: pointer;
			font-size: 15px;
			background: rgba(192, 192, 192, 0.5);
			color: #000;
			border: none;
			outline: none;
			padding: 5px 10px;
		}

		#btn-up:hover {
			opacity: 0.7;
		}

		.ab-kecil {
			font-size: 12px;
		}

		/* Samakan tinggi select2 dengan form-control-sm (31px) supaya
		   kotak isian dalam satu baris filter sejajar. */
		select.form-control-sm+.select2-container--bootstrap-5 .select2-selection--single {
			height: 31px;
			min-height: 31px;
			padding: 0 1.5rem 0 .5rem;
			background-position: right .5rem center;
			background-size: 10px 7px;
		}

		select.form-control-sm+.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
			padding: 0;
			line-height: 29px;
			font-size: .875rem;
		}

		select.form-control-sm+.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
			height: 29px;
		}

		.ab-tabel th,
		.ab-tabel td {
			padding: 4px 6px;
			vertical-align: middle;
		}

		.ab-tabel thead th {
			white-space: nowrap;
		}

		.ab-angka {
			text-align: right;
			white-space: nowrap;
			font-variant-numeric: tabular-nums;
		}

		.ab-blok th {
			background: #f4f6f9;
		}

		.ab-judul-laporan {
			font-size: 15px;
			font-weight: 700;
			text-align: center;
			margin-bottom: 10px;
		}
	</style>

</head>

<body class="hold-transition sidebar-mini">
	<div class="wrapper">
