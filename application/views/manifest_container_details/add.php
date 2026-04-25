<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Manifest Container Details Add</h3>
            </div>
            <?php echo form_open('manifest_container_details/add'); ?>
          	<div class="box-body">
          		<div class="row clearfix">
					<div class="col-md-6">
						<label for="SenderID" class="control-label">SenderID</label>
						<div class="form-group">
							<input type="text" name="SenderID" value="<?php echo $this->input->post('SenderID'); ?>" class="form-control" id="SenderID" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="messageType" class="control-label">MessageType</label>
						<div class="form-group">
							<input type="text" name="messageType" value="<?php echo $this->input->post('messageType'); ?>" class="form-control" id="messageType" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="portOfReporting" class="control-label">PortOfReporting</label>
						<div class="form-group">
							<input type="text" name="portOfReporting" value="<?php echo $this->input->post('portOfReporting'); ?>" class="form-control" id="portOfReporting" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="jobNo" class="control-label">JobNo</label>
						<div class="form-group">
							<input type="text" name="jobNo" value="<?php echo $this->input->post('jobNo'); ?>" class="form-control" id="jobNo" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="jobDate" class="control-label">JobDate</label>
						<div class="form-group">
							<input type="text" name="jobDate" value="<?php echo $this->input->post('jobDate'); ?>" class="has-datepicker form-control" id="jobDate" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="reportingEvent" class="control-label">ReportingEvent</label>
						<div class="form-group">
							<input type="text" name="reportingEvent" value="<?php echo $this->input->post('reportingEvent'); ?>" class="form-control" id="reportingEvent" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="reportingPartyType" class="control-label">ReportingPartyType</label>
						<div class="form-group">
							<input type="text" name="reportingPartyType" value="<?php echo $this->input->post('reportingPartyType'); ?>" class="form-control" id="reportingPartyType" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="reportingPartyCode" class="control-label">ReportingPartyCode</label>
						<div class="form-group">
							<input type="text" name="reportingPartyCode" value="<?php echo $this->input->post('reportingPartyCode'); ?>" class="form-control" id="reportingPartyCode" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="reportingLocationCode" class="control-label">ReportingLocationCode</label>
						<div class="form-group">
							<input type="text" name="reportingLocationCode" value="<?php echo $this->input->post('reportingLocationCode'); ?>" class="form-control" id="reportingLocationCode" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="authorisedPersonPAN" class="control-label">AuthorisedPersonPAN</label>
						<div class="form-group">
							<input type="text" name="authorisedPersonPAN" value="<?php echo $this->input->post('authorisedPersonPAN'); ?>" class="form-control" id="authorisedPersonPAN" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentSequenceNo0" class="control-label">EquipmentSequenceNo0</label>
						<div class="form-group">
							<input type="text" name="equipmentSequenceNo0" value="<?php echo $this->input->post('equipmentSequenceNo0'); ?>" class="form-control" id="equipmentSequenceNo0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="containerid" class="control-label">Containerid</label>
						<div class="form-group">
							<input type="text" name="containerid" value="<?php echo $this->input->post('containerid'); ?>" class="form-control" id="containerid" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentType0" class="control-label">EquipmentType0</label>
						<div class="form-group">
							<input type="text" name="equipmentType0" value="<?php echo $this->input->post('equipmentType0'); ?>" class="form-control" id="equipmentType0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentSize0" class="control-label">EquipmentSize0</label>
						<div class="form-group">
							<input type="text" name="equipmentSize0" value="<?php echo $this->input->post('equipmentSize0'); ?>" class="form-control" id="equipmentSize0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentLoadStatus0" class="control-label">EquipmentLoadStatus0</label>
						<div class="form-group">
							<input type="text" name="equipmentLoadStatus0" value="<?php echo $this->input->post('equipmentLoadStatus0'); ?>" class="form-control" id="equipmentLoadStatus0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="additionalEquipmentHold0" class="control-label">AdditionalEquipmentHold0</label>
						<div class="form-group">
							<input type="text" name="additionalEquipmentHold0" value="<?php echo $this->input->post('additionalEquipmentHold0'); ?>" class="form-control" id="additionalEquipmentHold0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="finalDestinationLocation0" class="control-label">FinalDestinationLocation0</label>
						<div class="form-group">
							<input type="text" name="finalDestinationLocation0" value="<?php echo $this->input->post('finalDestinationLocation0'); ?>" class="form-control" id="finalDestinationLocation0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="eventDate0" class="control-label">EventDate0</label>
						<div class="form-group">
							<input type="text" name="eventDate0" value="<?php echo $this->input->post('eventDate0'); ?>" class="form-control" id="eventDate0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentSealType0" class="control-label">EquipmentSealType0</label>
						<div class="form-group">
							<input type="text" name="equipmentSealType0" value="<?php echo $this->input->post('equipmentSealType0'); ?>" class="form-control" id="equipmentSealType0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentSealNumber0" class="control-label">EquipmentSealNumber0</label>
						<div class="form-group">
							<input type="text" name="equipmentSealNumber0" value="<?php echo $this->input->post('equipmentSealNumber0'); ?>" class="form-control" id="equipmentSealNumber0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="otherEquipmentID0" class="control-label">OtherEquipmentID0</label>
						<div class="form-group">
							<input type="text" name="otherEquipmentID0" value="<?php echo $this->input->post('otherEquipmentID0'); ?>" class="form-control" id="otherEquipmentID0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentPkg0" class="control-label">EquipmentPkg0</label>
						<div class="form-group">
							<input type="text" name="equipmentPkg0" value="<?php echo $this->input->post('equipmentPkg0'); ?>" class="form-control" id="equipmentPkg0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentQuantity0" class="control-label">EquipmentQuantity0</label>
						<div class="form-group">
							<input type="text" name="equipmentQuantity0" value="<?php echo $this->input->post('equipmentQuantity0'); ?>" class="form-control" id="equipmentQuantity0" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="equipmentQUC0" class="control-label">EquipmentQUC0</label>
						<div class="form-group">
							<input type="text" name="equipmentQUC0" value="<?php echo $this->input->post('equipmentQUC0'); ?>" class="form-control" id="equipmentQUC0" />
						</div>
					</div>
				</div>
			</div>
          	<div class="box-footer">
            	<button type="submit" class="btn btn-success">
            		<i class="fa fa-check"></i> Save
            	</button>
          	</div>
            <?php echo form_close(); ?>
      	</div>
    </div>
</div>