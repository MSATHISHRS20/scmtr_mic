<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Setting Edit</h3>
            </div>
			<?php echo form_open('setting/edit/'.$setting['user_settings_id']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="mftp-conneection-type" class="control-label"><span class="text-danger">*</span>Mftp-conneection-type</label>
						<div class="form-group">
							<select name="mftp-conneection-type" class="form-control">
								<option value="">select</option>
								<?php 
								$mftp_conneection_type_values = array(
									'FTP'=>'FTP',
									'SFTP'=>'SFTP',
								);

								foreach($mftp_conneection_type_values as $value => $display_text)
								{
									$selected = ($value == $setting['mftp-conneection-type']) ? ' selected="selected"' : "";

									echo '<option value="'.$value.'" '.$selected.'>'.$display_text.'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('mftp-conneection-type');?></span>
						</div>
					</div>
					
					<div class="col-md-6">
						<label for="mftp-port" class="control-label"><span class="text-danger">*</span>Mftp-port</label>
						<div class="form-group">
							<input type="text" name="mftp-port" value="<?php echo ($this->input->post('mftp-port') ? $this->input->post('mftp-port') : $setting['mftp-port']); ?>" class="form-control" id="mftp-port" />
							<span class="text-danger"><?php echo form_error('mftp-port');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="mftp-host-ip" class="control-label"><span class="text-danger">*</span>Mftp-host-ip</label>
						<div class="form-group">
							<input type="text" name="mftp-host-ip" value="<?php echo ($this->input->post('mftp-host-ip') ? $this->input->post('mftp-host-ip') : $setting['mftp-host-ip']); ?>" class="form-control" id="mftp-host-ip" />
							<span class="text-danger"><?php echo form_error('mftp-host-ip');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="mftp-username" class="control-label"><span class="text-danger">*</span>Mftp-username</label>
						<div class="form-group">
							<input type="text" name="mftp-username" value="<?php echo ($this->input->post('mftp-username') ? $this->input->post('mftp-username') : $setting['mftp-username']); ?>" class="form-control" id="mftp-username" />
							<span class="text-danger"><?php echo form_error('mftp-username');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="mftp-password" class="control-label"><span class="text-danger">*</span>Mftp-password</label>
						<div class="form-group">
							<input type="text" name="mftp-password" value="<?php echo ($this->input->post('mftp-password') ? $this->input->post('mftp-password') : $setting['mftp-password']); ?>" class="form-control" id="mftp-password" />
							<span class="text-danger"><?php echo form_error('mftp-password');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cfs_sender-id" class="control-label"><span class="text-danger">*</span>Cfs Sender-id</label>
						<div class="form-group">
							<input type="text" name="cfs_sender-id" value="<?php echo ($this->input->post('cfs_sender-id') ? $this->input->post('cfs_sender-id') : $setting['cfs_sender-id']); ?>" class="form-control" id="cfs_sender-id" />
							<span class="text-danger"><?php echo form_error('cfs_sender-id');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="cfs-reporting-party-type" class="control-label"><span class="text-danger">*</span>Cfs port of reporting </label>
						<div class="form-group">
							<input type="text" name="cfs_port_of_reporting" value="<?php echo ($this->input->post('cfs_port_of_reporting') ? $this->input->post('cfs_port_of_reporting') : $setting['cfs_port_of_reporting']); ?>" class="form-control" id="cfs_port_of_reporting" />
							<span class="text-danger"><?php echo form_error('cfs_port_of_reporting');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cfs-reporting-party-type" class="control-label"><span class="text-danger">*</span>Cfs-reporting-party-type</label>
						<div class="form-group">
							<input type="text" name="cfs-reporting-party-type" value="<?php echo ($this->input->post('cfs-reporting-party-type') ? $this->input->post('cfs-reporting-party-type') : $setting['cfs-reporting-party-type']); ?>" class="form-control" id="cfs-reporting-party-type" />
							<span class="text-danger"><?php echo form_error('cfs-reporting-party-type');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cfs-reporting-party-type-or-custodian-code" class="control-label"><span class="text-danger">*</span>Cfs-reporting-party-type-or-custodian-code</label>
						<div class="form-group">
							<input type="text" name="cfs-reporting-party-type-or-custodian-code" value="<?php echo ($this->input->post('cfs-reporting-party-type-or-custodian-code') ? $this->input->post('cfs-reporting-party-type-or-custodian-code') : $setting['cfs-reporting-party-type-or-custodian-code']); ?>" class="form-control" id="cfs-reporting-party-type-or-custodian-code" />
							<span class="text-danger"><?php echo form_error('cfs-reporting-party-type-or-custodian-code');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cfs-reporting-location-name" class="control-label"><span class="text-danger">*</span>Cfs-reporting-location-name</label>
						<div class="form-group">
							<input type="text" name="cfs-reporting-location-name" value="<?php echo ($this->input->post('cfs-reporting-location-name') ? $this->input->post('cfs-reporting-location-name') : $setting['cfs-reporting-location-name']); ?>" class="form-control" id="cfs-reporting-location-name" />
							<span class="text-danger"><?php echo form_error('cfs-reporting-location-name');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cfs-reporting-location-code" class="control-label"><span class="text-danger">*</span>Cfs-reporting-location-code</label>
						<div class="form-group">
							<input type="text" name="cfs-reporting-location-code" value="<?php echo ($this->input->post('cfs-reporting-location-code') ? $this->input->post('cfs-reporting-location-code') : $setting['cfs-reporting-location-code']); ?>" class="form-control" id="cfs-reporting-location-code" />
							<span class="text-danger"><?php echo form_error('cfs-reporting-location-code');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cfs-authorized-person-pan" class="control-label">Cfs-authorized-person-pan</label>
						<div class="form-group">
							<input type="text" name="cfs-authorized-person-pan" value="<?php echo ($this->input->post('cfs-authorized-person-pan') ? $this->input->post('cfs-authorized-person-pan') : $setting['cfs-authorized-person-pan']); ?>" class="form-control" id="cfs-authorized-person-pan" />
							<span class="text-danger"><?php echo form_error('cfs-authorized-person-pan');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cfs-authorized-person-pan" class="control-label">Bond Number</label>
						<div class="form-group">
							<input type="text" name="bond_number" value="<?php echo ($this->input->post('dp_bond_number') ? $this->input->post('dp_bond_number') : $setting['dp_bond_number']); ?>" class="form-control" id="cfs-authorized-person-pan" />
							<span class="text-danger"><?php echo form_error('bond_number');?></span>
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