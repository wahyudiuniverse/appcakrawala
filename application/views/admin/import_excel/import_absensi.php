<!-- Filepond css -->
<link rel="stylesheet" href="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond/filepond.min.css" type="text/css" />
<!-- <link href="assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.css" rel="stylesheet" /> -->
<link rel="stylesheet" href="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css" type="text/css" />

<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>

<!-- START MODAL IMPORT absensi -->
<div class="modal fade" id="importAbsensiModal" tabindex="-1" role="dialog" aria-labelledby="importAbsensiModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="importAbsensiModalLabel"><span class="judulModalAbsensi">Import absensi</span></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="isi-modal-absensi">
					<div class="container" id="container_modal_absensi">
						<div class="row">
							<div class="col-lg-12">
								<div class="card col-12">
									<div class="card-header">
										<div class="d-flex justify-content-between align-items-center">
											<h5 class="card-title mb-0"><span class="judulModalAbsensi">Import absensi</span></h5>
											<div id="kumpulan_button2">
												<button onclick="download_template_absensi()" id="button_download_template_absensi" class="btn btn-success btn-block">Download Template absensi</button>
											</div>
										</div>
									</div>
									<div class="card-body">
										<div class="form-row">
											<div class="col-md-6">
												<table class="table table-striped table-bordered col-md-12">
													<tbody>
														<tr>
															<td style='width:30%'><strong>Project</strong></td>
															<td style='width:70%'><span id="project_table"></span></td>
														</tr>
														<tr>
															<td style='width:30%'><strong>Sub Project</strong></td>
															<td style='width:70%'><span id="sub_project_table"></span></td>
														</tr>
														<tr>
															<td style='width:30%'><strong>Agency Fee (Dalam %)</strong></td>
															<td style='width:70%'><span id="agency_fee_table"></span></td>
														</tr>
													</tbody>
												</table>
											</div>

											<div class="col-md-6">
												<table class="table table-striped table-bordered col-md-12">
													<tbody>
														<tr>
															<td style='width:30%'><strong>Periode Penggajian</strong></td>
															<td style='width:70%'><span id="periode_penggajian_table"></span></td>
														</tr>
														<tr>
															<td style='width:30%'><strong>Periode absensi</strong></td>
															<td style='width:70%'><span id="periode_absensi_table"></span></td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>
										<div class="form-row">
											<div class="col-md-12">
												<div class="form-group">
													<label class="form-label">Upload File Excel absensi <font color="#FF0000">*</font></label>
													<input type="file" class="filepond filepond-input-multiple" multiple id="file_excel" data-allow-reorder="true" data-max-file-size="64MB" data-max-files="1" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
													<input type="hidden" id="link_file_excel" name="link_file_excel" value="">
													<input type="hidden" id="tipe_file_excel" name="tipe_file_excel" value="">
													<small class="text-muted">File bertipe xlsx. Ukuran maksimal 64 MB</small>
													<span id='pesan_file_excel'></span>
												</div>
											</div>
										</div>

									</div>
								</div>
							</div>
							<!--end col-->
						</div>
						<!--end row-->
						<div hidden id="list_data_invalid">
							<div class="card">
								<div class="card-header">
									<div class="d-flex justify-content-between align-items-center">
										<h5 class="card-title mb-0">Data Invalid</h5>
										<div id="kumpulan_button3">
											<button onclick="download_data_invalid()" id="button_download_data_invalid" class="btn btn-success btn-block">Download Data Invalid</button>
										</div>
									</div>
								</div>

								<div class="card-body">
									<div class="table-responsive">
										<table id="invalid-absensi-datatables" class="display table table-bordered" style="width:100%">
											<thead>
												<tr>
													<th>STATUS VALID</th>
													<th>KETERANGAN VALID</th>
													<th>NIP</th>
													<th>NIK</th>
													<th>NAMA</th>
												</tr>
											</thead>
											<tfoot>
												<tr>
													<th>STATUS VALID</th>
													<th>KETERANGAN VALID</th>
													<th>NIP</th>
													<th>NIK</th>
													<th>NAMA</th>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							</div>
						</div>

					</div>
				</div>

				<div class="info-modal-absensi"></div>
				<div class="step-modal-absensi"></div>
				<div class="step-detail-modal-absensi"></div>

			</div>
			<div class="modal-footer">
				<button type='button' class='btn btn-secondary mt-2' data-dismiss='modal'>Close</button>
				<button hidden onclick="" id='button_save_absensi' name='button_save_absensi' type='button' class='btn btn-primary mt-2'>Save Data absensi</button>
			</div>
		</div>
	</div>
</div>
<!-- END MODAL IMPORT absensi -->

<!-- Modal -->
<div class="modal fade" id="infoModal" tabindex="-1" role="dialog" aria-labelledby="infoModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="infoModalLabel">
					<div class="judul-modal">
						INFORMASI
					</div>
				</h5>
				<button type="button" name="button_close2" id="button_close2" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						x
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="pesan-info-modal"></div>
			</div>
			<div class="modal-footer">
				<button type="button" name="button_close" id="button_close" class="btn btn-secondary" data-dismiss="modal"> Close </button>
			</div>
		</div>
	</div>
</div>

<?php
if (in_array('516001', $role_resources_ids)) {
?>

	<div class="card border-blue">
		<!-- <div class="card-header with-elements">
      <span class="card-header-title mr-2">
        <strong>E-absensi | </strong>IMPORT FILE
      </span>
    </div> -->

		<div class="card-header with-elements">
			<div class="col-md-6">
				<span class="card-header-title">
					<strong>ABSENSI | </strong>IMPORT FILE
				</span>
			</div>

			<div hidden class="col-md-6">
				<div class="pull-right">
					<!-- <div class="card-header with-elements"> -->
					<span class="card-header-title mr-2">
						<a href="<?php echo base_url(); ?>admin/importexcel/download_template_absensi" class="btn btn-primary">
							<i class="fa fa-download"></i>
							Download template absensi
						</a>
					</span>
					<!-- </div> -->
				</div>
			</div>
		</div>

		<?php
		// $attributes = array('class' => 'form_ratecar', 'id' => 'form_ratecar');
		// echo form_open_multipart('/admin/importexcel/import_absensi2/', $attributes);
		// echo form_open_multipart('/admin/importexcel/import_excel_ratecard/', $attributes);
		?>

		<div class="card-body border-bottom-blue ">

			<!-- <input type="hidden" id="nip" name="nip" value=<?php //echo $session['employee_id']; 
																?>> -->

			<!-- <div class="form-row">
				<div class="col-md-12">
					<div class="form-group">
						<label class="form-label">Upload File Excel Absensi<font color="#FF0000">*</font></label>
						<input type="file" class="filepond filepond-input-multiple" multiple id="file_excel" data-allow-reorder="true" data-max-file-size="64MB" data-max-files="1" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
						<input type="hidden" id="link_file_excel" name="link_file_excel" value="">
						<input type="hidden" id="tipe_file_excel" name="tipe_file_excel" value="">
						<small class="text-muted">File bertipe xlsx. Ukuran maksimal 64 MB</small>
						<span id='pesan_file_excel'></span>
					</div>
				</div>
			</div> -->

			<div class="form-row">
				<div class="col-md-4">
					<div class="form-group">
						<!-- input periode -->
						<label class="form-label">Tanggal Penggajian<font color="#FF0000">*</font></label>
						<input type="text" class="form-control date" name="periode_salary" id="periode_salary" placeholder="Tanggal Penggajian" required>
						<span id='pesan_periode_salary'></span>
					</div>
				</div>

				<div class="col-md-4">
					<div class="form-group">
						<!-- input periode -->
						<label class="form-label">Periode Cutoff from<font color="#FF0000">*</font></label>
						<input type="text" class="form-control date" name="absensi_from" id="absensi_from" placeholder="Periode absensi From" required>
						<span id='pesan_absensi_from'></span>
					</div>
				</div>

				<div class="col-md-4">
					<div class="form-group">
						<!-- input periode -->
						<label class="form-label">Periode Cutoff to<font color="#FF0000">*</font></label>
						<input type="text" class="form-control date" name="absensi_to" id="absensi_to" placeholder="Periode absensi To" required>
						<span id='pesan_absensi_to'></span>
					</div>
				</div>
			</div>

			<div class="form-row">
				<div class="col-md-4">
					<div class="form-group">
						<label class="form-label">Project<font color="#FF0000">*</font></label>
						<select class="form-control" data-live-search="true" name="project" id="project" data-plugin="xin_select" data-placeholder="Project" required>
							<option value="">Pilih Project</option>
							<?php foreach ($all_projects as $proj) { ?>
								<option value="<?php echo $proj->project_id; ?>"> <?php echo $proj->title; ?></option>
							<?php } ?>
						</select>
						<span id='pesan_project'></span>
					</div>
				</div>

				<div class="col-md-4">
					<div class="form-group">
						<label class="form-label">Entitas/Sub Project<font color="#FF0000">*</font></label>
						<select class="form-control" data-live-search="true" name="sub_project" id="sub_project" data-plugin="xin_select" data-placeholder="Sub-Project" required>
							<option value="">Pilih Entitas/Sub Project</option>
						</select>
						<span id='pesan_sub_project'></span>
					</div>
				</div>

				<div class="col-md-4">
					<div class="form-group">
						<!-- input periode -->
						<label class="form-label">Fee (dalam %)<font color="#FF0000">*</font></label>
						<input type="text" class="form-control" name="agency_fee" id="agency_fee" placeholder="Fee (dalam %)" required>
						<span id='pesan_agency_fee'></span>
					</div>
				</div>
			</div>

			<div class="form-row">
				<div class="col-md mb-12">
					<div class="form-group">
						<!-- button submit -->
						<button onclick="start_import_absensi()" type="button" id="button_submit" name="button_submit" class="btn btn-primary btn-block"><i class="fa fa-upload"></i> PROSES IMPORT</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- <?php //echo form_close(); 
			?> -->

<?php
}
?>

<!-- <div id="ms1" class="form-control"></div> -->
<!-- <div id="langOpt" class="form-control"></div> -->

<!-- <?php
		// echo '<pre>';
		// print_r($tabel_absensi);
		// echo '</pre>';
		?> -->
