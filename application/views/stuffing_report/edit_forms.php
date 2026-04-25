  <?php
     // date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
     // $job_number=$_SESSION['job_number'];
     // $job_number=$job_number+1; 
     // $job_number=$job_number_array['jobnumbers'];
     // if($job_number==""){
     //     $job_number=1;
     // }else{
     //     $job_number=$job_number+1;
     // } 
     ?>

  <!-- Main content -->
  <section class="content">
       <form role="form" method="post" action="<?php echo base_url('scmtr/generate_json_edit/' . $manifest_container_details['manifesto_container_id']); ?>">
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
                                          <input type="text" name="sender_id" class="form-control" id="sender_id" placeholder="SenderID" readonly value="<?php echo  $manifest_container_details['SenderID']; ?>">
                                     </div>
                                </div>

                                <div class="row">
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Message Type * </label>
                                          <select class="form-control" name="msg_type" required>
                                               <option value="">Message Type</option>
                                               <option value="F" <?php if ($manifest_container_details['messageType'] == 'F') echo 'selected'; ?>>Fresh </option>
                                               <option value="A" <?php if ($manifest_container_details['messageType'] == 'A') echo 'selected'; ?>>Amendment </option>
                                               <option value="D" <?php if ($manifest_container_details['messageType'] == 'D') echo 'selected'; ?>>Deletion</option>
                                          </select>
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Port of Reporting * </label>
                                          <input type="text" name="port_of_reporting" class="form-control" id="" value="<?php echo  $manifest_container_details['portOfReporting']; ?>" placeholder="">
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Job Number * </label>
                                          <input type="text" name="job_number" class="form-control" id="job_number" value="<?php echo  $job_number; ?>" readonly placeholder="">
                                          <input type="hidden" id="original_event" value="<?php echo $manifest_container_details['reportingEvent']; ?>">
                                          <input type="hidden" id="original_job_no" value="<?php echo $manifest_container_details['jobNo']; ?>">
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Job Date * </label>
                                          <input type="text" name="job_date" class="form-control" id="" value="<?php echo  $manifest_container_details['jobDate']; ?>" placeholder="">
                                     </div>

                                </div>

                                <div class="row">

                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Reporting Event * </label>
                                          <select name="reporting_event" id="reporting_event" class="form-control" required>
                                               <option value="">-Reporting Event-</option>
                                               <option value="SF" <?php if ($manifest_container_details['reportingEvent'] == 'SF') echo 'selected'; ?>>SF- STUFFING</option>
                                               <option value="ST" <?php if ($manifest_container_details['reportingEvent'] == 'ST') echo 'selected'; ?>>ST- STRIPPING</option>
                                          </select>



                                     </div>

                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Reporting party Type * </label>
                                          <select name="reporting_party_type" class="form-control">
                                               <option value="C" selected>C - Custodian</option>
                                          </select>
                                          <!--<input type="text" name="reporting_party_type" class="form-control" id="" readonly value="<?php echo $_SESSION['reporting_party_type']; ?>" placeholder="">-->
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Reporting Party code / Custordian Code * </label>
                                          <input type="text" name="reporting_party_code" class="form-control" id="" readonly value="<?php echo  $manifest_container_details['reportingPartyCode']; ?>" pattern="^[a-zA-Z0-9]{10}" title="Exact 10 digit valid code" maxlength="10" placeholder="Custodian PAN " required>
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Reporting Location Name * </label>
                                          <input type="text" name="reporting_location_name" class="form-control" id="" readonly value="<?php echo  $manifest_container_details['reportingLocationName']; ?>" maxlength="35" required>
                                     </div>
                                </div>
                                <div class="row">
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Reporting Location Code * </label>
                                          <input type="text" name="reporting_location_code" class="form-control" id="" readonly value="<?php echo  $manifest_container_details['reportingLocationCode']; ?>" pattern="^([a-zA-Z0-9]){10}$" maxlength="10" required>
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Authorised Person Pan * </label>
                                          <input type="text" name="authorised_person_pan" class="form-control" id="" readonly value="<?php echo  $manifest_container_details['authorisedPersonPAN']; ?>" pattern="^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}$" title="Enter Valid Pan Number" maxlength="10" required>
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
                                          <input type="text" name="equipment_seq_no" class="form-control" maxlength="1" value="<?php echo $manifest_container_details['equipmentSequenceNo0']; ?>" readonly>

                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Container ID * </label>
                                          <input type="text" class="form-control" id="container_id" name="container_id" maxlength="11" value="<?php echo  $manifest_container_details['containerid']; ?>" required>
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment Type * </label>
                                          <select name="equipment_type" id="equipment_type" class="form-control" required>
                                               <option value="">Equipment Type</option>
                                               <option value="BB" <?php if ($manifest_container_details['equipmentType0'] == 'BB') echo 'selected'; ?>>BB - Breakbulk</option>
                                               <option value="BL" <?php if ($manifest_container_details['equipmentType0'] == 'BL') echo 'selected'; ?>>BL - Blocks</option>
                                               <option value="CH" <?php if ($manifest_container_details['equipmentType0'] == 'CH') echo 'selected'; ?>>CH - Chassis</option>
                                               <option value="CN" <?php if ($manifest_container_details['equipmentType0'] == 'CN') echo 'selected'; ?>>CN - Container</option>
                                               <option value="DPL" <?php if ($manifest_container_details['equipmentType0'] == 'DPL') echo 'selected'; ?>>DPL - Onboard Equipment</option>
                                               <option value="TE" <?php if ($manifest_container_details['equipmentType0'] == 'TE') echo 'selected'; ?>>TE - Trailer</option>
                                               <option value="B" <?php if ($manifest_container_details['equipmentType0'] == 'B') echo 'selected'; ?>>B - Bonded truck</option>
                                               <option value="W" <?php if ($manifest_container_details['equipmentType0'] == 'W') echo 'selected'; ?>>W - wagon</option>
                                          </select>
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment Size * </label>
                                          <select class="form-control" id="equipment_size" name="equipment_size" required>
                                               <option value="20" <?php if ($manifest_container_details['equipmentSize0'] == '20') echo 'selected'; ?>>20’ ft </option>
                                               <option value="40" <?php if ($manifest_container_details['equipmentSize0'] == '40') echo 'selected'; ?>>40’ ft </option>
                                          </select>
                                          <!--<input type="text"   class="form-control" id="equipment_size" name="equipment_size" placeholder="" value="<?php echo  $manifest_container_details['equipmentSize0']; ?>"   pattern="^[a-zA-Z0-9]{0,4}$" title="No alphabet allowed" maxlength="4"  required >-->
                                     </div>

                                </div>

                                <div class="row">

                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment Load Status * </label>
                                          <select class="form-control" name="equipment_load_status" id="equipment_load_status" required>
                                               <option value="">Equipment Load Status</option>
                                               <option value="FCL" <?php if ($manifest_container_details['equipmentLoadStatus0'] == 'FCL') echo 'selected'; ?>>FCL - Full</option>
                                               <option value="LCL" <?php if ($manifest_container_details['equipmentLoadStatus0'] == 'LCL') echo 'selected'; ?>>LCL - Partial</option>
                                               <option value="EMP" <?php if ($manifest_container_details['equipmentLoadStatus0'] == 'EMP') echo 'selected'; ?>>EMP - Empty</option>
                                          </select>
                                     </div>

                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Additional Equipment Hold </label>
                                          <input type="text" class="form-control" id="add_equipment_hold" name="add_equipment_hold" value="<?php echo  $manifest_container_details['additionalEquipmentHold0']; ?>" placeholder="" maxlength="256">
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Final Destination Location * </label>
                                          <input type="text" class="form-control" id="final_dest_loc" name="final_dest_loc" value="<?php echo  $manifest_container_details['finalDestinationLocation0']; ?>" placeholder="" pattern="([Ii][Nn])([A-Za-z]|[0-9]){8}$" title="Invalid Destination Code e.g INBOM1CCU1" maxlength="10" required>
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Event Date * </label>
                                          <input type="text" class="form-control" id="event_date" name="event_date" onkeypress="javascript:return isNumber(event)" value="<?php echo  $manifest_container_details['eventDate0']; ?>" placeholder="e.g 20190912T23:10" required>
                                     </div>

                                </div>


                                <div class="row">

                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment Seal Type * </label>
                                          <select class="form-control" name="equipment_seal_type" id="equipment_seal_type" required>
                                               <option value="">Equipment Seal Type</option>
                                               <option value="ESEAL" <?php if ($manifest_container_details['equipmentSealType0'] == 'ESEAL') echo 'selected'; ?>>E-SEAL</option>
                                               <option value="BTSL" <?php if ($manifest_container_details['equipmentSealType0'] == 'BTSL') echo 'selected'; ?>>Bottle Seal</option>
                                               <option value="OTH" <?php if ($manifest_container_details['equipmentSealType0'] == 'OTH') echo 'selected'; ?>>Other Seal</option>
                                          </select>
                                     </div>

                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment Seal Number * </label>
                                          <input type="text" class="form-control" id="equipment_seal_number" name="equipment_seal_number" placeholder="" pattern="^[a-zA-Z0-9]{0,15}" value="<?php echo  $manifest_container_details['equipmentSealNumber0']; ?>" title="No special Character allowed" maxlength="15" required>
                                     </div>

                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Other Equipment ID </label>
                                          <input type="text" class="form-control" id="other_equipment_id" name="other_equipment_id" value="<?php echo  $manifest_container_details['otherEquipmentID0']; ?>" placeholder="" maxlength="256">
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment Status * </label>
                                          <select class="form-control" name="equipment_status" id="equipment_status">
                                               <option value="">Equipment Status</option>
                                               <option value="001" <?php if ($manifest_container_details['equipment_status'] == '001') echo 'selected'; ?>>001- Arrival, Completed</option>
                                               <option value="3" <?php if ($manifest_container_details['equipment_status'] == '3') echo 'selected'; ?>>3 - Arrival, in defective condition</option>
                                               <option value="15" <?php if ($manifest_container_details['equipment_status'] == '15') echo 'selected'; ?>>15 - Consolidated</option>
                                               <option value="16" <?php if ($manifest_container_details['equipment_status'] == '16') echo 'selected'; ?>>16 - Crossed Border</option>
                                               <option value="18" <?php if ($manifest_container_details['equipment_status'] == '18') echo 'selected'; ?>>18 - Damaged in the course of transportation</option>
                                               <option value="35" <?php if ($manifest_container_details['equipment_status'] == '35') echo 'selected'; ?>>35 - Forwarded to destination</option>
                                               <option value="208" <?php if ($manifest_container_details['equipment_status'] == '208') echo 'selected'; ?>>208 - Seals, replaced</option>
                                               <option value="218" <?php if ($manifest_container_details['equipment_status'] == '218') echo 'selected'; ?>>218 - Damaged</option>
                                               <option value="238" <?php if ($manifest_container_details['equipment_status'] == '238') echo 'selected'; ?>>238 - Means of transport, Damaged</option>
                                               <option value="309" <?php if ($manifest_container_details['equipment_status'] == '309') echo 'selected'; ?>>309 - Packing/Equipment opened</option>
                                               <option value="335" <?php if ($manifest_container_details['equipment_status'] == '335') echo 'selected'; ?>>335 - Seals, damaged</option>
                                               <option value="336" <?php if ($manifest_container_details['equipment_status'] == '336') echo 'selected'; ?>>336 - Seals, broken</option>
                                               <option value="337" <?php if ($manifest_container_details['equipment_status'] == '337') echo 'selected'; ?>>337 - Seals, tempered</option>
                                               <option value="127" <?php if ($manifest_container_details['equipment_status'] == '127') echo 'selected'; ?>>127 - Departed, Completed on a means of transport</option>
                                               <option value="94" <?php if ($manifest_container_details['equipment_status'] == '94') echo 'selected'; ?>>94 - Suffed and sealed</option>
                                               <option value="71" <?php if ($manifest_container_details['equipment_status'] == '71') echo 'selected'; ?>>71 - Ready for transportation</option>
                                          </select>
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment package * </label>
                                          <input type="text" class="form-control" id="equip_package" name="equip_package" value="<?php echo  $manifest_container_details['equipmentPkg0']; ?>" placeholder="" maxlength="2">
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment Quantity * </label>
                                          <input type="text" class="form-control" id="equip_qty" name="equip_qty" value="<?php echo  $manifest_container_details['equipmentQuantity0']; ?>" placeholder="" pattern="\d*" title="Only Numeric value" maxlength="9">
                                     </div>
                                     <div class="form-group col-md-3">
                                          <label for="exampleInputEmail1">Equipment UQC * </label>
                                          <select class="form-control" name="equipment_uqc" id="equipment_uqc" value="<?php echo  $manifest_container_details['equipmentQUC0']; ?>" maxlength="6">
                                               <option value=""> Select Equipment UQC</option>
                                               <option value="PKG" <?php if ($manifest_container_details['equipmentQUC0'] == 'PKG') echo 'selected'; ?>>PKG - Package</option>
                                               <option value="KGS" <?php if ($manifest_container_details['equipmentQUC0'] == 'KGS') echo 'selected'; ?>>KGS - Kilogram</option>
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
                                <input type="button" value="Add" class="col-md-3 btn bg-olive btn-flat margin pull-right" onclick="addRow()">
                                <div class="row" style="margin-top:3%;">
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


                      </div>
                      <!-- /.box -->


                 </div>

            </div>
            <!-- /.row -->

            <span id="sb_content">
                 <?php
                    $val = count($cargo_details);
                    if ($val > 0) {
                         foreach ($cargo_details as $cd) {
                    ?>
                           <div class="row ">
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
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Cargo Sequence No * </label>
                                                              <input type="text" class="form-control" id="cargo_sequence_no" name="cargo_sequence_no[]" pattern="[0-9]{1,4}" value="<?php echo $cd['cargoSequenceNo']; ?>" readonly required>
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Document Type * </label>
                                                              <select class="form-control" name="document_type[]" id="document_type" required>
                                                                   <option value="">Document Type</option>
                                                                   <option value="EBE" <?php if ($cd['documentType'] == 'EBE') echo 'selected'; ?>>EDI BE</option>
                                                                   <option value="ZBE" <?php if ($cd['documentType'] == 'ZBE') echo 'selected'; ?>>SEZ BE</option>
                                                                   <option value="MBE" <?php if ($cd['documentType'] == 'MBE') echo 'selected'; ?>>Manual BE</option>
                                                                   <option value="ESB" <?php if ($cd['documentType'] == 'ESB') echo 'selected'; ?>>EDI SB</option>
                                                                   <option value="ZSB" <?php if ($cd['documentType'] == 'ZSB') echo 'selected'; ?>>SEZ SB</option>
                                                                   <option value="MSB" <?php if ($cd['documentType'] == 'MSB') echo 'selected'; ?>>Manual SB</option>
                                                                   <option value="PCIN" <?php if ($cd['documentType'] == 'PCIN') echo 'selected'; ?>>PCIN</option>
                                                                   <option value="MCIN" <?php if ($cd['documentType'] == 'MCIN') echo 'selected'; ?>>MCIN</option>
                                                              </select>
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Document Site * </label>
                                                              <input type="text" class="form-control" name="document_site[]" id="document_site" placeholder="" value="<?php echo $cd['documentSite']; ?>" pattern="([Ii][Nn])([A-Za-z]|[0-9]){4}$" maxlength="6" title="Invalid Document Site e.g INTKD6">
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Document Number * </label>
                                                              <input type="text" class="form-control" name="document_number[]" id="document_number" placeholder="" value="<?php echo $cd['documentNumber']; ?>" pattern="^(0|[1-9][0-9]*)$" title="Contains only number" maxlength="7">
                                                         </div>

                                                    </div>

                                                    <div class="row">

                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Document Date * </label>
                                                              <input type="text" class="form-control" name="document_date[]" id="document_date" value="<?php echo $cd['documentDate']; ?>" placeholder="YYYYMMDD">
                                                         </div>

                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Shipment Load Status * </label>
                                                              <select class="form-control" name="shipment_load_status[]" id="shipment_load_status" required>
                                                                   <option value="">Shipment Load Status</option>
                                                                   <option value="P" <?php if ($cd['shipmentLoadStatus'] == 'P') echo 'selected'; ?>>Partial</option>
                                                                   <option value="F" <?php if ($cd['shipmentLoadStatus'] == 'F') echo 'selected'; ?>>Full</option>
                                                              </select>
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Package Type * </label>
                                                              <select class="form-control" name="package_type[]" id="package_type" required>
                                                                   <option value="">Package Type</option>
                                                                   <option value="P" <?php if ($cd['packageType'] == 'P') echo 'selected'; ?>>Packed</option>
                                                                   <option value="LB" <?php if ($cd['packageType'] == 'LB') echo 'selected'; ?>>Liquid Bulk</option>
                                                                   <option value="DB" <?php if ($cd['packageType'] == 'DB') echo 'selected'; ?>>Dry Bulk</option>
                                                              </select>
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Quantity * </label>
                                                              <input type="text" class="form-control" name="quantity[]" id="quantity" placeholder="only numeric value allowed" value="<?php echo $cd['quantity']; ?>" title="only numeric value allowed" maxlength="9">
                                                         </div>

                                                    </div>


                                                    <div class="row">

                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Packets From * </label>
                                                              <input type="text" class="form-control" name="packets_from[]" id="packets_from" value="<?php echo $cd['packetsFrom']; ?>" placeholder="" maxlength="9">
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Packets To * </label>
                                                              <input type="text" class="form-control" name="packets_to[]" id="packets_to" value="<?php echo $cd['packetsTo']; ?>" placeholder="" maxlength="9">
                                                         </div>

                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">Pack UQC * </label>
                                                              <input type="text" class="form-control" name="pack_uqc[]" id="pack_uqc" value="<?php echo $cd['packUQC']; ?>" placeholder="" maxlength="3">
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                              <label for="exampleInputEmail1">MCIN/PCIN * </label>
                                                              <input type="text" class="form-control" name="mcin[]" id="mcin" value="<?php echo $cd['MCINPCIN']; ?>" placeholder="" maxlength="20" required>
                                                         </div>
                                                    </div>

                                               </div>
                                               <!-- /.box-body -->

                                               <input type="button" value="Remove" class="col-md-3 btn btn-block btn-danger btn-sm pull-right" onclick="removeRow(this)">
                                          </div>
                                          <!-- /.box -->


                                     </div>

                                </div>

                           </div>

                 <?php }
                    } ?>
            </span>

            <div class="checkbox">
                 <label>
                      <input type="checkbox" id="job_number_check">
                      Alter the Job Number
                 </label>
            </div>
            <input type="submit" id="form_submit" class="btn btn-primary" style="margin-top:3%;" value="Generate JSON">
       </form>
  </section>
  <!-- /.content -->

  <script>
       test_val = "<?php echo count($cargo_details); ?>"
       ship_bill_array = [];

       // ✅ Initialize array based on existing cargo details
       for (i = 0; i < test_val; i++) {
            ship_bill_array.push(1);
       }

       function addRow() {
            j = ship_bill_array.length;
            j = j + 1;
            ship_bill_array.push(1);
            document.querySelector('#sb_content').insertAdjacentHTML(
                 'beforeend',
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
                            <div class="box-body">
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Cargo Sequence No * </label>
                                        <input type="text" class="form-control" id="cargo_sequence_no" name="cargo_sequence_no[]" pattern="[0-9]{1,4}" value="${j}" readonly required >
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
                                        <input type="text" class="form-control" name="document_site[]" id="document_site" placeholder="" pattern="([Ii][Nn])([A-Za-z]|[0-9]){4}$" maxlength="6" title="Invalid Document Site e.g INTKD6" required >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Document Number * </label>
                                        <input type="text" class="form-control" name="document_number[]" id="document_number" placeholder="" pattern="^(0|[1-9][0-9]*)$" title="Contains only number" maxlength="7" required >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Document Date * </label>
                                        <input type="text" class="form-control" name="document_date[]" id="document_date" value="" placeholder="YYYYMMDD" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Shipment Load Status * </label>
                                        <select class="form-control" name="shipment_load_status[]" id="shipment_load_status" required >
                                            <option value="">Shipment Load Status</option>
                                            <option value="P">Partial</option>
                                            <option value="F">Full</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Package Type * </label>
                                        <select class="form-control" name="package_type[]" id="package_type" required >
                                            <option value="">Package Type</option>
                                            <option value="P">Packed</option>
                                            <option value="LB">Liquid Bulk</option>
                                            <option value="DB">Dry Bulk</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Quantity * </label>
                                        <input type="text" class="form-control" name="quantity[]" id="quantity" placeholder="only numeric value allowed" required title="only numeric value allowed" maxlength="9" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Packets From * </label>
                                        <input type="text" class="form-control" name="packets_from[]" id="packets_from" placeholder="" required maxlength="9" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Packets To * </label>
                                        <input type="text" class="form-control" name="packets_to[]" id="packets_to" placeholder="" required maxlength="9" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">Pack UQC * </label>
                                        <input type="text" class="form-control" name="pack_uqc[]" id="pack_uqc" placeholder="" required maxlength="3" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="exampleInputEmail1">MCIN/PCIN * </label>
                                        <input type="text" class="form-control" name="mcin[]" id="mcin" placeholder="" maxlength="20" required>
                                    </div>
                                </div>
                            </div>
                            <!-- /.box-body -->
                            <input type="button" value="Remove" class="col-md-3 btn btn-block btn-danger btn-sm pull-right" onclick="removeRow(this)">
                        </div>
                        <!-- /.box -->
                    </div>
                </div>
            </div>`
            )
            reOrderNumber();
       }

       function removeRow(input) {
            // ✅ Find and remove the outermost row container
            $(input).closest('.col-md-12').parent().parent().remove();

            // ✅ Update the array count
            var currentCount = $('#sb_content').find('[name="cargo_sequence_no[]"]').length;
            ship_bill_array = [];
            for (var i = 0; i < currentCount; i++) {
                 ship_bill_array.push(1);
            }

            reOrderNumber();
       }

       function ship_bill_details_fetch() {
            var shipbills = $('#doc_sb_no').val();
            if (shipbills == "") {
                 alert('Select Shipping Bill');
                 return;
            }

            var url = "<?php echo base_url('scmtr/fetch_bill_details'); ?>"
            $.post(url, {
                 shipbill: shipbills
            }, function(data) {
                 if (!data || data.length === 0) {
                      alert('No shipping bill details found');
                      return;
                 }

                 for (i = 0; i < data.length; i++) {
                      datas = data[i];
                      j = ship_bill_array.length;
                      j = j + 1;
                      ship_bill_array.push(1);

                      document.querySelector('#sb_content').insertAdjacentHTML(
                           'beforeend',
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
                                <div class="box-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Cargo Sequence No * </label>
                                            <input type="text" class="form-control" id="cargo_sequence_no" name="cargo_sequence_no[]" pattern="[0-9]{1,4}" value="${j}" readonly required >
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
                                            <input type="text" class="form-control" name="document_site[]" value="${datas['sbi_site_id'] || datas['site_id'] || ''}" placeholder="" pattern="([Ii][Nn])([A-Za-z]|[0-9]){4}$" maxlength="6" title="Invalid Document Site e.g INTKD6" required >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Document Number * </label>
                                            <input type="text" class="form-control" name="document_number[]" id="document_number" value="${datas['sbi_sb_no'] || datas['sb_no'] || ''}" placeholder="" pattern="^(0|[1-9][0-9]*)$" title="Contains only number" maxlength="7" required >
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Document Date * </label>
                                            <input type="text" class="form-control" name="document_date[]" id="document_date" value="${datas['sbi_sb_date'] || datas['sb_date'] || ''}" placeholder="" required >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Shipment Load Status * </label>
                                            <select class="form-control" name="shipment_load_status[]" id="shipment_load_status" required >
                                                <option value="">Shipment Load Status</option>
                                                <option value="P">Partial</option>
                                                <option value="F">Full</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Package Type * </label>
                                            <select class="form-control" name="package_type[]" id="package_type" required >
                                                <option value="">Package Type</option>
                                                <option value="P">Packed</option>
                                                <option value="LB">Liquid Bulk</option>
                                                <option value="DB">Dry Bulk</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Quantity * </label>
                                            <input type="text" class="form-control" name="quantity[]" id="quantity" value="${datas['sbi_quantity'] || ''}" placeholder="" title="only numeric value allowed" maxlength="9" required >
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Packets From * </label>
                                            <input type="text" class="form-control" name="packets_from[]" id="packets_from" placeholder="" maxlength="9" required >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Packets To * </label>
                                            <input type="text" class="form-control" name="packets_to[]" id="packets_to" placeholder="" maxlength="9" required >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">Pack UQC * </label>
                                            <input type="text" class="form-control" name="pack_uqc[]" id="pack_uqc" placeholder="" maxlength="3" required >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1">MCIN/PCIN * </label>
                                            <input type="text" class="form-control" name="mcin[]" id="mcin" value="${datas['cin_no'] || ''}" placeholder="" maxlength="20" required >
                                        </div>
                                    </div>
                                </div>
                                <!-- /.box-body -->
                                <input type="button" value="Remove" class="col-md-3 btn btn-block btn-danger btn-sm pull-right" onclick="removeRow(this)">
                            </div>
                            <!-- /.box -->
                        </div>
                    </div>
                </div>`)
                 }

                 reOrderNumber();
            }).fail(function() {
                 alert('Error fetching shipping bill details');
            });
       }

       function reOrderNumber() {
            var totalSection = $('#sb_content').find('[name="cargo_sequence_no[]"]').length;
            $('#sb_content').find('[name="cargo_sequence_no[]"]').each(function(index) {
                 $(this).val(totalSection - index);
            });
       }

       $(document).ready(function() {
            // ✅ Get original values
            const ORIGINAL_JOB_NO = parseInt($('#original_job_no').val(), 10);
            const ORIGINAL_EVENT = $('#original_event').val();

            // ✅ Initialize job number with original value
            $('#job_number').val(ORIGINAL_JOB_NO);

            /**
             * ✅ Get next available job number from backend
             */
            let jobFetched = false;

            function getNextAvailableJobNumber() {

                 // ✅ Prevent multiple API calls
                 if (jobFetched) return;

                 jobFetched = true;

                 $.ajax({
                      url: "<?php echo base_url('scmtr/get_next_job_number'); ?>",
                      type: "POST",
                      dataType: "json",
                      success: function(res) {

                           if (res && res.next_job_number !== undefined) {
                                $('#job_number').val(parseInt(res.next_job_number, 10));
                           } else {
                                $('#job_number').val(1);
                           }

                      },
                      error: function() {
                           $('#job_number').val(1);
                      }
                 });
            }

            /**
             * ✅ Get job number based on event from backend
             */
            function getEventBasedJobNumber(event) {
                 $.ajax({
                      url: "<?php echo base_url('scmtr/get_job_number_by_event'); ?>",
                      type: "POST",
                      dataType: "json",
                      data: {
                           event: event
                      },
                      success: function(res) {
                           $('#job_number').val(
                                res && res.job_number !== undefined ? res.job_number : ORIGINAL_JOB_NO
                           );
                      },
                      error: function() {
                           $('#job_number').val(ORIGINAL_JOB_NO);
                      }
                 });
            }

            // ✅ Checkbox change handler
            $('#job_number_check').on('change', function() {
                 if ($(this).is(':checked')) {
                      // Get next available job number
                      getNextAvailableJobNumber();
                 } else {
                      // Reset to original based on event
                      const selectedEvent = $('#reporting_event').val();
                      if (selectedEvent === ORIGINAL_EVENT) {
                           $('#job_number').val(ORIGINAL_JOB_NO);
                      } else {
                           getEventBasedJobNumber(selectedEvent);
                      }
                 }
            });

            // ✅ Event change handler
            $('#reporting_event').on('change', function() {
                 // Uncheck the alter checkbox
                 $('#job_number_check').prop('checked', false);

                 const selectedEvent = $(this).val();
                 if (selectedEvent === ORIGINAL_EVENT) {
                      $('#job_number').val(ORIGINAL_JOB_NO);
                 } else {
                      getEventBasedJobNumber(selectedEvent);
                 }
            });

            // ✅ Reset button handler
            $('#reset_job_number').on('click', function() {
                 $('#job_number_check').prop('checked', false);
                 $('#reporting_event').val(ORIGINAL_EVENT);
                 $('#job_number').val(ORIGINAL_JOB_NO);
            });

            // ✅ Load shipping bills
            var url = "<?php echo base_url('scmtr/fetch_shipping_bills/'); ?>";
            $.post(url, function(data) {
                 for (i = 0; i < data.length; i++) {
                      datas = data[i];
                      $('#doc_sb_no').append('<option value="' + datas['sb_no'] + '" >' + datas['sb_no'] + '</option>');
                 }
            });
            $('.select2').select2();
       });

       $('#form_submit').click(function() {
            $("form").submit();
       });
  </script>