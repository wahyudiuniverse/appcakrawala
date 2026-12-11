<?php
/* Departments view
*/
?>
<?php $session = $this->session->userdata('username');?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>
<?php $system = $this->Xin_model->read_setting_info(1);?>


<hr class="border-light m-0 mb-3">
<div class="row m-b-1 <?php echo $get_animate;?>">
  <div class="col-md-4">
    

<div class="card">
      <div class="card-header with-elements"> <span class="card-header-title mr-2"><strong><?php echo $this->lang->line('xin_sub_project_add');?></strong>  </span>
    </div>
      <div class="card-body">


        <div class="form-group">
          <label for="first_name"><?php echo $this->lang->line('xin_project');?></label>
          <select class=" form-control" name="project_input" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_project');?>">
            <option value=""></option>
            <?php foreach($all_project as $emp) {?>
            <option value="<?php echo $emp->project_id?>"><?php echo $emp->title?></option>
            <?php } ?>
          </select>
        </div>


        <div class="form-group">
          <label for="subproject"><?php echo $this->lang->line('xin_sub_project_name');?></label>
          <input type="text" class="form-control" placeholder="Nama Sub Project" name="sub_project_input"/>
        </div>

        <div class="form-group">
          <label for="reg_tkhl">REG/TKHL</label>
          <select class=" form-control" name="reg_tkhl_input" data-plugin="select_hrm" data-placeholder="--Pilih REG or TKHL--">
            <option value=""></option>
            <option value="1">REGULER</option>
            <option value="2">TKHL</option>
          </select>
        </div>
        <button onclick="add_sub_project()" id="button_add_outlet" name="button_add_outlet" class="btn btn-sm btn-success btn-block">Add Outlet</button>
    </div>


  </div>


  <div class="col-md-7">
    <div class="card">
      <div class="card-header with-elements"> <span class="card-header-title mr-2"><strong><?php echo $this->lang->line('xin_list_all');?></strong> <?php echo $this->lang->line('xin_user_mobile');?></span> </div>
      <div class="card-body">
        <div class="box-datatable table-responsive">
          <table class="datatables-demo table table-striped table-bordered" id="sub_project-datatables">
            <thead>
              <tr>
                <th width="10px">ACTION</th>
                <th>ID</th>
                <th>ENTITAS / SUBPROJECT</th>
                <th>PKWT/TKHL</th>
                <th>STATUS</th>
                <th>NAMA PROJECT</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
      
    </div>
  </div>
</div>



<script type='text/javascript'>
  var tabel_outlet;
  var array_data_import;
  var jumlah_data_import;
  var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>',
    csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

  var loading_image = "<?php echo base_url('assets/icon/loading_animation3.gif'); ?>";
  var loading_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
  loading_html_text = loading_html_text + '<img src="' + loading_image + '" alt="" width="100px">';
  loading_html_text = loading_html_text + '<h2>LOADING...</h2>';
  loading_html_text = loading_html_text + '</div>';

  var loading_image = "<?php echo base_url('assets/icon/loading_animation3.gif'); ?>";
  var generating_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
  generating_html_text = generating_html_text + '<img src="' + loading_image + '" alt="" width="100px">';
  generating_html_text = generating_html_text + '<h2>GENERATING FILE...</h2>';
  generating_html_text = generating_html_text + '</div>';

  var uploading_image = "<?php echo base_url('assets/icon/loading_animation3.gif'); ?>";
  var uploading_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
  uploading_html_text = uploading_html_text + '<img src="' + uploading_image + '" alt="" width="100px">';
  uploading_html_text = uploading_html_text + '<h2>PROCESSING...</h2>';
  uploading_html_text = uploading_html_text + '</div>';

  var success_image = "<?php echo base_url('assets/icon/ceklis_hijau.png'); ?>";
  var success_html_text = '<div class="col-12 col-md-12 col-auto text-center align-self-center">';
  success_html_text = success_html_text + '<img src="' + success_image + '" alt="" width="100px">';
  success_html_text = success_html_text + '<h2 style="color: #00FFA3;">BERHASIL UPDATE DATA</h2>';
  success_html_text = success_html_text + '</div>';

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


  // execute kalau page sudah ke load 
  $(document).ready(function() {
    //inisialisasi select2 untuk searchable dropdown
    $('.dropdown-dengan-search').select2({
      width: '100%'
    });

    $('.dropdown-user-mobile-search').select2({
      width: "100%",
      dropdownParent: $("#container_modal_outlet")
    });

    $('.select_modal_verifikasi').select2({
      width: "100%",
      dropdownParent: $("#container_modal_verifikasi")
    });


    var project = $('#project_input').val();
    var sub_project = $('#sub_project_input').val();
    var reg_tkhl = $('#reg_tkhl_input').val();


    // alert(project);
    // alert(sub_project);

    //populate data tabel
    tabel_subproject = $('#sub_project-datatables').DataTable({
      //"bDestroy": true,
      'processing': true,
      'serverSide': true,
      // 'stateSave': true,
      'bFilter': true,
      'serverMethod': 'post',
      // 'dom': 'lBfrtip',
      'dom': 'lfrtip',
      // 'buttons': ["copy", "csv", "excel", "print", "pdf"],
      'order': [
        [0, 'asc']
      ],
      'ajax': {
        'url': '<?= base_url() ?>admin/Subproject/sub_projects_list',
        data: {
          [csrfName]: csrfHash,
          project: project,
          sub_project: sub_project,
          reg_tkhl: reg_tkhl,
        },
        error: function(xhr, ajaxOptions, thrownError) {
          alert("Status :" + xhr.status);
          alert("responseText :" + xhr.responseText);
        },
      },
      'columns': [{
          data: 'secid',
          "orderable": false,
          'render': function(data, type, full, meta) {
            return '<input type="checkbox" name="id[]" value="' + $('<div/>').text(data).html() + '">';
          }
        },
        {
          data: 'action',
          // "orderable": false
        },
        {
          data: 'secid',
          // "orderable": false,
          //searchable: true
        },
        {
          data: 'sub_project_name',
          // "orderable": false,
        },
        {
          data: 'doc_id',
          // "orderable": false,
          //searchable: true
        },
        {
          data: 'sub_active',
          // "orderable": false
        },
        {
          data: 'title',
          // "orderable": false
        },

      ],
    });
  });
</script>