<div class="card <?php echo $get_animate; ?>">
	<div class="card-header with-elements"> <span class="card-header-title mr-2"><strong>LIST ABSENSI </strong> </span> </div>
	<div class="card-body">
		<div class="box-datatable table-responsive" id="btn-place">
			<table class="display dataTable table table-striped table-bordered" id="table_absensi" style="width:100%">
				<thead>
					<tr>
						<th>Aksi</th>
						<th>Status Absensi</th>
						<th>Project</th>
						<th>Tanggal Penggajian</th>
						<th>Periode Cutoff</th>
						<!-- <th>Sub Project</th> -->
						<th>MPP</th>
						<!-- <th>Fee</th> -->
						<th>Upload by</th>
						<!-- <th>Upload on</th> -->
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>

<!-- filepond js -->
<script src="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond/filepond.min.js"></script>
<script src="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js"></script>
<script src="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js"></script>
<script src="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js"></script>
<script src="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js"></script>
<script src="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.js"></script>
<script src="<?= base_url() ?>assets/assets_data_karyawan/libs/filepond-plugin-file-rename/filepond-plugin-file-rename.js"></script>

<script>
	//global variable
	var ms1;
	var langopt;
	var absensi_table;
	var invalid_absensi_table;
	var data_absensi_invalid;
	var array_data_import;
	var array_data_import_validasi;
	// var html_pesan_file;
	var jumlah_data_import;
	var jumlah_data_invalid;
	var array_data_header = [];
	var session_id = '<?php echo $session['employee_id']; ?>';
	var nip = '<?php echo $session['employee_id']; ?>';
	var lanjut_proses = null;
	var id_absensi_header = "";
	var array_data_detail = [];
	var jumlah_data_terbaca = 0;
	var jumlah_data_terhitung_kehadiran = 0;
	var jumlah_data_cek_nip = 0;
	var jumlah_data_cek_nip_valid = 0;
	var jumlah_data_cek_nip_invalid = 0;
	var jumlah_data_cek_nip_billing = 0;
	var jumlah_data_cek_nip_billing_valid = 0;
	var jumlah_data_cek_nip_billing_invalid = 0;
	var jumlah_data_cek_verifikasi = 0;
	var jumlah_data_cek_verifikasi_valid = 0;
	var jumlah_data_cek_verifikasi_valid_all = 0;
	var jumlah_data_cek_verifikasi_valid_rekening = 0;
	var jumlah_data_cek_verifikasi_valid_nama_absensi = 0;
	var jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = 0;
	var jumlah_data_cek_verifikasi_invalid = 0;
	var jumlah_data_cek_status_aktif = 0;
	var jumlah_data_cek_status_aktif_valid = 0;
	var jumlah_data_cek_status_aktif_invalid = 0;
	var jumlah_data_cek_status_aktif_ditemukan_tidak_yakin = 0;
	var jumlah_data_cek_status_aktif_tidak_ditemukan = 0;
	var jumlah_data_cek_status_aktif_gagal = 0;
	var jumlah_data_cek_kontrak = 0;
	var jumlah_data_cek_kontrak_aktif = 0;
	var jumlah_data_cek_kontrak_tidak_aktif = 0;
	var jumlah_data_cek_kontrak_ditemukan_blm_ttd = 0;
	var jumlah_data_cek_kontrak_ditemukan_expired = 0;
	var jumlah_data_cek_kontrak_tidak_ditemukan = 0;
	var jumlah_data_cek_bpjs = 0;
	var jumlah_data_cek_bpjs_ditemukan = 0;
	var jumlah_data_cek_bpjs_ditemukan_all = 0;
	var jumlah_data_cek_bpjs_ditemukan_ks = 0;
	var jumlah_data_cek_bpjs_ditemukan_tk = 0;
	var jumlah_data_cek_bpjs_tidak_ditemukan = 0;
	var jumlah_data_terhitung_saltab = 0;
	var jumlah_data_gagal_hitung_saltab = 0;
	//var myData = ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Philadelphia', 'Phoenix', 'San Antonio', 'San Diego', 'Dallas', 'San Jose', 'Jacksonville', "Algiers", "Annaba", "Azazga", "Batna City", "Blida", "Bordj", "Bordj Bou Arreridj", "Bougara", "Cheraga", "Chlef", "Constantine", "Djelfa", "Draria", "El Tarf", "Hussein Dey", "Illizi", "Jijel", "Kouba", "Laghouat", "Oran", "Ouargla", "Oued Smar", "Relizane", "Rouiba", "Saida", "Souk Ahras", "Tamanghasset", "Tiaret", "Tissemsilt", "Tizi", "Tizi Ouzou", "Tlemcen"];
	// var myData = JSON.parse('<?php //echo json_encode($tabel_absensi); 
								?>');
	var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>',
		csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

	var loading_image = "<?php echo base_url('assets/icon/loading_animation3.gif'); ?>";
	var loading_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
	loading_html_text = loading_html_text + '<img src="' + loading_image + '" alt="" width="100px">';
	loading_html_text = loading_html_text + '<h2>PROSES FILE EXCEL...</h2>';
	loading_html_text = loading_html_text + '</div>';

	var success_image = "<?php echo base_url('assets/icon/ceklis_hijau.png'); ?>";
	var success_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
	success_html_text = success_html_text + '<img src="' + success_image + '" alt="" width="100px">';
	success_html_text = success_html_text + '<h2 style="color: #00FFA3;">BERHASIL IMPORT DATA</h2>';
	success_html_text = success_html_text + '<span id="message_modal" style="color: #00FFA3;"></span>';
	success_html_text = success_html_text + '</div>';

	var loading_image = "<?php echo base_url('assets/icon/loading_animation3.gif'); ?>";
	var generating_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
	generating_html_text = generating_html_text + '<img src="' + loading_image + '" alt="" width="100px">';
	generating_html_text = generating_html_text + '<h2>GENERATING FILE...</h2>';
	generating_html_text = generating_html_text + '</div>';

	var failed = "<?php echo base_url('assets/icon/silang_merah.png'); ?>";
	var failed_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
	failed_html_text = failed_html_text + '<img src="' + failed + '" alt="" width="100px">';
	failed_html_text = failed_html_text + '<h2 style="color: #ca1710;">GAGAL IMPORT DATA</h2>';
	failed_html_text = failed_html_text + '<h2 id="message_modal" style="color: #ca1710;"></h2>';
	failed_html_text = failed_html_text + '<iframe class="col-12" id="message_modal2"></iframe>';
	failed_html_text = failed_html_text + '</div>';

	var success_image = "<?php echo base_url('assets/icon/ceklis_hijau.png'); ?>";
	var success_delete_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
	success_delete_html_text = success_delete_html_text + '<img src="' + success_image + '" alt="" width="100px">';
	success_delete_html_text = success_delete_html_text + '<h2 style="color: #00FFA3;">BERHASIL HAPUS DATA</h2>';
	success_delete_html_text = success_delete_html_text + '</div>';

	var success_image = "<?php echo base_url('assets/icon/ceklis_hijau.png'); ?>";
	var success_generating_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
	success_generating_html_text = success_generating_html_text + '<img src="' + success_image + '" alt="" width="100px">';
	success_generating_html_text = success_generating_html_text + '<h2 style="color: #00FFA3;">BERHASIL GENERATE FILE</h2>';
	success_generating_html_text = success_generating_html_text + '</div>';

	FilePond.registerPlugin(
		FilePondPluginFileEncode,
		FilePondPluginFileValidateType,
		FilePondPluginFileValidateSize,
		FilePondPluginFileRename,
		// FilePondPluginImageEdit,
		FilePondPluginImageExifOrientation,
		FilePondPluginImagePreview
	);

	//create object filepond untuk file bupot
	var pond_absensi = FilePond.create(document.querySelector('input[id="file_excel"]'), {
		labelIdle: 'Drag & Drop file Absensi atau klik <span class="filepond--label-action">Browse</span>',
		labelFileTypeNotAllowed: 'Format tidak sesuai',
		// allowMultiple: 1,
		// maxParallelUploads: 10,
		fileValidateTypeLabelExpectedTypes: 'Format hanya xlsx',
		imagePreviewHeight: 170,
		maxFileSize: "64MB",
		// acceptedFileTypes: ['*'],
		imageCropAspectRatio: "1:1",
		imageResizeTargetWidth: 200,
		imageResizeTargetHeight: 200,
		// fileRenameFunction: (file) => {
		//   return `bupot${file.extension}`;
		// }
	});

	$(document).ready(function() {
		// baseURL variable
		var baseURL = "<?php echo base_url(); ?>";


		$('[data-plugin="xin_select"]').select2($(this).attr('data-options'));
		$('[data-plugin="xin_select"]').select2({
			width: '100%'
		});

		// array_data_header.nip = nip;
		// array_data_header.project = project;
		// array_data_header.project_name = project_name;
		// array_data_header.sub_project = sub_project;
		// array_data_header.sub_project_name = sub_project_name;
		// array_data_header.periode_salary = periode_salary;
		// array_data_header.absensi_from = absensi_from;
		// array_data_header.absensi_to = absensi_to;
		// array_data_header.fee = agency_fee;

		//append nip dan identifier ke objek filepond file absensi
		pond_absensi.setOptions({
			server: {
				process: {
					url: '<?php echo base_url() ?>admin/Saltab/upload_dokumen',
					method: 'POST',
					ondata: (formData) => {
						formData.append('project', array_data_header.project);
						formData.append('sub_project', array_data_header.sub_project);
						formData.append('periode_salary', array_data_header.periode_salary);
						formData.append('identifier', 'absensi');
						formData.append([csrfName], csrfHash);
						return formData;
					},
					onload: (res) => {
						// select the right value in the response here and return
						// return res;
						var serverResponse = jQuery.parseJSON(res);

						$('.info-modal-absensi').html("");
						$('.step-modal-absensi').html("");
						$('.step-detail-modal-absensi').html("");

						//display file
						if ((serverResponse['0']['link_file'] == null) || (serverResponse['0']['link_file'] == "")) {
							//do nothing
						} else {
							$('#link_file_excel').val(serverResponse['0']['link_file']);
							$('#tipe_file_excel').val(serverResponse['0']['type_file']);

							// alert("link file excel: " + serverResponse['0']['link_file']);
							// alert("tipe file excel: " + serverResponse['0']['type_file']);
							// alert("Start proses import");

							//start proses import
							save_import();
							// save_absensi();

							// alert($('#link_file_excel').val());

							// pond_file_ktp_modal.removeFile();

							// $('#button_save_absensi').attr("hidden", true);
						}
					}
				}
			}
		});

		// Project Change - Sub Project (on Change)
		$('#project').change(function() {
			var project = $(this).val();

			// AJAX request
			$.ajax({
				url: '<?= base_url() ?>registrasi/getSubByProject/',
				method: 'post',
				data: {
					[csrfName]: csrfHash,
					project: project
				},
				dataType: 'json',
				success: function(response) {
					//csrfName = data.csrfName;
					//csrfHash = data.csrfHash;
					// Remove options 
					$('#sub_project').find('option').not(':first').remove();

					// Add options
					$(response).each(function(index, data) {
						$('#sub_project').append('<option value="' + data['secid'] + '">' + data['sub_project_name'] + '</option>');
					}).show();
				},
				error: function(xhr, ajaxOptions, thrownError) {
					alert("Status :" + xhr.status);
					alert("responseText :" + xhr.responseText);
				},
			});
		});

		absensi_table = $('#table_absensi').DataTable({
			//"bDestroy": true,
			'processing': true,
			'serverSide': true,
			//'stateSave': true,
			'bFilter': true,
			'serverMethod': 'post',
			//'dom': 'plBfrtip',
			'dom': 'lBfrtip',
			"buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
			//'columnDefs': [{
			//  targets: 11,
			//  type: 'date-eu'
			//}],
			'order': [
				[2, 'desc']
			],
			'ajax': {
				'url': '<?= base_url() ?>admin/Saltab/list_batch_absensi',
				data: {
					[csrfName]: csrfHash,
					session_id: session_id,
					// nip: nip,
					// contract_id: contract_id,
					//idsession: idsession,
					// emp_id: emp_id
					//base_url_catat: base_url_catat
				},
				error: function(xhr, ajaxOptions, thrownError) {
					alert("Status :" + xhr.status);
					alert("responseText :" + xhr.responseText);
				},
			},
			'columns': [{
					data: 'aksi',
					"orderable": false
				},
				{
					data: 'saltab',
					"orderable": false,
					//searchable: true
				},
				{
					data: 'project_name',
					//"orderable": false
				},
				{
					data: 'periode_salary',
					// "orderable": false,
					//searchable: true
				},
				{
					data: 'saltab_from',
					// "orderable": false,
					//searchable: true
				},
				// {
				// 	data: 'sub_project_name',
				// 	//"orderable": false,
				// },
				{
					data: 'mpp',
					// "orderable": false,
				},
				// {
				// 	data: 'fee',
				// 	// "orderable": false,
				// },
				{
					data: 'upload_by_name',
					//"orderable": false,
				},
				// {
				// 	data: 'upload_on',
				// 	//"orderable": false,
				// },
			]
		});

	});

	//-----delete batch absensi-----
	function deleteBatchAbsensi(id) {
		// alert("masuk fungsi delete absensi. id: " + id);
		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Importexcel/delete_batch_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id: id
			},
			success: function(response) {
				alert("Berhasil Delete Batch Absensi");
				absensi_table.ajax.reload(null, false);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				alert("Gagal Delete Batch Absensi. Status : " + xhr.status);
				alert("responseText :" + xhr.responseText);
			},
		});
		// alert("Beres Ajax. id: " + id);
	}

	//-----lihat batch absensi-----
	function lihatBatchAbsensi(id) {
		// alert("Under Construction. Masuk fungsi lihat. id: " + id);
		window.open('<?= base_url() ?>admin/Saltab/view_batch_absensi/' + id, "_blank");
	}

	//-----lihat absensi temporary-----
	function lihat_absensi_temp(id) {
		alert("Under Construction. Masuk fungsi lihat absensi temp. id: " + id);
		// window.open('<?= base_url() ?>admin/Importexcel/view_batch_absensi/' + id, "_self");
	}

	//-----download batch absensi-----
	function downloadBatchAbsensi(id) {
		alert("Under Construction. Masuk fungsi download. id: " + id);
		// window.open('<?= base_url() ?>admin/Importexcel/downloadDetailabsensi/' + id, "_self");
	}
