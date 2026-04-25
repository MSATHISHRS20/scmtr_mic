  

    
    <!-- Main content -->
    <section class="content">
        <form role="form" method="post" action="<?php echo base_url('dp/generate_dp_json/'); ?>">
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
                                          <label for="exampleInputEmail1">Container No * </label>
                                          <div class="input-group">
                                                <select id="doc_sb_no" name="doc_sb_no" class="form-control select2" required >
                                                    <option value="">-Select Container No-</option>
                                                </select> 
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
      
    
         <input type="submit" class="btn btn-primary" style="margin-top:3%;" value="Generate JSON">
          </form>
    </section>
    <!-- /.content -->
    
    
    
          
    <script>
        
      
             
            $(document).ready(function(){
                var url="<?php echo base_url('dp/fetch_container_num/'); ?>";
                $.post(url,function(data){ 
                    for(i=0;i<data.length;i++){
                        datas=data[i]; 
                      $('#doc_sb_no').append('<option value="'+datas+'" >'+datas+'</option>') ;
                    }
                })
                 
                 $('.select2').select2()

                
            })
            
            $('#doc_sb_no').change(function(){ 
                
                var url="<?php echo base_url('dp/dynamic_read_content/'); ?>";
                var shipbill_no=$('#doc_sb_no').val(); 
                $.post(url,{shipbill:shipbill_no},function(data){  
                    $('#dynamic_content').html(data)
                })
            })
    </script>
  
 
  
