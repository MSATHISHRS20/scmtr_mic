<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Export 05 Edit</h3>
            </div>
			<?php echo form_open('export_05/edit/'.$export_05['id']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="created_date_time" class="control-label">Created Date Time</label>
						<div class="form-group">
							<input type="text" name="created_date_time" value="<?php echo ($this->input->post('created_date_time') ? $this->input->post('created_date_time') : $export_05['created_date_time']); ?>" class="has-datetimepicker form-control" id="created_date_time" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_unity_of_measurement" class="control-label">Sbi Unity Of Measurement</label>
						<div class="form-group">
							<textarea name="sbi_unity_of_measurement" class="form-control" id="sbi_unity_of_measurement"><?php echo ($this->input->post('sbi_unity_of_measurement') ? $this->input->post('sbi_unity_of_measurement') : $export_05['sbi_unity_of_measurement']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_fob_value" class="control-label">Sbi Fob Value</label>
						<div class="form-group">
							<textarea name="sbi_fob_value" class="form-control" id="sbi_fob_value"><?php echo ($this->input->post('sbi_fob_value') ? $this->input->post('sbi_fob_value') : $export_05['sbi_fob_value']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sender_id" class="control-label">Sender Id</label>
						<div class="form-group">
							<textarea name="sender_id" class="form-control" id="sender_id"><?php echo ($this->input->post('sender_id') ? $this->input->post('sender_id') : $export_05['sender_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="receiver_id" class="control-label">Receiver Id</label>
						<div class="form-group">
							<textarea name="receiver_id" class="form-control" id="receiver_id"><?php echo ($this->input->post('receiver_id') ? $this->input->post('receiver_id') : $export_05['receiver_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="version_number" class="control-label">Version Number</label>
						<div class="form-group">
							<textarea name="version_number" class="form-control" id="version_number"><?php echo ($this->input->post('version_number') ? $this->input->post('version_number') : $export_05['version_number']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="test_production_flag" class="control-label">Test Production Flag</label>
						<div class="form-group">
							<textarea name="test_production_flag" class="form-control" id="test_production_flag"><?php echo ($this->input->post('test_production_flag') ? $this->input->post('test_production_flag') : $export_05['test_production_flag']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="msg_id" class="control-label">Msg Id</label>
						<div class="form-group">
							<textarea name="msg_id" class="form-control" id="msg_id"><?php echo ($this->input->post('msg_id') ? $this->input->post('msg_id') : $export_05['msg_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="control_number" class="control-label">Control Number</label>
						<div class="form-group">
							<textarea name="control_number" class="form-control" id="control_number"><?php echo ($this->input->post('control_number') ? $this->input->post('control_number') : $export_05['control_number']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sent_date" class="control-label">Sent Date</label>
						<div class="form-group">
							<textarea name="sent_date" class="form-control" id="sent_date"><?php echo ($this->input->post('sent_date') ? $this->input->post('sent_date') : $export_05['sent_date']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sent_time" class="control-label">Sent Time</label>
						<div class="form-group">
							<textarea name="sent_time" class="form-control" id="sent_time"><?php echo ($this->input->post('sent_time') ? $this->input->post('sent_time') : $export_05['sent_time']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="pcs_common_reference_number" class="control-label">Pcs Common Reference Number</label>
						<div class="form-group">
							<textarea name="pcs_common_reference_number" class="form-control" id="pcs_common_reference_number"><?php echo ($this->input->post('pcs_common_reference_number') ? $this->input->post('pcs_common_reference_number') : $export_05['pcs_common_reference_number']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="message_type" class="control-label">Message Type</label>
						<div class="form-group">
							<textarea name="message_type" class="form-control" id="message_type"><?php echo ($this->input->post('message_type') ? $this->input->post('message_type') : $export_05['message_type']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="site_id" class="control-label">Site Id</label>
						<div class="form-group">
							<textarea name="site_id" class="form-control" id="site_id"><?php echo ($this->input->post('site_id') ? $this->input->post('site_id') : $export_05['site_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sb_no" class="control-label">Sb No</label>
						<div class="form-group">
							<textarea name="sb_no" class="form-control" id="sb_no"><?php echo ($this->input->post('sb_no') ? $this->input->post('sb_no') : $export_05['sb_no']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sb_date" class="control-label">Sb Date</label>
						<div class="form-group">
							<textarea name="sb_date" class="form-control" id="sb_date"><?php echo ($this->input->post('sb_date') ? $this->input->post('sb_date') : $export_05['sb_date']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="nature_of_cargo" class="control-label">Nature Of Cargo</label>
						<div class="form-group">
							<textarea name="nature_of_cargo" class="form-control" id="nature_of_cargo"><?php echo ($this->input->post('nature_of_cargo') ? $this->input->post('nature_of_cargo') : $export_05['nature_of_cargo']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="gross_quantity" class="control-label">Gross Quantity</label>
						<div class="form-group">
							<textarea name="gross_quantity" class="form-control" id="gross_quantity"><?php echo ($this->input->post('gross_quantity') ? $this->input->post('gross_quantity') : $export_05['gross_quantity']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="unity_quantity" class="control-label">Unity Quantity</label>
						<div class="form-group">
							<textarea name="unity_quantity" class="form-control" id="unity_quantity"><?php echo ($this->input->post('unity_quantity') ? $this->input->post('unity_quantity') : $export_05['unity_quantity']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="total_fob_quantity" class="control-label">Total Fob Quantity</label>
						<div class="form-group">
							<textarea name="total_fob_quantity" class="form-control" id="total_fob_quantity"><?php echo ($this->input->post('total_fob_quantity') ? $this->input->post('total_fob_quantity') : $export_05['total_fob_quantity']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="total_no_pkgs" class="control-label">Total No Pkgs</label>
						<div class="form-group">
							<textarea name="total_no_pkgs" class="form-control" id="total_no_pkgs"><?php echo ($this->input->post('total_no_pkgs') ? $this->input->post('total_no_pkgs') : $export_05['total_no_pkgs']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="port_destination" class="control-label">Port Destination</label>
						<div class="form-group">
							<textarea name="port_destination" class="form-control" id="port_destination"><?php echo ($this->input->post('port_destination') ? $this->input->post('port_destination') : $export_05['port_destination']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="port_origin" class="control-label">Port Origin</label>
						<div class="form-group">
							<textarea name="port_origin" class="form-control" id="port_origin"><?php echo ($this->input->post('port_origin') ? $this->input->post('port_origin') : $export_05['port_origin']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="iec" class="control-label">Iec</label>
						<div class="form-group">
							<textarea name="iec" class="form-control" id="iec"><?php echo ($this->input->post('iec') ? $this->input->post('iec') : $export_05['iec']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="exporter_name" class="control-label">Exporter Name</label>
						<div class="form-group">
							<textarea name="exporter_name" class="form-control" id="exporter_name"><?php echo ($this->input->post('exporter_name') ? $this->input->post('exporter_name') : $export_05['exporter_name']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="address1" class="control-label">Address1</label>
						<div class="form-group">
							<textarea name="address1" class="form-control" id="address1"><?php echo ($this->input->post('address1') ? $this->input->post('address1') : $export_05['address1']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="city" class="control-label">City</label>
						<div class="form-group">
							<textarea name="city" class="form-control" id="city"><?php echo ($this->input->post('city') ? $this->input->post('city') : $export_05['city']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="pincode" class="control-label">Pincode</label>
						<div class="form-group">
							<textarea name="pincode" class="form-control" id="pincode"><?php echo ($this->input->post('pincode') ? $this->input->post('pincode') : $export_05['pincode']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="chano" class="control-label">Chano</label>
						<div class="form-group">
							<textarea name="chano" class="form-control" id="chano"><?php echo ($this->input->post('chano') ? $this->input->post('chano') : $export_05['chano']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="marks_and_numbers" class="control-label">Marks And Numbers</label>
						<div class="form-group">
							<textarea name="marks_and_numbers" class="form-control" id="marks_and_numbers"><?php echo ($this->input->post('marks_and_numbers') ? $this->input->post('marks_and_numbers') : $export_05['marks_and_numbers']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_msg_type" class="control-label">Sbi Msg Type</label>
						<div class="form-group">
							<textarea name="sbi_msg_type" class="form-control" id="sbi_msg_type"><?php echo ($this->input->post('sbi_msg_type') ? $this->input->post('sbi_msg_type') : $export_05['sbi_msg_type']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_site_id" class="control-label">Sbi Site Id</label>
						<div class="form-group">
							<textarea name="sbi_site_id" class="form-control" id="sbi_site_id"><?php echo ($this->input->post('sbi_site_id') ? $this->input->post('sbi_site_id') : $export_05['sbi_site_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_sb_no" class="control-label">Sbi Sb No</label>
						<div class="form-group">
							<textarea name="sbi_sb_no" class="form-control" id="sbi_sb_no"><?php echo ($this->input->post('sbi_sb_no') ? $this->input->post('sbi_sb_no') : $export_05['sbi_sb_no']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_sb_date" class="control-label">Sbi Sb Date</label>
						<div class="form-group">
							<textarea name="sbi_sb_date" class="form-control" id="sbi_sb_date"><?php echo ($this->input->post('sbi_sb_date') ? $this->input->post('sbi_sb_date') : $export_05['sbi_sb_date']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_invoice_serial_number" class="control-label">Sbi Invoice Serial Number</label>
						<div class="form-group">
							<textarea name="sbi_invoice_serial_number" class="form-control" id="sbi_invoice_serial_number"><?php echo ($this->input->post('sbi_invoice_serial_number') ? $this->input->post('sbi_invoice_serial_number') : $export_05['sbi_invoice_serial_number']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_item_no" class="control-label">Sbi Item No</label>
						<div class="form-group">
							<textarea name="sbi_item_no" class="form-control" id="sbi_item_no"><?php echo ($this->input->post('sbi_item_no') ? $this->input->post('sbi_item_no') : $export_05['sbi_item_no']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_itc" class="control-label">Sbi Itc</label>
						<div class="form-group">
							<textarea name="sbi_itc" class="form-control" id="sbi_itc"><?php echo ($this->input->post('sbi_itc') ? $this->input->post('sbi_itc') : $export_05['sbi_itc']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_item_description" class="control-label">Sbi Item Description</label>
						<div class="form-group">
							<textarea name="sbi_item_description" class="form-control" id="sbi_item_description"><?php echo ($this->input->post('sbi_item_description') ? $this->input->post('sbi_item_description') : $export_05['sbi_item_description']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sbi_quantity" class="control-label">Sbi Quantity</label>
						<div class="form-group">
							<textarea name="sbi_quantity" class="form-control" id="sbi_quantity"><?php echo ($this->input->post('sbi_quantity') ? $this->input->post('sbi_quantity') : $export_05['sbi_quantity']); ?></textarea>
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