</script>

<!-- SHOW MODAL import absensi -->
<script>
	function start_import_absensi() {
		// alert("start import");
		$('.detail-info-modal-absensi').html("");

		//judul modal
		$('.judulModalAbsensi').html("Import Data absensi");

		$('#list_data_invalid').attr("hidden", true);

		//ambil value
		// var nip = $('#nip').val();
		var project = $('#project').val();
		var project_name = $("#project option:selected").text();
		project_name = project_name.trim();
		var sub_project = $('#sub_project').val();
		var sub_project_name = $("#sub_project option:selected").text();
		sub_project_name = sub_project_name.trim();
		var periode_salary = $('#periode_salary').val();
		var absensi_from = $('#absensi_from').val();
		var absensi_to = $('#absensi_to').val();
		var agency_fee = $('#agency_fee').val();

		array_data_header.nip = nip;
		array_data_header.project = project;
		array_data_header.project_name = project_name;
		array_data_header.sub_project = sub_project;
		array_data_header.sub_project_name = sub_project_name;
		array_data_header.periode_salary = periode_salary;
		array_data_header.absensi_from = absensi_from;
		array_data_header.absensi_to = absensi_to;
		array_data_header.fee = agency_fee;

		//debugging
		// alert(array_data_header.project_name);
		// alert(array_data_header.sub_project_name);
		// alert(array_data_header.periode_salary);
		// alert(array_data_header.absensi_from);
		// alert(array_data_header.absensi_to);

		//inisialisasi pesan
		$('#pesan_project').html("");
		$('#pesan_sub_project').html("");
		$('#pesan_periode_salary').html("");
		$('#pesan_absensi_from').html("");
		$('#pesan_absensi_to').html("");
		$('#pesan_agency_fee').html("");

		//inisialisasi section informasi
		$('.info-modal-absensi').html("");
		$('.step-modal-absensi').html("");
		$('.step-detail-modal-absensi').html("");

		//-------cek apakah ada yang tidak diisi-------
		var pesan_project = "";
		var pesan_sub_project = "";
		var pesan_periode_salary = "";
		var pesan_absensi_from = "";
		var pesan_absensi_to = "";
		var pesan_agency_fee = "";
		if ((absensi_to == "") || (absensi_to == null)) {
			pesan_absensi_to = "<small style='color:#FF0000;'>Periode absensi to tidak boleh kosong</small>";
			// $('#absensi_to').focus();
		}
		if ((absensi_from == "") || (absensi_from == null)) {
			pesan_absensi_from = "<small style='color:#FF0000;'>Periode absensi from tidak boleh kosong</small>";
			// $('#absensi_from').focus();
		}
		if ((periode_salary == "") || (periode_salary == null)) {
			pesan_periode_salary = "<small style='color:#FF0000;'>Periode penggajian tidak boleh kosong</small>";
			// $('#periode_salary').focus();
		}
		if ((agency_fee == "") || (agency_fee == null)) {
			pesan_agency_fee = "<small style='color:#FF0000;'>Agency fee tidak boleh kosong</small>";
			// $('#project').focus();
		}
		if ((sub_project == "") || (sub_project == null)) {
			pesan_sub_project = "<small style='color:#FF0000;'>Sub Project tidak boleh kosong</small>";
			// $('#project').focus();
		}
		if ((project == "") || (project == null)) {
			pesan_project = "<small style='color:#FF0000;'>Project tidak boleh kosong</small>";
			// $('#project').focus();
		}
		$('#pesan_project').html(pesan_project);
		$('#pesan_sub_project').html(pesan_sub_project);
		$('#pesan_periode_salary').html(pesan_periode_salary);
		$('#pesan_absensi_from').html(pesan_absensi_from);
		$('#pesan_absensi_to').html(pesan_absensi_to);
		$('#pesan_agency_fee').html(pesan_agency_fee);

		//-------action-------
		if (
			(pesan_project != "") || (pesan_sub_project != "") || (pesan_periode_salary != "") || (pesan_absensi_from != "") ||
			(pesan_absensi_to != "") || (pesan_agency_fee != "")
		) { //kalau ada input kosong 
			// alert("Tidak boleh ada input kosong");
		} else {
			$('#project_table').html(project_name);
			$('#sub_project_table').html(sub_project_name);
			$('#agency_fee_table').html(agency_fee + " %");
			$('#periode_penggajian_table').html(periode_salary);
			$('#periode_absensi_table').html(absensi_from + " s/d " + absensi_to);

			$('.info-modal-absensi').attr("hidden", true);
			$('.isi-modal-absensi').attr("hidden", false);
			$('#button_save_absensi').attr("hidden", true);
			$('#importAbsensiModal').appendTo("body").modal('show');
		}
	}
</script>

