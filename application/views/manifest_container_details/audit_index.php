<!-- bootstrap datepicker -->
  <link rel="stylesheet" href="https://adminlte.io/themes/AdminLTE/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.7/css/responsive.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.dataTables.min.css">
 
 <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/rowreorder/1.2.7/js/dataTables.rowReorder.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>


<!-- date-range-picker -->
<script src="https://adminlte.io/themes/AdminLTE/bower_components/moment/min/moment.min.js"></script>
<script src="https://adminlte.io/themes/AdminLTE/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- bootstrap datepicker -->
<script src="https://adminlte.io/themes/AdminLTE/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Audit Report List</h3>
            	<!--<div class="box-tools">-->
             <!--       <a href="<?php echo site_url('scmtr/add'); ?>" class="btn btn-success btn-sm">Add</a> -->
             <!--   </div>-->
                 
            </div>
            
            
            <div class="box-header">
                <div class="row"> 
                    <div class="col-md-3">
                        <div class="form-group"> 
            
                            <div class="input-group date">
                              <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                              </div>
                              <input type="text" class="form-control pull-right" placeholder="From Date" id="datepicker">
                            </div>
                            <!-- /.input group -->
                          </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"> 
            
                            <div class="input-group date">
                              <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                              </div>
                              <input type="text" class="form-control pull-right" placeholder="To Date" id="datepicker1">
                            </div>
                            <!-- /.input group -->
                          </div>
                    </div>
                    <div class="col-md-3">
                         <span class="input-group-btn">
                              <button type="button" class="btn btn-info btn-flat" id="btn_search" >Search</button>
                            </span>
                    </div>
                </div>
            </div>
            
            <div class="box-body">
                   <div class="table-responsive">
                       <table id="example1" class="table table-striped"  >
                            <thead>
                                <th>Si.No</th>
        						<th>Shipping bill no</th>
        						<th>Export 07</th> 
        						<th>Export 07 Created Date</th> 
        						<!--<th>Sender ID</th>-->
        						<th>Export 05</th> 
        						<th>Export 05 Created Date</th> 
                            </thead>
                         
                        </table>

                    </div>
            </div>
        </div>
    </div>
</div>
 <script>
//   $(function () {
//     var table = $('#example1').DataTable( {
//          dom: 'lBfrtip',
//         buttons: [
//             'copy', 'csv', 'excel', 'pdf', 'print'
//         ],
//         rowReorder: {
//             selector: 'td:nth-child(2)'
//         },
//         "responsive": true, 
//         "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
//         "processing":true,  
//           "serverSide":true,  
//           "order":[],  
//           "ajax":{  
//                 url:"<?php echo base_url() . 'manifest_container_details/audit_indexlist/'; ?>",  
//                 type:"POST"  
//           },  
//     } );

//   })

$('#btn_search').click(function(){ 
    date1=$('#datepicker').val();
    date2=$('#datepicker1').val(); 
     
     var table = $('#example1').DataTable( {
         dom: 'lBfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        rowReorder: {
            selector: 'td:nth-child(2)'
        },
        
        "destroy": true, 
        "responsive": true, 
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "processing":true,  
          "serverSide":true,  
          "order":[],  
          "ajax":{  
                url:"<?php echo base_url() . 'manifest_container_details/audit_indexlist/'; ?>",  
                type:"POST"  ,
                data: {from: date1, to: date2},
          },  
    } );
})
</script>

<script>
  $(function () { 

    //Date picker
    $('#datepicker').datepicker({
      autoclose: true 
    })
    //Date picker
    $('#datepicker1').datepicker({
      autoclose: true
    })
  
  })
</script>
         
