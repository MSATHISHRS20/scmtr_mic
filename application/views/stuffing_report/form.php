<?php
date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
// $job_number=$_SESSION['job_number'];
// $job_number=$job_number+1;

// $job_number = $job_number_array['jobnumbers'];
// if ($job_number == "") {
//      $job_number = 1;
// } else {
//      $job_number = $job_number + 1;
// }

?>

<!-- Main content -->
<section class="content">
     <form role="form" method="post" action="<?php echo base_url('scmtr/generate_json/'); ?>">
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
                                        <input type="text" name="sender_id" class="form-control" id="sender_id" placeholder="SenderID" readonly value="<?php echo  $_SESSION['sender_id']; ?>">
                                   </div>
                              </div>

                              <div class="row">
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Message Type * </label>
                                        <select class="form-control" name="msg_type" required>
                                             <option value="">Message Type</option>
                                             <option value="F">Fresh </option>
                                             <option value="A">Amendment </option>
                                             <option value="D">Deletion</option>
                                        </select>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Port of Reporting * </label>
                                        <input type="text" name="port_of_reporting" class="form-control" id="" value="<?php echo $_SESSION['port_of_reporting']; ?>" placeholder="">
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Job Number * </label>
                                        <input type="text" name="job_number" class="form-control" id="" value="<?php echo $job_number_array->jobNo ?? 1; ?>" readonly placeholder="">
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Job Date * </label>
                                        <input type="text" name="job_date" class="form-control" id="" value="<?php echo date('Y-m-d'); ?>" placeholder="">
                                   </div>

                              </div>

                              <div class="row">
                                   <div class="form-group col-md-3"> <label for="exampleInputEmail1">Reporting Event * </label> <select name="reporting_event" class="form-control" required>
                                             <option value="">-Reporting Event-</option>
                                             <option value="SF">SF- STUFFING</option>
                                             <option value="ST">ST- STRIPPING</option>
                                        </select> </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Reporting party Type * </label>
                                        <select name="reporting_party_type" class="form-control">
                                             <option value="C" selected>C - Custodian</option>
                                        </select>
                                        <!--<input type="text" name="reporting_party_type" class="form-control" id="" readonly value="<?php echo $_SESSION['reporting_party_type']; ?>" placeholder="">-->
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Reporting Party code / Custordian Code * </label>
                                        <input type="text" name="reporting_party_code" class="form-control" id="" readonly value="<?php echo $_SESSION['custodian_code']; ?>" pattern="^[a-zA-Z0-9]{10}" title="Exact 10 digit valid code" maxlength="10" placeholder="Custodian PAN " required>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Reporting Location Name * </label>
                                        <input type="text" name="reporting_location_name" class="form-control" id="" readonly value="<?php echo $_SESSION['reporting_location_name']; ?>" maxlength="35" required>
                                   </div>
                              </div>
                              <div class="row">
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Reporting Location Code * </label>
                                        <input type="text" name="reporting_location_code" class="form-control" id="" readonly value="<?php echo $_SESSION['reporting_location_code']; ?>" pattern="^([a-zA-Z0-9]){10}$" maxlength="10" required>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Authorised Person Pan * </label>
                                        <input type="text" name="authorised_person_pan" class="form-control" id="" readonly value="<?php echo $_SESSION['person_pan']; ?>" pattern="^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}$" title="Enter Valid Pan Number" maxlength="10" required>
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
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Equipment Sequence No * </label>
                                        <input type="text" id="equipment_seq_no" name="equipment_seq_no" class="form-control" value="1" readonly>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Container ID * </label>
                                        <input type="text" class="form-control" id="container_id" name="container_id" maxlength="11" required>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Equipment Type * </label>
                                        <select name="equipment_type" id="equipment_type" class="form-control" required>
                                             <option value="">Equipment Type</option>
                                             <option value="BB">BB - Breakbulk</option>
                                             <option value="BL">BL - Blocks</option>
                                             <option value="CH">CH - Chassis</option>
                                             <option value="CN">CN - Container</option>
                                             <option value="DPL">DPL - Onboard Equipment</option>
                                             <option value="TE">TE - Trailer</option>
                                             <option value="B">B - Bonded truck</option>
                                             <option value="W">W - wagon</option>
                                        </select>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Equipment Size * </label>
                                        <select class="form-control" id="equipment_size" name="equipment_size" required>
                                             <option value="20">20’ ft </option>
                                             <option value="40">40’ ft </option>
                                        </select>
                                        <!--<input type="text"   class="form-control" id="equipment_size" name="equipment_size" placeholder="" pattern="^[a-zA-Z0-9]{0,4}$" title="No alphabet allowed" maxlength="4"  required >-->
                                   </div>

                              </div>

                              <div class="row">
                                   <div class="form-group col-md-3"> <label for="exampleInputEmail1">Equipment Load Status * </label> <select class="form-control" name="equipment_load_status" id="equipment_load_status" required>
                                             <option value="">Equipment Load Status</option>
                                             <option value="FCL">FCL - Full</option>
                                             <option value="LCL">LCL - Partial</option>
                                             <option value="EMP">EMP - Empty</option>
                                        </select> </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Additional Equipment Hold </label>
                                        <input type="text" class="form-control" id="add_equipment_hold" name="add_equipment_hold" placeholder="" maxlength="256">
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Final Destination Location * </label>
                                        <input type="text" class="form-control" id="final_dest_loc" name="final_dest_loc" placeholder="" pattern="([Ii][Nn])([A-Za-z]|[0-9]){8}$" title="Invalid Destination Code e.g INBOM1CCU1" maxlength="10" required>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Event Date * </label>
                                        <input type="text" class="form-control" id="event_date" name="event_date" onkeypress="javascript:return isNumber(event)" value="<?php echo date('Ymd') . 'T' . date('H:i'); ?>" placeholder="e.g 20190912T23:10" required>
                                   </div>

                              </div>


                              <div class="row">
                                   <div class="form-group col-md-3"> <label for="exampleInputEmail1">Equipment Seal Type * </label> <select class="form-control" name="equipment_seal_type" id="equipment_seal_type" required>
                                             <option value="">Equipment Seal Type</option>
                                             <option value="ESEAL">E-SEAL</option>
                                             <option value="BTSL">Bottle Seal</option>
                                             <option value="OTH">Other Seal</option>
                                        </select> </div>
                                   <div class="form-group col-md-3"> <label for="exampleInputEmail1">Equipment Seal Number * </label> <input type="text" class="form-control" id="equipment_seal_number" name="equipment_seal_number" placeholder="" pattern="^[a-zA-Z0-9]{0,15}" title="No special Character allowed" maxlength="15" required> </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Other Equipment ID </label>
                                        <input type="text" class="form-control" id="other_equipment_id" name="other_equipment_id" placeholder="" maxlength="256">
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Equipment Status * </label>
                                        <select class="form-control" name="equipment_status" id="equipment_status">
                                             <option value="">Equipment Status</option>
                                             <option value="001">001- Arrival, Completed</option>
                                             <option value="3">3 - Arrival, in defective condition</option>
                                             <option value="15">15 - Consolidated</option>
                                             <option value="16">16 - Crossed Border</option>
                                             <option value="18">18 - Damaged in the course of transportation</option>
                                             <option value="35">35 - Forwarded to destination</option>
                                             <option value="208">208 - Seals, replaced</option>
                                             <option value="218">218 - Damaged</option>
                                             <option value="238">238 - Means of transport, Damaged</option>
                                             <option value="309">309 - Packing/Equipment opened</option>
                                             <option value="335">335 - Seals, damaged</option>
                                             <option value="336">336 - Seals, broken</option>
                                             <option value="337">337 - Seals, tempered</option>
                                             <option value="127">127 - Departed, Completed on a means of transport</option>
                                             <option value="94">94 - Suffed and sealed</option>
                                             <option value="71">71 - Ready for transportation</option>
                                        </select>
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Equipment package * </label>
                                        <input type="text" class="form-control" id="equip_package" name="equip_package" placeholder="" maxlength="2">
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Equipment Quantity * </label>
                                        <input type="text" class="form-control" id="equip_qty" name="equip_qty" placeholder="" pattern="\d*" title="Only Numeric value" maxlength="9">
                                   </div>
                                   <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Equipment UQC * </label>
                                        <select class="form-control" name="equipment_uqc" id="equipment_uqc" maxlength="6">
                                             <option value=""> Select Equipment UQC</option>
                                             <option value="PKG">PKG - Package</option>
                                             <option value="KGS">KGS - Kilogram</option>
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



          <div class="row">
               <!-- left column -->
               <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="box box-primary">
                         <div class="box-header with-border">
                              <h3 class="box-title">Cargo Details</h3>
                              <input type="button" value="Manual Add" class="col-md-3 btn bg-olive btn-flat margin pull-right" onclick="addRow()">
                              <div class="row" style="margin-top:3%;">
                                   <div class="col-md-4">
                                        <div class="form-group">
                                             <label class="control-label">
                                                  <input type="checkbox"
                                                       id="multi_container_check"
                                                       name="multi_container_check"
                                                       style="margin-right:8px;">
                                                  Shipping Bill Multi Container *
                                             </label>
                                        </div>
                                   </div>

                                   <div class="col-md-4">
                                        <label for="exampleInputEmail1">Shipping Bill No * </label>
                                        <div class="input-group">
                                             <select id="doc_sb_no" name="doc_sb_no" class="form-control select2">
                                                  <option value="">-Select Shipping Bill-</option>
                                             </select>
                                             <span class="input-group-btn">
                                                  <button type="button" class="btn btn-info btn-flat" id="doc_ship_sub" onclick="ship_bill_details_fetch()">Add</button>
                                             </span>
                                        </div>

                                   </div>


                              </div>
                         </div>
                         <!-- /.box-header -->
                         <!-- form start -->

                         <!--  <div class="box-body"> 
                          
                           <div class="row">
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Cargo Sequence No * </label>
                                      <input type="text" class="form-control" id="cargo_sequence_no" name="cargo_sequence_no[]" value="1" readonly placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Document Type * </label>
                                       <select class="form-control" name="document_type[]" id="document_type" >
                                          <option value="">-Document Type-</option> 
                                          <option value="EBE">EDI BE</option>
                                          <option value="SBE">SEZ BE</option>
                                          <option value="MBE">MANUAL BE</option>
                                          <option value="ESB">EDI SB</option>
                                          <option value="SSB">SEZ SB</option>
                                          <option value="MSB">MANUAL SB</option>
                                          <option value="PIN">PCIN</option>
                                          <option value="MIN">MCIN</option>
                                      </select>
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Document Site * </label>
                                      <input type="text" class="form-control" name="document_site[]" id="document_site" readonly placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Document Number * </label>
                                      <input type="text" class="form-control" name="document_number[]" id="document_number" readonly placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Document Date  * </label>
                                      <input type="text" class="form-control" name="document_date[]" id="document_date" readonly placeholder="">
                                 </div>
                          </div>
                          
                           <div class="row">
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Shipment Load Status * </label>
                                        <select class="form-control" name="shipment_load_status[]" id="shipment_load_status" >
                                          <option value="">-Shipment Load Status-</option>
                                          <option value="LCL">PARTIAL</option> 
                                          <option value="FCL">FULL</option>
                                      </select>
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Package Type  * </label>
                                       <select class="form-control" name="package_type[]" id="package_type" >
                                          <option value="">-Package Type-</option>
                                          <option value="LCL">PACKED</option> 
                                          <option value="FCL">LIQUID BULK</option>
                                          <option value="FCL">SOLID BULK</option>
                                      </select>
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Quantity * </label>
                                      <input type="text" class="form-control" name="quantity[]" id="quantity" readonly  placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Packets From * </label>
                                      <input type="text" class="form-control" name="packets_from[]" id="packets_from" placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Packets To * </label>
                                      <input type="text" class="form-control" name="packets_to[]" id="packets_to" placeholder="">
                                 </div>
                          </div>
                          
                          
                           <div class="row">
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">Pack UQC * </label>
                                      <input type="text" class="form-control" name="pack_uqc[]" id="pack_uqc" placeholder="">
                                 </div>
                                 <div class="form-group col-md-2">
                                      <label for="exampleInputEmail1">MCIN/PCIN  * </label>
                                      <input type="text" class="form-control" name="mcin[]" id="mcin" placeholder="" >
                                 </div>
                           </div>
                       
                        </div>-->
                         <!-- /.box-body -->

                         <!-- <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </div>-->

                    </div>
                    <!-- /.box -->


               </div>

          </div>
          <!-- /.row -->

          <span id="sb_content"></span>

          <input type="submit" class="btn btn-primary" style="margin-top:3%;" value="Generate JSON">
     </form>
