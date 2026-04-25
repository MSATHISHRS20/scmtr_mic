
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
                <h3 class="box-title">Import 10 Listing</h3>
            	<!--<div class="box-tools">
                    <a href="<?php echo site_url('export_07/add'); ?>" class="btn btn-success btn-sm">Add</a> 
                </div>-->
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table  id="example1"  class="table table-striped">
                             <thead>
                                	<th>ID</th>
            						<th>Sender Id</th> 
            						<th>Receiver Id</th>
            						<th>Version Number</th>
            						<th>Test Production Flag</th>
            						<th>Msg Id</th>
            						<th>Control Number</th>
            						<th>Sent Date</th>
            						<th>Sent Time</th>
            						<th>Pcs Common Ref Number</th>
            						<th>Msg Type</th>
            						<th>Custom House Code</th>
            						<th>Line Number</th>
            						<th>Importers Name</th>
            						<th>Nature Of Cargo</th>
            						<th>Number of Packages</th> 
            						<th>Assessable Value Customs assessed</th>
                                    <th>CIF Value Customs Assessed</th> 
                                    <th>Total Customs Duty Paid Amount</th> 
            						<th>Created Datetime</th>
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
                url:"<?php echo base_url() . 'import_09/import_10_indexlist'; ?>",  
                type:"POST"  
           },  
    } );

  })
</script>
         