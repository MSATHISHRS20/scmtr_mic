<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Cargo Detail Edit</h3>
            </div>
			<?php echo form_open('cargo_detail/edit/'.$cargo_detail['cargo_id']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="cargoSequenceNo" class="control-label">CargoSequenceNo</label>
						<div class="form-group">
							<input type="text" name="cargoSequenceNo" value="<?php echo ($this->input->post('cargoSequenceNo') ? $this->input->post('cargoSequenceNo') : $cargo_detail['cargoSequenceNo']); ?>" class="form-control" id="cargoSequenceNo" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="documentType" class="control-label">DocumentType</label>
						<div class="form-group">
							<input type="text" name="documentType" value="<?php echo ($this->input->post('documentType') ? $this->input->post('documentType') : $cargo_detail['documentType']); ?>" class="form-control" id="documentType" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="documentSite" class="control-label">DocumentSite</label>
						<div class="form-group">
							<input type="text" name="documentSite" value="<?php echo ($this->input->post('documentSite') ? $this->input->post('documentSite') : $cargo_detail['documentSite']); ?>" class="form-control" id="documentSite" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="documentNumber" class="control-label">DocumentNumber</label>
						<div class="form-group">
							<input type="text" name="documentNumber" value="<?php echo ($this->input->post('documentNumber') ? $this->input->post('documentNumber') : $cargo_detail['documentNumber']); ?>" class="form-control" id="documentNumber" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="documentDate" class="control-label">DocumentDate</label>
						<div class="form-group">
							<input type="text" name="documentDate" value="<?php echo ($this->input->post('documentDate') ? $this->input->post('documentDate') : $cargo_detail['documentDate']); ?>" class="form-control" id="documentDate" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="shipmentLoadStatus" class="control-label">ShipmentLoadStatus</label>
						<div class="form-group">
							<input type="text" name="shipmentLoadStatus" value="<?php echo ($this->input->post('shipmentLoadStatus') ? $this->input->post('shipmentLoadStatus') : $cargo_detail['shipmentLoadStatus']); ?>" class="form-control" id="shipmentLoadStatus" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="packageType" class="control-label">PackageType</label>
						<div class="form-group">
							<input type="text" name="packageType" value="<?php echo ($this->input->post('packageType') ? $this->input->post('packageType') : $cargo_detail['packageType']); ?>" class="form-control" id="packageType" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="quantity" class="control-label">Quantity</label>
						<div class="form-group">
							<input type="text" name="quantity" value="<?php echo ($this->input->post('quantity') ? $this->input->post('quantity') : $cargo_detail['quantity']); ?>" class="form-control" id="quantity" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="packetsFrom" class="control-label">PacketsFrom</label>
						<div class="form-group">
							<input type="text" name="packetsFrom" value="<?php echo ($this->input->post('packetsFrom') ? $this->input->post('packetsFrom') : $cargo_detail['packetsFrom']); ?>" class="form-control" id="packetsFrom" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="packetsTo" class="control-label">PacketsTo</label>
						<div class="form-group">
							<input type="text" name="packetsTo" value="<?php echo ($this->input->post('packetsTo') ? $this->input->post('packetsTo') : $cargo_detail['packetsTo']); ?>" class="form-control" id="packetsTo" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="packUQC" class="control-label">PackUQC</label>
						<div class="form-group">
							<input type="text" name="packUQC" value="<?php echo ($this->input->post('packUQC') ? $this->input->post('packUQC') : $cargo_detail['packUQC']); ?>" class="form-control" id="packUQC" />
						</div>
					</div>
					<div class="col-md-6">
						<label for="MCINPCIN" class="control-label">MCINPCIN</label>
						<div class="form-group">
							<input type="text" name="MCINPCIN" value="<?php echo ($this->input->post('MCINPCIN') ? $this->input->post('MCINPCIN') : $cargo_detail['MCINPCIN']); ?>" class="form-control" id="MCINPCIN" />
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