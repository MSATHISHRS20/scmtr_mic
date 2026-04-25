<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Users Listing</h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('user/add'); ?>" class="btn btn-success btn-sm">Add</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Si.No</th>
						<th>User Type</th> 
						<th>User Name</th>
						<th>User Phone</th>
						<th>User Mail</th> 
						<th>Actions</th>
                    </tr>
                    <?php 
                        $i=0;
                        foreach($users as $u){
                        $i=$i+1;    
                    ?>
                    <tr>
						<td><?php echo $i; ?></td>
						<?php 
						    $type=$u['user_type'];
						    if($type==1) {
						?>
						    <td>User</td>
						<?php } else { ?>
						    <td>CFS</td>
						<?php } ?> 
						<td><?php echo $u['user_name']; ?></td>
						<td><?php echo $u['user_phone']; ?></td>
						<td><?php echo $u['user_mail']; ?></td> 
						<td>
                            <a href="<?php echo site_url('user/edit/'.$u['user_id']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('user/remove/'.$u['user_id']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
                <div class="pull-right">
                    <?php echo $this->pagination->create_links(); ?>                    
                </div>                
            </div>
        </div>
    </div>
</div>
