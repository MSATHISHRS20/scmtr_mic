   <?php 
date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30) 

$job_number=$job_number_array['jobnumbers'];
if($job_number==""){
    $job_number=1;
}else{
    $job_number=$job_number+1;
} 


?>
 
 <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                  <!-- general form elements -->
                  <div class="box box-primary">
                    <div class="box-header with-border">
                      <h3 class="box-title">Manifest Master/Message Head</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    
                      <div class="box-body">
                          <div class="row">
                                 <div class="form-group col-md-3">
                                      <label for="exampleInputEmail1">SenderID * </label>
                                      <input type="text" name="sender_id"  class="form-control" id="sender_id" placeholder="SenderID" readonly value="<?php echo  $manifest_container_details['SenderID']; ?>">
                                    </div>
                          </div>
                          
                           <div class="row">
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Message Type * </label>
                                      <select class="form-control" name="msg_type" required >
                                          <option value="">Message Type</option>
                        						<option value="F" <?php if($asr_data['asr_messageType'] == 'F') echo 'selected'; ?> >Fresh </option>
                        					<option value="A" <?php if($asr_data['asr_messageType']=='A') echo 'selected'; ?>>Amendment </option>
                        					<option value="D" <?php if($asr_data['asr_messageType']=='D') echo 'selected'; ?> >Deletion</option>
                                      </select>
                                 </div> 
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Port of Reporting * </label>
                                      <input type="text"  name="port_of_reporting" class="form-control" id="" value="<?php echo  $manifest_container_details['portOfReporting']; ?>"   placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Job Number * </label>
                                      <input type="text" name="job_number" class="form-control" id="job_number" value="<?php echo $asr_data['asr_job_no']; ?>"  placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Job Date * </label>
                                      <input type="text" name="job_date" class="form-control" id=""  value="<?php echo $asr_data['asr_jobDate']; ?>"  placeholder="">
                                 </div>
                                  <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Reporting Event * </label>
                                      <select name="reporting_event" class="form-control" required >
                                          <option value="">-Reporting Event-</option>
                                          <option value="ASR" <?php if($asr_data['asr_reportingEvent'] == 'ASR') echo 'selected'; ?> >ASR</option> 
                                      </select>
                                 </div>
                          </div>
                          
                           <div class="row">
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Reporting party Type * </label>
                                       <select name="reporting_party_type"  class="form-control" >
                                          <option  value="ATP"  selected> ATP </option>
                                      </select>
                                      <!--<input type="text" name="reporting_party_type" class="form-control" id="" readonly value="<?php echo $_SESSION['reporting_party_type']; ?>" placeholder="">-->
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Reporting Party code / Custordian Code * </label>
                                      <input type="text" name="reporting_party_code"  class="form-control" id="" readonly   value="<?php echo  $manifest_container_details['reportingPartyCode']; ?>" pattern="^[a-zA-Z0-9]{10}" title="Exact 10 digit valid code" maxlength="10" placeholder="Custodian PAN "  required>
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Reporting Location Name * </label>
                                      <input type="text" name="reporting_location_name"  class="form-control" id="" readonly  value="<?php echo  $manifest_container_details['reportingLocationName']; ?>"  maxlength="35" required>
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Reporting Location Code * </label>
                                      <input type="text" name="reporting_location_code"  class="form-control" id="" readonly  value="<?php echo  $manifest_container_details['reportingLocationCode']; ?>" pattern="^([a-zA-Z0-9]){10}$" maxlength="10" required >
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Authorised Person Pan * </label>
                                      <input type="text" name="authorised_person_pan"  class="form-control" id="" readonly value="<?php echo  $manifest_container_details['authorisedPersonPAN']; ?>"  pattern="^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}$" title="Enter Valid Pan Number" maxlength="10" required >
                                 </div>
                          </div>
                       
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
              
                    <!--cargo intry start-->
                    
                     <div class="row">
                            <!-- left column -->
                            <div class="col-md-12">
                              <!-- general form elements -->
                              <div class="box box-primary">
                                <div class="box-header with-border">
                                  <h3 class="box-title">cargoItnry</h3>
                                </div>
                                <!-- /.box-header -->
                                <!-- form start -->
                                
                                  <div class="box-body">
                                       
                                         <div class="row">
                                            <div class="form-group col-md-4">
                                                  <label for="exampleInputEmail1">Port of Call </label>
                                                  <input type="text" name="port_of_call"  class="form-control" id="" readonly value="<?php echo $_SESSION['port_of_reporting']; ?>" pattern="^[a-zA-Z0-9]{10}" title="Exact 10 digit valid code" maxlength="10" placeholder="Custodian PAN "  required>
                                             </div>
                                            <div class="form-group col-md-4">
                                                  <label for="exampleInputEmail1">Port of Call Sequence Number </label>
                                                  <input type="text" name="port_of_call_seq_no"  class="form-control" id="port_of_call_seq_no"  value="<?php echo $asr_data['asr_prtOfCallSeqNmbr']; ?>"     placeholder=""  required>
                                             </div>
                                             
                                            <div class="form-group col-md-4">
                                                  <label for="exampleInputEmail1">Next Port of Call </label>
                                                  <input type="text" name="nxt_port_of_call"  class="form-control" id=""   value="<?php echo $asr_data['asr_nxtPrtOfCallCdd']; ?>"    required>
                                             </div>
                                             
                                      </div>
                                       <div class="row">
                                            <div class="form-group col-md-4">
                                                  <label for="exampleInputEmail1">Port of Call Name </label>
                                                  <input type="text" name="port_of_call_name"  class="form-control" id=""    value="<?php echo $asr_data['asr_prtOfCallName']; ?>"    placeholder="Port of Call Name"  required>
                                             </div>
                                              <div class="form-group col-md-4">
                                                  <label for="exampleInputEmail1">Next Port of Call Name </label>
                                                  <input type="text" name="nxt_port_of_call_name"  class="form-control" id=""    value="<?php echo $asr_data['asr_nxtPrtOfCallName']; ?>"   placeholder="Next Port of Call Name"  required>
                                             </div>
                                              
                                            <div class="form-group col-md-4">
                                                  <label for="exampleInputEmail1">Mode of Transport </label>
                                                  <select class="form-control" id="" name="mode_of_transport" required>
                                                      <option value="">-Select Mode of Transport-</option>
                                                      <option value="1" <?php if($asr_data['asr_modeOfTrnsprt'] == '1') echo 'selected'; ?> >Sea</option>
                                                      <option value="2" <?php if($asr_data['asr_modeOfTrnsprt'] == '2') echo 'selected'; ?> >Road</option>
                                                      <option value="3" <?php if($asr_data['asr_modeOfTrnsprt'] == '3') echo 'selected'; ?> >Train</option>
                                                  </select>
                                                   
                                             </div>
                                        </div>
                                   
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
                    <!--cargo intry stops-->
        
        
                    <!--cargo container and details start-->
             <?php
                $j=0;             
                foreach($cargo_details as $cd) { 
                $j=$j+1;    
            ?>       
                     <div class="row">
                            <!-- left column -->
                            <div class="col-md-12">
                              <!-- general form elements -->
                              <div class="box box-primary">
                                <div class="box-header with-border">
                                  <h3 class="box-title">Shipping Bill No <?php echo $j;  ?> </h3>
                                </div>
                                <!-- /.box-header -->
                                <!-- form start -->
                                
                                  <div class="box-body">
                                            
                                            <div class="row">
                                            <!-- left column -->
                                            <div class="col-md-12" style="margin-top:2%;">
                                              <!-- general form elements -->
                                              <div class="box box-primary">
                                                <div class="box-header with-border">
                                                  <h3 class="box-title">Cargo Details</h3>
                                                </div>
                                                <!-- /.box-header -->
                                                <!-- form start --> 
                                                  <div class="box-body"> 
                                                      
                                                           <div class="row">
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Cargo Sequence No * </label>
                                                                        <input type="text" class="form-control" id="cargo_sequence_no" name="cargo_sequence_no" value="<?php echo $j; ?>" pattern="[0-9]{1,4}" value="1" readonly="" >
                                                                 </div>
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Document Type * </label>
                                                                       <select class="form-control" name="document_type" id="document_type" disabled="disabled" >
                                                                            <option value="">Document Type</option>
                                                                              <option value="EBE" <?php if($cd['documentType']=='EBE') echo 'selected'; ?> >EDI BE</option>
                                                                              <option value="ZBE" <?php if($cd['documentType']=='ZBE') echo 'selected'; ?>  >SEZ BE</option>
                                                                              <option value="MBE" <?php if($cd['documentType']=='MBE') echo 'selected'; ?>  >Manual BE</option>
                                                                              <option value="ESB" <?php if($cd['documentType']=='ESB') echo 'selected'; ?>  >EDI SB</option>
                                                                              <option value="ZSB" <?php if($cd['documentType']=='ZSB') echo 'selected'; ?>  >SEZ SB</option>
                                                                              <option value="MSB" <?php if($cd['documentType']=='MSB') echo 'selected'; ?>  >Manual SB</option>
                                                                              <option value="PCIN" <?php if($cd['documentType']=='PCIN') echo 'selected'; ?>  >PCIN</option>
                                                                              <option value="MCIN" <?php if($cd['documentType']=='MCIN') echo 'selected'; ?>  >MCIN</option>
                                                                      </select>
                                                                 </div>
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Document Site * </label>
                                                                      <input type="text" class="form-control" name="document_site[]" id="document_site" placeholder="" value="<?php echo $cd['documentSite']; ?>"  pattern="([Ii][Nn])([A-Za-z]|[0-9]){4}$" maxlength="6" title="Invalid Document Site e.g INTKD6" readonly >
                                                                 </div>
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Document Number * </label>
                                                                      <input type="text" class="form-control" name="document_number[]" id="document_number" placeholder="" value="<?php echo $cd['documentNumber']; ?>"  pattern="^(0|[1-9][0-9]*)$" title="Contains only number" maxlength="7" readonly >
                                                                 </div>
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Document Date  * </label>
                                                                      <input type="text" class="form-control" name="document_date[]" id="document_date" value="<?php echo $cd['documentDate']; ?>"   placeholder="YYYYMMDD" readonly >
                                                                 </div>
                                                          </div>
                                                          
                                                           <div class="row">
                                                                  <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Shipment Load Status * </label>
                                                                      <select class="form-control" name="shipment_load_status[]" id="shipment_load_status" required >
                                                                           <option value="">Shipment Load Status</option>
                                                                            <option value="P" <?php if($cd['shipmentLoadStatus']=='P') echo 'selected'; ?>  >Partial</option>
                                                                            <option value="F" <?php if($cd['shipmentLoadStatus']=='F') echo 'selected'; ?>  >Full</option>
                                                                      </select>
                                                                 </div>
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Package Type  * </label>
                                                                      <select class="form-control" name="package_type[]" id="package_type" required >
                                                                          <option value="">Package Type</option>
                                                                            <option value="P" <?php if($cd['packageType']=='P') echo 'selected'; ?>  >Packed</option>
                                                                            <option value="LB" <?php if($cd['packageType']=='LB') echo 'selected'; ?>  >Liquid Bulk</option>
                                                                            <option value="DB" <?php if($cd['packageType']=='DB') echo 'selected'; ?>  >Dry Bulk</option>
                                                                      </select>
                                                                 </div>
                                                                 <!--<div class="form-group col-md-2">-->
                                                                 <!--     <label for="exampleInputEmail1">Quantity * </label>-->
                                                                 <!--     <input type="text" class="form-control" name="quantity[]" id="quantity" placeholder="only numeric value allowed" value="19" title="only numeric value allowed" maxlength="9">-->
                                                                 <!--</div>-->
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Packets From * </label>
                                                                      <input type="text" class="form-control" name="packets_from[]" id="packets_from" value="<?php echo $cd['packetsFrom']; ?>" placeholder=""  maxlength="9" readonly>
                                                                 </div>
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Packets To * </label>
                                                                        <input type="text" class="form-control" name="packets_to[]" id="packets_to"  value="<?php echo $cd['packetsTo']; ?>" placeholder=""  maxlength="9" readonly >
                                                                 </div>
                                                                 
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Message Type * </label>
                                                                      <select class="form-control" name="msg_type"  disabled="disabled" >
                                                                          <option value="">Message Type</option>
                                                        					<option value="F" <?php if($manifest_container_details['messageType'] == 'F') echo 'selected'; ?> >Fresh </option>
                                                        					<option value="A" <?php if($manifest_container_details['messageType']=='A') echo 'selected'; ?>>Amendment </option>
                                                        					<option value="D" <?php if($manifest_container_details['messageType']=='D') echo 'selected'; ?> >Deletion</option>
                                                                      </select>
                                                                 </div>
                                                          </div>
                                                          
                                                          
                                                           <div class="row">
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">Pack UQC * </label>
                                                                      <input type="text" class="form-control" name="pack_uqc[]" id="pack_uqc" value="<?php echo $cd['packUQC']; ?>" placeholder=""  maxlength="3" readonly >
                                                                 </div>
                                                                 <div class="form-group col-md-2">
                                                                      <label for="exampleInputEmail1">MCIN/PCIN  * </label>
                                                                      <input type="text" class="form-control" name="mcin[]" id="mcin" value="<?php echo $cd['MCINPCIN']; ?>" placeholder=""  maxlength="20" readonly>
                                                                 </div>
                                                           </div>
                                                       
                                                       
                                                       
                                                          <div class="row">
                                                            <!-- left column -->
                                                            <div class="col-md-12">
                                                              <!-- general form elements -->
                                                              <div class="box box-primary">
                                                                <div class="box-header with-border">
                                                                  <h3 class="box-title">Cargo Container</h3>
                                                                </div>
                                                                <!-- /.box-header -->
                                                                <!-- form start -->
                                                                
                                                                  <div class="box-body"> 
                                                                      
                                                                       <div class="row">
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Equipment Sequence No * </label>
                                                                                  <input type="text" name="equipment_seq_no"  class="form-control" id=""  maxlength="1" value="<?php echo $j; ?>" readonly >
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Container ID * </label>
                                                                                  <input type="text"  class="form-control" id="container_id" name="container_id" maxlength="11" value="<?php echo  $cd['containerid']; ?>"  readonly  >
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Equipment Type  * </label>
                                                                                  <select name="equipment_type" id="equipment_type" class="form-control"  disabled="disabled" >
                                                                                      <option value="">Equipment Type</option>
                                                                                        <option value="BB"  <?php if($cd['equipmentType0'] == 'BB') echo 'selected'; ?> >BB - Breakbulk</option>
                                                                                        <option value="BL"   <?php if($cd['equipmentType0'] == 'BL') echo 'selected'; ?>  >BL - Blocks</option>
                                                                                        <option value="CH"   <?php if($cd['equipmentType0'] == 'CH') echo 'selected'; ?>  >CH - Chassis</option>
                                                                                        <option value="CN"   <?php if($cd['equipmentType0'] == 'CN') echo 'selected'; ?>  >CN - Container</option>
                                                                                        <option value="DPL"   <?php if($cd['equipmentType0'] == 'DPL') echo 'selected'; ?>  >DPL - Onboard Equipment</option>
                                                                                        <option value="TE"   <?php if($cd['equipmentType0'] == 'TE') echo 'selected'; ?>  >TE - Trailer</option>
                                                                                        <option value="B"   <?php if($cd['equipmentType0'] == 'B') echo 'selected'; ?>  >B - Bonded truck</option>
                                                                                        <option value="W"   <?php if($cd['equipmentType0'] == 'W') echo 'selected'; ?>  >W - wagon</option> 
                                                                                  </select>
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Equipment Size * </label>
                                                                                  <input type="text"   class="form-control" id="equipment_size" name="equipment_size" placeholder="" value="<?php echo  $cd['equipmentSize0']; ?>"   pattern="^[a-zA-Z0-9]{0,4}$" title="No alphabet allowed" maxlength="4"  readonly >
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Equipment Load Status  * </label>
                                                                                  <select class="form-control" name="equipment_load_status" id="equipment_load_status"  disabled="disabled" >
                                                                                      <option value="">Equipment Load Status</option>
                                                                                    <option value="FCL"   <?php if($cd['equipmentLoadStatus0'] == 'FCL') echo 'selected'; ?> >FCL - Full</option>
                                                                                    <option value="LCL"   <?php if($cd['equipmentLoadStatus0'] == 'LCL') echo 'selected'; ?>  >LCL - Partial</option>
                                                                                     <option value="EMP"   <?php if($cd['equipmentLoadStatus0'] == 'EMP') echo 'selected'; ?>  >EMP - Empty</option> 
                                                                                  </select>
                                                                             </div>
                                                                      </div>
                                                                      
                                                                       <div class="row">
                                                                             <!--<div class="form-group col-md-2">-->
                                                                             <!--     <label for="exampleInputEmail1">Additional Equipment Hold  </label>-->
                                                                             <!--     <input type="text"   class="form-control" id="add_equipment_hold" name="add_equipment_hold" value="<?php echo  $cd['additionalEquipmentHold0']; ?>"   placeholder=""  maxlength="256">-->
                                                                             <!--</div>-->
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Final Destination Location * </label>
                                                                                  <input type="text"   class="form-control" id="final_dest_loc" name="final_dest_loc" value="<?php echo  $cd['finalDestinationLocation0']; ?>"   placeholder="" pattern="([Ii][Nn])([A-Za-z]|[0-9]){8}$" title="Invalid Destination Code e.g INBOM1CCU1" maxlength="10" readonly>
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Event Date * </label>
                                                                                  <input type="text" class="form-control" id="event_date" name="event_date" onkeypress="javascript:return isNumber(event)"  value="<?php echo  $cd['eventDate0']; ?>"   placeholder="e.g 20190912T23:10" readonly >
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Equipment Seal Type * </label>
                                                                                  <select class="form-control" name="equipment_seal_type" id="equipment_seal_type"  disabled="disabled"  >
                                                                                      <option value="">Equipment Seal Type</option>
                                                                                        <option value="ESEAL" <?php if($cd['equipmentSealType0'] == 'ESEAL') echo 'selected'; ?>  >E-SEAL</option>
                                                                                        <option value="BTSL" <?php if($cd['equipmentSealType0'] == 'BTSL') echo 'selected'; ?>  >Bottle Seal</option>
                                                                                        <option value="OTH" <?php if($cd['equipmentSealType0'] == 'OTH') echo 'selected'; ?>  >Other Seal</option>
                                                                                  </select>
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Equipment Seal Number * </label>
                                                                                  <input type="text" class="form-control" id="equipment_seal_number" name="equipment_seal_number" placeholder="" readonly pattern="^[a-zA-Z0-9]{0,15}"  value="<?php echo  $cd['equipmentSealNumber0']; ?>" title="No special Character allowed" maxlength="15" required >
                                                                             </div>
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Message Type * </label>
                                                                                  <select class="form-control" name="msg_type"  disabled="disabled"  >
                                                                                      <option value="">Message Type</option>
                                                                    					<option value="F" <?php if($cd['messageType'] == 'F') echo 'selected'; ?> >Fresh </option>
                                                                    					<option value="A" <?php if($cd['messageType']=='A') echo 'selected'; ?>>Amendment </option>
                                                                    					<option value="D" <?php if($cd['messageType']=='D') echo 'selected'; ?> >Deletion</option>
                                                                                  </select>
                                                                             </div>
                                                                      </div>
                                                                      
                                                                      
                                                                       <div class="row">
                                                                             <!--<div class="form-group col-md-2">-->
                                                                             <!--     <label for="exampleInputEmail1">Other Equipment ID  </label>-->
                                                                             <!--     <input type="text" class="form-control" id="other_equipment_id" name="other_equipment_id" value="<?php echo  $cd['otherEquipmentID0']; ?>"  placeholder="" maxlength="256" >-->
                                                                             <!--</div>-->
                                                                             <div class="form-group col-md-2">
                                                                                  <label for="exampleInputEmail1">Equipment Status  * </label>
                                                                                  <select class="form-control" name="equipment_status" id="equipment_status"  disabled="disabled">
                                                                                       <option value="">Equipment Status</option>
                                                                                          <option value="001" <?php if($cd['equipment_status'] == '001') echo 'selected'; ?>  >001- Arrival, Completed</option>
                                                                                          <option value="3" <?php if($cd['equipment_status'] == '3') echo 'selected'; ?>  >3 - Arrival, in defective condition</option>
                                                                                          <option value="15" <?php if($cd['equipment_status'] == '15') echo 'selected'; ?> >15 - Consolidated</option>
                                                                                          <option value="16" <?php if($cd['equipment_status'] == '16') echo 'selected'; ?> >16 - Crossed Border</option>
                                                                                          <option value="18" <?php if($cd['equipment_status'] == '18') echo 'selected'; ?> >18 - Damaged in the course of transportation</option>
                                                                                          <option value="35" <?php if($cd['equipment_status'] == '35') echo 'selected'; ?> >35 - Forwarded to destination</option>
                                                                                          <option value="208" <?php if($cd['equipment_status'] == '208') echo 'selected'; ?> >208 - Seals, replaced</option>
                                                                                          <option value="218" <?php if($cd['equipment_status'] == '218') echo 'selected'; ?> >218 - Damaged</option>
                                                                                          <option value="238" <?php if($cd['equipment_status'] == '238') echo 'selected'; ?> >238 - Means of transport, Damaged</option>
                                                                                          <option value="309" <?php if($cd['equipment_status'] == '309') echo 'selected'; ?> >309 - Packing/Equipment opened</option>
                                                                                          <option value="335" <?php if($cd['equipment_status'] == '335') echo 'selected'; ?> >335 - Seals, damaged</option>
                                                                                          <option value="336" <?php if($cd['equipment_status'] == '336') echo 'selected'; ?> >336 - Seals, broken</option>
                                                                                          <option value="337" <?php if($cd['equipment_status'] == '337') echo 'selected'; ?> >337 - Seals, tempered</option>
                                                                                          <option value="127" <?php if($cd['equipment_status'] == '127') echo 'selected'; ?> >127 - Departed, Completed on a means of transport</option>
                                                                                          <option value="94" <?php if($cd['equipment_status'] == '94') echo 'selected'; ?> >94 - Suffed and sealed</option>
                                                                                          <option value="71" <?php if($cd['equipment_status'] == '71') echo 'selected'; ?> >71 - Ready for transportation</option>
                                                                                  </select>
                                                                             </div>
                                                                             <!--<div class="form-group col-md-2">-->
                                                                             <!--     <label for="exampleInputEmail1">Equipment package * </label>-->
                                                                             <!--     <input type="text" class="form-control" id="equip_package" name="equip_package"  value="<?php echo  $cd['equipmentPkg0']; ?>" placeholder="" maxlength="2" >-->
                                                                             <!--</div>-->
                                                                            <!-- <div class="form-group col-md-2">-->
                                                                            <!--      <label for="exampleInputEmail1">Equipment Quantity * </label>-->
                                                                            <!--      <input type="text" class="form-control" id="equip_qty" name="equip_qty"  value="<?php echo  $cd['equipmentQuantity0']; ?>" placeholder="" pattern="\d*" title="Only Numeric value"  maxlength="9"  >-->
                                                                            <!-- </div>-->
                                                                            <!-- <div class="form-group col-md-2">-->
                                                                            <!--      <label for="exampleInputEmail1">Equipment UQC * </label>-->
                                                                            <!--       <select class="form-control" name="equipment_uqc" id="equipment_uqc"  value="<?php echo  $cd['equipmentQUC0']; ?>" maxlength="6"  >-->
                                                                            <!--           <option value=""> Select Equipment UQC</option>-->
                                                                        	   <!--               <option value="PKG"  <?php if($cd['equipmentQUC0'] == 'PKG') echo 'selected'; ?>  >PKG - Package</option>-->
                                                                        				<!--<option value="KGS"  <?php if($cd['equipmentQUC0'] == 'KGS') echo 'selected'; ?>  >KGS - Kilogram</option>-->
                                                                            <!--      </select>-->
                                                                            <!-- </div>-->
                                                                      </div>
                                                                   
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
                                                   
                                                    </div>
                                                  <!-- /.box-body --> 
                                              </div>
                                              <!-- /.box -->
                                    
                                            
                                            </div>
                                             
                                          </div>
                                   
                                    </div>
                                  <!-- /.box-body -->
                     
                                
                              </div>
                              <!-- /.box -->
                    
                            
                            </div>
                            
                          </div>
            <?php } ?>
                          <!-- /.row -->
                    <!--cargo container and details start-->