<!-- SAVE IMPORT -->
<script>
	function save_import() {
		// $('#button_save_absensi').attr("hidden", true);

		var link_file_excel = $('#link_file_excel').val();
		var tipe_file_excel = $('#tipe_file_excel').val();
		var periode_salary = $('#periode_salary').val();
		var absensi_from = $('#absensi_from').val();
		var absensi_to = $('#absensi_to').val();
		var project = $('#project').val();
		var sub_project = $('#sub_project').val();
		var fee = $('#agency_fee').val();
		id_absensi_header = "";

		// alert("save import");

		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/save_absensi_temp/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				nip: nip,
				link_file_excel: link_file_excel,
				tipe_file_excel: tipe_file_excel,
				periode_salary: periode_salary,
				absensi_from: absensi_from,
				absensi_to: absensi_to,
				project: project,
				sub_project: sub_project,
				fee: fee,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Saving data...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				// $('.info-modal-absensi').html(loading_html_text);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				if (res['status'] == "1") {
					id_absensi_header = res['id_absensi_header'];
					jumlah_data_terbaca = res['jumlah_data'];

					var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
					$('.info-modal-absensi').html(html_pesan_file);

					html_pesan_file = "----------------------------------------------";
					html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Berhasil Saving data</span></strong>";
					$('.step-modal-absensi').html(html_pesan_file);
					// $('.step-modal-absensi').append("<br><span style='color:blue;'>" + res['message'] + "</span>");

					$('#button_save_absensi').attr("hidden", false);

					//reset variable untuk import berikutnya
					pond_absensi.removeFile();
					$('#link_file_excel').val("");
					$('#tipe_file_excel').val("");
					$('#periode_salary').val("");
					$('#absensi_from').val("");
					$('#absensi_to').val("");
					$('#project').val("").change();
					$('#sub_project').val("").change();
					$('#agency_fee').val("");

					array_data_detail = res['array_data'];
					hitung_rekap(id_absensi_header);
				} else {
					var html_pesan_file = "<strong><span style='color:red;'>1. Saving data absensi </span><img src='" + failed + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
					$('.info-modal-absensi').html(html_pesan_file);

					html_pesan_file = "----------------------------------------------";
					html_pesan_file = html_pesan_file + "</br><strong><img src='" + failed + "' alt='' width='30px'><span style='color:red;'> " + res['message'] + "</span></strong>";
					$('.step-modal-absensi').html(html_pesan_file);
					// $('#message_modal').html(res['message']);
				}
				absensi_table.ajax.reload(null, false);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});
	}
</script>

<!-- UPDATE STATUS BATCH ABSENSI -->
<script>
	function update_status_batch_absensi(id_absensi_header, status_batch, catatan_status_batch, hitung_saltab = false) {
		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/update_status_batch_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_batch: status_batch,
				catatan_status_batch: catatan_status_batch,
				hitung_saltab: hitung_saltab,
			},
			beforeSend: function() {
				console.log(id_absensi_header);
				console.log(status_batch);
				console.log(catatan_status_batch);
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				console.log(res);

				absensi_table.ajax.reload(null, false);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal update status batch. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// cek_nip_billing(array_data_detail);
	}
</script>

<!-- GET ALL DATA DETAIL ABSENSI -->
<script>
	function hitung_rekap(id_absensi_header, lanjut = null) {
		// lanjut_proses = lanjut;
		if (lanjut) {
			jumlah_data_terbaca = "-";
		}
		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 0,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Hitung Rekap Kehadiran...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				array_data_detail = res;

				if (lanjut_proses) {
					jumlah_data_terbaca = array_data_detail.length;
				}

				// console.log(array_data_detail);
				action_hitung_rekap(array_data_detail, id_absensi_header);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// cek_nip_billing(array_data_detail);
	}
</script>

<!-- ACTION HITUNG REKAP KEHADIRAN -->
<script>
	async function action_hitung_rekap(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/hitung_rekap_absensi/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						id_absensi_header: id_absensi_header,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Hitung Rekap Kehadiran...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Hitung Rekap Kehadiran a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);
						console.log(res);
						absensi_table.ajax.reload(null, false);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		jumlah_data_terhitung_kehadiran = data_checked;

		var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
		$('.info-modal-absensi').html(html_pesan_file);

		html_pesan_file = "----------------------------------------------";
		html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Hitung Rekap Kehadiran</span></strong>";
		$('.step-modal-absensi').html(html_pesan_file);

		html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
		$('.step-detail-modal-absensi').html(html_pesan_file);

		update_status_batch_absensi(id_absensi_header, 1, "Sudah hitung kehadiran");

		absensi_table.ajax.reload(null, false);
		cek_nip(id_absensi_header);
	}
</script>

<!-- GET ALL DATA DETAIL ABSENSI -->
<script>
	function cek_nip(id_absensi_header, lanjut = null) {
		if (lanjut) {
			jumlah_data_terbaca = "-";
			jumlah_data_terhitung_kehadiran = "-";
			jumlah_data_cek_nip_valid = 0;
			jumlah_data_cek_nip_invalid = 0;
		} else {
			jumlah_data_cek_nip_valid = 0;
			jumlah_data_cek_nip_invalid = 0;
		}
		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 1,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				// html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + data_checked + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek NIP...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				array_data_detail = res;
				// console.log(array_data_detail);
				action_cek_nip(array_data_detail, id_absensi_header);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// cek_nip_billing(array_data_detail);
	}
</script>

<!-- CEK NIP -->
<script>
	async function action_cek_nip(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;
		var data_valid = 0;
		var data_invalid = 0;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/cek_nip/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						id_absensi_header: id_absensi_header,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						// html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + data_checked + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + data_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + data_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek NIP...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Cek NIP a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);

						if (res['status'] == "1") {
							data_valid++;
						} else {
							data_invalid++;
						}
						console.log(res);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		jumlah_data_cek_nip = data_checked;
		jumlah_data_cek_nip_valid = data_valid;
		jumlah_data_cek_nip_invalid = data_invalid;

		if (jumlah_data_cek_nip_invalid > 0) {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + failed + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + failed + "' alt='' width='30px'><span style='color:red;'> Selesai Cek NIP. Ada NIP yang tidak ditemukan.</br>Tidak dapat meanjutkan ke proses berikutnya.</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 1, "Sudah hitung kehadiran");
		} else {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Cek NIP</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 2, "Sudah cek NIP");

			cek_nip_billing(id_absensi_header);
		}
	}
</script>

<!-- GET ALL DATA DETAIL ABSENSI -->
<script>
	function cek_nip_billing(id_absensi_header, lanjut = null) {
		if (lanjut) {
			jumlah_data_terbaca = "-";
			jumlah_data_terhitung_kehadiran = "-";
			jumlah_data_cek_nip = "-";
			jumlah_data_cek_nip_valid = "-";
			jumlah_data_cek_nip_invalid = "-";
			jumlah_data_cek_nip_billing_valid = 0;
			jumlah_data_cek_nip_billing_invalid = 0;
		} else {
			jumlah_data_cek_nip_billing_valid = 0;
			jumlah_data_cek_nip_billing_invalid = 0;
		}

		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 2,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek NIP Billing...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				array_data_detail = res;
				// console.log(array_data_detail);
				action_cek_nip_billing(array_data_detail, id_absensi_header);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// cek_nip_billing(array_data_detail);
	}
</script>

<!-- CEK NIP BILLING -->
<script>
	async function action_cek_nip_billing(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;
		var data_valid = 0;
		var data_invalid = 0;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/cek_nip_billing/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						id_absensi_header: id_absensi_header,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + data_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + data_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek NIP Billing...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Cek NIP Billing a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);

						if (res['status'] == "1") {
							data_valid++;
						} else {
							data_invalid++;
						}
						console.log(res);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		jumlah_data_cek_nip_billing = data_checked;
		jumlah_data_cek_nip_billing_valid = data_valid;
		jumlah_data_cek_nip_billing_invalid = data_invalid;

		if (jumlah_data_cek_nip_billing_invalid > 0) {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + failed + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + failed + "' alt='' width='30px'><span style='color:red;'> Selesai Cek NIP Billing. Ada NIP Billing yang tidak ditemukan.</br>Tidak dapat meanjutkan ke proses berikutnya.</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 2, "Sudah cek NIP");
		} else {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Cek NIP Billing</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 3, "Sudah cek NIP Billing");

			cek_verifikasi(id_absensi_header);
		}
	}
</script>

<!-- GET DATA CEK STATUS VERIFIKASI -->
<script>
	function cek_verifikasi(id_absensi_header, lanjut = null) {
		if (lanjut) {
			jumlah_data_terbaca = "-";
			jumlah_data_terhitung_kehadiran = "-";
			jumlah_data_cek_nip = "-";
			jumlah_data_cek_nip_valid = "-";
			jumlah_data_cek_nip_invalid = "-";
			jumlah_data_cek_nip_billing_valid = "-";
			jumlah_data_cek_nip_billing_invalid = "-";
			jumlah_data_cek_verifikasi = 0;
			jumlah_data_cek_verifikasi_valid = 0;
			jumlah_data_cek_verifikasi_invalid = 0;
			jumlah_data_cek_verifikasi_valid_all = 0;
			jumlah_data_cek_verifikasi_valid_rekening = 0;
			jumlah_data_cek_verifikasi_valid_nama_absensi = 0;
			jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = 0;
		} else {
			jumlah_data_cek_verifikasi = 0;
			jumlah_data_cek_verifikasi_valid = 0;
			jumlah_data_cek_verifikasi_invalid = 0;
			jumlah_data_cek_verifikasi_valid_all = 0;
			jumlah_data_cek_verifikasi_valid_rekening = 0;
			jumlah_data_cek_verifikasi_valid_nama_absensi = 0;
			jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = 0;
		}

		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 3,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Verifikasi KTP dan Rekening...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				array_data_detail = res;
				// console.log(array_data_detail);
				action_cek_verifikasi(array_data_detail, id_absensi_header);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// cek_nip_billing(array_data_detail);
	}
</script>

<!-- ACTION CEK STATUS VERIFIKASI -->
<script>
	async function action_cek_verifikasi(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;
		var data_valid = 0;
		var data_valid_all = 0;
		var data_valid_rekening = 0;
		var data_valid_nama_absensi = 0;
		var data_valid_rekening_nama_absensi = 0;
		var data_invalid = 0;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/cek_verifikasi/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						nip: item.nip,
						fullname: item.fullname,
						id_absensi_header: id_absensi_header,
						// verification_id: item.verification_id,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + data_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + data_valid_all + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + data_valid_rekening + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + data_valid_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + data_valid_rekening_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + data_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Verifikasi KTP dan Rekening...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Cek Verifikasi KTP dan Rekening a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);

						if (res['status'] == "5") {
							data_invalid++;
						} else if (res['status'] == "1") {
							data_valid++;
							data_valid_all++;
						} else if (res['status'] == "2") {
							data_valid++;
							data_valid_rekening++;
						} else if (res['status'] == "3") {
							data_valid++;
							data_valid_nama_absensi++;
						} else if (res['status'] == "4") {
							data_valid++;
							data_valid_rekening_nama_absensi++;
						} else {
							data_invalid++;
						}
						console.log(res);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		jumlah_data_cek_verifikasi = data_checked;
		jumlah_data_cek_verifikasi_valid = data_valid;
		jumlah_data_cek_verifikasi_valid_all = data_valid_all;
		jumlah_data_cek_verifikasi_valid_rekening = data_valid_rekening;
		jumlah_data_cek_verifikasi_valid_nama_absensi = data_valid_nama_absensi;
		jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = data_valid_rekening_nama_absensi;
		jumlah_data_cek_verifikasi_invalid = data_invalid;

		if (jumlah_data_cek_verifikasi_invalid > 0) {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + failed + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek Verifikasi KTP dan Rekening: " + jumlah_data_cek_verifikasi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + failed + "' alt='' width='30px'><span style='color:red;'> Selesai Cek Verifikasi KTP dan Rekening. Ada Data Invalid.</br>Tidak dapat meanjutkan ke proses berikutnya.</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 3, "Sudah cek NIP Billing");
		} else {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek Verifikasi KTP dan Rekening: " + jumlah_data_cek_verifikasi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Cek Verifikasi KTP dan Rekening</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 4, "Sudah cek Verifikasi KTP dan Rekening");

			cek_status_aktif_rekening(id_absensi_header);
		}
	}
