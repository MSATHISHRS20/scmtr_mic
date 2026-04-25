<section class="content">
    <form method="post" action="<?php echo base_url('scmtr/save_sfc'); ?>">

        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">

                    <div class="box-header with-border">
                        <h3 class="box-title">Add Stuffing Cancellation (SFCN)</h3>
                    </div>

                    <div class="box-body">

                        <!-- SF SELECT -->
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label>Select SF Record *</label>
                                <select name="sf_id" id="sf_id" class="form-control select2" required>
                                    <option value="">-- Select SF --</option>
                                    <?php foreach ($sf_list as $row): ?>
                                        <option value="<?= $row->manifesto_container_id ?>">
                                            <?= 'SF-' . $row->jobNo . ' | ' . $row->containerid ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- BASIC INFO -->
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label>Sender ID *</label>
                                <input type="text" class="form-control" name="sender_id" readonly value="<?= $_SESSION['sender_id']; ?>">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Message Type *</label>
                                <select class="form-control" name="msg_type" required>
                                    <option value="">Select</option>
                                    <option value="F">Fresh</option>
                                    <option value="A">Amendment</option>
                                    <option value="D">Deletion</option>
                                </select>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Port of Reporting *</label>
                                <input type="text" class="form-control" readonly name="port_of_reporting" value="<?= $_SESSION['port_of_reporting']; ?>">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Job Number *</label>
                                <input type="text" class="form-control" readonly name="job_number" value="<?= $job_number; ?>">
                            </div>
                        </div>

                        <!-- JOB & PARTY -->
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label>Job Date *</label>
                                <input type="text" class="form-control" readonly name="job_date" value="<?= date('Y-m-d'); ?>">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Reporting Event *</label>
                                <input type="text" class="form-control" readonly name="reporting_event" value="SFCN">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Reporting Party Type *</label>
                                <input type="text" class="form-control" readonly name="reporting_party_type" value="C">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Reporting Party Code *</label>
                                <input type="text" class="form-control" readonly name="reporting_party_code" value="<?= $_SESSION['custodian_code']; ?>">
                            </div>
                        </div>
                        <!-- Hidden required fields -->
                        <input type="hidden" name="reporting_location_name" value="<?= $_SESSION['reporting_location_name']; ?>">
                        <input type="hidden" name="reporting_location_code" value="<?= $_SESSION['reporting_location_code']; ?>">
                        <input type="hidden" name="authorised_person_pan" value="<?= $_SESSION['person_pan']; ?>">
                        <!-- Container -->
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label>Container ID *</label>
                                <input type="text" id="container_id" name="container_id" class="form-control" readonly>
                            </div>
                        </div>

                        <!-- CIM -->
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label>MCIN/PCIN</label>
                                <input type="text" class="form-control" name="mcin" id="mcin" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="row">
                <div class="col-md-12 text-right" style="margin-top:15px;">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="<?= base_url('scmtr/sfc'); ?>" class="btn btn-default">Back</a>
                </div>
            </div>

    </form>
</section>

<script>
    $(document).ready(function() {

        // ENABLE SELECT2 SEARCH DROPDOWN
        $('.select2').select2();

        $('#sf_id').change(function() {

            let sf_id = $(this).val();

            // clear old values
            $('#container_id').val('');
            $('#mcin').val('');

            $.post(
                '<?= base_url("scmtr/get_sf_details"); ?>', {
                    sf_id: sf_id
                },
                function(res) {

                    let data = JSON.parse(res);

                    // set container
                    if (data.containerid) {
                        $('#container_id').val(data.containerid);
                    }

                    // MCIN handling
                    if (data.mcin_list && data.mcin_list.length > 0) {

                        // extract only mcin values
                        let mcin_values = data.mcin_list.map(function(item) {
                            return item.mcin;
                        });

                        // join values with comma
                        $('#mcin').val(mcin_values.join(', '));
                    }
                }
            );
        });


    });
</script>