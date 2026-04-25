
      
 <?php
    $id_vals= $this->uri->segment(3); 
    
    $job_number=$job_number_array['jobnumbers'];
    if($job_number==""){
        $job_number=1;
    }else{
        $job_number=$job_number+1;
    } 
    
    $my_shipbill=$asr_data['dp_container'];
 ?>
    <!-- Main content -->
    <section class="content">
        <form role="form" method="post" action="<?php echo base_url('dp/edit_generate_dp_json/'); ?>">
              <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                  <!-- general form elements -->
                  <div class="box box-primary">
                    <div class="box-header with-border">
                      <h3 class="box-title">DP</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    
                      <div class="box-body">
                          <div class="row" style="margin-bottom:2%;">
                                      <div class="col-md-4">
                                          <label for="exampleInputEmail1">Container  No * </label>
                                          <div class="input-group">
                                                <!--<select id="doc_sb_no"  class="form-control select2"  >-->
                                                <!--    <option value="">-Select Shipping Bill-</option>-->
                                                <!--</select> -->
                                                <select name="doc_sb_no" id="doc_sb_no" class="form-control">
                                                    <option value="<?php echo $asr_data['dp_container']; ?>"><?php echo $asr_data['dp_container']; ?></option>
                                                </select>
                                                <!--<input type="hidden" name="doc_sb_no" value="<?php echo $asr_data['asr_shipbill']; ?>" />-->
                                                <input type="hidden" name="edit_id" value="<?php echo $id_vals; ?>" />
                                          </div>
                              
                                    </div>
                          </div>
                           
                       
                        </div>
                      <!-- /.box-body -->
        
                     
                    
                  </div>
                  <!-- /.box -->
        
                
                </div>
                
              </div>
              <!-- /.row -->
              
                 <span id="dynamic_content" >
                   
                    </span>
              
                <div class="checkbox">
                    <label>
                      <input type="checkbox" id="job_number_check">
                        Alter the Job Number
                    </label>
                  </div>
        
      
         <input type="submit" class="btn btn-primary" style="margin-top:3%;" value="Generate JSON">
          </form>
    </section>
    <!-- /.content -->
    
    <script>
        
             $(document).ready(function(){
                  
                // var url="<?php echo base_url('dp/fetch_shipping_bills/'); ?>";
                // $.post(url,function(data){ 
                //     for(i=0;i<data.length;i++){
                //         datas=data[i]; 
                //       $('#doc_sb_no').append('<option value="'+datas+'" >'+datas+'</option>') ;
                //     }
                // })
                 
                //  $('.select2').select2()
                
                    var myids="<?php echo $id_vals; ?>";
                    var shipbill_no="<?php echo $my_shipbill; ?>"; 
                //  $('#doc_sb_no').val(shipbill_no);
                //  $('#doc_sb_no').select2();
                  
                var url="<?php echo base_url('dp/dynamic_read_content_edit/'); ?>"+myids;  
                $.post(url,{shipbill:shipbill_no},function(data){  
                    $('#dynamic_content').html(data)
                })
                
            })
      
        $('#job_number_check').change(function() {
            var newjob="<?php echo $job_number; ?> ";
                       var newjob=newjob.trim()
            var oldjob="<?php echo $asr_data['dp_job_no']; ?> ";
            if(this.checked) { 
                // alert('checked');
                $('#job_number').val(newjob);
            }else{
                // alert('unchecked')
                $('#job_number').val(oldjob);
            }       
    });
              
    </script>
  
 
  