</script>

<!-- GET DATA CEK STATUS AKTIF REKENING -->
<script>
	function cek_status_aktif_rekening(id_absensi_header, lanjut = null) {
		if (lanjut) {
			jumlah_data_terbaca = "-";
			jumlah_data_terhitung_kehadiran = "-";
			jumlah_data_cek_nip = "-";
			jumlah_data_cek_nip_valid = "-";
			jumlah_data_cek_nip_invalid = "-";
			jumlah_data_cek_nip_billing_valid = "-";
			jumlah_data_cek_nip_billing_invalid = "-";
			jumlah_data_cek_verifikasi = "-";
			jumlah_data_cek_verifikasi_valid = "-";
			jumlah_data_cek_verifikasi_invalid = "-";
			jumlah_data_cek_verifikasi_valid_all = "-";
			jumlah_data_cek_verifikasi_valid_rekening = "-";
			jumlah_data_cek_verifikasi_valid_nama_absensi = "-";
			jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = "-";
			jumlah_data_cek_status_aktif = 0;
			jumlah_data_cek_status_aktif_valid = 0;
			jumlah_data_cek_status_aktif_invalid = 0;
			jumlah_data_cek_status_aktif_ditemukan_tidak_yakin = 0;
			jumlah_data_cek_status_aktif_tidak_ditemukan = 0;
			jumlah_data_cek_status_aktif_gagal = 0;
		} else {
			jumlah_data_cek_status_aktif = 0;
			jumlah_data_cek_status_aktif_valid = 0;
			jumlah_data_cek_status_aktif_invalid = 0;
			jumlah_data_cek_status_aktif_ditemukan_tidak_yakin = 0;
			jumlah_data_cek_status_aktif_tidak_ditemukan = 0;
			jumlah_data_cek_status_aktif_gagal = 0;
		}

		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 4,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Status Aktif Rekening...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				array_data_detail = res;
				// console.log(array_data_detail);
				action_cek_status_aktif_rekening(array_data_detail, id_absensi_header);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// action_cek_status_aktif_rekening(array_data_detail);
	}
</script>

<!-- ACTION CEK STATUS AKTIF REKENING -->
<script>
	async function action_cek_status_aktif_rekening(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;
		var data_valid = 0;
		var data_invalid = 0;
		var data_invalid_ditemukan_tidak_yakin = 0;
		var data_invalid_tidak_ditemukan = 0;
		var data_invalid_gagal = 0;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/cek_rekening_absensi_via_API/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						nomor_rekening: item.nomor_rek_employee,
						kode_bank: item.kode_verifikasi_bank_employee,
						pemilik_rekening: item.pemilik_rek_employee,
						id_absensi_header: id_absensi_header,
						// verification_id: item.verification_id,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + data_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + data_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + data_invalid_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + data_invalid_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + data_invalid_gagal + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Status Aktif Rekening...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Cek Status Aktif Rekening a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);

						if (res['status'] == "1") {
							data_valid++;
						} else if (res['status'] == "2") {
							data_invalid++;
							data_invalid_tidak_ditemukan++;
						} else if (res['status'] == "3") {
							data_invalid++;
							data_invalid_ditemukan_tidak_yakin++;
						} else if (res['status'] == "4") {
							data_invalid++;
							data_invalid_gagal++;
						} else {
							data_invalid++;
							data_invalid_gagal++;
						}
						console.log(res);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		jumlah_data_cek_status_aktif = data_checked;
		jumlah_data_cek_status_aktif_valid = data_valid;
		jumlah_data_cek_status_aktif_invalid = data_invalid;
		jumlah_data_cek_status_aktif_ditemukan_tidak_yakin = data_invalid_ditemukan_tidak_yakin;
		jumlah_data_cek_status_aktif_tidak_ditemukan = data_invalid_tidak_ditemukan;
		jumlah_data_cek_status_aktif_gagal = data_invalid_gagal;

		var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
		$('.info-modal-absensi').html(html_pesan_file);

		html_pesan_file = "----------------------------------------------";
		html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Cek Status Aktif Rekening</span></strong>";
		$('.step-modal-absensi').html(html_pesan_file);

		html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
		$('.step-detail-modal-absensi').html(html_pesan_file);

		update_status_batch_absensi(id_absensi_header, 5, "Sudah Cek Status Aktif Rekening");

		cek_kontrak_karyawan(id_absensi_header);
	}
</script>

<!-- GET DATA CEK KONTRAK KARYAWAN -->
<script>
	function cek_kontrak_karyawan(id_absensi_header, lanjut = null) {
		if (lanjut) {
			jumlah_data_terbaca = "-";
			jumlah_data_terhitung_kehadiran = "-";
			jumlah_data_cek_nip = "-";
			jumlah_data_cek_nip_valid = "-";
			jumlah_data_cek_nip_invalid = "-";
			jumlah_data_cek_nip_billing_valid = "-";
			jumlah_data_cek_nip_billing_invalid = "-";
			jumlah_data_cek_verifikasi = "-";
			jumlah_data_cek_verifikasi_valid = "-";
			jumlah_data_cek_verifikasi_invalid = "-";
			jumlah_data_cek_verifikasi_valid_all = "-";
			jumlah_data_cek_verifikasi_valid_rekening = "-";
			jumlah_data_cek_verifikasi_valid_nama_absensi = "-";
			jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = "-";
			jumlah_data_cek_status_aktif = "-";
			jumlah_data_cek_status_aktif_valid = "-";
			jumlah_data_cek_status_aktif_invalid = "-";
			jumlah_data_cek_status_aktif_ditemukan_tidak_yakin = "-";
			jumlah_data_cek_status_aktif_tidak_ditemukan = "-";
			jumlah_data_cek_status_aktif_gagal = "-";
			jumlah_data_cek_kontrak = 0;
			jumlah_data_cek_kontrak_aktif = 0;
			jumlah_data_cek_kontrak_tidak_aktif = 0;
			jumlah_data_cek_kontrak_ditemukan_blm_ttd = 0;
			jumlah_data_cek_kontrak_ditemukan_expired = 0;
			jumlah_data_cek_kontrak_tidak_ditemukan = 0;
		} else {
			jumlah_data_cek_kontrak = 0;
			jumlah_data_cek_kontrak_aktif = 0;
			jumlah_data_cek_kontrak_tidak_aktif = 0;
			jumlah_data_cek_kontrak_ditemukan_blm_ttd = 0;
			jumlah_data_cek_kontrak_ditemukan_expired = 0;
			jumlah_data_cek_kontrak_tidak_ditemukan = 0;
		}

		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 5,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Kontrak Karyawan...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				array_data_detail = res;
				// console.log(array_data_detail);
				action_cek_kontrak_karyawan(array_data_detail, id_absensi_header);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// action_cek_status_aktif_rekening(array_data_detail);
	}
</script>

<!-- ACTION CEK KONTRAK KARYAWAN -->
<script>
	async function action_cek_kontrak_karyawan(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;
		var data_valid = 0;
		var data_invalid = 0;
		var data_invalid_ditemukan_blm_ttd = 0;
		var data_invalid_ditemukan_expired = 0;
		var data_invalid_tidak_ditemukan = 0;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/cek_kontrak_absensi/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						nip: item.nip,
						fullname: item.fullname,
						id_absensi_header: id_absensi_header,
						// verification_id: item.verification_id,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + data_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + data_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + data_invalid_ditemukan_blm_ttd + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + data_invalid_ditemukan_expired + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + data_invalid_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Kontrak Karyawan...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Cek Kontrak Karyawan a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);

						if (res['status'] == "1") {
							data_valid++;
						} else if (res['status'] == "2") {
							data_invalid++;
							data_invalid_ditemukan_blm_ttd++;
						} else if (res['status'] == "3") {
							data_invalid++;
							data_invalid_ditemukan_expired++;
						} else if (res['status'] == "4") {
							data_invalid++;
							data_invalid_tidak_ditemukan++;
						} else {
							data_invalid++;
							data_invalid_tidak_ditemukan++;
						}
						console.log(res);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		jumlah_data_cek_kontrak = data_checked;
		jumlah_data_cek_kontrak_aktif = data_valid;
		jumlah_data_cek_kontrak_tidak_aktif = data_invalid;
		jumlah_data_cek_kontrak_ditemukan_blm_ttd = data_invalid_ditemukan_blm_ttd;
		jumlah_data_cek_kontrak_ditemukan_expired = data_invalid_ditemukan_expired;
		jumlah_data_cek_kontrak_tidak_ditemukan = data_invalid_tidak_ditemukan;

		if (jumlah_data_cek_kontrak_tidak_aktif > 0) {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + failed + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + failed + "' alt='' width='30px'><span style='color:red;'> Selesai Cek Kontrak Karyawan. Ada Data Invalid.</br>Tidak dapat meanjutkan ke proses berikutnya.</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 5, "Sudah Cek Status Aktif Rekening");
		} else {
			var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
			html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span></strong>";
			html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
			$('.info-modal-absensi').html(html_pesan_file);

			html_pesan_file = "----------------------------------------------";
			html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Cek Kontrak Karyawan</span></strong>";
			$('.step-modal-absensi').html(html_pesan_file);

			html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
			$('.step-detail-modal-absensi').html(html_pesan_file);

			update_status_batch_absensi(id_absensi_header, 6, "Sudah Cek Kontrak");

			cek_status_bpjs(id_absensi_header);
		}
	}
