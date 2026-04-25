 

<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Settings Listing</h3>
            	<div class="box-tools">
                  
                    <!--<a href="<?php echo site_url('setting/add'); ?>" class="btn btn-success btn-sm">Add</a> -->
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                        <table class="table table-striped" id="example1">
                            <tr>
        						<th>Actions</th>
        						<!-- <th>User Settings Id</th> -->
        						<th>MFTP Conneection Type</th>
        						<!-- <th>Mftp-password</th> -->
        						<th>CFS Sender Id</th>
        						<th>CFS Reporting Party Type</th>
        						<th>Custodian Code</th>
        						<th>CFS Reporting Location Name</th>
        						<!-- <th>Cfs-reporting-location-code</th> -->
        						<!-- <th>Cfs-authorized-person-pan</th> -->
        						<!-- <th>Mftp-username</th> -->
        						<!-- <th>Mftp-host-ip</th> -->
        						<!-- <th>Mftp-port</th> -->
                            </tr>
                            <?php foreach($settings as $s){ ?>
                            <tr>
                                <td>
                                    <a href="<?php echo site_url('setting/edit/'.$s['user_settings_id']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                                   <!-- <a href="<?php echo site_url('setting/remove/'.$s['user_settings_id']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>-->
                                </td>
        						<!-- <td><?php echo $s['user_settings_id']; ?></td> -->
        						<td><?php echo $s['mftp-conneection-type']; ?></td>
        						<!-- <td><?php echo $s['mftp-password']; ?></td> -->
        						<td><?php echo $s['cfs_sender-id']; ?></td>
        						<td><?php echo $s['cfs-reporting-party-type']; ?></td>
        						<td><?php echo $s['cfs-reporting-party-type-or-custodian-code']; ?></td>
        						<td><?php echo $s['cfs-reporting-location-name']; ?></td>
        						<!-- <td><?php echo $s['cfs-reporting-location-code']; ?></td> -->
        						<!-- <td><?php echo $s['cfs-authorized-person-pan']; ?></td> -->
        						<!-- <td><?php echo $s['mftp-username']; ?></td> -->
        						<!-- <td><?php echo $s['mftp-host-ip']; ?></td> -->
        						<!-- <td><?php echo $s['mftp-port']; ?></td> -->
        					
                            </tr>
                            <?php } ?>
                        </table>
                   
                </div>
                            
            </div>
        </div>
    </div>
</div>
 