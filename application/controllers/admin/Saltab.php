<?php

/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the dndsoft License
 * that is bundled with this package in the file license.txt.
 * @author   dndsoft
 * @author-email  komputer.dnd@gmail.com
 * @copyright  Copyright © dndsoft.my.id All Rights Reserved
 */
if (!defined('BASEPATH')) exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Saltab extends MY_Controller
{

	/*Function to set JSON output*/
	public function output($Return = array())
	{
		/*Set response header*/
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		/*Final JSON response*/
		exit(json_encode($Return));
	}

	public function __construct()
	{
		parent::__construct();
		//load the models
		$this->load->library('session');

		$this->load->model('Import_model');
		$this->load->model('Saltab_model');
		$this->load->model("Project_model");
		$this->load->model("Subproject_model");
		$this->load->model("Employees_model");
		$this->load->model("Xin_model");
		$this->load->model('Rekening_model');

		$this->load->model("Register_model");
		$this->load->model("Department_model");
		$this->load->model("Designation_model");
		$this->load->model("Roles_model");
		$this->load->model("Location_model");
		$this->load->model("Company_model");
		$this->load->model("Timesheet_model");
		$this->load->model("Assets_model");
		// $this->load->model("Training_model");
		// $this->load->model("Trainers_model");
		// $this->load->model("Awards_model");
		$this->load->model("Travel_model");
		$this->load->model("Tickets_model");
		$this->load->model("Transfers_model");
		$this->load->model("Promotion_model");
		$this->load->model("Complaints_model");
		$this->load->model("Warning_model");
		$this->load->model("Payroll_model");
		$this->load->model("Events_model");
		$this->load->model("Meetings_model");
		$this->load->model('Exin_model');

		$this->load->model('Pkwt_model');
		$this->load->model('Xin_model');

		$this->load->library("pagination");
		$this->load->library('Pdf');
		//$this->load->library("phpspreadsheet");
		$this->load->helper('string');
		$this->load->library('ciqrcode');
	}

	public function index()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->lang->line('xin_hr_imports') . ' | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = $this->lang->line('xin_hr_imports');
		$data['path_url'] = 'hrpremium_import';
		$data['all_companies'] = $this->Xin_model->get_companies();
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('127', $role_resources_ids) || in_array('127', $role_resources_ids)) {
			$data['subview'] = $this->load->view("admin/import_excel/hr_import_excel", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data); //page load
		} else {
			redirect('admin/dashboard');
		}
	}

	// import absensi
	public function import_absensi()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['all_projects'] = $this->Project_model->get_project_maping($session['employee_id']);
		$data['title'] = 'Import Data Absensi | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Import Data Absensi';
		$data['path_url'] = 'emp_view';
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('516', $role_resources_ids)) {
			$data['subview'] = $this->load->view("admin/import_excel/import_absensi", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data); //page load
		} else {
			redirect('admin/dashboard');
		}
	}

	//load datatables list batch absensi
	public function list_batch_absensi()
	{

		// POST data
		$postData = $this->input->post();

		// Get data
		$data = $this->Saltab_model->list_batch_absensi($postData);

		echo json_encode($data);
	}

	function upload_dokumen()
	{
		$postData = $this->input->post();
		$identifier = $postData['identifier'];
		$image = $_FILES;
		$return_file_data = array();
		foreach ($image as $key => $img) {
			$ext = pathinfo($img['name'], PATHINFO_EXTENSION);
			$name = pathinfo($img['name'], PATHINFO_FILENAME);
			$yearmonth = date('Y/m');

			if ($identifier == "absensi") {
				if (!is_dir('./uploads/document/excel_absensi/' . $yearmonth)) {
					mkdir('./uploads/document/excel_absensi/' . $yearmonth, 0777, TRUE);
				}
				if (!empty($img['name'])) {
					$config['upload_path'] = './uploads/document/excel_absensi/' . $yearmonth;
					$config['allowed_types'] = '*';
					// $config['max_size'] = '100'; 
					// $config['max_width'] = '1024';
					// $config['max_height'] = '768';
					$config['overwrite'] = FALSE;
					$config['file_name'] = 'absensi_' . $postData['project'] . '_' . $postData['sub_project'] . '_' . $postData['periode_salary'] . '_' . time();
					// $config['file_name'] = 'absensi' . '_' . time();

					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload($key)) {
						$error = array('error' => $this->upload->display_errors());
						print_r($error);
						die;
					} else {
						$nama_file = $this->upload->data('file_name');
						$file_type = $this->upload->data('file_type');
						$path_file = '/uploads/document/excel_absensi/' . $yearmonth . '/';
						$file_data = $path_file . $nama_file;
						// $this->Screening_model->save_dokumen($file_data, $postData['nip'], $name);

						// $path_file_return = 'https://karir.onecorp.co.id/uploads/document/ktp/' . $yearmonth . '/';
						// $path_file_return = 'http://localhost/appjoborder/uploads/document/ktp/' . $yearmonth . '/';
						// $file_data_return = $path_file_return . $nama_file;
						$return_file_data[] = array(
							"link_file" => $file_data,
							"type_file" => $file_type,
						);
					}
				}
			}
		}

		echo json_encode($return_file_data);
		// $this->load->view('imgtest');
	}

	public function download_template_absensi()
	{
		// POST data
		$postData = $this->input->post();

		$spreadsheet = new Spreadsheet(); // instantiate Spreadsheet
		$spreadsheet->getActiveSheet()->setTitle('Absensi'); //nama Spreadsheet yg baru dibuat

		$tabel_saltab = $this->Saltab_model->get_absensi_table();

		$header_tabel_saltab = array_column($tabel_saltab, 'nama_tabel');
		$header2_tabel_saltab = array_column($tabel_saltab, 'alias');
		$jumlah_data = count($header_tabel_saltab);
		//$tes = print_r($tabel_saltab);

		//add 1 day
		$original_date = $postData['absensi_from'];

		for ($x = 0; $x <= 30; $x++) {
			//add 1 hari
			$new_date = date('(D) Y-m-d', strtotime($original_date . ' +' . $x . ' day'));
			$hari_ke = date('N', strtotime($original_date . ' +' . $x . ' day'));

			// $cellRef = Coordinate::stringFromColumnIndex($x + 1);

			// $spreadsheet
			// 	->getActiveSheet()
			// 	->getStyle($cellRef)
			// 	->getFill()
			// 	->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			// 	->getStartColor()
			// 	->setARGB('FF0000');

			// $spreadsheet->getActiveSheet()
			// 	->getStyle($cellRef)
			// 	->getFill()
			// 	->setFillType(Fill::FILL_SOLID)
			// 	->getStartColor()
			// 	->setARGB('FF0000FF');

			//replace hari kerja ke tanggal
			if (($key = array_search("Hari Kerja " . ($x + 1) . "", $header2_tabel_saltab)) !== false) {
				if ($hari_ke == 7) {
					$cellRef = Coordinate::stringFromColumnIndex($key + 1);

					$spreadsheet->getActiveSheet()
						->getStyle($cellRef)
						->getFill()
						->setFillType(Fill::FILL_SOLID)
						->getStartColor()
						->setARGB(Color::changeBrightness("FF0000", 0.7));

					// $spreadsheet->getActiveSheet()
					// 	->getStyle($cellRef)
					// 	->getFill()
					// 	->setFillType(Fill::FILL_SOLID)
					// 	->getStartColor()
					// 	->setARGB('FFC7CE');
				}

				$header2_tabel_saltab[$key] = $new_date;
			}
		}

		$spreadsheet->getDefaultStyle()->getNumberFormat()->setFormatCode('@');

		//isi cell dari array
		$spreadsheet->getActiveSheet()
			->fromArray(
				$header_tabel_saltab,   // The data to set
				NULL,
				'A1'
			);

		$spreadsheet->getActiveSheet()
			->fromArray(
				$header2_tabel_saltab,   // The data to set
				NULL,
				'A2'
			);


		//set header background color
		$maxDataRow = $spreadsheet->getActiveSheet()->getHighestDataRow();
		$maxDataColumn = $spreadsheet->getActiveSheet()->getHighestDataColumn();

		$spreadsheet
			->getActiveSheet()
			->getStyle("A2:{$maxDataColumn}{$maxDataRow}")
			->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()
			->setARGB('BFBFBF');

		//Isi data karyawan aktif di template
		$detail_saltab = $this->Saltab_model->get_employee_aktif($postData['project_id'], $postData['sub_project_id']);

		$length_data = count($detail_saltab);

		// $spreadsheet->getActiveSheet()
		// 	->fromArray(
		// 		$detail_saltab,   // The data to set
		// 		NULL,
		// 		'A3'
		// 	);

		if ($length_data < 1) {
			//do nothing
		} else {
			$length_array = count($detail_saltab[0]);

			for ($i = 0; $i < $length_data; $i++) {
				for ($j = 0; $j < $length_array; $j++) {
					// $cell = chr($j + 65) . ($i);
					$spreadsheet->getActiveSheet()->getCell([$j + 1, $i + 3])->setvalueExplicit($detail_saltab[$i][$j], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
					// $spreadsheet->getActiveSheet()->getColumnDimensionByColumn($i)->setAutoSize(true);
				}
			}
		}

		//set column width jadi auto size
		for ($i = 1; $i <= $jumlah_data; $i++) {
			$spreadsheet->getActiveSheet()->getColumnDimensionByColumn($i)->setAutoSize(true);
		}

		//set wrap text untuk row ke 1
		$spreadsheet->getActiveSheet()->getStyle('1:2')
			->getAlignment()->setWrapText(true);

		//set vertical dan horizontal alignment text untuk row ke 1
		$spreadsheet->getActiveSheet()->getStyle('1:2')
			->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('1:2')
			->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);


		//Buat sheet Master Kota Kabupaten
		$sheet2 = $spreadsheet->createSheet(); // createSheet() returns the new sheet object
		$sheet2->setTitle('Master Kota Kabupaten'); // Set the title for the second sheet

		$tabel_kota_kabupaten = $this->Import_model->get_data_kota_kabupaten();

		$sheet2->setCellValue('A1', 'ID AREA PENGGAJIAN');
		$sheet2->setCellValue('B1', 'NAMA KOTA KABUPATEN');

		$activeWorksheet = $spreadsheet->setActiveSheetIndexByName('Master Kota Kabupaten');

		$spreadsheet->getDefaultStyle()->getNumberFormat()->setFormatCode('@');

		//isi cell dari array
		$spreadsheet->getActiveSheet()
			->fromArray(
				$tabel_kota_kabupaten,   // The data to set
				NULL,
				'A2'
			);

		//set column width jadi auto size
		for ($i = 1; $i <= 2; $i++) {
			$spreadsheet->getActiveSheet()->getColumnDimensionByColumn($i)->setAutoSize(true);
		}

		//set header background color
		$spreadsheet
			->getActiveSheet()
			->getStyle("A1:B1")
			->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()
			->setARGB('BFBFBF');


		//Buat sheet Master Mapping project - jabatan
		$sheet3 = $spreadsheet->createSheet(); // createSheet() returns the new sheet object
		$sheet3->setTitle('Master Project Posisi'); // Set the title for the second sheet

		$tabel_project_jabatan = $this->Import_model->get_data_mapping_project_posisi();

		$sheet3->setCellValue('A1', 'ID PROJECT');
		$sheet3->setCellValue('B1', 'NAMA PROJECT');
		$sheet3->setCellValue('C1', 'ID ENTITAS/SUB PROJECT');
		$sheet3->setCellValue('D1', 'NAMA ENTITAS/SUB PROJECT');
		$sheet3->setCellValue('E1', 'ID JABATAN');
		$sheet3->setCellValue('F1', 'NAMA JABATAN');

		$activeWorksheet = $spreadsheet->setActiveSheetIndexByName('Master Project Posisi');

		$spreadsheet->getDefaultStyle()->getNumberFormat()->setFormatCode('@');

		//isi cell dari array
		$spreadsheet->getActiveSheet()
			->fromArray(
				$tabel_project_jabatan,   // The data to set
				NULL,
				'A2'
			);

		//set column width jadi auto size
		for ($i = 1; $i <= 6; $i++) {
			$spreadsheet->getActiveSheet()->getColumnDimensionByColumn($i)->setAutoSize(true);
		}

		//set header background color
		$spreadsheet
			->getActiveSheet()
			->getStyle("A1:F1")
			->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()
			->setARGB('BFBFBF');

		//aktifkan sheet pertama
		$spreadsheet->setActiveSheetIndex(0);

		//----------------Buat File Untuk Download--------------
		$writer = new Xlsx($spreadsheet); // instantiate Xlsx
		//$writer->setPreCalculateFormulas(false);

		$filename = 'Template Absensi'; // set filename for excel file to be exported

		header('Content-Type: application/vnd.ms-excel'); // generate excel file
		header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
		header('Cache-Control: max-age=0');

		$writer->save('php://output');	// download file 
		//$writer->save('./absen/tes2.xlsx');	// download file 
	}

	/*
    |-------------------------------------------------------------------
    | Import Excel absensi
    |-------------------------------------------------------------------
    |
    */
	function save_absensi_temp()
	{
		//ambil parameter yg di post sebagai acuan
		$nip = $this->input->post('nip');
		$link_file_excel = $this->input->post('link_file_excel');
		$tipe_file_excel = $this->input->post('tipe_file_excel');
		$periode_salary = $this->input->post('periode_salary');
		$saltab_from = $this->input->post('absensi_from');
		$saltab_to = $this->input->post('absensi_to');
		$project = $this->input->post('project');
		$sub_project = $this->input->post('sub_project');
		$fee = $this->input->post('fee');

		$status = "0";
		$message = "";
		$id_absensi_header = "";
		$jumlah_data = 0;
		$array_data = array();

		//susun array batch saltab untuk cek
		$data_batch_cek = array(
			'project_id'        	=> $project,
			'sub_project_id'        => $sub_project,

			'periode_salary'        => $periode_salary,
			'saltab_from'    		=> $saltab_from,
			'saltab_to'    			=> $saltab_to,
			'fee'      				=> $fee,
		);

		$id_batch_cek = $this->Saltab_model->get_id_absensi_batch($data_batch_cek);

		if ($id_batch_cek == "") {
			$lanjut_save = true;
		} else {
			$lanjut_save = false;
		}

		if ($lanjut_save) {
			//load data Project
			$nama_project = "";
			$projects = $this->Project_model->read_single_project($project);
			if (!is_null($projects)) {
				$nama_project = $projects[0]->title;
			} else {
				$nama_project = '';
			}

			//load data Sub Project
			$nama_sub_project = "";
			if ($sub_project == 0) {
				$nama_sub_project = '-ALL-';
			} else {
				$subprojects = $this->Subproject_model->read_single_subproject($sub_project);
				if (!is_null($subprojects)) {
					$nama_sub_project = $subprojects[0]->sub_project_name;
				} else {
					$nama_sub_project = '';
				}
			}

			//handle file
			$this->load->helper('file');

			/* Allowed MIME(s) File */
			$file_mimes = array(
				'application/octet-stream',
				'application/vnd.ms-excel',
				'application/x-csv',
				'text/x-csv',
				'text/csv',
				'application/csv',
				'application/excel',
				'application/vnd.msexcel',
				'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
			);

			$local1 = ".";
			if (file_exists($local1 . $link_file_excel) && in_array($tipe_file_excel, $file_mimes)) {

				$array_file = explode('.', $link_file_excel);
				$extension  = end($array_file);

				if ('csv' == $extension) {
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
				} else {
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
				}

				$spreadsheet = $reader->load($local1 . $link_file_excel);

				if ($spreadsheet->sheetNameExists('Absensi')) {
					$spreadsheet->setActiveSheetIndexByName('Absensi');

					// $sheet_data  = $spreadsheet->getActiveSheet(0)->toArray();
					$sheet_data  = $spreadsheet->getActiveSheet()->toArray();
					// $sheet_data = array_map('trim', $sheet_data);
					$sheet_data = array_filter($sheet_data);
					$array_data  = [];
					$array_data_final  = [];
					$data        = [];
					$header_tabel_saltab = $sheet_data[0];
					$header_tabel_saltab = array_filter($header_tabel_saltab);

					// echo '<pre>';
					// print_r($sheet_data);
					// echo '</pre>';

					$length_header = count($header_tabel_saltab);
					$jumlah_data = count($sheet_data) - 2;
					// $highestColumnInRow5 = $spreadsheet->getActiveSheet(0)->getHighestColumn(1);

					//susun array batch saltab
					$data_batch = array(
						'project_id'        	=> $project,
						'project_name'        	=> $nama_project,
						'sub_project_id'        => $sub_project,
						'sub_project_name'      => $nama_sub_project,

						'periode_salary'        => $periode_salary,
						'saltab_from'    		=> $saltab_from,
						'saltab_to'    			=> $saltab_to,
						'fee'      				=> $fee,
						'file_excel'      		=> $link_file_excel,
						'status_finish_upload'  => 0,

						'upload_by'      		=> $nip,
						'upload_by_name'      	=> $this->Saltab_model->get_nama_karyawan($nip),
						'upload_on'      		=> date('Y-m-d H:i:s'),
						'upload_ip'        	 	=> $this->get_client_ip(),
					);

					$this->Saltab_model->insert_absensi_batch($data_batch);

					$id_batch = $this->Saltab_model->get_id_absensi_batch($data_batch);

					//susun array ratecard detail
					for ($i = 2; $i < count($sheet_data); $i++) {
						$lanjut = true;
						$data += ['id_absensi_header' => $id_batch];
						for ($j = 0; $j < $length_header; $j++) {
							if ($header_tabel_saltab[$j] == "fullname") {
								$trimmed_value = trim($sheet_data[$i][$j], ' ');
								$trimmed_value = strtoupper(trim($trimmed_value, ' '));
								$data += [$header_tabel_saltab[$j] => $trimmed_value];
								if (($trimmed_value == "") || ($trimmed_value == null)) {
									$lanjut = false;
								} else {
									$lanjut = true;
								}
							} else {
								if ($lanjut) {
									$trimmed_value = trim($sheet_data[$i][$j], ' ');
									$trimmed_value = strtoupper(trim($trimmed_value, ' '));
									$data += [$header_tabel_saltab[$j] => $trimmed_value];
									$lanjut = true;
								}
							}
						}
						if ($lanjut) {
							$array_data[] = $data;
							$data = array();
						} else {
							$data = array();
						}
					}

					$this->Saltab_model->insert_absensi_detail($array_data);

					//setelah berhasil insert detail, update status batch jadi 1
					//susun array batch saltab update
					$data_batch_update = array(
						'status_batch' => 0,
						'catatan_status_batch' => "Sudah save data",
						'status_finish_upload'  => 1,
						'mpp' => count($array_data),
					);

					$this->Saltab_model->update_absensi_batch($data_batch_update, $id_batch);
					$tes_query = $this->db->last_query();

					$array_data = $this->Saltab_model->get_detail_absensi_based_on_batch($id_batch);

					$status = "1";
					$message = "Berhasil Import Absensi.";
					$id_absensi_header = $id_batch;
				} else {
					$status = "0";
					$message = "Tidak ditemukan sheet \"Absensi\" di dalam file excel";
					$id_absensi_header = 0;
				}
			} else {
				$status = "0";
				$message = "File yang diupload bukan format excel (.xlsx)";
				$id_absensi_header = 0;
			}
		} else {
			$status = "0";
			$message = "Sudah ada absensi yang sama. Jika ingin upload ulang, hapus absensi dan upload ulang";
			$id_absensi_header = 0;
		}

		//$this->view_batch_saltab_temporary($id_batch);
		//redirect('/');

		// redirect('admin/Importexcel/view_batch_saltab_temporary/' . $id_batch);
		$return_value = array(
			'status' 			=> $status,
			'message' 			=> $message,
			'id_absensi_header' => $id_absensi_header,
			'array_data' 		=> $array_data,
			'jumlah_data' 		=> $jumlah_data,
		);

		echo json_encode($return_value);
	}

	/*
    |-------------------------------------------------------------------
    | hitung rekap kehadiran dari data absensi
    |-------------------------------------------------------------------
    |
    */
	function hitung_rekap_absensi()
	{
		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');
		$id_batch = $this->input->post('id_absensi_header');

		$data_absensi = $this->Saltab_model->get_detail_absensi_kehadiran($id_detail_absensi);

		if (empty($data_absensi)) {
			$result = array(
				"status_data" => 1,
				"catatan_status_data" => "Sudah Hitung Kehadiran",
				"kehadiran_1" => 0,
				"kehadiran_2" => 0,
				"kehadiran_3" => 0,
				"kehadiran_4" => 0,
				"sakit" => 0,
				"izin" => 0,
				"alpa" => 0,
				"skd" => 0,
				"dlk" => 0,
				"wfh" => 0,
				"cuti" => 0,
				"lhb" => 0,
				"nc" => 0,
				"eo" => 0,
				"off" => 0,
			);
		} else {
			$counts = array_count_values($data_absensi);

			//kehadiran 1
			if (isset($counts['1'])) {
				$kehadiran_1 = $counts['1'];
			} else {
				$kehadiran_1 = 0;
			}

			//kehadiran 2
			if (isset($counts['2'])) {
				$kehadiran_2 = $counts['2'];
			} else {
				$kehadiran_2 = 0;
			}

			//kehadiran 3
			if (isset($counts['3'])) {
				$kehadiran_3 = $counts['3'];
			} else {
				$kehadiran_3 = 0;
			}

			//kehadiran 4
			if (isset($counts['4'])) {
				$kehadiran_4 = $counts['4'];
			} else {
				$kehadiran_4 = 0;
			}

			//sakit
			if (isset($counts['SAKIT'])) {
				$sakit = $counts['SAKIT'];
			} else {
				$sakit = 0;
			}

			//izin
			if (isset($counts['IZIN'])) {
				$izin = $counts['IZIN'];
			} else {
				$izin = 0;
			}

			//alpa
			if (isset($counts['ALPA'])) {
				$alpa = $counts['ALPA'];
			} else {
				$alpa = 0;
			}

			//skd
			if (isset($counts['SKD'])) {
				$skd = $counts['SKD'];
			} else {
				$skd = 0;
			}

			//dlk
			if (isset($counts['DLK'])) {
				$dlk = $counts['DLK'];
			} else {
				$dlk = 0;
			}

			//wfh
			if (isset($counts['WFH'])) {
				$wfh = $counts['WFH'];
			} else {
				$wfh = 0;
			}

			//cuti
			if (isset($counts['CUTI'])) {
				$cuti = $counts['CUTI'];
			} else {
				$cuti = 0;
			}

			//lhb
			if (isset($counts['LHB'])) {
				$lhb = $counts['LHB'];
			} else {
				$lhb = 0;
			}

			//nc
			if (isset($counts['NC'])) {
				$nc = $counts['NC'];
			} else {
				$nc = 0;
			}

			//eo
			if (isset($counts['EO'])) {
				$eo = $counts['EO'];
			} else {
				$eo = 0;
			}

			//off
			if (isset($counts['OFF'])) {
				$off = $counts['OFF'];
			} else {
				$off = 0;
			}

			$result = array(
				"status_data" => 1,
				"catatan_status_data" => "Sudah Hitung Kehadiran",
				"kehadiran_1" => $kehadiran_1,
				"kehadiran_2" => $kehadiran_2,
				"kehadiran_3" => $kehadiran_3,
				"kehadiran_4" => $kehadiran_4,
				"sakit" => $sakit,
				"izin" => $izin,
				"alpa" => $alpa,
				"skd" => $skd,
				"dlk" => $dlk,
				"wfh" => $wfh,
				"cuti" => $cuti,
				"lhb" => $lhb,
				"nc" => $nc,
				"eo" => $eo,
				"off" => $off,
				"hk_efektif" => $kehadiran_1,
				"hk_total" => $kehadiran_1 + $cuti + $skd,
			);
		}

		$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

		// redirect('admin/Importexcel/view_batch_saltab_temporary/' . $id_batch);
		$return_value = array(
			'status' 			=> 1,
			'message' 			=> "Berhasil Hitung",
			'id_detail_absensi' => $id_detail_absensi,
			'array_data' 		=> $result,
		);

		echo json_encode($return_value);
	}

	/*
    |-------------------------------------------------------------------
    | cek nip data detail absensi
    |-------------------------------------------------------------------
    |
    */
	function cek_nip()
	{
		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');

		$data_absensi = $this->Saltab_model->cek_nip_detail_absensi_kehadiran($id_detail_absensi);

		if ($data_absensi == 1) {
			$result = array(
				"status_data" => 2,
				"catatan_status_data" => "Sudah cek NIP",
				"status_nip" => 1,
				"catatan_status_nip" => "NIP Ditemukan",
			);

			$return_value = array(
				'status' 			=> 1,
				'message' 			=> "NIP Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		} else {
			$result = array(
				"status_data" => 1,
				"catatan_status_data" => "Sudah hitung kehadiran",
				"status_nip" => 2,
				"catatan_status_nip" => "NIP Tidak Ditemukan",
			);

			$return_value = array(
				'status' 			=> 0,
				'message' 			=> "NIP Tidak Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		}

		$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

		// redirect('admin/Importexcel/view_batch_saltab_temporary/' . $id_batch);
		// $return_value = array(
		// 	'status' 			=> 1,
		// 	'message' 			=> "Berhasil Hitung",
		// 	'id_detail_absensi' => $id_detail_absensi,
		// 	'array_data' 		=> $result,
		// );

		echo json_encode($return_value);
	}

	/*
    |-------------------------------------------------------------------
    | cek nip billing data detail absensi
    |-------------------------------------------------------------------
    |
    */
	function cek_nip_billing()
	{
		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');

		$data_absensi = $this->Saltab_model->cek_nip_billing_detail_absensi_kehadiran($id_detail_absensi);

		if (!empty($data_absensi)) {
			$result = array(
				"status_data" => 3,
				"catatan_status_data" => "Sudah cek NIP Billing",
				"status_nip_billing" => 1,
				"catatan_status_nip_billing" => "NIP Billing Ditemukan",
				"nama_am" => $data_absensi['first_name'],
				"billing_area" => $data_absensi['region_name'],
			);

			$return_value = array(
				'status' 			=> 1,
				'message' 			=> "NIP Billing Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		} else {
			$result = array(
				"status_data" => 2,
				"catatan_status_data" => "Sudah cek NIP",
				"status_nip_billing" => 2,
				"catatan_status_nip_billing" => "NIP Billing Tidak Ditemukan",
				"nama_am" => "",
				"billing_area" => "",
			);

			$return_value = array(
				'status' 			=> 0,
				'message' 			=> "NIP Billing Tidak Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		}

		$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

		// redirect('admin/Importexcel/view_batch_saltab_temporary/' . $id_batch);
		// $return_value = array(
		// 	'status' 			=> 1,
		// 	'message' 			=> "Berhasil Hitung",
		// 	'id_detail_absensi' => $id_detail_absensi,
		// 	'array_data' 		=> $result,
		// );

		echo json_encode($return_value);
	}

	/*
    |-------------------------------------------------------------------
    | ambil all data absensi based on id absensi header
    |-------------------------------------------------------------------
    |
    */
	function update_status_batch_absensi()
	{
		//ambil parameter yg di post sebagai acuan
		$id_absensi_header = $this->input->post('id_absensi_header');
		$status_batch = $this->input->post('status_batch');
		$catatan_status_batch = $this->input->post('catatan_status_batch');
		$hitung_saltab = $this->input->post('hitung_saltab');

		if ($hitung_saltab) {
			$data_batch_update = array(
				'status_hitung' => 1,
				'status_batch' => $status_batch,
				'catatan_status_batch' => $catatan_status_batch,
			);
		} else {
			$data_batch_update = array(
				'status_batch' => $status_batch,
				'catatan_status_batch' => $catatan_status_batch,
			);
		}


		$this->Saltab_model->update_absensi_batch($data_batch_update, $id_absensi_header);

		// $array_data = $this->Saltab_model->update_status_batch_absensi($id_absensi_header);

		$result = array(
			'status' => 1,
			'id_absensi_header' => $id_absensi_header,
			'status_batch' => $status_batch,
			'catatan_status_batch' => $catatan_status_batch,
		);

		echo json_encode($result);
	}

	/*
    |-------------------------------------------------------------------
    | ambil all data absensi based on id absensi header
    |-------------------------------------------------------------------
    |
    */
	function get_all_data_detail_absensi()
	{
		//ambil parameter yg di post sebagai acuan
		$postData = $this->input->post();

		$array_data = $this->Saltab_model->get_all_data_detail_absensi($postData);

		echo json_encode($array_data);
	}

	/*
    |-------------------------------------------------------------------
    | ambil all data absensi based on id absensi header untuk hitung saltab
    |-------------------------------------------------------------------
    |
    */
	function get_all_data_detail_absensi_hitung()
	{
		//ambil parameter yg di post sebagai acuan
		$postData = $this->input->post();

		$array_data = $this->Saltab_model->get_all_data_detail_absensi_hitung($postData);

		echo json_encode($array_data);
	}

	/*
    |-------------------------------------------------------------------
    | persiapan data untuk verifikasi
    |-------------------------------------------------------------------
    |
    */
	function get_data_status_verifikasi_absensi()
	{
		//ambil parameter yg di post sebagai acuan
		$id_absensi_header = $this->input->post('id_absensi_header');

		$array_data = $this->Saltab_model->get_data_status_verifikasi_absensi($id_absensi_header);

		echo json_encode($array_data);
	}

	/*
    |-------------------------------------------------------------------
    | cek verifikasi data detail absensi
    |-------------------------------------------------------------------
    |
    */
	function cek_verifikasi()
	{
		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');
		$nip = $this->input->post('nip');
		$fullname = $this->input->post('fullname');

		$status = 5;

		$data_absensi = $this->Saltab_model->cek_verifikasi($nip);

		if (!empty($data_absensi)) {
			if (
				($data_absensi['status_verifikasi_nik'] == 1)
				&& ($data_absensi['status_verifikasi_nama'] == 1)
				&& ($data_absensi['status_verifikasi_norek'] == 1)
				&& ($data_absensi['status_verifikasi_bank'] == 1)
				&& ($data_absensi['status_verifikasi_pemilik_rekening'] == 1)
			) {
				if (
					($data_absensi['fullname_employee'] == $fullname)
					&& ($data_absensi['pemilik_rek_employee'] == $fullname)
				) {
					$status = 1; //all verified, nama absensi sama dengan nama ktp, pemilik rekening sama dengan nama ktp

					$result = array(
						"status_data" 							=> 4,
						"catatan_status_data" 					=> "Sudah Cek Verifikasi KTP dan Rekening",
						"status_valid"							=> $status,
						"catatan_status_valid" 					=> "All Verified",
						// "nip_employee" 							=> $data_absensi['nip_employee'],
						"nik_employee" 							=> $data_absensi['nik_employee'],
						"fullname_employee" 					=> $data_absensi['fullname_employee'],
						"nomor_rek_employee" 					=> $data_absensi['nomor_rek_employee'],
						"id_bank_employee" 						=> $data_absensi['id_bank_employee'],
						"nama_bank_employee" 					=> $data_absensi['nama_bank_employee'],
						"kode_verifikasi_bank_employee" 		=> $data_absensi['kode_verifikasi_bank_employee'],
						"pemilik_rek_employee" 					=> $data_absensi['pemilik_rek_employee'],
						"status_verifikasi_nik" 				=> $data_absensi['status_verifikasi_nik'],
						"status_verifikasi_nama" 				=> $data_absensi['status_verifikasi_nama'],
						"status_verifikasi_norek" 				=> $data_absensi['status_verifikasi_norek'],
						"status_verifikasi_bank" 				=> $data_absensi['status_verifikasi_bank'],
						"status_verifikasi_pemilik_rekening" 	=> $data_absensi['status_verifikasi_pemilik_rekening'],
					);
				} else {
					if (($data_absensi['fullname_employee'] == $fullname)) {
						if (($data_absensi['pemilik_rek_employee'] == $fullname)) {
							$status = 1; //all verified, nama absensi sama dengan nama ktp, pemilik rekening sama dengan nama ktp

							$result = array(
								"status_data" 							=> 4,
								"catatan_status_data" 					=> "Sudah Cek Verifikasi KTP dan Rekening",
								"status_valid"							=> $status,
								"catatan_status_valid" 					=> "All Verified",
								// "nip_employee" 							=> $data_absensi['nip_employee'],
								"nik_employee" 							=> $data_absensi['nik_employee'],
								"fullname_employee" 					=> $data_absensi['fullname_employee'],
								"nomor_rek_employee" 					=> $data_absensi['nomor_rek_employee'],
								"id_bank_employee" 						=> $data_absensi['id_bank_employee'],
								"nama_bank_employee" 					=> $data_absensi['nama_bank_employee'],
								"kode_verifikasi_bank_employee" 		=> $data_absensi['kode_verifikasi_bank_employee'],
								"pemilik_rek_employee" 					=> $data_absensi['pemilik_rek_employee'],
								"status_verifikasi_nik" 				=> $data_absensi['status_verifikasi_nik'],
								"status_verifikasi_nama" 				=> $data_absensi['status_verifikasi_nama'],
								"status_verifikasi_norek" 				=> $data_absensi['status_verifikasi_norek'],
								"status_verifikasi_bank" 				=> $data_absensi['status_verifikasi_bank'],
								"status_verifikasi_pemilik_rekening" 	=> $data_absensi['status_verifikasi_pemilik_rekening'],
							);
						} else {
							$status = 2; //all verified, nama absensi sama dengan nama ktp, pemilik rekening tidak sama dengan nama ktp

							$result = array(
								"status_data" 							=> 4,
								"catatan_status_data" 					=> "Sudah Cek Verifikasi KTP dan Rekening",
								"status_valid"							=> $status,
								"catatan_status_valid" 					=> "All Verified. Pemilik Rekening Tidak Sama Dengan KTP",
								// "nip_employee" 							=> $data_absensi['nip_employee'],
								"nik_employee" 							=> $data_absensi['nik_employee'],
								"fullname_employee" 					=> $data_absensi['fullname_employee'],
								"nomor_rek_employee" 					=> $data_absensi['nomor_rek_employee'],
								"id_bank_employee" 						=> $data_absensi['id_bank_employee'],
								"nama_bank_employee" 					=> $data_absensi['nama_bank_employee'],
								"kode_verifikasi_bank_employee" 		=> $data_absensi['kode_verifikasi_bank_employee'],
								"pemilik_rek_employee" 					=> $data_absensi['pemilik_rek_employee'],
								"status_verifikasi_nik" 				=> $data_absensi['status_verifikasi_nik'],
								"status_verifikasi_nama" 				=> $data_absensi['status_verifikasi_nama'],
								"status_verifikasi_norek" 				=> $data_absensi['status_verifikasi_norek'],
								"status_verifikasi_bank" 				=> $data_absensi['status_verifikasi_bank'],
								"status_verifikasi_pemilik_rekening" 	=> $data_absensi['status_verifikasi_pemilik_rekening'],
							);
						}
					} else {
						if (($data_absensi['pemilik_rek_employee'] == $fullname)) {
							$status = 3; //all verified, nama absensi tidak sama dengan nama ktp, pemilik rekening sama dengan nama ktp

							$result = array(
								"status_data" 							=> 4,
								"catatan_status_data" 					=> "Sudah Cek Verifikasi KTP dan Rekening",
								"status_valid"							=> $status,
								"catatan_status_valid" 					=> "All Verified. Nama Absensi Tidak Sama Dengan KTP",
								// "nip_employee" 							=> $data_absensi['nip_employee'],
								"nik_employee" 							=> $data_absensi['nik_employee'],
								"fullname_employee" 					=> $data_absensi['fullname_employee'],
								"nomor_rek_employee" 					=> $data_absensi['nomor_rek_employee'],
								"id_bank_employee" 						=> $data_absensi['id_bank_employee'],
								"nama_bank_employee" 					=> $data_absensi['nama_bank_employee'],
								"kode_verifikasi_bank_employee" 		=> $data_absensi['kode_verifikasi_bank_employee'],
								"pemilik_rek_employee" 					=> $data_absensi['pemilik_rek_employee'],
								"status_verifikasi_nik" 				=> $data_absensi['status_verifikasi_nik'],
								"status_verifikasi_nama" 				=> $data_absensi['status_verifikasi_nama'],
								"status_verifikasi_norek" 				=> $data_absensi['status_verifikasi_norek'],
								"status_verifikasi_bank" 				=> $data_absensi['status_verifikasi_bank'],
								"status_verifikasi_pemilik_rekening" 	=> $data_absensi['status_verifikasi_pemilik_rekening'],
							);
						} else {
							$status = 4; //all verified, nama absensi tidak sama dengan nama ktp dan pemilik rekening sama dengan nama ktp

							$result = array(
								"status_data" 							=> 4,
								"catatan_status_data" 					=> "Sudah Cek Verifikasi KTP dan Rekening",
								"status_valid"							=> $status,
								"catatan_status_valid" 					=> "All Verified. Pemilik Rekening dan Nama Absensi Tidak Sama Dengan KTP",
								// "nip_employee" 							=> $data_absensi['nip_employee'],
								"nik_employee" 							=> $data_absensi['nik_employee'],
								"fullname_employee" 					=> $data_absensi['fullname_employee'],
								"nomor_rek_employee" 					=> $data_absensi['nomor_rek_employee'],
								"id_bank_employee" 						=> $data_absensi['id_bank_employee'],
								"nama_bank_employee" 					=> $data_absensi['nama_bank_employee'],
								"kode_verifikasi_bank_employee" 		=> $data_absensi['kode_verifikasi_bank_employee'],
								"pemilik_rek_employee" 					=> $data_absensi['pemilik_rek_employee'],
								"status_verifikasi_nik" 				=> $data_absensi['status_verifikasi_nik'],
								"status_verifikasi_nama" 				=> $data_absensi['status_verifikasi_nama'],
								"status_verifikasi_norek" 				=> $data_absensi['status_verifikasi_norek'],
								"status_verifikasi_bank" 				=> $data_absensi['status_verifikasi_bank'],
								"status_verifikasi_pemilik_rekening" 	=> $data_absensi['status_verifikasi_pemilik_rekening'],
							);
						}
					}
				}
			} else {
				$status = 5; //ada komponen yg belum diverifikasi hrd

				$result = array(
					"status_data" 							=> 3,
					"catatan_status_data" 					=> "Sudah Cek NIP Billing",
					"status_valid"							=> $status,
					"catatan_status_valid" 					=> "Ada Komponen Yang Belum Diverifikasi HRD",
					// "nip_employee" 							=> $data_absensi['nip_employee'],
					"nik_employee" 							=> $data_absensi['nik_employee'],
					"fullname_employee" 					=> $data_absensi['fullname_employee'],
					"nomor_rek_employee" 					=> $data_absensi['nomor_rek_employee'],
					"id_bank_employee" 						=> $data_absensi['id_bank_employee'],
					"nama_bank_employee" 					=> $data_absensi['nama_bank_employee'],
					"kode_verifikasi_bank_employee" 		=> $data_absensi['kode_verifikasi_bank_employee'],
					"pemilik_rek_employee" 					=> $data_absensi['pemilik_rek_employee'],
					"status_verifikasi_nik" 				=> $data_absensi['status_verifikasi_nik'],
					"status_verifikasi_nama" 				=> $data_absensi['status_verifikasi_nama'],
					"status_verifikasi_norek" 				=> $data_absensi['status_verifikasi_norek'],
					"status_verifikasi_bank" 				=> $data_absensi['status_verifikasi_bank'],
					"status_verifikasi_pemilik_rekening" 	=> $data_absensi['status_verifikasi_pemilik_rekening'],
				);
			}

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Data Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		} else {
			//data tidak ditemukan di tabel employee
			//atau di tabel verifikasi (belum pernah diverifikasi sama sekali)
			$result = array(
				"status_data" 							=> 3,
				"catatan_status_data" 					=> "Sudah Cek NIP Billing",
				"status_valid"							=> $status,
				"catatan_status_valid" 					=> "Belum Pernah Diverifikasi",
				// "nip_employee" 							=> "",
				"nik_employee" 							=> "",
				"fullname_employee" 					=> "",
				"nomor_rek_employee" 					=> "",
				"id_bank_employee" 						=> 0,
				"nama_bank_employee" 					=> "",
				"kode_verifikasi_bank_employee" 		=> "",
				"pemilik_rek_employee" 					=> "",
				"status_verifikasi_nik" 				=> 0,
				"status_verifikasi_nama" 				=> 0,
				"status_verifikasi_norek" 				=> 0,
				"status_verifikasi_bank" 				=> 0,
				"status_verifikasi_pemilik_rekening" 	=> 0,
			);

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Data Tidak Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		}

		$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

		// redirect('admin/Importexcel/view_batch_saltab_temporary/' . $id_batch);
		// $return_value = array(
		// 	'status' 			=> 1,
		// 	'message' 			=> "Berhasil Hitung",
		// 	'id_detail_absensi' => $id_detail_absensi,
		// 	'array_data' 		=> $result,
		// );

		echo json_encode($return_value);
	}

	//Cek rekening bank menggunakan API
	public function cek_rekening_absensi_via_API()
	{
		$postData = $this->input->post();

		$bank_code = $postData['kode_bank'];
		$id_detail_absensi = $postData['id_detail_absensi'];

		// $no_rekening_jelas = urldecode($no_rekening);

		if ($bank_code == "" || $bank_code == null) {
			$status = 4;

			$result = array(
				"status_data" 							=> 5,
				"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
				"status_rekening"						=> $status,
				"catatan_status_rekening" 				=> "Gagal cek rekening. Kode bank kosong",
			);

			$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

			$return_value = array(
				'status' 			=> $status,
				'id_detail_absensi' => $postData['id_detail_absensi'],
				'array_data' 		=> $result,
			);

			echo json_encode($return_value);
		} else {
			// set post fields
			$post_variable = [
				"bank_code" => $bank_code,
				"account_number" => $postData['nomor_rekening'],
				"account_name" => $postData['pemilik_rekening']
			];

			$input_post = json_encode($post_variable);
			// $input_post = "{'account_bank': '". $bank_code ."','account_number':'".$no_rekening."'}";

			$curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://use.api.co.id/validation/bank',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 30,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $input_post,
				CURLOPT_HTTPHEADER => array('x-api-co-id:ACPJ5oVrIf2XVzpdamB1cjDn5Hwd2hKUpnfdz1jidnFSfaFMuw', 'Content-Type:application/json'),
			));

			$response = curl_exec($curl);
			$err = curl_error($curl);

			curl_close($curl);
			// echo $response;

			$pesan = array(
				"is_success" => false,
				"message" => "cURL Error #:" . $err,
				"name" => $postData['pemilik_rekening'],
				"score" => 0,
				"note" => "",
			);

			if ($err) {
				$status = 4;

				$result = array(
					"status_data" 							=> 5,
					"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
					"status_rekening"						=> $status,
					"catatan_status_rekening" 				=> "Gagal cek rekening. cURL Error #: " . $err,
				);

				$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

				$return_value = array(
					'status' 			=> $status,
					'id_detail_absensi' => $postData['id_detail_absensi'],
					'array_data' 		=> $result,
				);

				echo json_encode($return_value);
			} else {
				$hasil_api = json_decode($response);
				// $data_hasil_api = $hasil_api->data;

				if (isset($hasil_api->is_success)) {
					if ($hasil_api->is_success) {
						if (isset($hasil_api->data->is_valid)) {
							if ($hasil_api->data->is_valid) {
								$status = 1;

								$result = array(
									"status_data" 							=> 5,
									"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
									"status_rekening"						=> $status,
									"catatan_status_rekening" 				=> "Rekening Aktif",
								);
							} else {
								if (isset($hasil_api->data->score)) {
									if ($hasil_api->data->score <= 0) {
										$status = 2;

										$result = array(
											"status_data" 							=> 5,
											"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
											"status_rekening"						=> $status,
											"catatan_status_rekening" 				=> "Rekening Tidak Ditemukan",
										);
									} else {
										$status = 3;

										$result = array(
											"status_data" 							=> 5,
											"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
											"status_rekening"						=> $status,
											"catatan_status_rekening" 				=> "Rekening Ditemukan. Tapi sistem tidak yakin",
										);
									}
								} else {
									$status = 4;

									$result = array(
										"status_data" 							=> 5,
										"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
										"status_rekening"						=> $status,
										"catatan_status_rekening" 				=> "Gagal cek rekening. Unknown Error",
									);
								}
							}
						} else {
							$status = 4;

							$result = array(
								"status_data" 							=> 5,
								"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
								"status_rekening"						=> $status,
								"catatan_status_rekening" 				=> "Gagal cek rekening. Unknown Error",
							);
						}
					} else {
						$status = 4;

						$result = array(
							"status_data" 							=> 5,
							"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
							"status_rekening"						=> $status,
							"catatan_status_rekening" 				=> "Gagal cek rekening. Unknown Error",
						);
					}
				} else {
					$status = 4;

					$result = array(
						"status_data" 							=> 5,
						"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
						"status_rekening"						=> $status,
						"catatan_status_rekening" 				=> "Gagal cek rekening. Unknown Error",
					);
				}

				// $postData['data_input']['status_verifikasi_rekening'] = 1;
				$postData['data_input']['verifikasi_rekening_on'] = date('Y-m-d H:i:s');

				$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

				$return_value = array(
					'status' 			=> $status,
					'id_detail_absensi' => $postData['id_detail_absensi'],
					'array_data' 		=> $result,
				);

				echo json_encode($return_value);
			}

			///////////
			// if ($err) {
			// 	$postData['data_input']['status_verifikasi_rekening'] = 2;
			// 	$postData['data_input']['verifikasi_rekening_on'] = date('Y-m-d H:i:s');

			// 	$data_return = array(
			// 		"input" => $postData['data_input'],
			// 		"hasil" => $pesan,
			// 		"bank_name" => $bank_name,
			// 		"check_on" => date('Y-m-d H:i:s'),
			// 	);
			// 	echo json_encode($data_return);
			// } else {
			// 	// $hasil_api = json_decode($response);
			// 	// $data_hasil_api = $hasil_api->data;

			// 	$postData['data_input']['status_verifikasi_rekening'] = 1;
			// 	$postData['data_input']['verifikasi_rekening_on'] = date('Y-m-d H:i:s');

			// 	$data_return = array(
			// 		"input" => $postData['data_input'],
			// 		"hasil" => json_decode($response),
			// 		"bank_name" => $bank_name,
			// 		"check_on" => date('Y-m-d H:i:s'),
			// 	);

			// 	echo json_encode($data_return);
			// 	// echo $data_return;
			// }
			////////////////
		}
	}

	/*
    |-------------------------------------------------------------------
    | cek kontrak data detail absensi
    |-------------------------------------------------------------------
    |
    */
	function cek_kontrak_absensi()
	{
		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');
		$nip = $this->input->post('nip');
		$fullname = $this->input->post('fullname');
		$id_absensi_header = $this->input->post('id_absensi_header');

		$absensi_header = $this->Saltab_model->get_project_id_by_absensi_header($id_absensi_header);
		$jabatan_id = $this->Saltab_model->get_jabatan_id_by_absensi_detail($id_detail_absensi);

		$status = 0;

		if (!empty($absensi_header)) {
			$project_id = $absensi_header['project_id'];
			$saltab_from = $absensi_header['saltab_from'];
			$saltab_to = $absensi_header['saltab_to'];
		} else {
			$project_id = 0;
			$saltab_from = 0;
			$saltab_to = 0;
		}

		$data_absensi = $this->Saltab_model->cek_kontrak_absensi($nip, $project_id, $jabatan_id);

		if (!empty($data_absensi)) {
			if ($data_absensi['to_date'] >= $saltab_from) {
				if (
					($data_absensi['file_name'] == "")
					|| ($data_absensi['file_name'] == null)
					|| ($data_absensi['file_name'] == "0")
				) {
					$status = 2;

					$result = array(
						"status_data" 							=> 5,
						"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
						"status_kontrak"						=> $status,
						"id_kontrak"							=> $data_absensi['contract_id'],
						"catatan_status_kontrak" 				=> "Kontrak Ditemukan Tapi Belum Tandatangan",
					);
				} else {
					$status = 1;

					$result = array(
						"status_data" 							=> 6,
						"catatan_status_data" 					=> "Sudah Cek Kontrak",
						"status_kontrak"						=> $status,
						"id_kontrak"							=> $data_absensi['contract_id'],
						"catatan_status_kontrak" 				=> "Kontrak Ditemukan",
					);
				}
			} else {
				$status = 3;

				$result = array(
					"status_data" 							=> 5,
					"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
					"status_kontrak"						=> $status,
					"id_kontrak"							=> $data_absensi['contract_id'],
					"catatan_status_kontrak" 				=> "Kontrak Ditemukan Tapi Expired",
				);
			}

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Data Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		} else {
			//data tidak ditemukan di tabel kontrak
			$status = 4;

			$result = array(
				"status_data" 							=> 5,
				"catatan_status_data" 					=> "Sudah Cek Status Aktif Rekening",
				"status_kontrak"						=> $status,
				"id_kontrak"							=> 0,
				"catatan_status_kontrak" 				=> "Kontrak Tidak Ditemukan",
			);

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Data Tidak Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		}

		$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

		// redirect('admin/Importexcel/view_batch_saltab_temporary/' . $id_batch);
		// $return_value = array(
		// 	'status' 			=> 1,
		// 	'message' 			=> "Berhasil Hitung",
		// 	'id_detail_absensi' => $id_detail_absensi,
		// 	'array_data' 		=> $result,
		// );

		echo json_encode($return_value);
	}

	/*
    |-------------------------------------------------------------------
    | cek status bpjs data detail absensi
    |-------------------------------------------------------------------
    |
    */
	function cek_status_bpjs_absensi()
	{
		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');
		$nip = $this->input->post('nip');
		$fullname = $this->input->post('fullname');
		$id_absensi_header = $this->input->post('id_absensi_header');
		$status = 0;

		$data_absensi = $this->Saltab_model->cek_status_bpjs_absensi($nip);

		if (!empty($data_absensi)) {
			//cek isi bpjs kesehatan
			if (
				($data_absensi['bpjs_kesehatan'] != "0")
				&& ($data_absensi['bpjs_kesehatan'] != null)
				&& ($data_absensi['bpjs_kesehatan'] != "")
				&& (is_numeric($data_absensi['bpjs_kesehatan']))
			) {
				//bpjs kesehatan ada isinya
				//cek isi bpjs ketenagakerjaan
				if (
					($data_absensi['bpjs_ketenagakerjaan'] != "0")
					&& ($data_absensi['bpjs_ketenagakerjaan'] != null)
					&& ($data_absensi['bpjs_ketenagakerjaan'] != "")
					&& (is_numeric($data_absensi['bpjs_ketenagakerjaan']))
				) {
					//ks dan tk ada
					$status = 1;

					$result = array(
						"status_data" 							=> 7,
						"catatan_status_data" 					=> "Sudah Cek Status BPJS",
						"status_bpjs"							=> $status,
						"catatan_status_bpjs" 					=> "BPJS Kesehatan Ditemukan dan BPJS Ketenagakerjaan Ditemukan",
					);
				} else {
					//ks ada tk tidak ada
					$status = 2;

					$result = array(
						"status_data" 							=> 7,
						"catatan_status_data" 					=> "Sudah Cek Status BPJS",
						"status_bpjs"							=> $status,
						"catatan_status_bpjs" 					=> "BPJS Kesehatan Ditemukan, BPJS Ketenagakerjaan Tidak Ditemukan",
					);
				}
			} else {
				//bpjs kesehatan tidak ada isinya
				//cek isi bpjs ketenagakerjaan
				if (
					($data_absensi['bpjs_ketenagakerjaan'] != "0")
					&& ($data_absensi['bpjs_ketenagakerjaan'] != null)
					&& ($data_absensi['bpjs_ketenagakerjaan'] != "")
					&& (is_numeric($data_absensi['bpjs_ketenagakerjaan']))
				) {
					//ks tidak ada, tk ada
					$status = 3;

					$result = array(
						"status_data" 							=> 7,
						"catatan_status_data" 					=> "Sudah Cek Status BPJS",
						"status_bpjs"							=> $status,
						"catatan_status_bpjs" 					=> "BPJS Kesehatan Tidak Ditemukan, BPJS Ketenagakerjaan Ditemukan",
					);
				} else {
					//ks tidak ada, tk tidak ada
					$status = 4;

					$result = array(
						"status_data" 							=> 7,
						"catatan_status_data" 					=> "Sudah Cek Status BPJS",
						"status_bpjs"							=> $status,
						"catatan_status_bpjs" 					=> "BPJS Kesehatan Tidak Ditemukan dan BPJS Ketenagakerjaan Tidak Ditemukan",
					);
				}
			}

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Data Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		} else {
			//data tidak ditemukan di tabel bpjs
			$status = 4;

			$result = array(
				"status_data" 							=> 7,
				"catatan_status_data" 					=> "Sudah Cek Status BPJS",
				"status_bpjs"							=> $status,
				"catatan_status_bpjs" 					=> "BPJS Kesehatan Tidak Ditemukan dan BPJS Ketenagakerjaan Tidak Ditemukan",
			);

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Data Tidak Ditemukan",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);
		}

		$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

		// redirect('admin/Importexcel/view_batch_saltab_temporary/' . $id_batch);
		// $return_value = array(
		// 	'status' 			=> 1,
		// 	'message' 			=> "Berhasil Hitung",
		// 	'id_detail_absensi' => $id_detail_absensi,
		// 	'array_data' 		=> $result,
		// );

		echo json_encode($return_value);
	}

	function view_batch_absensi($id_batch = null)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$data['path_url'] = 'emp_view';

		// $data['all_projects'] = $this->Employees_model->get_req_empproject($session['employee_id']);

		$data['title'] = 'Preview Absensi | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = "<a href='" . base_url('admin/Importexcel/import_absensi') . "'>Import Absensi</a> | Preview Absensi";

		$session = $this->session->userdata('username');

		$data['id_batch'] = $id_batch;
		$data['batch_absensi'] = $this->Import_model->get_absensi_batch($id_batch);
		$data['all_jabatan_json'] = $this->Import_model->get_jabatan_by_project_sub($data['batch_absensi']);
		$data['kolom_detail_absensi'] = $this->Import_model->get_absensi_table();

		$data['tanggal_penggajian'] = $this->Xin_model->tgl_indo($data['batch_absensi']['periode_salary']);
		$data['tanggal_upload'] = $this->Xin_model->tgl_indo($data['batch_absensi']['upload_on']);

		if (($data['batch_absensi']['id_saltab_temp'] == null) || ($data['batch_absensi']['id_saltab_temp'] == "")) {
			$data['hasil_saltab'] = "<font style='color: rgba(133, 15, 15, 1);'><strong>[Belum Hitung]</br>Lakukan Hitung draft saltab terlebih dahulu</strong></font>";
		} else {
			$text_hasil_saltab = $this->Saltab_model->get_perbandingan_mpp_absensi_saltab_temp($data['batch_absensi']['id_saltab_temp'], $data['id_batch']);
			$data['hasil_saltab'] = '<font style="color: rgb(23, 124, 38);"></font><a href="' . base_url('admin/Importexcel/view_batch_saltab_temporary/' . $data['batch_absensi']['id_saltab_temp']) . '" target="_blank"><button type="button" class="btn btn-xs btn-outline-success">OPEN HASIL SALTAB</button></a></br>' . $text_hasil_saltab;
		}

		$text_periode_cutoff = $this->Xin_model->tgl_indo($data['batch_absensi']['saltab_from']) . " s/d " . $this->Xin_model->tgl_indo($data['batch_absensi']['saltab_to']);
		$data['text_periode_cutoff'] = $text_periode_cutoff;

		if (!empty($session)) {
			$data['subview'] = $this->load->view("admin/import_excel/preview_absensi", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data); //page load
		} else {
			redirect('admin/');
		}
	}

	//load datatables list detail absensi
	public function list_detail_absensi()
	{

		// POST data
		$postData = $this->input->post();

		// Get data
		$data = $this->Saltab_model->list_detail_absensi($postData);

		echo json_encode($data);
	}

	//hitung saltab
	public function hitung_saltab()
	{
		$session = $this->session->userdata('username');
		// POST data
		$postData = $this->input->post();

		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');
		$nip = $this->input->post('nip');
		$fullname = $this->input->post('fullname');
		$id_absensi_header = $this->input->post('id_absensi_header');

		//ambil data kontrak, batch dan detail absensi
		$data_kontrak = $this->Saltab_model->get_data_kontrak($postData['id_kontrak']);
		$data_batch_absensi = $this->Saltab_model->get_absensi_batch($postData['id_absensi_header']);
		$data_detail_absensi = $this->Saltab_model->get_data_detail_absensi($postData['id_detail_absensi']);
		$data_absensi = $data_detail_absensi;
		//ambil data perhitungan
		$data_perhitungan = $this->Saltab_model->get_tabel_perhitungan($data_batch_absensi['project_id'], $data_batch_absensi['sub_project_id']);

		if (empty($data_perhitungan)) {
			$status = 2;

			$result = array(
				"status_data" 			=> 8,
				"catatan_status_data" 	=> "Sudah Hitung Saltab",
				"status_hitung"			=> $status,
				"catatan_hitung" 		=> "Gagal Hitung Saltab. Tidak ada data Perhitungan Saltab untuk project dan Entitas/Sub Project tersebut.",
			);

			$return_value = array(
				'status' 				=> $status,
				'message' 				=> "Tidak ada data Perhitungan Saltab untuk project dan Entitas/Sub Project tersebut.</br>Silahkan lengkapi data Perhitungan Saltab terkait.",
				'id_detail_absensi' 	=> $id_detail_absensi,
				'array_data' 			=> $result,
			);
		} else {
			//convert json kumpulan fungsi perhitungan
			$detail_data_perhitungan = json_decode($data_perhitungan['fungsi'], true);

			//kalau belum ada saltab temp, create. Kalau sudah ada, ambil datanya
			if (($data_batch_absensi['id_saltab_temp'] == "") || ($data_batch_absensi['id_saltab_temp'] == null)) {
				//buat header saltab temp
				$data_header_saltab_temp = $this->Saltab_model->create_saltab_header_temp($data_batch_absensi);

				$data_batch_update = array(
					'id_saltab_temp' 		=> $data_header_saltab_temp['id'],
					'hitung_by'      		=> $session['employee_id'],
					'hitung_by_name'      	=> $this->Saltab_model->get_nama_karyawan($session['employee_id']),
					'hitung_on'      		=> date('Y-m-d H:i:s'),
					'hitung_ip'        	 	=> $this->get_client_ip(),
				);

				$this->Saltab_model->update_absensi_batch($data_batch_update, $data_batch_absensi['id']);
			} else {
				//get data header saltab temp
				$data_header_saltab_temp = $this->Saltab_model->get_saltab_header_temp($data_batch_absensi['id_saltab_temp']);
			}

			$data_detail_saltab_temp = $this->Saltab_model->create_saltab_detail_temp($data_batch_absensi, $data_detail_absensi, $data_header_saltab_temp['id']);

			$id_detail_saltab = $data_detail_saltab_temp['secid'];
			foreach ($detail_data_perhitungan as $data_perhitungan) {
				// var_dump($data_perhitungan['nama_fungsi']);
				// $text_eval = "\$this->gaji_diterima(\$data_absensi,\$data_batch_ratecard,\$id_detail_saltab);";
				// $text_eval = "" . $data_perhitungan['nama_fungsi'];
				// eval($text_eval);

				eval($this->Saltab_model->get_fungsi_perhitungan($data_perhitungan['id_hitung_master']));
			}

			$status = 1;

			$result = array(
				"status_data" 			=> 8,
				"catatan_status_data" 	=> "Sudah Hitung Saltab",
				"status_hitung"			=> $status,
				"catatan_hitung" 		=> "Berhasil Hitung Saltab.",
				"id_detail_saltab_temp" => $id_detail_saltab,
			);

			$return_value = array(
				'status' 				=> $status,
				'message' 				=> "Berhasil Hitung Saltab.",
				'id_detail_absensi' 	=> $id_detail_absensi,
				'array_data' 			=> $result,
			);
		}

		$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

		echo json_encode($return_value);
	}

	//hitung saltab
	public function hitung_saltab_old()
	{
		// POST data
		$postData = $this->input->post();

		//ambil parameter yg di post sebagai acuan
		$id_detail_absensi = $this->input->post('id_detail_absensi');
		$nip = $this->input->post('nip');
		$fullname = $this->input->post('fullname');
		$id_absensi_header = $this->input->post('id_absensi_header');

		//ambil data kontrak, batch dan detail absensi
		$data_kontrak = $this->Saltab_model->get_absensi_batch($postData['id_kontrak']);
		$data_batch_absensi = $this->Saltab_model->get_absensi_batch($postData['id_absensi_header']);
		$data_detail_absensi = $this->Saltab_model->get_data_detail_absensi($postData['id_detail_absensi']);

		//ambil data perhitungan
		$data_perhitungan = $this->Saltab_model->get_tabel_perhitungan($data_batch_absensi['project_id'], $data_batch_absensi['sub_project_id']);

		if (empty($data_perhitungan)) {
			$status = 2;

			$result = array(
				"status_data" 							=> 8,
				"catatan_status_data" 					=> "Sudah Hitung Saltab",
				"status_hitung"							=> $status,
				"catatan_hitung" 						=> "Gagal Hitung Saltab. Tidak ada data Perhitungan Saltab untuk project dan Entitas/Sub Project tersebut.",
			);

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Tidak ada data Perhitungan Saltab untuk project dan Entitas/Sub Project tersebut.</br>Silahkan lengkapi data Perhitungan Saltab terkait.",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);

			$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

			echo json_encode($return_value);
		} else {
			//convert json kumpulan fungsi perhitungan
			$detail_data_perhitungan = json_decode($data_perhitungan['fungsi'], true);

			//kalau belum ada saltab temp, create. Kalau sudah ada, ambil datanya
			if (($data_batch_absensi['id_saltab_temp'] == "") || ($data_batch_absensi['id_saltab_temp'] == null)) {
				//buat header saltab temp
				$data_header_saltab_temp = $this->Saltab_model->create_saltab_header_temp($data_batch_absensi);
			} else {
				//get data header saltab temp
				$data_header_saltab_temp = $this->Saltab_model->get_saltab_header_temp($data_batch_absensi['id_saltab_temp']);
			}

			$data_detail_saltab_temp = $this->Saltab_model->create_saltab_detail_temp($data_batch_absensi, $data_detail_absensi, $data_header_saltab_temp['id']);

			$id_detail_saltab = $data_detail_saltab_temp['secid'];
			foreach ($detail_data_perhitungan as $data_perhitungan) {
				// var_dump($data_perhitungan['nama_fungsi']);
				// $text_eval = "\$this->gaji_diterima(\$data_absensi,\$data_batch_ratecard,\$id_detail_saltab);";
				// $text_eval = "" . $data_perhitungan['nama_fungsi'];
				// eval($text_eval);

				eval($this->Saltab_model->get_fungsi_perhitungan($data_perhitungan['id_hitung_master']));
			}

			$status = 1;

			$result = array(
				"status_data" 							=> 8,
				"catatan_status_data" 					=> "Sudah Hitung Saltab",
				"status_hitung"							=> $status,
				"catatan_hitung" 						=> "Berhasil Hitung Saltab.",
				"id_detail_saltab_temp" 				=> $id_detail_saltab,
			);

			$return_value = array(
				'status' 			=> $status,
				'message' 			=> "Berhasil Hitung Saltab",
				'id_detail_absensi' => $id_detail_absensi,
				'array_data' 		=> $result,
			);

			$this->Saltab_model->update_absensi_detail($result, $id_detail_absensi);

			echo json_encode($return_value);
		}


		//ambil data perhitungan saltab kalau lanjut_step = true
		if ($lanjut_step) {
			$data_perhitungan = $this->Saltab_model->get_tabel_perhitungan($data_batch_absensi['project_id'], $data_batch_absensi['sub_project_id']);
			if (empty($data_perhitungan)) {
				$lanjut_step = false;

				//respon end process
				$response = array(
					"status" => "2",
					"message" => "Tidak ada data Perhitungan Saltab untuk project dan Entitas/Sub Project tersebut.\nSilahkan lengkapi data Perhitungan Saltab terkait.",
					"message_perbandingan_mpp" => "",
					"data" => null
				);
			} else {
				$lanjut_step = true;
				//ambil fungsi fungsi yang dipakai di detail data perhitungan
				$detail_data_perhitungan = json_decode($data_perhitungan['fungsi'], true);
				$mpp = count($data_detail_absensi);

				if (($data_batch_absensi['id_saltab_temp'] == "") || ($data_batch_absensi['id_saltab_temp'] == null)) {
					//buat header saltab temp
					$data_header_saltab_temp = $this->Saltab_model->create_saltab_header_temp($data_batch_absensi);
				} else {
					//get data header saltab temp
					$data_header_saltab_temp = $this->Saltab_model->get_saltab_header_temp($data_batch_absensi['id_saltab_temp']);
				}

				$counter_hitung = 0;

				//proses perhitungan
				foreach ($data_detail_absensi as $data_absensi) {
					//cek apakah ada record nya di ratecard
					$data_search = array(
						"id_jabatan" => $data_absensi['id_jabatan'],
						"id_kota_kabupaten" => $data_absensi['id_area'],
					);
					$data_detail_ratecard = $this->Saltab_model->get_ratecard_detail_custom($data_batch_ratecard['id'], $data_search);
					if (empty($data_detail_ratecard)) {
						$lanjut_step = false;

						//respon end process gagal hitung
						// $response = array(
						// 	"status" => "3",
						// 	"message" => "Tidak ditemukan data Ratecard untuk Posisi/Jabatan tersebut.\nSilahkan lengkapi data Ratecard terkait.",
						// 	"data" => null
						// );

						//update flag gagal hitung di data record absensi
						$data_update = array(
							"status_hitung" => "2",
							"catatan_hitung" => "Tidak ditemukan data Ratecard untuk Posisi/Jabatan tersebut.</br>Lengkapi data Ratecard terkait.",
						);
						$hasil_update_absensi_detail = $this->Saltab_model->update_data_absensi_record($data_update, $data_absensi['id']);
					} else {
						$lanjut_step = true;
					}

					//lanjut hitung kalau ditemukan di ratecard
					if ($lanjut_step) {
						$data_detail_saltab_temp = $this->Saltab_model->create_saltab_detail_temp($data_batch_absensi, $data_absensi, $data_header_saltab_temp['id']);
						$id_detail_saltab = $data_detail_saltab_temp['secid'];
						foreach ($detail_data_perhitungan as $data_perhitungan) {
							// var_dump($data_perhitungan['nama_fungsi']);
							// $text_eval = "\$this->gaji_diterima(\$data_absensi,\$data_batch_ratecard,\$id_detail_saltab);";
							// $text_eval = "" . $data_perhitungan['nama_fungsi'];
							// eval($text_eval);

							eval($this->Saltab_model->get_fungsi_perhitungan($data_perhitungan['id_hitung_master']));
						}

						//update flag berhasil hitung di data record absensi
						$data_update = array(
							"status_hitung" => "1",
							"catatan_hitung" => "Sudah Dihitung",
							"id_detail_saltab_temp" => $id_detail_saltab,
						);
						$hasil_update_absensi_detail = $this->Saltab_model->update_data_absensi_record($data_update, $data_absensi['id']);

						//update id absensi detail di data detail saltab
						$data_update_detail_saltab = array(
							"id_absensi_detail" => $data_absensi['id'],
						);
						$hasil_update_absensi_detail = $this->Saltab_model->update_data_detail_saltab($data_update_detail_saltab, $id_detail_saltab);

						// $response = array(
						// 	"status" => "3",
						// 	"message" => "Berhasil hitung absensi dan generate saltab temporary.",
						// 	"message_perbandingan_mpp" => $this->Saltab_model->get_perbandingan_mpp_absensi_saltab_temp($data_header_saltab_temp['id'], $data_batch_absensi['id']),
						// 	"data" => $data_header_saltab_temp,
						// );

						$counter_hitung++;
					} else {
						$lanjut_step = true;

						// $response = array(
						// 	"status" => "3",
						// 	"message" => "Berhasil hitung absensi dan generate saltab temporary.",
						// 	"message_perbandingan_mpp" => $this->Saltab_model->get_perbandingan_mpp_absensi_saltab_temp($data_header_saltab_temp['id'], $data_batch_absensi['id']),
						// 	"data" => $data_header_saltab_temp,
						// );
					}

					$nip = $session['employee_id'];

					//update mpp saltab header
					$data_update_header = array(
						"total_mpp" 			=> $counter_hitung,

						'upload_by_id'      	=> $nip,
						'upload_by'      		=> $this->Import_model->get_nama_karyawan($nip),
						'upload_on'      		=> date('Y-m-d H:i:s'),
						'upload_ip'        	 	=> $this->get_client_ip(),
					);
					$hasil_update_header_saltab = $this->Saltab_model->update_data_header_saltab($data_update_header, $data_header_saltab_temp['id']);

					//update data absesnsi header
					$data_update_header_absensi = array(
						"status_hitung" 	=> 1,
						"id_saltab_temp" 	=> $data_header_saltab_temp['id'],

						'hitung_by'      	=> $nip,
						'hitung_by_name'	=> $this->Import_model->get_nama_karyawan($nip),
						'hitung_on'      	=> date('Y-m-d H:i:s'),
						'hitung_ip'        	=> $this->get_client_ip(),
					);
					$hasil_update_header_absensi = $this->Saltab_model->update_data_header_absensi($data_update_header_absensi, $data_batch_absensi['id']);

					$response = array(
						"status" => "3",
						"message" => "Berhasil hitung absensi dan generate saltab temporary.",
						"message_perbandingan_mpp" => $this->Saltab_model->get_perbandingan_mpp_absensi_saltab_temp($data_header_saltab_temp['id'], $data_batch_absensi['id']),
						"data" => $data_header_saltab_temp,
					);
				}
			}
		}

		//---------------------DEBUGGING----------------------------
		// $data2 = array(
		// 	$data_perhitungan['fungsi'],
		// 	$detail_data_perhitungan,
		// );

		// $detail_data_perhitungan = json_decode($data_perhitungan['fungsi']);

		// switch (json_last_error()) {
		// 	case JSON_ERROR_NONE:
		// 		echo "No errors";
		// 		break;
		// 	case JSON_ERROR_DEPTH:
		// 		echo "Maximum stack depth exceeded";
		// 		break;
		// 	case JSON_ERROR_STATE_MISMATCH:
		// 		echo "Invalid or malformed JSON";
		// 		break;
		// 	case JSON_ERROR_CTRL_CHAR:
		// 		echo "Control character error";
		// 		break;
		// 	case JSON_ERROR_SYNTAX:
		// 		echo "Syntax error";
		// 		break;
		// 	case JSON_ERROR_UTF8:
		// 		echo "Malformed UTF-8 characters";
		// 		break;
		// 	default:
		// 		echo "Unknown error";
		// 		break;
		// }
		// var_dump($detail_data_perhitungan);
		// var_dump(json_decode('[{"nama_kolom": "gaji_diterima","nama_fungsi": "\$this->gaji_diterima(\$data_absensi,\$data_batch_ratecard,\$id_detail_saltab)"},{"nama_kolom": "allow_konsumsi","nama_fungsi": "\$this->allow_konsumsi(\$data_absensi,\$data_batch_ratecard,\$id_detail_saltab)"}]', true));
		// echo json_encode($data2);
		// echo $detail_data_perhitungan;
		// print_r($detail_data_perhitungan);

		echo json_encode($response);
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

	//gaji diterima
	public function gaji_diterima($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_gaji_diterima = $this->Saltab_model->gaji_diterima($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//tunjangan jabatan
	public function allow_jabatan($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_gaji_diterima = $this->Saltab_model->allow_jabatan($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//tunjangan meals
	public function allow_konsumsi($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_allow_konsumsi = $this->Saltab_model->allow_konsumsi($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//tunjangan transport
	public function allow_transport($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_allow_transport = $this->Saltab_model->allow_transport($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//tunjangan komunikasi/pulsa
	public function allow_comunication($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_allow_transport = $this->Saltab_model->allow_comunication($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//adjustment lebih HK
	public function adjustment_bruto($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_allow_transport = $this->Saltab_model->adjustment_bruto($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//total 1
	public function total_1($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_total_1 = $this->Saltab_model->total_1($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//bpjs tk (jkk, jkm, jht), kesehatan, jaminan pensiun
	public function bpjs_deduction($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_bpjs_deduction = $this->Saltab_model->bpjs_deduction($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//total 2
	public function total_2($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_total_2 = $this->Saltab_model->total_2($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//bpjs ketenagakerjaan, kesehatan, jaminan pensiun
	public function bpjs_deduction_thp($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_bpjs_deduction = $this->Saltab_model->bpjs_deduction_thp($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//pph karyawan
	public function pph_21($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_bpjs_deduction = $this->Saltab_model->pph_21($data_absensi, $data_kontrak, $id_detail_saltab);
	}

	//total thp
	public function total_thp($data_absensi, $data_kontrak, $id_detail_saltab)
	{
		$data_bpjs_deduction = $this->Saltab_model->total_thp($data_absensi, $data_kontrak, $id_detail_saltab);
	}
}
