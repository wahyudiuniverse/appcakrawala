<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Saltab_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	/*
	* persiapan data untuk datatable pagination
	* data list batch absensi
	* 
	* @author Fadla Qamara
	*/
	function list_batch_absensi($postData = null)
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();
		$response = array();

		## Read value
		$draw = $postData['draw'];
		$start = $postData['start'];
		$rowperpage = $postData['length']; // Rows display per page
		$columnIndex = $postData['order'][0]['column']; // Column index
		$columnName = $postData['columns'][$columnIndex]['data']; // Column name
		$columnSortOrder = $postData['order'][0]['dir']; // asc or desc
		$searchValue = $postData['search']['value']; // Search value

		//variabel filter (diambil dari post ajax di view)
		//$nip = $postData['nip'];
		//$emp_id = $postData['emp_id'];
		//$contract_id = $postData['contract_id'];
		$session_id = $postData['session_id'];

		## Search 
		$searchQuery = "";
		if ($searchValue != '') {
			$searchQuery = " (project_name like '%" . $searchValue .  "%' or sub_project_name like '%" . $searchValue . "%') ";
		}

		## Kondisi Default 
		$kondisiDefaultQuery = "project_id in (SELECT project_id FROM xin_projects_akses WHERE nip = " . $session_id . ")";
		//$kondisiDefaultQuery = "";

		## Total number of records without filtering
		$this->db->select('count(*) as allcount');
		$this->db->where($kondisiDefaultQuery);
		$this->db->where('status_finish_upload', 1);
		$records = $this->db->get('xin_absensi_header')->result();
		$totalRecords = $records[0]->allcount;

		## Total number of record with filtering
		$this->db->select('count(*) as allcount');
		$this->db->where($kondisiDefaultQuery);
		$this->db->where('status_finish_upload', 1);
		if ($searchQuery != '') {
			$this->db->where($searchQuery);
		}
		$records = $this->db->get('xin_absensi_header')->result();
		$totalRecordwithFilter = $records[0]->allcount;

		## Fetch records
		$this->db->select('*');
		$this->db->where($kondisiDefaultQuery);
		$this->db->where('status_finish_upload', 1);
		if ($searchQuery != '') {
			$this->db->where($searchQuery);
		}
		$this->db->order_by($columnName, $columnSortOrder);
		$this->db->limit($rowperpage, $start);
		$records = $this->db->get('xin_absensi_header')->result();

		#Debugging variable
		$tes_query = $this->db->last_query();
		//print_r($tes_query);

		$data = array();

		foreach ($records as $record) {
			// $addendum_id = $this->secure->encrypt_url($record->id);
			// $addendum_id_encrypt = strtr($addendum_id, array('+' => '.', '=' => '-', '/' => '~'));

			if (in_array('516001', $role_resources_ids)) {
				$lanjut_proses = '</br><button type="button" onclick="lanjut_proses(' . $record->id . ',' . $record->status_batch . ')" class="btn btn-xs col-12 mt-2 btn-outline-twitter" >LANJUT PROSES</button>';
			} else {
				$lanjut_proses = "";
			}

			if ($record->status_batch >= 8) {
				if (($record->id_saltab_temp == "0") || ($record->id_saltab_temp == "") || ($record->id_saltab_temp == null)) {
					$status_batch = "<strong style='color: blue;'>[ TAHAP " . $record->status_batch . " ]</strong></br><small>" . $record->catatan_status_batch . "</small>" . $lanjut_proses;
				} else {
					// $saltab_temp = "";
					$status_batch = '<button type="button" onclick="lihat_saltab_temp(' . $record->id_saltab_temp . ')" class="btn btn-xs col-12 btn-outline-twitter" >LIHAT DRAFT SALTAB</button>';
				}
			} else {
				$status_batch = "<strong style='color: blue;'>[ TAHAP " . $record->status_batch . " ]</strong></br><small>" . $record->catatan_status_batch . "</small>" . $lanjut_proses;
			}

			$saltab_temp = "";
			// $button_view_saltab = "";
			if (($record->id_saltab_temp == "0") || ($record->id_saltab_temp == "") || ($record->id_saltab_temp == null)) {
				$saltab_temp = "Belum Hitung Absensi";
			} else {
				// $saltab_temp = "";
				$saltab_temp = '<button type="button" onclick="lihat_saltab_temp(' . $record->id_saltab_temp . ')" class="btn btn-xs col-12 btn-outline-twitter" >LIHAT DRAFT SALTAB</button>';
			}

			if (in_array('516002', $role_resources_ids)) {
				$view = '<button type="button" onclick="lihatBatchAbsensi(' . $record->id . ')" class="btn btn-xs col-12 mt-2 btn-outline-twitter" >VIEW DETAIL</button>';
			} else {
				$view = "";
			}

			if (in_array('516003', $role_resources_ids)) {
				$editReq = '<br><button type="button" onclick="downloadBatchAbsensi(' . $record->id . ')" class="btn btn-xs col-12 mt-2 btn-outline-success" >DOWNLOAD</button>';
			} else {
				$editReq = "";
			}

			if (in_array('516004', $role_resources_ids)) {
				$delete = '<br><button type="button" onclick="deleteBatchAbsensi(' . $record->id . ')" class="btn btn-xs col-12 mt-2 btn-outline-danger" >DELETE</button>';
			} else {
				$delete = "";
			}
			// $teslinkview = 'type="button" onclick="lihatAddendum(' . $addendum_id_encrypt . ')" class="btn btn-xs btn-outline-twitter" >VIEW</button>';

			$data[] = array(
				"aksi" => $view . $editReq . $delete,
				"saltab" => $status_batch,
				"periode_salary" => $this->Xin_model->tgl_indo($record->periode_salary),
				"saltab_from" => $this->Xin_model->tgl_indo($record->saltab_from) . " s/d " . $this->Xin_model->tgl_indo($record->saltab_to),
				"project_name" => "<strong>" . strtoupper($record->project_name) . "</strong></br><small style='color: grey; font-size: 11px;'>" . strtoupper($record->sub_project_name) . "</small>",
				// "sub_project_name" => strtoupper($record->sub_project_name),
				"mpp" => $record->mpp,
				// "fee" => $record->fee . " %",
				"upload_by_name" => "<strong>" . strtoupper($record->upload_by_name) . "</strong></br><small style='color: grey; font-size: 11px;'>" . $this->Xin_model->tgl_indo($record->upload_on) . "</small>",
				// "upload_on" => $record->upload_on,
			);
		}

		## Response
		$response = array(
			"draw" => intval($draw),
			"iTotalRecords" => $totalRecords,
			"iTotalDisplayRecords" => $totalRecordwithFilter,
			"aaData" => $data
		);
		//print_r($this->db->last_query());
		//die;

		return $response;
	}

	//get employee aktif untuk template saltab
	public function get_employee_aktif($project_id, $sub_project_id, $jenis = null)
	{
		$data = array();

		$this->db->select("employee_id");
		$this->db->select("ktp_no");
		$this->db->select("first_name");
		$this->db->select("gender");
		$this->db->select("status_resign");
		$this->db->select("designation_id");
		$this->db->select("penempatan");
		$this->db->select("region");
		$this->db->select("marital_status");
		$this->db->select("date_of_joining");
		$this->db->where('employee_id !=', 1);
		$this->db->where('designation_id !=', 1);
		$this->db->where('project_id', $project_id);
		$this->db->where('sub_project_id', $sub_project_id);
		$this->db->where('status_employee', 1);
		$this->db->from('xin_employees');

		$records = $this->db->get()->result_array();

		$data = array();

		foreach ($records as $row) {
			$status_aktif = "AKTIF";
			if ($row['status_resign'] == "1") {
				$status_aktif = "AKTIF";
			} else if ($row['status_resign'] == "2") {
				$status_aktif = "RESIGN";
			} else if ($row['status_resign'] == "3") {
				$status_aktif = "BLACKLIST";
			} else if ($row['status_resign'] == "4") {
				$status_aktif = "END CONTRACT";
			} else {
				$status_aktif = "UNDEFINED";
			}
			$data[] = array(
				"",
				$row['employee_id'],
				$row['ktp_no'],
				$row['gender'],
				$status_aktif,
				$row['first_name'],
				$row['designation_id'],
				strtoupper($this->Employees_model->get_nama_jabatan($row['designation_id'])),
				$row['penempatan'],
				$row['region'],
				$this->Employees_model->get_status_kawin($row['marital_status']),
				$row['date_of_joining'],
			);
		}

		return $data;
		// return $records;
	}

	//get table absensi
	public function get_absensi_table()
	{
		$data = [""];

		$this->db->select('*');
		$this->db->from('mt_tabel_absensi');
		// $this->db->limit(2147483647, 1);

		$query = $this->db->get()->result_array();
		if (empty($query)) {
			$data = [""];
		} else {
			$data = $query;
		}

		return $data;
	}

	//ambil nama employee
	function get_nama_karyawan($id)
	{
		if ($id == null) {
			return "";
		} else if ($id == 0) {
			return "";
		} else {
			$this->db->select('*');
			$this->db->from('xin_employees');
			$this->db->where('employee_id', $id);

			$query = $this->db->get()->row_array();

			//return $query['designation_name'];
			if ($query['first_name'] == null) {
				return "";
			} else {
				return $query['first_name'];
			}
		}
	}

	/*
    |-------------------------------------------------------------------
    | Insert batch absensi Data
    |-------------------------------------------------------------------
    |
    | @param $data  detail saltab Array Data
    |
    */
	function insert_absensi_batch($data)
	{
		$this->db->replace("xin_absensi_header", $data);
	}

	function get_id_absensi_batch($data)
	{
		$this->db->order_by('upload_on', 'desc');
		$query = $this->db->get_where('xin_absensi_header', $data);
		$result = $query->row_array();

		if (empty($result)) {
			return "";
		} else {
			return $result['id'];
		}
	}

	/*
    |-------------------------------------------------------------------
    | Insert detail absensi Data
    |-------------------------------------------------------------------
    |
    | @param $data  detail ratecard Array Data
    |
    */
	function insert_absensi_detail($data)
	{
		$this->db->insert_batch("xin_absensi_detail", $data);
	}

	//update absensi
	public function update_absensi_batch($postData, $id)
	{
		$this->db->where('id', $id);
		$this->db->update('xin_absensi_header', $postData);
	}

	//get detail absensi based on id batch
	public function get_detail_absensi_based_on_batch($id = null)
	{
		$this->db->select('id');
		$this->db->select('nip');
		$this->db->select('fullname');
		$this->db->where('id_absensi_header', $id);
		// $this->db->where('status_data', 3);
		$this->db->from('xin_absensi_detail');

		$query = $this->db->get()->result_array();

		return $query;
	}

	//get detail absensi based on id detail
	public function get_detail_absensi_kehadiran($id = null)
	{
		$this->db->select('*');
		$this->db->where('id', $id);
		$this->db->from('xin_absensi_detail');

		$query = $this->db->get()->row_array();

		$data = array();

		if (!empty($query)) {
			$data = array(
				$query['hk_1'],
				$query['hk_2'],
				$query['hk_3'],
				$query['hk_4'],
				$query['hk_5'],
				$query['hk_6'],
				$query['hk_7'],
				$query['hk_8'],
				$query['hk_9'],
				$query['hk_10'],
				$query['hk_11'],
				$query['hk_12'],
				$query['hk_13'],
				$query['hk_14'],
				$query['hk_15'],
				$query['hk_16'],
				$query['hk_17'],
				$query['hk_18'],
				$query['hk_19'],
				$query['hk_20'],
				$query['hk_21'],
				$query['hk_22'],
				$query['hk_23'],
				$query['hk_24'],
				$query['hk_25'],
				$query['hk_26'],
				$query['hk_27'],
				$query['hk_28'],
				$query['hk_29'],
				$query['hk_30'],
				$query['hk_31'],
			);
		}

		return $data;
	}

	//cek nip detail absensi based on id detail
	public function cek_nip_detail_absensi_kehadiran($id = null)
	{
		$this->db->select('nip');
		$this->db->where('id', $id);
		$this->db->from('xin_absensi_detail');

		$query = $this->db->get()->row_array();

		$data = array();

		if (!empty($query)) {
			$this->db->select('employee_id');
			$this->db->select('first_name');
			$this->db->select('region_name');
			$this->db->where('employee_id', $query['nip']);
			$this->db->from('xin_employees');

			$query_cek = $this->db->get()->row_array();

			if (!empty($query_cek)) {
				return 1;
			} else {
				return 0;
			}
		} else {
			return 0;
		}
	}

	//cek nip billing detail absensi based on id detail
	public function cek_nip_billing_detail_absensi_kehadiran($id = null)
	{
		$this->db->select('nip_am');
		$this->db->where('id', $id);
		$this->db->from('xin_absensi_detail');

		$query = $this->db->get()->row_array();

		$data = array();

		if (!empty($query)) {
			$this->db->select('employee_id');
			$this->db->select('first_name');
			$this->db->select('region_name');
			$this->db->where('employee_id', $query['nip_am']);
			$this->db->from('xin_employees');

			$query_cek = $this->db->get()->row_array();

			if (!empty($query_cek)) {
				return $query_cek;
			} else {
				return $data;
			}
		} else {
			return $data;
		}
	}

	//update absensi
	public function update_absensi_detail($postData, $id)
	{
		$this->db->where('id', $id);
		$this->db->update('xin_absensi_detail', $postData);
	}

	//update absensi header
	public function update_absensi_header($postData, $id)
	{
		$this->db->where('id', $id);
		$this->db->update('xin_absensi_header', $postData);
	}

	//get detail absensi dengan nip ditemukan based on id batch
	public function get_data_status_verifikasi_absensi($id = null)
	{
		$this->db->select('id');
		$this->db->select('nip');
		$this->db->select('fullname');
		// $this->db->select('verification_id');
		$this->db->where('id_absensi_header', $id);
		$this->db->where('status_data', 3);
		$this->db->from('xin_absensi_detail');

		$query = $this->db->get()->result_array();

		return $query;
	}

	//ambil all data absensi based on id absensi header
	public function get_all_data_detail_absensi($postData = null)
	{
		$this->db->select('id');
		$this->db->select('nip');
		$this->db->select('fullname');
		$this->db->select('nomor_rek_employee');
		$this->db->select('kode_verifikasi_bank_employee');
		$this->db->select('pemilik_rek_employee');
		$this->db->select('id_kontrak');
		// $this->db->select('verification_id');
		$this->db->where('id_absensi_header', $postData['id_absensi_header']);
		$this->db->where('status_data', $postData['status_data']);
		$this->db->from('xin_absensi_detail');

		$query = $this->db->get()->result_array();

		return $query;
	}

	//ambil all data absensi based on id absensi header
	public function get_all_data_detail_absensi_hitung($postData = null)
	{
		//cek data perhitungan
		$data_batch_absensi = $this->Saltab_model->get_absensi_batch($postData['id_absensi_header']);
		$data_perhitungan = $this->Saltab_model->get_tabel_perhitungan($data_batch_absensi['project_id'], $data_batch_absensi['sub_project_id']);

		if (empty($data_perhitungan)) {
			$status = 0;

			$result = array(
				"status" 				=> $status,
				"data" 					=> array(),
			);

			return $result;
		} else {
			$this->db->select('id');
			$this->db->select('nip');
			$this->db->select('fullname');
			$this->db->select('nomor_rek_employee');
			$this->db->select('kode_verifikasi_bank_employee');
			$this->db->select('pemilik_rek_employee');
			$this->db->select('id_kontrak');
			// $this->db->select('verification_id');
			$this->db->where('id_absensi_header', $postData['id_absensi_header']);
			$this->db->where('status_data', $postData['status_data']);
			$this->db->from('xin_absensi_detail');

			$query = $this->db->get()->result_array();

			$status = 1;

			$result = array(
				"status" 				=> $status,
				"data" 					=> $query,
			);

			return $result;
		}
	}

	//cek tabel verifikasi employee based on nip
	public function cek_verifikasi($nip = null)
	{
		$this->db->select('verification_id');
		$this->db->select('first_name');
		$this->db->select('ktp_no');
		$this->db->select('bank_name');
		$this->db->select('pemilik_rek');
		$this->db->select('nomor_rek');
		$this->db->where('employee_id', $nip);
		$this->db->from('xin_employees');

		$query = $this->db->get()->row_array();

		$data = array();

		if (!empty($query)) {
			$this->db->select('col_norek_status');
			$this->db->select('col_norekname_status');
			$this->db->select('col_bank_status');
			$this->db->select('col_nik_status');
			$this->db->select('col_fullname_status');
			$this->db->where('id_verification', $query['verification_id']);
			$this->db->from('xin_employee_verification');

			$query_cek = $this->db->get()->row_array();

			if (!empty($query_cek)) {
				$data = array(
					"nip_employee" => $nip,
					"nik_employee" => $query['ktp_no'],
					"fullname_employee" => $query['first_name'],
					"nomor_rek_employee" => $query['nomor_rek'],
					"id_bank_employee" => $query['bank_name'],
					"nama_bank_employee" => $this->get_nama_bank($query['bank_name']),
					"kode_verifikasi_bank_employee" => $this->get_kode_verifikasi_bank($query['bank_name']),
					"pemilik_rek_employee" => $query['pemilik_rek'],
					"status_verifikasi_nik" => $query_cek['col_nik_status'],
					"status_verifikasi_nama" => $query_cek['col_fullname_status'],
					"status_verifikasi_norek" => $query_cek['col_norek_status'],
					"status_verifikasi_bank" => $query_cek['col_bank_status'],
					"status_verifikasi_pemilik_rekening" => $query_cek['col_norekname_status'],
				);
				return $data;
			} else {
				$data = array(
					"nip_employee" => $nip,
					"nik_employee" => $query['ktp_no'],
					"fullname_employee" => $query['first_name'],
					"nomor_rek_employee" => $query['nomor_rek'],
					"id_bank_employee" => $query['bank_name'],
					"nama_bank_employee" => $this->get_nama_bank($query['bank_name']),
					"kode_verifikasi_bank_employee" => $this->get_kode_verifikasi_bank($query['bank_name']),
					"pemilik_rek_employee" => $query['pemilik_rek'],
					"status_verifikasi_nik" => 0,
					"status_verifikasi_nama" => 0,
					"status_verifikasi_norek" => 0,
					"status_verifikasi_bank" => 0,
					"status_verifikasi_pemilik_rekening" => 0,
				);
				return $data;
			}
		} else {
			return $data;
		}
	}

	//cek kontrak employee based on nip
	public function cek_kontrak_absensi($nip = null, $project_id = null, $jabatan_id = null)
	{
		$this->db->select('contract_id');
		$this->db->select('from_date');
		$this->db->select('to_date');
		$this->db->select('project');
		$this->db->select('jabatan');
		$this->db->select('file_name');
		$this->db->where('employee_id', $nip);
		$this->db->where('project', $project_id);
		$this->db->where('jabatan', $jabatan_id);
		$this->db->from('xin_employee_contract');
		$this->db->order_by('to_date', 'desc');

		$query = $this->db->get()->row_array();

		// $data = array();

		return $query;

		// if (!empty($query)) {
		// 	$this->db->select('col_norek_status');
		// 	$this->db->select('col_norekname_status');
		// 	$this->db->select('col_bank_status');
		// 	$this->db->select('col_nik_status');
		// 	$this->db->select('col_fullname_status');
		// 	$this->db->where('id_verification', $query['verification_id']);
		// 	$this->db->from('xin_employee_verification');

		// 	$query_cek = $this->db->get()->row_array();

		// 	if (!empty($query_cek)) {
		// 		$data = array(
		// 			"nip_employee" => $nip,
		// 			"nik_employee" => $query['ktp_no'],
		// 			"fullname_employee" => $query['first_name'],
		// 			"nomor_rek_employee" => $query['nomor_rek'],
		// 			"id_bank_employee" => $query['bank_name'],
		// 			"nama_bank_employee" => $this->get_nama_bank($query['bank_name']),
		// 			"kode_verifikasi_bank_employee" => $this->get_kode_verifikasi_bank($query['bank_name']),
		// 			"pemilik_rek_employee" => $query['pemilik_rek'],
		// 			"status_verifikasi_nik" => $query_cek['col_nik_status'],
		// 			"status_verifikasi_nama" => $query_cek['col_fullname_status'],
		// 			"status_verifikasi_norek" => $query_cek['col_norek_status'],
		// 			"status_verifikasi_bank" => $query_cek['col_bank_status'],
		// 			"status_verifikasi_pemilik_rekening" => $query_cek['col_norekname_status'],
		// 		);
		// 		return $data;
		// 	} else {
		// 		$data = array(
		// 			"nip_employee" => $nip,
		// 			"nik_employee" => $query['ktp_no'],
		// 			"fullname_employee" => $query['first_name'],
		// 			"nomor_rek_employee" => $query['nomor_rek'],
		// 			"id_bank_employee" => $query['bank_name'],
		// 			"nama_bank_employee" => $this->get_nama_bank($query['bank_name']),
		// 			"kode_verifikasi_bank_employee" => $this->get_kode_verifikasi_bank($query['bank_name']),
		// 			"pemilik_rek_employee" => $query['pemilik_rek'],
		// 			"status_verifikasi_nik" => 0,
		// 			"status_verifikasi_nama" => 0,
		// 			"status_verifikasi_norek" => 0,
		// 			"status_verifikasi_bank" => 0,
		// 			"status_verifikasi_pemilik_rekening" => 0,
		// 		);
		// 		return $data;
		// 	}
		// } else {
		// 	return $data;
		// }
	}

	//cek status bpjs absensi based on nip
	public function cek_status_bpjs_absensi($nip = null)
	{
		$this->db->select('id');
		$this->db->select('nip');
		$this->db->select('nama_lengkap');
		$this->db->select('bpjs_kesehatan');
		$this->db->select('bpjs_ketenagakerjaan');
		$this->db->where('nip', $nip);
		$this->db->from('xin_bpjs');

		$query = $this->db->get()->row_array();

		// $data = array();

		return $query;

		// if (!empty($query)) {
		// 	$this->db->select('col_norek_status');
		// 	$this->db->select('col_norekname_status');
		// 	$this->db->select('col_bank_status');
		// 	$this->db->select('col_nik_status');
		// 	$this->db->select('col_fullname_status');
		// 	$this->db->where('id_verification', $query['verification_id']);
		// 	$this->db->from('xin_employee_verification');

		// 	$query_cek = $this->db->get()->row_array();

		// 	if (!empty($query_cek)) {
		// 		$data = array(
		// 			"nip_employee" => $nip,
		// 			"nik_employee" => $query['ktp_no'],
		// 			"fullname_employee" => $query['first_name'],
		// 			"nomor_rek_employee" => $query['nomor_rek'],
		// 			"id_bank_employee" => $query['bank_name'],
		// 			"nama_bank_employee" => $this->get_nama_bank($query['bank_name']),
		// 			"kode_verifikasi_bank_employee" => $this->get_kode_verifikasi_bank($query['bank_name']),
		// 			"pemilik_rek_employee" => $query['pemilik_rek'],
		// 			"status_verifikasi_nik" => $query_cek['col_nik_status'],
		// 			"status_verifikasi_nama" => $query_cek['col_fullname_status'],
		// 			"status_verifikasi_norek" => $query_cek['col_norek_status'],
		// 			"status_verifikasi_bank" => $query_cek['col_bank_status'],
		// 			"status_verifikasi_pemilik_rekening" => $query_cek['col_norekname_status'],
		// 		);
		// 		return $data;
		// 	} else {
		// 		$data = array(
		// 			"nip_employee" => $nip,
		// 			"nik_employee" => $query['ktp_no'],
		// 			"fullname_employee" => $query['first_name'],
		// 			"nomor_rek_employee" => $query['nomor_rek'],
		// 			"id_bank_employee" => $query['bank_name'],
		// 			"nama_bank_employee" => $this->get_nama_bank($query['bank_name']),
		// 			"kode_verifikasi_bank_employee" => $this->get_kode_verifikasi_bank($query['bank_name']),
		// 			"pemilik_rek_employee" => $query['pemilik_rek'],
		// 			"status_verifikasi_nik" => 0,
		// 			"status_verifikasi_nama" => 0,
		// 			"status_verifikasi_norek" => 0,
		// 			"status_verifikasi_bank" => 0,
		// 			"status_verifikasi_pemilik_rekening" => 0,
		// 		);
		// 		return $data;
		// 	}
		// } else {
		// 	return $data;
		// }
	}

	//ambil nama bank
	function get_nama_bank($id)
	{
		if ($id == null) {
			return "";
		} else if ($id == 0) {
			return "";
		} else if ($id == "") {
			return "";
		} else {
			$this->db->select('bank_name');
			$this->db->from('mt_bank');
			$this->db->where('secid', $id);

			$query = $this->db->get()->row_array();

			//return $query['name'];
			if (empty($query)) {
				return "";
			} else {
				return $query['bank_name'];
			}
		}
	}

	//ambil kode verifikasi bank
	function get_kode_verifikasi_bank($id)
	{
		if ($id == null) {
			return "";
		} else if ($id == 0) {
			return "";
		} else if ($id == "") {
			return "";
		} else {
			$this->db->select('bank_code_verification_api');
			$this->db->from('mt_bank');
			$this->db->where('secid', $id);

			$query = $this->db->get()->row_array();

			//return $query['name'];
			if (empty($query)) {
				return "";
			} else {
				return $query['bank_code_verification_api'];
			}
		}
	}

	//ambil id project berdasarkan id header absensi
	function get_project_id_by_absensi_header($id_absensi_header)
	{
		$this->db->select('project_id');
		$this->db->select('saltab_from');
		$this->db->select('saltab_to');
		$this->db->from('xin_absensi_header');
		$this->db->where('id', $id_absensi_header);

		$query = $this->db->get()->row_array();

		return $query;

		// if ($id_absensi_header == null) {
		// 	return 0;
		// } else if ($id_absensi_header == 0) {
		// 	return 0;
		// } else if ($id_absensi_header == "") {
		// 	return 0;
		// } else {
		// 	$this->db->select('project_id');
		// 	$this->db->select('saltab_from');
		// 	$this->db->select('saltab_to');
		// 	$this->db->from('xin_absensi_header');
		// 	$this->db->where('id', $id_absensi_header);

		// 	$query = $this->db->get()->row_array();

		// 	//return $query['name'];
		// 	if (empty($query)) {
		// 		return 0;
		// 	} else {
		// 		return $query['project_id'];
		// 	}
		// }
	}

	//ambil id jabatan berdasarkan id detail absensi
	function get_jabatan_id_by_absensi_detail($id_detail_absensi)
	{
		if ($id_detail_absensi == null) {
			return 0;
		} else if ($id_detail_absensi == 0) {
			return 0;
		} else if ($id_detail_absensi == "") {
			return 0;
		} else {
			$this->db->select('id_jabatan');
			$this->db->from('xin_absensi_detail');
			$this->db->where('id', $id_detail_absensi);

			$query = $this->db->get()->row_array();

			//return $query['name'];
			if (empty($query)) {
				return 0;
			} else {
				return $query['id_jabatan'];
			}
		}
	}

	/*
	* persiapan data untuk datatable pagination
	* data list detail absensi
	* 
	* @author Fadla Qamara
	*/
	function list_detail_absensi($postData = null)
	{

		$response = array();

		## Read value
		$draw = $postData['draw'];
		$start = $postData['start'];
		$rowperpage = $postData['length']; // Rows display per page
		$columnIndex = $postData['order'][0]['column']; // Column index
		$columnName = $postData['columns'][$columnIndex]['data']; // Column name
		$columnSortOrder = $postData['order'][0]['dir']; // asc or desc
		$searchValue = $postData['search']['value']; // Search value

		//variabel id batch
		$id_batch = $postData['id_batch'];
		$data_batch = $this->get_absensi_batch($id_batch);

		## Search 
		$searchQuery = "";
		if ($searchValue != '') {
			$searchQuery = " (detail_area like '%" . $searchValue .  "%' or region like '%" . $searchValue . "%' or jabatan_name like '%" . $searchValue . "%' or kota_kabupaten like '%" . $searchValue . "%') ";
		}

		## Kondisi Default 
		$kondisiDefaultQuery = "(
			id_absensi_header = " . $id_batch . "
		)";
		//$kondisiDefaultQuery = "";

		## Total number of records without filtering
		$this->db->select('count(*) as allcount');
		$this->db->where($kondisiDefaultQuery);
		$this->db->join('xin_designations', 'xin_absensi_detail.id_jabatan = xin_designations.designation_id', 'left');
		$this->db->join('kabupaten_kota', 'xin_absensi_detail.id_area = kabupaten_kota.id_kab_kota_bps', 'left');
		$records = $this->db->get('xin_absensi_detail')->result();
		$totalRecords = $records[0]->allcount;

		## Total number of record with filtering
		$this->db->select('count(*) as allcount');
		$this->db->where($kondisiDefaultQuery);
		if ($searchQuery != '') {
			$this->db->where($searchQuery);
		}
		$this->db->join('xin_designations', 'xin_absensi_detail.id_jabatan = xin_designations.designation_id', 'left');
		$this->db->join('kabupaten_kota', 'xin_absensi_detail.id_area = kabupaten_kota.id_kab_kota_bps', 'left');
		$records = $this->db->get('xin_absensi_detail')->result();
		$totalRecordwithFilter = $records[0]->allcount;

		## Fetch records
		$this->db->select('xin_absensi_detail.id');
		$this->db->select('xin_absensi_detail.nik');
		$this->db->select('xin_absensi_detail.nip');
		$this->db->select('xin_absensi_detail.fullname');
		$this->db->select('xin_designations.designation_name as jabatan_name');
		$this->db->select('kabupaten_kota.nama as kota_kabupaten');
		$this->db->select('xin_absensi_detail.detail_area');
		$this->db->select('xin_absensi_detail.region');
		$this->db->select('xin_absensi_detail.hk_target');
		// $this->db->select('xin_absensi_detail.hk_actual');
		// $this->db->select('xin_absensi_detail.hk_allowance');
		$this->db->select('xin_absensi_detail.status_hitung');
		$this->db->select('xin_absensi_detail.catatan_hitung');
		$this->db->where($kondisiDefaultQuery);
		if ($searchQuery != '') {
			$this->db->where($searchQuery);
		}
		$this->db->order_by($columnName, $columnSortOrder);
		$this->db->limit($rowperpage, $start);
		$this->db->join('xin_designations', 'xin_absensi_detail.id_jabatan = xin_designations.designation_id', 'left');
		$this->db->join('kabupaten_kota', 'xin_absensi_detail.id_area = kabupaten_kota.id_kab_kota_bps', 'left');
		$records = $this->db->get('xin_absensi_detail')->result();

		#Debugging variable
		$tes_query = $this->db->last_query();
		//print_r($tes_query);

		$data = array();

		foreach ($records as $record) {

			$hitung = "";

			if ($record->status_hitung == 0) {
				if (($data_batch['id_saltab_temp'] == "") || ($data_batch['id_saltab_temp'] == null)) {
					$hitung = "";
				} else {
					$hitung = '</br><button type="button" onclick="hitungDetailAbsensi(' . $record->id . ')" class="btn btn-xs btn-outline-twitter" >HITUNG</button>';
				}
				$status_hitung_text = "<font style='color: rgba(133, 15, 15, 1);'><strong>[BELUM HITUNG]</strong></font>";
			} else if ($record->status_hitung == 1) {
				$status_hitung_text = "<font style='color: rgb(23, 124, 38);'><strong>[SUDAH HITUNG]</strong></font>";
			} else if ($record->status_hitung == 2) {
				if (($data_batch['id_saltab_temp'] == "") || ($data_batch['id_saltab_temp'] == null)) {
					$hitung = "";
				} else {
					$hitung = '</br><button type="button" onclick="hitungDetailAbsensi(' . $record->id . ')" class="btn btn-xs btn-outline-twitter" >HITUNG</button>';
				}
				$status_hitung_text = "<font style='color: rgba(133, 15, 15, 1);'><strong>[GAGAL HITUNG] - " . $record->catatan_hitung . "</strong></font>";
			}
			$view = '<button type="button" onclick="lihatDetailAbsensi(' . $record->id . ')" class="btn btn-xs btn-outline-twitter" >VIEW</button>';
			$edit = '</br><button type="button" onclick="editDetailAbsensi(' . $record->id . ')" class="btn btn-xs btn-outline-success" >EDIT</button>';
			// $esaltab = '<a href="' . site_url() . 'admin/importexceleslip/eslip_temp2/' . $record->nip . '/' . $record->secid . '" class="d-block text-primary" target="_blank"><button type="button" class="btn btn-xs btn-outline-success">E-SLIP</button></a>';
			$delete = '</br><button type="button" onclick="deleteDetailAbsensi(' . $record->id . ')" class="btn btn-xs btn-outline-danger" >DELETE</button>';

			// $teslinkview = 'type="button" onclick="lihatAddendum(' . $addendum_id_encrypt . ')" class="btn btn-xs btn-outline-twitter" >VIEW</button>';

			$data[] = array(
				"aksi" => $view . $edit . $delete,
				"nik" => $record->nik . "</br>" . $status_hitung_text,
				"fullname" => $record->nip . " - " . strtoupper($record->fullname),
				"jabatan_name" => strtoupper($record->jabatan_name),
				"kota_kabupaten" => strtoupper($record->kota_kabupaten),
				"detail_area" => strtoupper($record->detail_area),
				"region" => strtoupper($record->region),
				"hk_target" => $record->hk_target,
				// "hk_actual" => $record->hk_actual,
				// "hk_allowance" => $record->hk_allowance,
				// $this->get_nama_karyawan($record->upload_by)
			);
		}

		## Response
		$response = array(
			"draw" => intval($draw),
			"iTotalRecords" => $totalRecords,
			"iTotalDisplayRecords" => $totalRecordwithFilter,
			"aaData" => $data
		);
		//print_r($this->db->last_query());
		//die;

		return $response;
	}

	function get_absensi_batch($id)
	{

		$this->db->select('*');
		$this->db->from('xin_absensi_header');
		$this->db->where('id', $id);

		$query = $this->db->get()->row_array();

		return $query;
	}

	function get_ratecard_by_project_sub($project_id, $sub_project_id)
	{
		$this->db->select('*');
		$this->db->from('xin_ratecad_header');
		$this->db->where('project_id', $project_id);
		$this->db->where('sub_project_id', $sub_project_id);
		$this->db->order_by('periode_start', 'desc');

		$query = $this->db->get()->row_array();

		return $query;
	}

	function get_ratecard_detail_by_id($id_ratecard)
	{
		$this->db->select('*');
		$this->db->from('xin_ratecad_detail');
		$this->db->where('id_ratecard_header', $id_ratecard);

		$query = $this->db->get()->result_array();

		return $query;
	}

	function get_ratecard_detail_custom($id_ratecard, $custom)
	{
		$this->db->select('*');
		$this->db->from('xin_ratecad_detail');
		$this->db->where('id_ratecard_header', $id_ratecard);
		$this->db->where($custom);

		$query = $this->db->get()->row_array();

		return $query;
	}

	function get_list_detail_absensi($id_batch = null)
	{
		## Kondisi Default 
		$kondisiDefaultQuery = "(
			id_absensi_header = " . $id_batch . "
		)";
		//$kondisiDefaultQuery = "";

		## Fetch records
		$this->db->select('xin_absensi_detail.*');
		$this->db->select('xin_designations.designation_name as jabatan_name');
		$this->db->select('kabupaten_kota.nama as kota_kabupaten');
		$this->db->where($kondisiDefaultQuery);
		$this->db->join('xin_designations', 'xin_absensi_detail.id_jabatan = xin_designations.designation_id');
		$this->db->join('kabupaten_kota', 'xin_absensi_detail.id_area = kabupaten_kota.id_kab_kota_bps');
		$records = $this->db->get('xin_absensi_detail')->result_array();

		return $records;
	}

	function get_data_detail_absensi($id_detail = null)
	{
		## Fetch records
		$this->db->select('*');
		$this->db->where('id', $id_detail);
		$records = $this->db->get('xin_absensi_detail')->row_array();

		return $records;
	}

	function get_data_kontrak($id_kontrak = null)
	{
		## Fetch records
		$this->db->select('*');
		$this->db->where('contract_id', $id_kontrak);
		$records = $this->db->get('xin_employee_contract')->row_array();

		return $records;
	}

	function get_tabel_perhitungan($project_id = null, $sub_project_id = null)
	{
		$this->db->select('*');
		$this->db->from('xin_saltab_hitung');
		$this->db->where('project_id', $project_id);
		$this->db->where('sub_project_id', $sub_project_id);

		$query = $this->db->get()->row_array();

		return $query;
	}

	function get_fungsi_perhitungan($id_hitung_master)
	{
		$this->db->select('*');
		$this->db->from('xin_saltab_hitung_master');
		$this->db->where('id', $id_hitung_master);

		$query = $this->db->get()->row_array(); //nama_fungsi

		if (empty($query)) {
			return "";
		} else return $query['nama_fungsi'];
	}

	function get_perbandingan_mpp_absensi_saltab_temp($id_saltab_temp, $id_absensi)
	{
		$this->db->select('mpp');
		$this->db->from('xin_absensi_header');
		$this->db->where('id', $id_absensi);

		$query_absensi = $this->db->get()->row_array(); //nama_fungsi

		if (empty($query_absensi)) {
			return "";
		} else {
			$this->db->select('total_mpp');
			$this->db->from('xin_saltab_bulk');
			$this->db->where('id', $id_saltab_temp);

			$query_saltab = $this->db->get()->row_array(); //nama_fungsi
			if (empty($query_saltab)) {
				return "";
			} else {
				if ((int)$query_saltab['total_mpp'] == (int)$query_absensi['mpp']) {
					$html_font = "<font style='color: rgb(23, 124, 38);'>";
				} else {
					$html_font = "<font style='color: rgba(133, 15, 15, 1);'>";
				}
				return $html_font . "<strong>[ Progress " . (((float)$query_saltab['total_mpp'] / (float)$query_absensi['mpp']) * 100) . " % ]</br>Berhasil hitung " . $query_saltab['total_mpp'] . " mpp dari total " . $query_absensi['mpp'] . " mpp</strong></font>";
			}
		}
	}

	function create_saltab_header_temp($data_batch_absensi)
	{
		$session = $this->session->userdata('username');
		$nip = $session['employee_id'];

		$data_insert = array(
			"id_absensi" 			=> $data_batch_absensi['id'],
			"periode_cutoff_from" 	=> $data_batch_absensi['saltab_from'],
			"periode_cutoff_to" 	=> $data_batch_absensi['saltab_to'],
			"periode_salary" 		=> $data_batch_absensi['periode_salary'],
			"project_id" 			=> $data_batch_absensi['project_id'],
			"project_name" 			=> $data_batch_absensi['project_name'],
			"sub_project_id" 		=> $data_batch_absensi['sub_project_id'],
			"sub_project_name" 		=> $data_batch_absensi['sub_project_name'],
			"fee" 					=> $data_batch_absensi['fee'],

			'upload_by_id'      	=> $nip,
			'upload_by'      		=> $this->Import_model->get_nama_karyawan($nip),
			'upload_on'      		=> date('Y-m-d H:i:s'),
			'upload_ip'        	 	=> $this->get_client_ip(),
		);

		$this->db->insert('xin_saltab_bulk', $data_insert);

		$id_saltab_header = $this->db->insert_id();

		$this->db->select('*');
		$this->db->from('xin_saltab_bulk');
		$this->db->where('id', $id_saltab_header);

		$query = $this->db->get()->row_array();

		return $query;
	}

	function get_saltab_header_temp($id_saltab_header)
	{
		$this->db->select('*');
		$this->db->from('xin_saltab_bulk');
		$this->db->where('id', $id_saltab_header);

		$query = $this->db->get()->row_array();

		return $query;
	}

	function create_saltab_detail_temp($data_batch_absensi, $data_absensi, $id_header_saltab)
	{
		$data_insert = array(
			"uploadid" 						=> $id_header_saltab,
			"id_absensi_detail" 			=> $data_absensi['id'],
			"status_valid" 					=> $data_absensi['status_valid'],
			"keterangan_valid" 				=> $data_absensi['catatan_status_valid'],
			"status_cek_aktif_rekening" 	=> $data_absensi['status_rekening'],
			"cek_aktif_rekening_on" 		=> $data_batch_absensi['upload_on'],
			"nik" 							=> $data_absensi['nik'],
			"nip" 							=> $data_absensi['nip'],
			"fullname" 						=> $data_absensi['fullname'],
			"sub_project" 					=> $data_batch_absensi['sub_project_name'],
			"jabatan" 						=> $data_absensi['nama_jabatan'],
			"region" 						=> $data_absensi['region'],
			"area" 							=> $data_absensi['detail_area'],
			"hari_kerja" 					=> $data_absensi['hk_total'],
			"gaji_umk" 						=> $data_absensi['umk'],
			"gaji_umk_baru" 				=> $data_absensi['umk'],

			"norek" 						=> $data_absensi['nomor_rek_employee'],
			"id_bank" 						=> $data_absensi['id_bank_employee'],
			"nama_bank" 					=> $data_absensi['nama_bank_employee'],
			"pemilik_rek" 					=> $data_absensi['pemilik_rek_employee'],

			"status_emp" 					=> $data_absensi['status_emp'],
			"nik_verify" 					=> $data_absensi['status_verifikasi_nik'],
			"rek_verify" 					=> $data_absensi['status_verifikasi_norek'],
			"bank_verify" 					=> $data_absensi['status_verifikasi_bank'],
			"pemilik_rek_verify" 			=> $data_absensi['status_verifikasi_pemilik_rekening'],
		);

		$this->db->insert('xin_saltab_temp', $data_insert);

		$id_saltab_detail = $this->db->insert_id();

		$this->db->select('*');
		$this->db->from('xin_saltab_temp');
		$this->db->where('secid', $id_saltab_detail);

		$query = $this->db->get()->row_array();

		return $query;
	}

	function update_data_absensi_record($data_update, $id_absensi_detail)
	{
		// $data_update = array(
		// 	"gaji_diterima" => $data_detail_ratecard['gaji_pokok'],
		// );

		$this->db->where('id', $id_absensi_detail);
		if ($this->db->update('xin_absensi_detail', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function update_data_header_saltab($data_update, $id_header_saltab)
	{
		// $data_update = array(
		// 	"gaji_diterima" => $data_detail_ratecard['gaji_pokok'],
		// );

		$this->db->where('id', $id_header_saltab);
		if ($this->db->update('xin_saltab_bulk', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function get_data_detail_saltab($id_detail_saltab)
	{
		$this->db->select('*');
		$this->db->from('xin_saltab_temp');
		$this->db->where('secid', $id_detail_saltab);

		$query = $this->db->get()->row_array();

		return $query;
	}

	function update_data_detail_saltab($data_update, $id_detail_saltab)
	{
		// $data_update = array(
		// 	"gaji_diterima" => $data_detail_ratecard['gaji_pokok'],
		// );

		$this->db->where('secid', $id_detail_saltab);
		if ($this->db->update('xin_saltab_temp', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function update_data_header_absensi($data_update, $id_header_absensi)
	{
		// $data_update = array(
		// 	"gaji_diterima" => $data_detail_ratecard['gaji_pokok'],
		// );

		$this->db->where('id', $id_header_absensi);
		if ($this->db->update('xin_absensi_header', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function get_data_ter_pajak($kode_marital)
	{
		$this->db->select('janis_ter');
		$this->db->from('mt_marital');
		$this->db->where('kode', $kode_marital);

		$query = $this->db->get()->row_array();

		if (empty($query)) {
			return "";
		} else {
			return $query['janis_ter'];
		}
	}

	function get_data_tarif_pajak($kode_marital, $bruto)
	{
		$this->db->select('tarif');
		$this->db->from('mt_tarif_pph21');
		$this->db->where('jenis_ter', $kode_marital);
		$this->db->where('maksimum_bruto >=', $bruto);

		$query = $this->db->get()->row_array();

		if (empty($query)) {
			return 0;
		} else {
			return $query['tarif'];
		}
	}

	// Function to get the client IP address
	function get_client_ip()
	{
		$ipaddress = '';
		if (isset($_SERVER['HTTP_CLIENT_IP']))
			$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
		else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
		else if (isset($_SERVER['HTTP_X_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
		else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
		else if (isset($_SERVER['HTTP_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_FORWARDED'];
		else if (isset($_SERVER['REMOTE_ADDR']))
			$ipaddress = $_SERVER['REMOTE_ADDR'];
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
	}

	// function gaji_diterima($data_absensi_json, $data_batch_ratecard_json, $id_detail_saltab)
	function gaji_diterima($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		//hitung gaji diterima
		if ((strtoupper($data_kontrak['dm_basic_pay']) == "MONTH") || (strtoupper($data_kontrak['dm_basic_pay']) == "BULAN")  || (strtoupper($data_kontrak['dm_basic_pay']) == "")  || (strtoupper($data_kontrak['dm_basic_pay']) == null)) {
			//cek hk actual vs target
			if ($data_absensi['hk_total'] < $data_absensi['hk_target']) {
				$gaji_diterima = ($data_absensi['hk_total'] / $data_absensi['hk_target']) * $data_kontrak['basic_pay'];
			} else {
				$gaji_diterima = $data_kontrak['basic_pay'];
			}
		} else {
			$gaji_diterima = $data_absensi['hk_total'] * $data_kontrak['basic_pay'];
		}

		$data_update = array(
			// "gaji_umk" => $data_kontrak['umk'],
			// "gaji_umk_baru" => $data_kontrak['umk'],
			"gaji_pokok" => $data_kontrak['basic_pay'],
			"gaji_diterima" => round($gaji_diterima),
		);

		$this->db->where('secid', $id_detail_saltab);
		if ($this->db->update('xin_saltab_temp', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function allow_jabatan($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		if ((strtoupper($data_kontrak['dm_allow_grade']) == "MONTH") || (strtoupper($data_kontrak['dm_allow_grade']) == "BULAN")  || (strtoupper($data_kontrak['dm_allow_grade']) == "")  || (strtoupper($data_kontrak['dm_allow_grade']) == null)) {
			//cek hk
			if ($data_absensi['hk_efektif'] < $data_absensi['hk_target']) {
				$allow_jabatan = ($data_absensi['hk_efektif'] / $data_absensi['hk_target']) * $data_kontrak['allowance_grade'];
			} else {
				$allow_jabatan = $data_kontrak['allowance_grade'];
			}
		} else {
			$allow_jabatan = $data_absensi['hk_efektif'] * $data_kontrak['allowance_grade'];
		}

		$data_update = array(
			"allow_jabatan" => round($allow_jabatan),
		);

		$this->db->where('secid', $id_detail_saltab);
		if ($this->db->update('xin_saltab_temp', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function allow_konsumsi($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		if ((strtoupper($data_kontrak['dm_allow_meal']) == "MONTH") || (strtoupper($data_kontrak['dm_allow_meal']) == "BULAN")  || (strtoupper($data_kontrak['dm_allow_meal']) == "")  || (strtoupper($data_kontrak['dm_allow_meal']) == null)) {
			//cek hk
			if ($data_absensi['hk_efektif'] < $data_absensi['hk_target']) {
				$allow_konsumsi = ($data_absensi['hk_efektif'] / $data_absensi['hk_target']) * $data_kontrak['allowance_meal'];
			} else {
				$allow_konsumsi = $data_kontrak['allowance_meal'];
			}
		} else {
			$allow_konsumsi = $data_absensi['hk_efektif'] * $data_kontrak['allowance_meal'];
		}

		$data_update = array(
			"allow_konsumsi" => round($allow_konsumsi),
		);

		$this->db->where('secid', $id_detail_saltab);
		if ($this->db->update('xin_saltab_temp', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function allow_transport($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		if ((strtoupper($data_kontrak['dm_allow_transport']) == "MONTH") || (strtoupper($data_kontrak['dm_allow_transport']) == "BULAN")  || (strtoupper($data_kontrak['dm_allow_transport']) == "")  || (strtoupper($data_kontrak['dm_allow_transport']) == null)) {
			//cek hk
			if ($data_absensi['hk_efektif'] < $data_absensi['hk_target']) {
				$allow_transport = ($data_absensi['hk_efektif'] / $data_absensi['hk_target']) * $data_kontrak['allowance_transport'];
			} else {
				$allow_transport = $data_kontrak['allowance_transport'];
			}
		} else {
			$allow_transport = $data_absensi['hk_efektif'] * $data_kontrak['allowance_transport'];
		}

		$data_update = array(
			"allow_transport" => round($allow_transport),
		);

		$this->db->where('secid', $id_detail_saltab);
		if ($this->db->update('xin_saltab_temp', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function allow_comunication($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		if ((strtoupper($data_kontrak['dm_allow_komunikasi']) == "MONTH") || (strtoupper($data_kontrak['dm_allow_komunikasi']) == "BULAN")  || (strtoupper($data_kontrak['dm_allow_komunikasi']) == "")  || (strtoupper($data_kontrak['dm_allow_komunikasi']) == null)) {
			//cek hk
			if ($data_absensi['hk_efektif'] < $data_absensi['hk_target']) {
				$allow_comunication = ($data_absensi['hk_efektif'] / $data_absensi['hk_target']) * $data_kontrak['allowance_komunikasi'];
			} else {
				$allow_comunication = $data_kontrak['allowance_komunikasi'];
			}
		} else {
			$allow_comunication = $data_absensi['hk_efektif'] * $data_kontrak['allowance_komunikasi'];
		}

		$data_update = array(
			"allow_comunication" => round($allow_comunication),
		);

		$this->db->where('secid', $id_detail_saltab);
		if ($this->db->update('xin_saltab_temp', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	function adjustment_bruto($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		if ($data_absensi['hk_total'] > $data_absensi['hk_target']) {
			$adjustment_bruto = (($data_absensi['hk_total'] - $data_absensi['hk_target']) / $data_absensi['hk_target']) * $data_kontrak['basic_pay'];
		} else {
			$adjustment_bruto = 0;
		}

		$data_update = array(
			"adjustment_bruto" => round($adjustment_bruto),
			"total_pendapatan_tidak_teratur" => round($adjustment_bruto),
		);

		$this->db->where('secid', $id_detail_saltab);
		if ($this->db->update('xin_saltab_temp', $data_update)) {
			return true;
		} else {
			return false;
		}
	}

	//total 1
	function total_1($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_detail_saltab = $this->get_data_detail_saltab($id_detail_saltab);

		if (empty($data_detail_saltab)) {
			return false;
		} else {
			//perhitungan total 1 (gaji diterima + total allowance + pendapatan tidak teratur - deduction)
			$gaji_diterima = $data_detail_saltab['gaji_diterima'];
			$total_allowance =
				$data_detail_saltab['allow_jabatan']
				+ $data_detail_saltab['allow_keahlian']
				+ $data_detail_saltab['allow_area']
				+ $data_detail_saltab['allow_masakerja']
				+ $data_detail_saltab['allow_konsumsi']
				+ $data_detail_saltab['allow_transport']
				+ $data_detail_saltab['allow_rent']
				+ $data_detail_saltab['allow_comunication']
				+ $data_detail_saltab['allow_parking']
				+ $data_detail_saltab['allow_residence_cost']
				+ $data_detail_saltab['allow_akomodasi']
				+ $data_detail_saltab['allow_device']
				+ $data_detail_saltab['allow_kasir']
				+ $data_detail_saltab['allow_trans_meal']
				+ $data_detail_saltab['allow_trans_rent']
				+ $data_detail_saltab['allow_medicine']
				+ $data_detail_saltab['allow_grooming']
				+ $data_detail_saltab['allow_kehadiran']
				+ $data_detail_saltab['allow_operation']
				+ $data_detail_saltab['allow_pelatihan']
				+ $data_detail_saltab['allow_kinerja']
				+ $data_detail_saltab['allow_disiplin']
				+ $data_detail_saltab['allow_others']
				+ $data_detail_saltab['allow_pph'];
			$pendapatan_tidak_teratur = $data_detail_saltab['total_pendapatan_tidak_teratur'];
			$deduction = $data_detail_saltab['deduction_bruto'];

			$total_1 = $gaji_diterima + $total_allowance + $pendapatan_tidak_teratur - $deduction;

			$data_update = array(
				"total_1" => round($total_1),
			);

			$this->db->where('secid', $id_detail_saltab);
			if ($this->db->update('xin_saltab_temp', $data_update)) {
				return true;
			} else {
				return false;
			}
		}
	}

	//bpjs deduction
	function bpjs_deduction($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_detail_saltab = $this->get_data_detail_saltab($id_detail_saltab);

		if (empty($data_detail_saltab)) {
			return false;
		} else {
			$gaji_pokok = $data_detail_saltab['gaji_pokok'];
			$umk_baru = $data_detail_saltab['gaji_umk_baru'];

			//perhitungan bpjs dan jaminan pensiun
			if ($data_absensi['status_bpjs'] == 1) {
				$bpjs_tk_jkk_jkm = ($umk_baru * 0.54) / 100;
				$bpjs_tk_jht = ($umk_baru * 3.70) / 100;
				$bpjs_ks = ($umk_baru * 4) / 100;
				$jaminan_pensiun = ($umk_baru * 2) / 100;
			} else if ($data_absensi['status_bpjs'] == 2) {
				$bpjs_tk_jkk_jkm = 0;
				$bpjs_tk_jht = 0;
				$bpjs_ks = ($umk_baru * 4) / 100;
				$jaminan_pensiun = 0;
			} else if ($data_absensi['status_bpjs'] == 3) {
				$bpjs_tk_jkk_jkm = ($umk_baru * 0.54) / 100;
				$bpjs_tk_jht = ($umk_baru * 3.70) / 100;
				$bpjs_ks = 0;
				$jaminan_pensiun = ($umk_baru * 2) / 100;
			} else {
				$bpjs_tk_jkk_jkm = 0;
				$bpjs_tk_jht = 0;
				$bpjs_ks = 0;
				$jaminan_pensiun = 0;
			}


			$data_update = array(
				"bpjs_tk_deduction_jkk_jkm" => round($bpjs_tk_jkk_jkm),
				"bpjs_tk_deduction_jht" => round($bpjs_tk_jht),
				"bpjs_ks_deduction" => round($bpjs_ks),
				"jaminan_pensiun_deduction" => round($jaminan_pensiun),
			);

			$this->db->where('secid', $id_detail_saltab);
			if ($this->db->update('xin_saltab_temp', $data_update)) {
				return true;
			} else {
				return false;
			}
		}
	}

	//total 2
	function total_2($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_detail_saltab = $this->get_data_detail_saltab($id_detail_saltab);

		if (empty($data_detail_saltab)) {
			return false;
		} else {
			//perhitungan total 2 (total 1 + bpjs_tk_jkk_jkm + bpjs_tk_jht + bpjs_ks + jaminan_pensiun)
			$total_1 = $data_detail_saltab['total_1'];
			$bpjs_tk_jkk_jkm = $data_detail_saltab['bpjs_tk_deduction_jkk_jkm'];
			$bpjs_tk_jht = $data_detail_saltab['bpjs_tk_deduction_jht'];
			$bpjs_ks = $data_detail_saltab['bpjs_ks_deduction'];
			$jaminan_pensiun = $data_detail_saltab['jaminan_pensiun_deduction'];
			$biaya_aplikasi = $data_absensi['biaya_aplikasi'];

			$total_2 = $total_1 + $bpjs_tk_jkk_jkm + $bpjs_tk_jht + $bpjs_ks + $jaminan_pensiun + $biaya_aplikasi;

			$data_update = array(
				"total_2" => round($total_2),
			);

			$this->db->where('secid', $id_detail_saltab);
			if ($this->db->update('xin_saltab_temp', $data_update)) {
				return true;
			} else {
				return false;
			}
		}
	}

	//bpjs deduction thp
	function bpjs_deduction_thp($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_detail_saltab = $this->get_data_detail_saltab($id_detail_saltab);

		if (empty($data_detail_saltab)) {
			return false;
		} else {
			$gaji_pokok = $data_detail_saltab['gaji_pokok'];
			$umk_baru = $data_detail_saltab['gaji_umk_baru'];

			//perhitungan bpjs dan jaminan pensiun
			if ($data_absensi['status_bpjs'] == 1) {
				if ($data_detail_saltab['bpjs_tk_deduction_jkk_jkm'] > 0) {
					$bpjs_tk = ($umk_baru * 2) / 100;
				} else {
					$bpjs_tk = 0;
				}

				if ($data_detail_saltab['bpjs_ks_deduction'] > 0) {
					$bpjs_ks = ($umk_baru * 1) / 100;
				} else {
					$bpjs_ks = 0;
				}

				if ($data_detail_saltab['jaminan_pensiun_deduction'] > 0) {
					$jaminan_pensiun = ($umk_baru * 1) / 100;
				} else {
					$jaminan_pensiun = 0;
				}
			} else if ($data_absensi['status_bpjs'] == 2) {
				$bpjs_tk = 0;

				if ($data_detail_saltab['bpjs_ks_deduction'] > 0) {
					$bpjs_ks = ($umk_baru * 1) / 100;
				} else {
					$bpjs_ks = 0;
				}

				$jaminan_pensiun = 0;
			} else if ($data_absensi['status_bpjs'] == 3) {
				if ($data_detail_saltab['bpjs_tk_deduction_jkk_jkm'] > 0) {
					$bpjs_tk = ($umk_baru * 2) / 100;
				} else {
					$bpjs_tk = 0;
				}

				$bpjs_ks = 0;

				if ($data_detail_saltab['jaminan_pensiun_deduction'] > 0) {
					$jaminan_pensiun = ($umk_baru * 1) / 100;
				} else {
					$jaminan_pensiun = 0;
				}
			} else {
				$bpjs_tk = 0;
				$bpjs_ks = 0;
				$jaminan_pensiun = 0;
			}

			$data_update = array(
				"bpjs_tk" => round($bpjs_tk),
				"bpjs_ks" => round($bpjs_ks),
				"jaminan_pensiun" => round($jaminan_pensiun),
			);

			$this->db->where('secid', $id_detail_saltab);
			if ($this->db->update('xin_saltab_temp', $data_update)) {
				return true;
			} else {
				return false;
			}
		}
	}

	//pph 21
	function pph_21($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_detail_saltab = $this->get_data_detail_saltab($id_detail_saltab);

		if (empty($data_detail_saltab)) {
			return false;
		} else {
			$pendapatan_tidak_teratur = $data_detail_saltab['total_pendapatan_tidak_teratur'];
			$total_1 = $data_detail_saltab['total_1'];
			$pendapatan_teratur = $total_1 - $pendapatan_tidak_teratur;
			$gaji_pokok = $data_detail_saltab['gaji_pokok'];

			//perhitungan bpjs dan jaminan pensiun
			$jkk = ($gaji_pokok * 0.24) / 100;
			$jkm = ($gaji_pokok * 0.30) / 100;
			$kesehatan = ($gaji_pokok * 4) / 100;

			$total_pendapatan_bruto = round($pendapatan_teratur) + round($jkk) + round($jkm) + round($kesehatan);
			$bruto_inclcude_pendapatan_tidak_teratur = $total_pendapatan_bruto + $pendapatan_tidak_teratur;

			$ter_pajak = $this->get_data_ter_pajak($data_absensi['status_nikah']);
			//bikin fungsi menentukan TER
			$persentasi_ter = $this->get_data_tarif_pajak($ter_pajak, $bruto_inclcude_pendapatan_tidak_teratur);

			$pph_bulan_ini = ($bruto_inclcude_pendapatan_tidak_teratur * $persentasi_ter) / 100;

			$data_update = array(
				"pph_21" => round($pph_bulan_ini),
			);

			$this->db->where('secid', $id_detail_saltab);
			if ($this->db->update('xin_saltab_temp', $data_update)) {
				return true;
			} else {
				return false;
			}
		}
	}

	//total thp
	function total_thp($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_detail_saltab = $this->get_data_detail_saltab($id_detail_saltab);

		if (empty($data_detail_saltab)) {
			return false;
		} else {
			$total_1 = $data_detail_saltab['total_1'];
			$bpjs_tk = $data_detail_saltab['bpjs_tk'];
			$bpjs_ks = $data_detail_saltab['bpjs_ks'];
			$jaminan_pensiun = $data_detail_saltab['jaminan_pensiun'];
			$pph_21 = $data_detail_saltab['pph_21'];
			$deduction = $data_detail_saltab['deduction'];
			$adjustment = $data_detail_saltab['adjustment'];

			$total_thp = $total_1 - $bpjs_tk - $bpjs_ks - $jaminan_pensiun - $pph_21 - $deduction + $adjustment;

			$data_update = array(
				"total_thp" => $total_thp,
			);

			$this->db->where('secid', $id_detail_saltab);
			if ($this->db->update('xin_saltab_temp', $data_update)) {
				return true;
			} else {
				return false;
			}
		}
	}
}