</section>
<!-- /.content -->

<script>
     ship_bill_array = [];
     var dbSequence = 1;
     var manualContainerCount = 0;

     function addRow() {
          j = ship_bill_array.length;
          j = j + 1;
          ship_bill_array.push(1);

          document.querySelector('#sb_content').insertAdjacentHTML(
               'afterbegin',
               `<div class="row ">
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
                                    <form role="form">
                                      <div class="box-body"> 
                                          
                                           <div class="row">
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Cargo Sequence No * </label>
                                                        <input type="text" class="form-control" id="cargo_sequence_no" name="cargo_sequence_no[]"  pattern="[0-9]{1,4}" value="` + j + `" readonly required >
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Document Type * </label>
                                                       <select class="form-control" name="document_type[]" id="document_type" required>
                                                           <option value="">Document Type</option>
                                                              <option value="EBE">EDI BE</option>
                                                              <option value="ZBE">SEZ BE</option>
                                                              <option value="MBE">Manual BE</option>
                                                              <option value="ESB">EDI SB</option>
                                                              <option value="ZSB">SEZ SB</option>
                                                              <option value="MSB">Manual SB</option>
                                                              <option value="PCIN">PCIN</option>
                                                              <option value="MCIN">MCIN</option>
                                                      </select>
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Document Site * </label>
                                                      <input type="text" class="form-control" name="document_site[]" id="document_site" required placeholder="" pattern="([Ii][Nn])([A-Za-z]|[0-9]){4}$" maxlength="6" title="Invalid Document Site e.g INTKD6" >
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Document Number * </label>
                                                      <input type="text" class="form-control" name="document_number[]" id="document_number" required  placeholder="" pattern="^(0|[1-9][0-9]*)$" title="Contains only number" maxlength="7" >
                                                 </div>

                                          </div>
                                          
                                           <div class="row">										                                                    <div class="form-group col-md-3">                                                      <label for="exampleInputEmail1">Document Date  * </label>                                                      <input type="text" class="form-control" name="document_date[]" id="document_date" value=""  required  placeholder="YYYYMMDD">                                                 </div>												
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Shipment Load Status * </label>
                                                      <select class="form-control" name="shipment_load_status[]" id="shipment_load_status" required >
                                                           <option value="">Shipment Load Status</option>
                                                            <option value="P">Partial</option>
                                                            <option value="F">Full</option>
                                                      </select>
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Package Type  * </label>
                                                      <select class="form-control" name="package_type[]" id="package_type" required >
                                                          <option value="">Package Type</option>
                                                            <option value="P">Packed</option>
                                                            <option value="LB">Liquid Bulk</option>
                                                            <option value="DB">Dry Bulk</option>
                                                      </select>
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Quantity * </label>
                                                      <input type="text" class="form-control" name="quantity[]" id="quantity"  placeholder="only numeric value allowed" required  title="only numeric value allowed" maxlength="9" >
                                                 </div>

                                          </div>
                                          
                                          
                                           <div class="row">                                                 <div class="form-group col-md-3">                                                      <label for="exampleInputEmail1">Packets From * </label>                                                      <input type="text" class="form-control" name="packets_from[]" id="packets_from" placeholder=""  maxlength="9" required >                                                 </div>                                                 <div class="form-group col-md-3">                                                      <label for="exampleInputEmail1">Packets To * </label>                                                        <input type="text" class="form-control" name="packets_to[]" id="packets_to" placeholder=""  maxlength="9" required >                                                 </div>										   
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Pack UQC * </label>
                                                      <input type="text" class="form-control" name="pack_uqc[]" id="pack_uqc" placeholder=""  maxlength="3"  required >
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">MCIN/PCIN  * </label>
                                                      <input type="text" class="form-control" name="mcin[]" id="mcin" placeholder=""  maxlength="20" required>
                                                 </div>
                                           </div>
                                       
                                        </div>
                                      <!-- /.box-body -->
                         
                                    </form>
                                     <input type="button" value="Remove"  class="col-md-3 btn btn-block btn-danger btn-sm pull-right" onclick="removeRow(this)">
                                  </div>
                                  <!-- /.box -->
                        
                                
                                </div>
                                 
                              </div>
                 
                </div>`
          )
          reOrderNumber();
          increaseSequence();
     }


     // function removeRow(input) {
     //      input.parentNode.remove();
     //      reOrderNumber();
     // }

     function removeRow(input) {

          input.parentNode.remove();

          // reorder cargo sequence numbers
          reOrderNumber();

          // reduce manual container count
          if (manualContainerCount > 0) {
               manualContainerCount--;
          }

          // recalculate equipment sequence
          if ($('#multi_container_check').is(':checked')) {

               let nextSeq = dbSequence + manualContainerCount;

               $('#equipment_seq_no').val(nextSeq);

          } else {

               $('#equipment_seq_no').val(1);

          }
     }

     function ship_bill_details_fetch() {
          //alert('msk');
          // $('#sb_content').html('');
          var shipbills = $('#doc_sb_no').val();
          if (shipbills == "") {
               alert('Select Shipping Bill');
               return
          }
          var url = "<?php echo base_url('scmtr/fetch_bill_details'); ?>"
          $.post(url, {
               shipbill: shipbills
          }, function(data) {
               console.log(data);

               for (i = 0; i < data.length; i++) {
                    datas = data[i];
                    j = ship_bill_array.length;
                    j = j + 1;
                    ship_bill_array.push(1);
                    document.querySelector('#sb_content').insertAdjacentHTML(
                         'afterbegin',
                         `<div class="row">
                                <!-- left column -->
                                <div class="col-md-12" style="margin-top:2%;">
                                  <!-- general form elements -->
                                  <div class="box box-primary">
                                    <div class="box-header with-border">
                                      <h3 class="box-title">Cargo Details</h3>
                                    </div>
                                    <!-- /.box-header -->
                                    <!-- form start -->
                                    <form role="form">
                                      <div class="box-body"> 
                                          
                                           <div class="row">
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Cargo Sequence No * </label>
                                                      <input type="text" class="form-control" id="cargo_sequence_no" name="cargo_sequence_no[]"  pattern="[0-9]{1,4}" value="` + j + `" readonly required >
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Document Type * </label>
                                                       <select class="form-control" name="document_type[]" id="document_type" required>
                                                           <option value="">Document Type</option>
                                                              <option value="EBE">EDI BE</option>
                                                              <option value="ZBE">SEZ BE</option>
                                                              <option value="MBE">Manual BE</option>
                                                              <option value="ESB">EDI SB</option>
                                                              <option value="ZSB">SEZ SB</option>
                                                              <option value="MSB">Manual SB</option>
                                                              <option value="PCIN">PCIN</option>
                                                              <option value="MCIN">MCIN</option>
                                                      </select>
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Document Site * </label>
                                                      <input type="text" class="form-control" name="document_site[]"   value="` + datas['site_id'] + `" readonly placeholder=""  required pattern="([Ii][Nn])([A-Za-z]|[0-9]){4}$" maxlength="6" title="Invalid Document Site e.g INTKD6" >
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Document Number * </label>
                                                      <input type="text" class="form-control" name="document_number[]" id="document_number" value="` + datas['sb_no'] + `" readonly placeholder="" pattern="^(0|[1-9][0-9]*)$" title="Contains only number" maxlength="7"  required >
                                                 </div>

                                          </div>
                                          
                                           <div class="row">                                                 <div class="form-group col-md-3">                                                      <label for="exampleInputEmail1">Document Date  * </label>                                                      <input type="text" class="form-control" name="document_date[]" id="document_date" value="` + datas['sb_date'] + `" readonly placeholder="" required >                                                 </div>												 
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Shipment Load Status * </label>
                                                      <select class="form-control" name="shipment_load_status[]" id="shipment_load_status" required >
                                                           <option value="">Shipment Load Status</option>
                                                            <option value="P">Partial</option>
                                                            <option value="F">Full</option>
                                                      </select>
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Package Type  * </label>
                                                      <select class="form-control" name="package_type[]" id="package_type" required >
                                                          <option value="">Package Type</option>
                                                            <option value="P">Packed</option>
                                                            <option value="LB">Liquid Bulk</option>
                                                            <option value="DB">Dry Bulk</option>
                                                      </select>
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Quantity * </label>
                                                      <input type="text" class="form-control" name="quantity[]" id="quantity" value=""   placeholder=""   title="only numeric value allowed" maxlength="9"  required >
                                                 </div>

                                          </div>
                                          
                                          
                                           <div class="row">                                                 <div class="form-group col-md-3">                                                      <label for="exampleInputEmail1">Packets From * </label>                                                      <input type="text" class="form-control" name="packets_from[]" id="packets_from" placeholder=""  maxlength="9" required >                                                 </div>                                                 <div class="form-group col-md-3">                                                      <label for="exampleInputEmail1">Packets To * </label>                                                        <input type="text" class="form-control" name="packets_to[]" id="packets_to" placeholder=""  maxlength="9" required >                                                 </div>										   
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">Pack UQC * </label>
                                                      <input type="text" class="form-control" name="pack_uqc[]" id="pack_uqc" placeholder=""  maxlength="3" required >
                                                 </div>
                                                 <div class="form-group col-md-3">
                                                      <label for="exampleInputEmail1">MCIN/PCIN  * </label>
                                                      <input type="text" class="form-control" name="mcin[]" id="mcin"  value="` + datas['cin_no'] + `"    placeholder=""  maxlength="20" required >
                                                 </div>
                                           </div>
                                       
                                        </div>
                                      <!-- /.box-body -->
                         
                                    </form>
                                     <input type="button" value="Remove"  class="col-md-3 btn btn-block btn-danger btn-sm pull-right" onclick="removeRow(this)">
                                  </div>
                                  <!-- /.box -->
                        
                                
                                </div>
                                 
                              </div>
                 
                </div>`)
               }
          });
     }

     function reOrderNumber() {
          cnt = $('#sb_content').find('[name="cargo_sequence_no[]"]').length
          var totalSection = cnt;
          $('#sb_content').find('[name="cargo_sequence_no[]"]').each(function() {
               $(this).val(totalSection);
               totalSection--;
          });
     }

     $(document).ready(function() {
          var url = "<?php echo base_url('scmtr/fetch_shipping_bills/'); ?>";
          $.post(url, function(data) {
               for (i = 0; i < data.length; i++) {
                    datas = data[i];
                    $('#doc_sb_no').append('<option value="' + datas['sb_no'] + '" >' + datas['sb_no'] + '</option>');
               }
          })

          $('.select2').select2()


     })
     $(document).on('change', 'select[name="reporting_event"]', function() {
          var event = $(this).val();

          if (event === "") {
               return;
          }

          $.ajax({
               url: "<?php echo base_url('scmtr/get_job_number_by_event'); ?>",
               type: "POST",
               data: {
                    event: event
               },
               dataType: "json",
               success: function(response) {
                    $('input[name="job_number"]').val(response.job_number);
               }
          });
     });
