<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Cargo Details Listing</h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('cargo_detail/add'); ?>" class="btn btn-success btn-sm">Add</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Cargo Id</th>
						<th>CargoSequenceNo</th>
						<th>DocumentType</th>
						<th>DocumentSite</th>
						<th>DocumentNumber</th>
						<th>DocumentDate</th>
						<th>ShipmentLoadStatus</th>
						<th>PackageType</th>
						<th>Quantity</th>
						<th>PacketsFrom</th>
						<th>PacketsTo</th>
						<th>PackUQC</th>
						<th>MCINPCIN</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($cargo_details as $c){ ?>
                    <tr>
						<td><?php echo $c['cargo_id']; ?></td>
						<td><?php echo $c['cargoSequenceNo']; ?></td>
						<td><?php echo $c['documentType']; ?></td>
						<td><?php echo $c['documentSite']; ?></td>
						<td><?php echo $c['documentNumber']; ?></td>
						<td><?php echo $c['documentDate']; ?></td>
						<td><?php echo $c['shipmentLoadStatus']; ?></td>
						<td><?php echo $c['packageType']; ?></td>
						<td><?php echo $c['quantity']; ?></td>
						<td><?php echo $c['packetsFrom']; ?></td>
						<td><?php echo $c['packetsTo']; ?></td>
						<td><?php echo $c['packUQC']; ?></td>
						<td><?php echo $c['MCINPCIN']; ?></td>
						<td>
                            <a href="<?php echo site_url('cargo_detail/edit/'.$c['cargo_id']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('cargo_detail/remove/'.$c['cargo_id']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
                                
            </div>
        </div>
    </div>
</div>
