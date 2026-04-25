<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Bulk Upload</h3>
            </div>
            <?php echo form_open_multipart('setting/bulk_upload'); ?>
          	<div class="box-body">
          		<div class="row clearfix"> 
					 <?php if($this->session->flashdata('bulk_success_msg')!="") { ?>
    					 <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h4><i class="icon fa fa-check"></i> Success!</h4>
                            Files Uploaded Successfully it takes few time to reflect in MFTP Folder.
                          </div>
					 <?php } ?>
					<div class="col-md-8">
						<label for="cfs-authorized-person-pan" class="control-label">Upload Signed JSON Files</label>
						<div class="form-group">
							<input type="file" name="bulk_upload[]"   class="form-control" id="bulk_upload" multiple="multiple"  accept="application/json" required />
							<span class="text-danger"><?php echo form_error('bulk_upload');?></span>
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