</script>

<!-- GET DATA CEK STATUS BPJS -->
<script>
	function cek_status_bpjs(id_absensi_header, lanjut = null) {
		if (lanjut) {
			jumlah_data_terbaca = "-";
			jumlah_data_terhitung_kehadiran = "-";
			jumlah_data_cek_nip = "-";
			jumlah_data_cek_nip_valid = "-";
			jumlah_data_cek_nip_invalid = "-";
			jumlah_data_cek_nip_billing_valid = "-";
			jumlah_data_cek_nip_billing_invalid = "-";
			jumlah_data_cek_verifikasi = "-";
			jumlah_data_cek_verifikasi_valid = "-";
			jumlah_data_cek_verifikasi_invalid = "-";
			jumlah_data_cek_verifikasi_valid_all = "-";
			jumlah_data_cek_verifikasi_valid_rekening = "-";
			jumlah_data_cek_verifikasi_valid_nama_absensi = "-";
			jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = "-";
			jumlah_data_cek_status_aktif = "-";
			jumlah_data_cek_status_aktif_valid = "-";
			jumlah_data_cek_status_aktif_invalid = "-";
			jumlah_data_cek_status_aktif_ditemukan_tidak_yakin = "-";
			jumlah_data_cek_status_aktif_tidak_ditemukan = "-";
			jumlah_data_cek_status_aktif_gagal = "-";
			jumlah_data_cek_kontrak = "-";
			jumlah_data_cek_kontrak_aktif = "-";
			jumlah_data_cek_kontrak_tidak_aktif = "-";
			jumlah_data_cek_kontrak_ditemukan_blm_ttd = "-";
			jumlah_data_cek_kontrak_ditemukan_expired = "-";
			jumlah_data_cek_kontrak_tidak_ditemukan = "-";
			jumlah_data_cek_bpjs = 0;
			jumlah_data_cek_bpjs_ditemukan = 0;
			jumlah_data_cek_bpjs_ditemukan_all = 0;
			jumlah_data_cek_bpjs_ditemukan_ks = 0;
			jumlah_data_cek_bpjs_ditemukan_tk = 0;
			jumlah_data_cek_bpjs_tidak_ditemukan = 0;
		} else {
			jumlah_data_cek_bpjs = 0;
			jumlah_data_cek_bpjs_ditemukan = 0;
			jumlah_data_cek_bpjs_ditemukan_all = 0;
			jumlah_data_cek_bpjs_ditemukan_ks = 0;
			jumlah_data_cek_bpjs_ditemukan_tk = 0;
			jumlah_data_cek_bpjs_tidak_ditemukan = 0;
		}

		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 6,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan: " + jumlah_data_cek_bpjs_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan All: " + jumlah_data_cek_bpjs_ditemukan_all + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Kesehatan): " + jumlah_data_cek_bpjs_ditemukan_ks + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Ketenagakerjaan): " + jumlah_data_cek_bpjs_ditemukan_tk + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah BPJS Tidak Ditemukan: " + jumlah_data_cek_bpjs_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Status BPJS Karyawan...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				array_data_detail = res;
				// console.log(array_data_detail);
				action_cek_status_bpjs(array_data_detail, id_absensi_header);
			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// action_cek_status_aktif_rekening(array_data_detail);
	}
</script>

<!-- ACTION CEK STATUS BPJS KARYAWAN -->
<script>
	async function action_cek_status_bpjs(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;
		var data_valid = 0;
		var data_invalid = 0;
		var data_valid_ditemukan_all = 0;
		var data_valid_ditemukan_ks = 0;
		var data_valid_ditemukan_tk = 0;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/cek_status_bpjs_absensi/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						nip: item.nip,
						fullname: item.fullname,
						id_absensi_header: id_absensi_header,
						// verification_id: item.verification_id,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan: " + data_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan All: " + data_valid_ditemukan_all + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Kesehatan): " + data_valid_ditemukan_ks + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Ketenagakerjaan): " + data_valid_ditemukan_tk + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah BPJS Tidak Ditemukan: " + data_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Status BPJS Karyawan...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Cek Status BPJS Karyawan a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);

						if (res['status'] == "1") {
							data_valid++;
							data_valid_ditemukan_all++;
						} else if (res['status'] == "2") {
							data_valid++;
							data_valid_ditemukan_ks++;
						} else if (res['status'] == "3") {
							data_valid++;
							data_valid_ditemukan_tk++;
						} else if (res['status'] == "4") {
							data_invalid++;
						} else {
							data_invalid++;
						}
						console.log(res);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		jumlah_data_cek_bpjs = data_checked;
		jumlah_data_cek_bpjs_ditemukan = data_valid;
		jumlah_data_cek_bpjs_ditemukan_all = data_valid_ditemukan_all;
		jumlah_data_cek_bpjs_ditemukan_ks = data_valid_ditemukan_ks;
		jumlah_data_cek_bpjs_ditemukan_tk = data_valid_ditemukan_tk;
		jumlah_data_cek_bpjs_tidak_ditemukan = data_invalid;

		var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan: " + jumlah_data_cek_bpjs_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan All: " + jumlah_data_cek_bpjs_ditemukan_all + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Kesehatan): " + jumlah_data_cek_bpjs_ditemukan_ks + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Ketenagakerjaan): " + jumlah_data_cek_bpjs_ditemukan_tk + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah BPJS Tidak Ditemukan: " + jumlah_data_cek_bpjs_tidak_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span></strong>";
		$('.info-modal-absensi').html(html_pesan_file);

		html_pesan_file = "----------------------------------------------";
		html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Cek Status BPJS Karyawan</span></strong>";
		$('.step-modal-absensi').html(html_pesan_file);

		html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
		$('.step-detail-modal-absensi').html(html_pesan_file);

		update_status_batch_absensi(id_absensi_header, 7, "Sudah Cek Status BPJS Karyawan");

		hitung_saltab(id_absensi_header);
	}
</script>

<!-- GET DATA HITUNG SALTAB -->
<script>
	function hitung_saltab(id_absensi_header, lanjut = null) {
		if (lanjut) {
			jumlah_data_terbaca = "-";
			jumlah_data_terhitung_kehadiran = "-";
			jumlah_data_cek_nip = "-";
			jumlah_data_cek_nip_valid = "-";
			jumlah_data_cek_nip_invalid = "-";
			jumlah_data_cek_nip_billing_valid = "-";
			jumlah_data_cek_nip_billing_invalid = "-";
			jumlah_data_cek_verifikasi = "-";
			jumlah_data_cek_verifikasi_valid = "-";
			jumlah_data_cek_verifikasi_invalid = "-";
			jumlah_data_cek_verifikasi_valid_all = "-";
			jumlah_data_cek_verifikasi_valid_rekening = "-";
			jumlah_data_cek_verifikasi_valid_nama_absensi = "-";
			jumlah_data_cek_verifikasi_valid_rekening_nama_absensi = "-";
			jumlah_data_cek_status_aktif = "-";
			jumlah_data_cek_status_aktif_valid = "-";
			jumlah_data_cek_status_aktif_invalid = "-";
			jumlah_data_cek_status_aktif_ditemukan_tidak_yakin = "-";
			jumlah_data_cek_status_aktif_tidak_ditemukan = "-";
			jumlah_data_cek_status_aktif_gagal = "-";
			jumlah_data_cek_kontrak = "-";
			jumlah_data_cek_kontrak_aktif = "-";
			jumlah_data_cek_kontrak_tidak_aktif = "-";
			jumlah_data_cek_kontrak_ditemukan_blm_ttd = "-";
			jumlah_data_cek_kontrak_ditemukan_expired = "-";
			jumlah_data_cek_kontrak_tidak_ditemukan = "-";
			jumlah_data_cek_bpjs = "-";
			jumlah_data_cek_bpjs_ditemukan = "-";
			jumlah_data_cek_bpjs_ditemukan_all = "-";
			jumlah_data_cek_bpjs_ditemukan_ks = "-";
			jumlah_data_cek_bpjs_ditemukan_tk = "-";
			jumlah_data_cek_bpjs_tidak_ditemukan = "-";
			jumlah_data_terhitung_saltab = 0;
			jumlah_data_gagal_hitung_saltab = 0;
		} else {
			jumlah_data_terhitung_saltab = 0;
			jumlah_data_gagal_hitung_saltab = 0;
		}

		// AJAX request
		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/get_all_data_detail_absensi_hitung/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				id_absensi_header: id_absensi_header,
				status_data: 7,
			},
			beforeSend: function() {
				var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan: " + jumlah_data_cek_bpjs_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan All: " + jumlah_data_cek_bpjs_ditemukan_all + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Kesehatan): " + jumlah_data_cek_bpjs_ditemukan_ks + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Ketenagakerjaan): " + jumlah_data_cek_bpjs_ditemukan_tk + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah BPJS Tidak Ditemukan: " + jumlah_data_cek_bpjs_tidak_ditemukan + "</span>";
				html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung Saltab: " + jumlah_data_terhitung_saltab + "</span>";
				html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data gagal hitung Saltab: " + jumlah_data_gagal_hitung_saltab + "</span>";
				$('.info-modal-absensi').html(html_pesan_file);

				html_pesan_file = "----------------------------------------------";
				html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Hitung Saltab...</span></strong>";
				$('.step-modal-absensi').html(html_pesan_file);

				html_pesan_file = "";
				$('.step-detail-modal-absensi').html(html_pesan_file);

				$('.isi-modal-absensi').attr("hidden", true);
				$('#button_save_absensi').attr("hidden", true);
				$('.step-modal-absensi').attr("hidden", false);
				$('.step-detail-modal-absensi').attr("hidden", false);
				$('.info-modal-absensi').attr("hidden", false);
				$('#importAbsensiModal').appendTo("body").modal('show');
			},
			success: function(response) {
				var res = jQuery.parseJSON(response);

				if (res['status'] == 1) {
					array_data_detail = res['data'];
					// console.log(array_data_detail);
					action_hitung_saltab(array_data_detail, id_absensi_header);
				} else {
					var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan: " + jumlah_data_cek_bpjs_ditemukan + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan All: " + jumlah_data_cek_bpjs_ditemukan_all + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Kesehatan): " + jumlah_data_cek_bpjs_ditemukan_ks + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Ketenagakerjaan): " + jumlah_data_cek_bpjs_ditemukan_tk + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah BPJS Tidak Ditemukan: " + jumlah_data_cek_bpjs_tidak_ditemukan + "</span>";
					html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span><img src='" + failed + "' alt='' width='30px'></strong>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung Saltab: " + jumlah_data_terhitung_saltab + "</span>";
					html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data gagal hitung Saltab: " + jumlah_data_gagal_hitung_saltab + "</span>";
					$('.info-modal-absensi').html(html_pesan_file);

					html_pesan_file = "----------------------------------------------";
					html_pesan_file = html_pesan_file + "</br><strong><img src='" + failed + "' alt='' width='30px'><span style='color:red;'> Gagal Hitung Saltab.</br>Belum ada definisi perhitungan untuk project dan sub project terkait.</span></strong>";
					$('.step-modal-absensi').html(html_pesan_file);
				}

			},
			error: function(xhr, ajaxOptions, thrownError) {
				var pesan_gagal = "Gagal Save Absensi. Pastikan anda menggunakan template terbaru. Status : " + xhr.status;

				$('.info-modal-absensi').html(failed_html_text);
				$('#message_modal').html(pesan_gagal);
				$('#message_modal2').attr('srcdoc', xhr.responseText);

				absensi_table.ajax.reload(null, false);
			},
		});

		// action_cek_status_aktif_rekening(array_data_detail);
	}
