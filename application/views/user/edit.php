<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">User Edit</h3>
            </div>
			<?php echo form_open('user/edit/'.$user['user_id']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="user_type" class="control-label"><span class="text-danger">*</span>User Type</label>
						<div class="form-group">
							<select name="user_type" class="form-control" disabled="disabled">
								<option value="">select</option>
								<?php 
								$user_type_values = array(
									'1'=>'User',
									'2'=>'CFS',
								);

								foreach($user_type_values as $value => $display_text)
								{
									$selected = ($value == $user['user_type']) ? ' selected="selected"' : "";

									echo '<option value="'.$value.'" '.$selected.'>'.$display_text.'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('user_type');?></span>
						</div>
						<input type="hidden" name="user_type" value="<?php echo $user['user_type']; ?>" />
					</div>
					<div class="col-md-6">
						<label for="user_phone" class="control-label"><span class="text-danger">*</span>User Phone</label>
						<div class="form-group">
							<input type="text" name="user_phone" value="<?php echo ($this->input->post('user_phone') ? $this->input->post('user_phone') : $user['user_phone']); ?>" class="form-control" id="user_phone" />
							<span class="text-danger"><?php echo form_error('user_phone');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="user_mail" class="control-label"><span class="text-danger">*</span>User Mail</label>
						<div class="form-group">
							<input type="text" name="user_mail" value="<?php echo ($this->input->post('user_mail') ? $this->input->post('user_mail') : $user['user_mail']); ?>" class="form-control" id="user_mail" />
							<span class="text-danger"><?php echo form_error('user_mail');?></span>
						</div>
					</div>
					
					<div class="col-md-6">
						<label for="user_name" class="control-label"><span class="text-danger">*</span>User Name</label>
						<div class="form-group">
							<input type="text" name="user_name" value="<?php echo ($this->input->post('user_name') ? $this->input->post('user_name') : $user['user_name']); ?>" class="form-control" id="user_name" />
							<span class="text-danger"><?php echo form_error('user_name');?></span>
						</div>
					</div>
					
					<div class="col-md-6">
						<label for="user_password" class="control-label"><span class="text-danger">*</span>User Password</label>
						<div class="form-group">
							<input type="password" name="user_password" value="<?php echo ($this->input->post('user_password') ? $this->input->post('user_password') : $user['user_password']); ?>" class="form-control" id="user_password" />
							<span class="text-danger"><?php echo form_error('user_password');?></span>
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