<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contracts_model extends CI_Model {
 
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

	// Function to update kontrak in table
	public function update_kontrak($data, $id){
		$this->db->where('uniqueid', $id);
		if( $this->db->update('xin_employee_contract',$data)) {
			return true;
		} else {
			return false;
		}		
	}
 
	public function get_all_contract_type()
	{
	  return $this->db->get("xin_contract_type");
	}
	 
	 public function read_meeting_information($id) {
	
		$sql = 'SELECT * FROM xin_meetings WHERE meeting_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}	
	public function get_company_meetings($company_id) {
	
		$sql = 'SELECT * FROM xin_meetings WHERE company_id = ?';
		$binds = array($company_id);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	public function get_employee_meetings($id) {
		
		$sql = "SELECT * FROM xin_meetings WHERE employee_id like '%$id,%' or employee_id like '%,$id%' or employee_id = '$id'";
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
	 	return $query;
	}
	
	// Function to add record in table
	public function add($data){
		$this->db->insert('xin_meetings', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	
	// Function to Delete selected record from table
	public function delete_meeting_record($id){
		$this->db->where('meeting_id', $id);
		$this->db->delete('xin_meetings');
		
	}
	
	// Function to update record in table
	public function update_record($data, $id){
		$this->db->where('meeting_id', $id);
		if( $this->db->update('xin_meetings',$data)) {
			return true;
		} else {
			return false;
		}		
	}


	function get_list_contract($postData = null)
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

		//variabel filter (diambil dari post ajax di view)
		$project_id = $postData['project_id'];

		$idsession = $postData['idsession'];
		$filterProject = "";

		## Search 
		$searchQuery = "";
		if ($searchValue != '') {
			$searchQuery = " (employee_id like '%" . $searchValue . "%' 
			or fullname like'%" . $searchValue . "%' ) ";
		}


		//AND project in (SELECT project_id FROM xin_projects_akses WHERE nip = " . $idsession . ")

		## Kondisi Default 
		$kondisiDefaultQuery = "(`status_pkwt` = '1')";

		//kalau ada input filter
		//project
		if (($project_id != null) && ($project_id != "") && ($project_id != '0')) {
			$filterProject = "(
			project = " . $project_id . "
		)";
		} else {
			//$filterProject = "(project in (SELECT project_id FROM xin_projects_akses WHERE nip = " . $idsession . ")";
			$filterProject = "project in (SELECT project_id FROM xin_projects_akses WHERE nip = " . $idsession . ")";
			//$filterProject = "";
		}


		## Total number of records without filtering
		$this->db->select('count(*) as allcount');
		$this->db->where($kondisiDefaultQuery);
		if ($filterProject != '') {
			$this->db->where($filterProject);
		}

		$records = $this->db->get('xin_employee_contract')->result();
		$totalRecords = $records[0]->allcount;

		## Total number of record with filtering
		$this->db->select('count(*) as allcount');
		if ($searchQuery != '') {
			$this->db->where($searchQuery);
		}
		$this->db->where($kondisiDefaultQuery);
		if ($filterProject != '') {
			$this->db->where($filterProject);
		}




		$records = $this->db->get('xin_employee_contract')->result();
		$totalRecordwithFilter = $records[0]->allcount;

		## Fetch records
		// $this->db->select('*');

		$this->db->select('contract_id ');
		$this->db->select('status_pkwt');
		$this->db->select('employee_id');
		$this->db->select('fullname');
		$this->db->select('from_date');
		$this->db->select('to_date');
		$this->db->select('approve_hrd_date');
		if ($searchQuery != '') {
			$this->db->where($searchQuery);
		}
		$this->db->where($kondisiDefaultQuery);
		if ($filterProject != '') {
			$this->db->where($filterProject);
		}

		$this->db->order_by($columnName, $columnSortOrder);
		//$this->db->order_by('request_empon', 'desc');
		$this->db->limit($rowperpage, $start);
		$records = $this->db->get('xin_employee_contract')->result();
		$tes_query = $this->db->last_query();

		$data = array();
		$i = 1;

		foreach ($records as $record) {

			// $status_migrasi = "";
			// $editReq = '<a href="' . site_url() . 'admin/employee_request_cancelled/request_edit/' . $record->secid . '" class="d-block text-primary" target="_blank"><button type="button" class="btn btn-xs btn-outline-success">EDIT</button></a>';

			// $view_profile = '<button onclick="show_profile(' . $record->secid . ')" class="btn btn-xs btn-outline-success">EDIT DATA</button>';

			// $cancel = '<button type="button" class="btn btn-xs btn-outline-danger" data-toggle="modal" data-target=".edit-modal-data" data-company_id="@' . $record->secid . '">TOLAK</button>';

			// $noteHR = '<button type="button" class="btn btn-xs btn-outline-warning" data-toggle="modal" data-target=".edit-modal-data" data-company_id="!' . $record->secid . '">note</button>';


			$viewPkwt = '<button onclick="show_profile(' . $record->contract_id . ')" class="btn btn-xs btn-outline-twitter">LIHAT</button>';

			$sambung_periode = "";
			if (($record->from_date == null) || ($record->from_date == "")) {
				if (($record->to_date == null) || ($record->to_date == "")) {
					$sambung_periode = " -- ";
				} else {
					$sambung_periode = " s/d ";
				}
			} else {
				$sambung_periode = " s/d ";
			}


			// $check_employee_active = $this->Employees_model->check_employee_active($record->nik_ktp);
			// if (is_null($check_employee_active)) {
			// 	$alredy_active = '';
			// } else {
			// 	$alredy_active = '<a href="' . site_url() . 'admin/employees/emp_view/' . $check_employee_active['employee_id'] . '" class="text-primary" target="_blank">

			// 	<button type="button" class="btn btn-xs btn-outline-danger">KARYAWAN AKTIF</button>

			// 	</a>';
			// }




			// $var_subproject = '<strong>' . $this->get_nama_sub_project($record->sub_project) . '</strong>';
			// $var_project = '<h6 style="color: grey; font-size: 11px;">' . $this->get_nama_project($record->project) . '</h6>';

			// $var_jabatan = '<strong>' . strtoupper($this->get_nama_jabatan($record->posisi)) . '</strong>';
			// $var_penempatan = '<h6 style="color: grey; font-size: 11px;">' . $record->penempatan . '</h6>';

			// $var_gapok = '<strong>' . $this->Xin_model->rupiah($record->gaji_pokok) . '</strong>';

			

			$var_nip = '<strong>' . $record->employee_id . '</strong>';
			$var_fullname = '<h6 style="color: grey; font-size: 11px;">' . $record->fullname . '</h6>';

			$data[] = array(
				"aksi" 			=> $viewPkwt,
				"employee_id" 	=> $var_nip . $var_fullname,
				"project" 		=> 'project',
				"posisi" 		=> 'posisi',
				"periode" 		=> 'periode',
				"send" 			=> 'send',
				"status" 		=> 'status',
				"approve_hrd_date" 		=> $record->approve_hrd_date,

			);

			$i++;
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

}
?>