</script>

<!-- ACTION HITUNG SALTAB ABSENSI KARYAWAN -->
<script>
	async function action_hitung_saltab(dataArray, id_absensi_header) {
		var html_pesan_file = "";
		var jumlah_data = dataArray.length;
		var data_checked = 0;
		var data_valid = 0;
		var data_invalid = 0;
		var data_header_saltab_temp = null;

		// alert(jumlah_data);

		for (const item of dataArray) {
			data_checked++;
			// console.log(item);
			try {
				// The loop pauses here until the request completes
				const response = await $.ajax({
					url: '<?= base_url() ?>admin/Saltab/hitung_saltab/',
					method: 'POST',
					data: {
						[csrfName]: csrfHash,
						id_detail_absensi: item.id,
						nip: item.nip,
						id_kontrak: item.id_kontrak,
						fullname: item.fullname,
						id_absensi_header: id_absensi_header,
						// verification_id: item.verification_id,
					},
					beforeSend: function() {
						//judul modal status_pengecekan isi_tabel_cek_rekening
						// html_pesan_file = "<strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Cek Rekening a.n " + item.nama_rekening + "</br>Checked: " + data_checked + "/" + jumlah_data + "</span></strong></br>";
						// $('#status_pengecekan').html(html_pesan_file);
						// $('.judulModalRekening').html("Cek Batch Rekening");
						// $('#cekRekeningModal').modal('show');

						var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan: " + jumlah_data_cek_bpjs_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan All: " + jumlah_data_cek_bpjs_ditemukan_all + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Kesehatan): " + jumlah_data_cek_bpjs_ditemukan_ks + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Ketenagakerjaan): " + jumlah_data_cek_bpjs_ditemukan_tk + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah BPJS Tidak Ditemukan: " + jumlah_data_cek_bpjs_tidak_ditemukan + "</span>";
						html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span><img src='" + loading_image + "' alt='' width='30px'></strong>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung Saltab: " + data_valid + "</span>";
						html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data gagal hitung Saltab: " + data_invalid + "</span>";
						$('.info-modal-absensi').html(html_pesan_file);

						html_pesan_file = "----------------------------------------------";
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Hitung Saltab...</span></strong>";
						$('.step-modal-absensi').html(html_pesan_file);

						html_pesan_file = "<strong><span style='color:blue;'> Hitung Saltab a.n " + item.fullname + "</br>Checking: " + data_checked + "/" + jumlah_data + "</span></strong>";
						$('.step-detail-modal-absensi').html(html_pesan_file);

						$('.isi-modal-absensi').attr("hidden", true);
						$('#button_save_absensi').attr("hidden", true);
						$('.step-modal-absensi').attr("hidden", false);
						$('.step-detail-modal-absensi').attr("hidden", false);
						$('.info-modal-absensi').attr("hidden", false);
					},
					success: function(resp) {
						var res = jQuery.parseJSON(resp);

						if (res['status'] == "1") {
							data_valid++;
						} else {
							data_invalid++;
						}
						console.log(res);
					},
				});
			} catch (error) {
				console.error('Error processing item:', error);
			}
		}

		// jumlah_data_cek_bpjs = data_checked;
		jumlah_data_terhitung_saltab = data_valid;
		jumlah_data_gagal_hitung_saltab = data_invalid;

		var html_pesan_file = "<strong><span style='color:blue;'>1. Saving data absensi </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_terbaca + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>2. Hitung Rekap Kehadiran </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung: " + jumlah_data_terhitung_kehadiran + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>3. Cek NIP </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP: " + jumlah_data_cek_nip + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP ditemukan: " + jumlah_data_cek_nip_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP tidak ditemukan: " + jumlah_data_cek_nip_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>4. Cek NIP Billing </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data cek NIP Billing: " + jumlah_data_cek_nip_billing + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data NIP Billing ditemukan: " + jumlah_data_cek_nip_billing_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data NIP Billing tidak ditemukan: " + jumlah_data_cek_nip_billing_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>5. Cek Verifikasi KTP dan Rekening </span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Valid: " + jumlah_data_cek_verifikasi_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah data Valid All: " + jumlah_data_cek_verifikasi_valid_all + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_nama_absensi + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:grey;'>Jumlah data Valid - Nama Absensi & Pemilik Rekening Tidak Sama Dengan KTP: " + jumlah_data_cek_verifikasi_valid_rekening_nama_absensi + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data Invalid: " + jumlah_data_cek_verifikasi_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>6. Cek Status Aktif Rekening</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data Cek Status Aktif Rekening: " + jumlah_data_cek_status_aktif + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Aktif: " + jumlah_data_cek_status_aktif_valid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Rekening Tidak Aktif: " + jumlah_data_cek_status_aktif_invalid + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Ditemukan Tapi tidak yakin: " + jumlah_data_cek_status_aktif_ditemukan_tidak_yakin + " (Sedikit kesalahan Norek atau Nama Pemilik)</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Rekening Tidak Ditemukan: " + jumlah_data_cek_status_aktif_tidak_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Gagal Cek Status Aktif Rekening (Timeout/Error): " + jumlah_data_cek_status_aktif_gagal + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>7. Cek Kontrak Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah Kontrak Aktif Sudah Tandatangan: " + jumlah_data_cek_kontrak_aktif + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Aktif: " + jumlah_data_cek_kontrak_tidak_aktif + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Ditemukan Belum Tandatangan: " + jumlah_data_cek_kontrak_ditemukan_blm_ttd + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Expired: " + jumlah_data_cek_kontrak_ditemukan_expired + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:red;'>Jumlah Kontrak Tidak Ditemukan: " + jumlah_data_cek_kontrak_tidak_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>8. Cek Status BPJS Karyawan</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan: " + jumlah_data_cek_bpjs_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan All: " + jumlah_data_cek_bpjs_ditemukan_all + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Kesehatan): " + jumlah_data_cek_bpjs_ditemukan_ks + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;&emsp;<span style='color:blue;'>Jumlah BPJS Ditemukan (Hanya Ketenagakerjaan): " + jumlah_data_cek_bpjs_ditemukan_tk + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah BPJS Tidak Ditemukan: " + jumlah_data_cek_bpjs_tidak_ditemukan + "</span>";
		html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>9. Hitung Draft Saltab</span><img src='" + success_image + "' alt='' width='30px'></strong>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:blue;'>Jumlah data terhitung Saltab: " + jumlah_data_terhitung_saltab + "</span>";
		html_pesan_file = html_pesan_file + "</br>&emsp;<span style='color:red;'>Jumlah data gagal hitung Saltab: " + jumlah_data_gagal_hitung_saltab + "</span>";
		$('.info-modal-absensi').html(html_pesan_file);

		html_pesan_file = "----------------------------------------------";
		html_pesan_file = html_pesan_file + "</br><strong><img src='" + success_image + "' alt='' width='30px'><span style='color:blue;'> Selesai Hitung Saltab</span></strong>";
		$('.step-modal-absensi').html(html_pesan_file);

		html_pesan_file = "<strong><span style='color:blue;'>Checked: " + data_checked + "/" + jumlah_data + "</span></strong>";
		$('.step-detail-modal-absensi').html(html_pesan_file);

		update_status_batch_absensi(id_absensi_header, 8, "Sudah Hitung Saltab", true);

		// hitung_saltab(id_absensi_header);
	}
</script>

