<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Export 07 Edit</h3>
            </div>
			<?php echo form_open('export_07/edit/'.$export_07['id']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="created_datetime" class="control-label">Created Datetime</label>
						<div class="form-group">
							<input type="text" name="created_datetime" value="<?php echo ($this->input->post('created_datetime') ? $this->input->post('created_datetime') : $export_07['created_datetime']); ?>" class="has-datetimepicker form-control" id="created_datetime" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="sender_id" class="control-label">Sender Id</label>
						<div class="form-group">
							<textarea name="sender_id" class="form-control" id="sender_id"><?php echo ($this->input->post('sender_id') ? $this->input->post('sender_id') : $export_07['sender_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="receiver_id" class="control-label">Receiver Id</label>
						<div class="form-group">
							<textarea name="receiver_id" class="form-control" id="receiver_id"><?php echo ($this->input->post('receiver_id') ? $this->input->post('receiver_id') : $export_07['receiver_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="version_number" class="control-label">Version Number</label>
						<div class="form-group">
							<textarea name="version_number" class="form-control" id="version_number"><?php echo ($this->input->post('version_number') ? $this->input->post('version_number') : $export_07['version_number']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="test_production_flag" class="control-label">Test Production Flag</label>
						<div class="form-group">
							<textarea name="test_production_flag" class="form-control" id="test_production_flag"><?php echo ($this->input->post('test_production_flag') ? $this->input->post('test_production_flag') : $export_07['test_production_flag']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="msg_id" class="control-label">Msg Id</label>
						<div class="form-group">
							<textarea name="msg_id" class="form-control" id="msg_id"><?php echo ($this->input->post('msg_id') ? $this->input->post('msg_id') : $export_07['msg_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="control_number" class="control-label">Control Number</label>
						<div class="form-group">
							<textarea name="control_number" class="form-control" id="control_number"><?php echo ($this->input->post('control_number') ? $this->input->post('control_number') : $export_07['control_number']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sent_date" class="control-label">Sent Date</label>
						<div class="form-group">
							<textarea name="sent_date" class="form-control" id="sent_date"><?php echo ($this->input->post('sent_date') ? $this->input->post('sent_date') : $export_07['sent_date']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sent_time" class="control-label">Sent Time</label>
						<div class="form-group">
							<textarea name="sent_time" class="form-control" id="sent_time"><?php echo ($this->input->post('sent_time') ? $this->input->post('sent_time') : $export_07['sent_time']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="pcs_common_ref_number" class="control-label">Pcs Common Ref Number</label>
						<div class="form-group">
							<textarea name="pcs_common_ref_number" class="form-control" id="pcs_common_ref_number"><?php echo ($this->input->post('pcs_common_ref_number') ? $this->input->post('pcs_common_ref_number') : $export_07['pcs_common_ref_number']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="msg_type" class="control-label">Msg Type</label>
						<div class="form-group">
							<textarea name="msg_type" class="form-control" id="msg_type"><?php echo ($this->input->post('msg_type') ? $this->input->post('msg_type') : $export_07['msg_type']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="site_id" class="control-label">Site Id</label>
						<div class="form-group">
							<textarea name="site_id" class="form-control" id="site_id"><?php echo ($this->input->post('site_id') ? $this->input->post('site_id') : $export_07['site_id']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sb_no" class="control-label">Sb No</label>
						<div class="form-group">
							<textarea name="sb_no" class="form-control" id="sb_no"><?php echo ($this->input->post('sb_no') ? $this->input->post('sb_no') : $export_07['sb_no']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="sb_date" class="control-label">Sb Date</label>
						<div class="form-group">
							<textarea name="sb_date" class="form-control" id="sb_date"><?php echo ($this->input->post('sb_date') ? $this->input->post('sb_date') : $export_07['sb_date']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="rotation_no" class="control-label">Rotation No</label>
						<div class="form-group">
							<textarea name="rotation_no" class="form-control" id="rotation_no"><?php echo ($this->input->post('rotation_no') ? $this->input->post('rotation_no') : $export_07['rotation_no']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="rotation_date" class="control-label">Rotation Date</label>
						<div class="form-group">
							<textarea name="rotation_date" class="form-control" id="rotation_date"><?php echo ($this->input->post('rotation_date') ? $this->input->post('rotation_date') : $export_07['rotation_date']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="leo_date" class="control-label">Leo Date</label>
						<div class="form-group">
							<textarea name="leo_date" class="form-control" id="leo_date"><?php echo ($this->input->post('leo_date') ? $this->input->post('leo_date') : $export_07['leo_date']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="nature_of_cargo" class="control-label">Nature Of Cargo</label>
						<div class="form-group">
							<textarea name="nature_of_cargo" class="form-control" id="nature_of_cargo"><?php echo ($this->input->post('nature_of_cargo') ? $this->input->post('nature_of_cargo') : $export_07['nature_of_cargo']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="gateway_port" class="control-label">Gateway Port</label>
						<div class="form-group">
							<textarea name="gateway_port" class="form-control" id="gateway_port"><?php echo ($this->input->post('gateway_port') ? $this->input->post('gateway_port') : $export_07['gateway_port']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="trans_cd" class="control-label">Trans Cd</label>
						<div class="form-group">
							<textarea name="trans_cd" class="form-control" id="trans_cd"><?php echo ($this->input->post('trans_cd') ? $this->input->post('trans_cd') : $export_07['trans_cd']); ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cin_no" class="control-label">Cin No</label>
						<div class="form-group">
							<textarea name="cin_no" class="form-control" id="cin_no"><?php echo ($this->input->post('cin_no') ? $this->input->post('cin_no') : $export_07['cin_no']); ?></textarea>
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