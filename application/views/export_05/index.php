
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

<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Export 05 Listing</h3>
            	<!--<div class="box-tools">
                    <a href="<?php echo site_url('export_05/add'); ?>" class="btn btn-success btn-sm">Add</a> 
                </div>-->
            </div>
            <div class="box-body">
                <div class="table-responsive">
                        <table   id="example1"  class="table table-striped">
                             <thead>
                                	<th>ID</th>
            						<th>Sender Id</th>
            						<th>Sb No</th>
            						<th>Receiver Id</th>
            						<th>Version Number</th>
            						<th>Test Production Flag</th>
            						<th>Msg Id</th>
            						<th>Control Number</th>
            						<th>Sent Date</th>
            						<th>Sent Time</th>
            						<th>Pcs Common Reference Number</th>
            						<th>Message Type</th>
            						<th>Site Id</th>
            						<th>Sb Date</th>
            						<th>Nature Of Cargo</th>
            						<th>Gross Quantity</th>
            						<th>Unity Quantity</th>
            						<th>Total Fob Quantity</th>
            						<th>Total No Pkgs</th>
            						<th>Port Destination</th>
            						<th>Port Origin</th>
            						<th>Iec</th>
            						<th>Exporter Name</th>
            						<th>Address1</th>
            						<th>City</th>
            						<th>Pincode</th>
            						<th>Chano</th>
            						<th>Marks And Numbers</th>
            						<th>Created Date Time</th>
                            </thead>
                    
                </table>
                    
                </div>
                              
            </div>
        </div>
    </div>
</div>
 
<script>
  $(function () {
    var table = $('#example1').DataTable( {
         dom: 'lBfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        rowReorder: {
            selector: 'td:nth-child(2)'
        },
        "responsive": true, 
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "processing":true,  
           "serverSide":true,  
           "order":[],  
           "ajax":{  
                url:"<?php echo base_url() . 'export_05/export5_indexlist'; ?>",  
                type:"POST"  
           },  
    } );

  })
</script>
         