<!-- Action Tombol Download Excel -->
<script type="text/javascript">
	//-----download data invalid-----
	function download_data_invalid() {
		$.ajax({
			// url: '<?= base_url() ?>admin/importexcel/downloadTemplateabsensi/',
			url: '<?= base_url() ?>admin/importexcel/download_data_invalid_from_import/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				data_absensi_invalid: JSON.stringify(data_absensi_invalid),
			},
			xhrFields: {
				responseType: 'blob' // tipe untuk binary data
			},
			beforeSend: function() {
				//judul modal
				$('.judulModalAbsensi').html("Download Template absensi");
				$('.info-modal-absensi').attr("hidden", false);
				$('.isi-modal-absensi').attr("hidden", true);
				$('.info-modal-absensi').html(generating_html_text);
				$('#button_save_absensi').attr("hidden", true);
				$('#button_delete_outlet').attr("hidden", true);
				$('#button_reset_device_user_mobile').attr("hidden", true);
				$('#button_enable_web_user_mobile').attr("hidden", true);
				$('#button_disable_web_user_mobile').attr("hidden", true);
				$('#importAbsensiModal').modal('show');
			},
			success: function(data) {
				var now = new Date();
				var tanggal = now.toLocaleString();
				// var jam = now.toLocaleTimeString();

				// Create a temporary link to trigger download
				var a = document.createElement('a');
				var url = window.URL.createObjectURL(data);
				a.href = url;
				a.download = 'Data Invalid.xlsx';
				document.body.append(a);
				a.click();
				window.URL.revokeObjectURL(url);
				a.remove();

				$('.info-modal-absensi').attr("hidden", false);
				$('.isi-modal-absensi').attr("hidden", true);
				$('.info-modal-absensi').html(success_generating_html_text);

				setTimeout(() => {
					//judul modal
					$('.judulModalAbsensi').html("Import Data absensi");

					$('#button_save_absensi').attr("hidden", false);

					$('.info-modal-absensi').attr("hidden", true);
					$('.isi-modal-absensi').attr("hidden", false);
				}, 1000);
			},
			error: function() {
				alert("Failed to download file.");

				setTimeout(() => {
					//judul modal
					$('.judulModalAbsensi').html("Import Data absensi");

					$('#button_save_absensi').attr("hidden", false);

					$('.info-modal-absensi').attr("hidden", true);
					$('.isi-modal-absensi').attr("hidden", false);
				}, 1000);
			}
			// success: function(response) {
			// 	alert("selesai download");
			// 	// alert(response);
			// }
		});
	}
</script>

<!-- Action Tombol Download Excel template absensi -->
<script type="text/javascript">
	function download_template_absensi() {
		var project = $('#project').val();
		var sub_project = $('#sub_project').val();
		var absensi_from = $('#absensi_from').val();
		var absensi_to = $('#absensi_to').val();

		$.ajax({
			url: '<?= base_url() ?>admin/Saltab/download_template_absensi/',
			method: 'post',
			data: {
				[csrfName]: csrfHash,
				project_id: project,
				sub_project_id: sub_project,
				absensi_from: absensi_from,
				absensi_to: absensi_to,
			},
			xhrFields: {
				responseType: 'blob' // tipe untuk binary data
			},
			beforeSend: function() {
				//judul modal
				$('.judulModalAbsensi').html("Download Template absensi");
				$('.info-modal-absensi').attr("hidden", false);
				$('.isi-modal-absensi').attr("hidden", true);
				$('.info-modal-absensi').html(generating_html_text);
				$('#button_save_absensi').attr("hidden", true);
				$('#importAbsensiModal').modal('show');
			},
			success: function(data) {
				var now = new Date();
				var tanggal = now.toLocaleString();
				// var jam = now.toLocaleTimeString();

				// Create a temporary link to trigger download
				var a = document.createElement('a');
				var url = window.URL.createObjectURL(data);
				a.href = url;
				a.download = 'Template Import Data absensi.xlsx';
				document.body.append(a);
				a.click();
				window.URL.revokeObjectURL(url);
				a.remove();

				$('.info-modal-absensi').attr("hidden", false);
				$('.isi-modal-absensi').attr("hidden", true);
				$('.info-modal-absensi').html(success_generating_html_text);

				setTimeout(() => {
					//judul modal
					$('.judulModalAbsensi').html("Import Data absensi");

					$('.info-modal-absensi').attr("hidden", true);
					$('.isi-modal-absensi').attr("hidden", false);
				}, 1000);
			},
			error: function() {
				alert("Failed to download file.");

				setTimeout(() => {
					//judul modal
					$('.judulModalAbsensi').html("Import Data absensi");

					$('.info-modal-absensi').attr("hidden", true);
					$('.isi-modal-absensi').attr("hidden", false);
				}, 1000);
			}
			// success: function(response) {
			// 	alert("selesai download");
			// 	// alert(response);
			// }
		});
	}
</script>

<!-- Script event filepond -->
<script>
	document.addEventListener('FilePond:processfilestart', (e) => {
		// alert("mulai upload file");
		$('#button_save_absensi').attr("hidden", true);
		// console.log('FilePond ready for use', e.detail);

		// // get create method reference
		// const { create } = e.detail;FilePond:addfilestart
	});

	document.addEventListener('FilePond:addfilestart', (e) => {
		// alert("mulai add file");
		$('#button_save_absensi').attr("hidden", true);
		// console.log('FilePond ready for use', e.detail);

		// // get create method reference
		// const { create } = e.detail;FilePond:addfilestart 
	});

	pond_absensi.on('removefile', (error, file) => {
		// alert("remove file " + file['name']); ->
		// $('#status_file_exitclear').val("0");

		// alert("Before");
		// alert($('#link_file_excel').val());
		// alert($('#tipe_file_excel').val());

		// $('#button_save_absensi').attr("hidden", true);

		$('#link_file_excel').val("");
		$('#tipe_file_excel').val("");

		// alert("After");
		// alert($('#link_file_excel').val());
		// alert($('#tipe_file_excel').val());
	});

	$('#importAbsensiModal').on('hidden.bs.modal', function(e) {
		// absensi_table.ajax.reload(null, false);
	});

	// $('#importAbsensiModal').on('hidden.bs.modal', function(e) {
	// 	absensi_table.ajax.reload(null, false);
	// });

	// absensi_table.ajax.reload(null, false);
</script>

<!-- ACTION save absensi ke database -->
<script type="text/javascript">
	function save_absensi() {
		//-------action-------
		if (
			(array_data_import_validasi == null) || (array_data_import_validasi == "") || (array_data_import_validasi == "0")
		) { //kalau ada input kosong 
			alert("Upload File Excel template terlebih dulu");
		} else {
			//-------cek apakah ada yang tidak diisi-------
			// var pesan_file_excel = "";
			// if ((project_modal == "") || (project_modal == null)) {
			// 	pesan_project_modal = "<small style='color:#FF0000;'>Project tidak boleh kosong</small>";
			// 	$('#project_modal').focus();
			// }
			// $('#pesan_file_excel').html(pesan_file_excel);

			if (
				(jumlah_data_import < 1)
			) { //kalau ada input kosong 
				alert("Data yang diupload kosong");
			} else {
				//debugging
				// alert(array_data_header.project_name);
				// alert(array_data_header.sub_project_name);
				// alert(array_data_header.periode_salary);
				// alert(array_data_header.absensi_from);
				// alert(array_data_header.absensi_to);

				console.log(array_data_header);
				//action insert data
				$.ajax({
					url: '<?= base_url() ?>admin/Saltab/save_absensi_temp/',
					method: 'post',
					data: {
						[csrfName]: csrfHash,
						array_data_import_validasi: JSON.stringify(array_data_import_validasi),
						nip: array_data_header.nip,
						project: array_data_header.project,
						project_name: array_data_header.project_name,
						sub_project: array_data_header.sub_project,
						sub_project_name: array_data_header.sub_project_name,
						absensi_from: array_data_header.absensi_from,
						absensi_to: array_data_header.absensi_to,
						periode_salary: array_data_header.periode_salary,
						fee: array_data_header.fee,
					},
					beforeSend: function() {
						html_pesan_file = "</br><strong><span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_import + " data</span></strong>";
						if (jumlah_data_invalid > 0) {
							html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>Jumlah data invalid: " + jumlah_data_invalid + " data</span></strong>";
						} else {
							html_pesan_file = html_pesan_file + "</br><strong><span style='color:red;'>Jumlah data invalid: " + jumlah_data_invalid + " data</span></strong>";
						}
						html_pesan_file = html_pesan_file + "</br><strong><img src='" + loading_image + "' alt='' width='30px'><span style='color:blue;'> Saving data... (Akan lama jika data banyak)</span></strong>";
						$('#pesan_file_excel').html(html_pesan_file);
					},
					success: function(response) {

						var res = jQuery.parseJSON(response);

						if (res['status'] == "200") {
							alert("berhasil save absensi temporary");
							//tampilkan pesan sukses
							html_pesan_file = "</br><strong><span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_import + " data</span></strong>";
							if (jumlah_data_invalid > 0) {
								html_pesan_file = html_pesan_file + "</br><strong><span style='color:red;'>Jumlah data invalid: " + jumlah_data_invalid + " data</span></strong>";
							} else {
								html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>Jumlah data invalid: " + jumlah_data_invalid + " data</span></strong>";
							}
							html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>Berhasil save data</span></strong>";
							$('#pesan_file_excel').html(html_pesan_file);

							window.open("<?= base_url() ?>admin/Importexcel/view_batch_absensi_temporary/" + res['id_batch'], "_self");
						} else {
							alert("gagal save absensi temporary");
							html_pesan_file = "</br><strong><span style='color:blue;'>Jumlah data terbaca: " + jumlah_data_import + " data</span></strong>";
							if (jumlah_data_invalid > 0) {
								html_pesan_file = html_pesan_file + "</br><strong><span style='color:red;'>Jumlah data invalid: " + jumlah_data_invalid + " data</span></strong>";
							} else {
								html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>Jumlah data invalid: " + jumlah_data_invalid + " data</span></strong>";
							}
							html_pesan_file = html_pesan_file + "</br><strong><span style='color:blue;'>Gagal save data</span></strong>";
							$('#pesan_file_excel').html(html_pesan_file);
						}
					},
					error: function(xhr, status, error) {
						html_text = "<strong><span style='color:#FF0000;'>ERROR.</span> Silahkan foto pesan error di bawah dan kirimkan ke whatsapp IT Care di nomor: 085174123434</strong>";
						html_text = html_text + "<iframe srcdoc='" + xhr.responseText + "' style='zoom:1' frameborder='0' height='250' width='99.6%'></iframe>";
						// html_text = "Gagal fetch data. Kode error: " + xhr.status;
						$('.info-modal-absensi').html(html_text); //coba pake iframe
						$('.isi-modal-absensi').attr("hidden", true);
						$('.info-modal-absensi').attr("hidden", false);
						$('#button_save_absensi').attr("hidden", true);
						array_data_import = "";
						array_data_import_validasi = "";
						array_data_header = [];
						jumlah_data_import = 0;
						jumlah_data_invalid = 0;
						pond_outlet.removeFile();
					}
				});
			}
			// alert("Tidak ada input kosong");
		}
	};
</script>