</script>
<script>
     let typingTimer;
     let doneTypingInterval = 500; // 0.5 sec delay

     $(document).on('keyup', 'input[name="document_number[]"]', function() {

          let input = $(this);
          let shippingBill = input.val();

          clearTimeout(typingTimer);

          if (shippingBill.length < 3) return; // avoid small input

          typingTimer = setTimeout(function() {

               $.ajax({
                    url: "<?= base_url('scmtr/check_shipping_bill_multi_container'); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                         shipping_bill_no: shippingBill
                    },
                    success: function(res) {

                         if (res.exists) {
                              $('#equipment_seq_no').val(res.equipment_seq_no);
                         } else {
                              $('#equipment_seq_no').val(1);
                         }

                    },
                    error: function() {
                         console.log('Error checking Shipping Bill');
                    }
               });

          }, doneTypingInterval);
     });
</script>
<script>
     $(document).on('change', '#doc_sb_no', function() {

          var shippingBill = $(this).val();

          if (shippingBill == '') {
               return;
          }

          $.ajax({
               url: "<?= base_url('scmtr/check_shipping_bill_multi_container'); ?>",
               type: "POST",
               dataType: "json",
               data: {
                    shipping_bill_no: shippingBill
               },
               success: function(res) {

                    if (res.exists) {

                         alert('This Shipping Bill already exists. Please check "Shipping Bill Multi Container".');

                         dbSequence = res.equipment_seq_no;
                         manualContainerCount = 0;

                         $('#equipment_seq_no').val(res.equipment_seq_no);

                    } else {

                         dbSequence = 1;
                         manualContainerCount = 0;

                         $('#equipment_seq_no').val(1);

                    }

               },
               error: function() {
                    alert('Error checking Shipping Bill');
               }
          });

     });
</script>
<script>
     function increaseSequence() {

          if ($('#multi_container_check').is(':checked')) {

               manualContainerCount++;

               let nextSeq = dbSequence + manualContainerCount;

               $('#equipment_seq_no').val(nextSeq);
          }

     }
</script>