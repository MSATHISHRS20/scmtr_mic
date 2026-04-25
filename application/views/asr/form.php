  

    
    <!-- Main content -->
    <section class="content">
        <form role="form" method="post" action="<?php echo base_url('asr/generate_asr_json/'); ?>">
              <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                  <!-- general form elements -->
                  <div class="box box-primary">
                    <div class="box-header with-border">
                      <h3 class="box-title">ASR</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    
                      <div class="box-body">
                          <div class="row" style="margin-bottom:2%;">
                                     <div class="col-md-4">
                                          <label for="exampleInputEmail1">Shipping Bill No * </label>
                                          <div class="input-group">
                                                <select id="doc_sb_no" name="doc_sb_no" class="form-control select2" required >
                                                    <option value="">-Select Shipping Bill-</option>
                                                </select> 
                                          </div>
                              
                                    </div>
                          </div>
                          
                          <!-- <div class="row">-->
                          <!--       <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Message Type * </label>-->
                          <!--            <select class="form-control" name="msg_type" required >-->
                          <!--                <option value="">Message Type</option>-->
                        		<!--			<option value="F">Fresh </option>-->
                        		<!--			<option value="A">Amendment </option>-->
                        		<!--			<option value="D">Deletion</option>-->
                          <!--            </select>-->
                          <!--       </div> -->
                          <!--       <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Job Number * </label>-->
                          <!--            <input type="text" name="job_number" class="form-control" id="" value="<?php echo $job_number; ?>"  placeholder="">-->
                          <!--       </div>-->
                          <!--       <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Job Date * </label>-->
                          <!--            <input type="text" name="job_date" class="form-control" id=""  value="<?php echo date('Y-m-d'); ?>"  placeholder="">-->
                          <!--       </div>-->
                          <!--       <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Reporting Event * </label>-->
                          <!--            <select name="reporting_event" class="form-control" required >-->
                          <!--                <option value="">-Reporting Event-</option>-->
                          <!--                <option value="ASR">ASR</option> -->
                          <!--            </select>-->
                          <!--       </div>-->
                          <!--</div>-->
                          
                          <!-- <div class="row">-->
                          <!--      <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Port of Call </label>-->
                          <!--            <input type="text" name="port_of_call"  class="form-control" id="" readonly value="<?php echo $_SESSION['port_of_reporting']; ?>" pattern="^[a-zA-Z0-9]{10}" title="Exact 10 digit valid code" maxlength="10" placeholder="Custodian PAN "  required>-->
                          <!--       </div>-->
                          <!--      <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Port of Call Sequence Number </label>-->
                          <!--            <input type="text" name="port_of_call_seq_no"  class="form-control" id=""  value="<?php echo $job_number; ?>"     placeholder=""  required>-->
                          <!--       </div>-->
                                 
                          <!--      <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Next Port of Call </label>-->
                          <!--            <input type="text" name="nxt_port_of_call"  class="form-control" id=""  value="<?php echo $_SESSION['port_of_reporting']; ?>"    required>-->
                          <!--       </div>-->
                          <!--        <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Port of Call Name </label>-->
                          <!--            <input type="text" name="port_of_call_name"  class="form-control" id=""      placeholder="Port of Call Name"  required>-->
                          <!--       </div>-->
                          <!--        <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Next Port of Call Name </label>-->
                          <!--            <input type="text" name="nxt_port_of_call_name"  class="form-control" id=""    placeholder="Next Port of Call Name"  required>-->
                          <!--       </div>-->
                                  
                          <!--</div>-->
                          <!-- <div class="row">-->
                          <!--      <div class="form-group col-md-2">-->
                          <!--            <label for="exampleInputEmail1">Mode of Transport </label>-->
                          <!--            <select class="form-control" id="" name="mode_of_transport" required>-->
                          <!--                <option value="">-Select Mode of Transport-</option>-->
                          <!--                <option value="1">Sea</option>-->
                          <!--                <option value="2">Road</option>-->
                          <!--                <option value="3">Train</option>-->
                          <!--            </select>-->
                                       
                          <!--       </div>-->
                          <!--  </div>-->
                       
                        </div>
                      <!-- /.box-body -->
        
                     <!-- <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </div>-->
                    
                  </div>
                  <!-- /.box -->
        
                
                </div>
                
              </div>
              <!-- /.row -->
              
        
            <span id="dynamic_content" >
                   
            </span>
      
    
         <input type="submit" class="btn btn-primary" style="margin-top:3%;" value="Generate JSON">
          </form>
    </section>
    <!-- /.content -->
    
    
    
          
    <script>
        
      
             
            $(document).ready(function(){
                var url="<?php echo base_url('asr/fetch_shipping_bills/'); ?>";
                $.post(url,function(data){ 
                    for(i=0;i<data.length;i++){
                        datas=data[i]; 
                      $('#doc_sb_no').append('<option value="'+datas+'" >'+datas+'</option>') ;
                    }
                })
                 
                 $('.select2').select2()

                
            })
            
            $('#doc_sb_no').change(function(){ 
                
                var url="<?php echo base_url('asr/dynamic_read_content/'); ?>";
                var shipbill_no=$('#doc_sb_no').val(); 
                $.post(url,{shipbill:shipbill_no},function(data){  
                    $('#dynamic_content').html(data)
                })
            })
    </script>
  
 
  
