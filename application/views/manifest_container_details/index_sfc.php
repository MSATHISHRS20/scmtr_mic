<!-- jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.7/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/rowreorder/1.2.7/js/dataTables.rowReorder.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>

<div class="row">
    <div class="col-md-12">
        <div class="box">

            <div class="box-header">
                <h3 class="box-title">SFCN Report List</h3>
                <div class="box-tools">
                    <a href="<?= site_url('scmtr/add_sfc'); ?>" class="btn btn-success btn-sm">Add SFCN</a>
                </div>
            </div>

            <div class="box-body">
                <div class="table-responsive">
                    <table id="sfcn_table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Si.No</th>
                                <th>Actions</th>
                                <th>Message Type</th>
                                <th>Job No</th>
                                <th>Job Date</th>
                                <th>Container No</th>
                                <th>Uploaded Date</th>
                                <th>ACK Received Date</th>
                                <th>Approval Date</th>
                                <th>ACK Error Code</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>


<!-- Modal: Upload Signed JSON (FTP) -->
<div class="modal fade" id="modal-default">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Upload Signed JSON</h4>
            </div>

            <div class="modal-body">
                <input type="file" id="ftp_file" class="form-control" accept=".json">
            </div>

            <div class="modal-footer">
                <button type="button" id="ftp_modal_close" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                <button type="button" id="ftp_file_btn" class="btn btn-primary">Upload</button>
            </div>

        </div>
    </div>
</div>


<!-- Modal: Upload & Submit to ICEGATE -->
<div class="modal fade" id="icegateModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Upload & Submit to ICEGATE</h4>
            </div>

            <div class="modal-body">

                <div class="alert alert-info" style="margin-bottom:10px;">
                    <strong>Selected Job No:</strong> <span id="modal_job_no">-</span>
                    &nbsp;|&nbsp;
                    <strong>Event:</strong> <span id="modal_event">-</span>
                </div>

                <div class="form-group">
                    <label>Select JSON File</label>
                    <input type="file" id="icegate_file" class="form-control" accept=".json">
                </div>

                <div id="icegate-status" style="font-size:13px; margin-top:8px;"></div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" id="icegate_submit_btn" onclick="submitIcegateFile()" class="btn btn-primary">
                    Submit to ICEGATE
                </button>
            </div>

        </div>
    </div>
</div>


<!-- Bootstrap JS (MUST be after jQuery) -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


<script>
    /* ============================================================
       FTP Upload
    ============================================================ */
    function session_id_upload(id) {
        sessionStorage.setItem("stuff_id", id);
    }

    $('#ftp_file_btn').click(function() {

        let upload_url = "<?= site_url('scmtr/fte_upload'); ?>";
        let manifest_id = sessionStorage.getItem("stuff_id");
        let fd = new FormData();
        let fileData = $('#ftp_file')[0].files;

        if (fileData.length === 0) {
            alert("Please select a JSON file.");
            return;
        }

        fd.append('file', fileData[0]);
        fd.append('manifest_id', manifest_id);

        $.ajax({
            url: upload_url,
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            success: function() {
                alert('Signed JSON uploaded successfully.');
                $('#ftp_modal_close').click();
            }
        });
    });


    /* ============================================================
       Download DEC JSON
    ============================================================ */
    function downloadjson(ids) {

        let function_url = "<?php echo site_url() . 'uploads/' . $_SESSION['username'] . '/unsigned_json/'; ?>";
        let myurl = "<?php echo site_url('scmtr/fetch_download_json/'); ?>";

        $.post(myurl, {
            myid: ids
        }, function(data) {

            let download_url = function_url + data;
            let filename = data;

            $.getJSON(download_url, function(result) {
                $("<a />", {
                    "download": filename,
                    "href": "data:application/json;charset=utf-8," + encodeURIComponent(JSON.stringify(result))
                }).appendTo("body").click(function() {
                    $(this).remove();
                })[0].click();
            });
        });
    }


    /* ============================================================
       Download ACK JSON
    ============================================================ */
    function downloadackjson(id) {

        let request_url = "<?= site_url('scmtr/fetch_download_json'); ?>";
        let ack_path = "<?= site_url('uploads/' . $_SESSION['username'] . '/ACK_json_old/'); ?>";

        $.post(request_url, {
            myid: id
        }, function(filename) {

            filename = filename.replace("DEC.json", "ACKSigned.json");
            let full_url = ack_path + filename;

            $.getJSON(full_url, function(result) {
                $("<a />", {
                    "download": filename,
                    "href": "data:application/json;charset=utf-8," + encodeURIComponent(JSON.stringify(result))
                }).appendTo("body").click().remove();
            });
        });
    }


    /* ============================================================
       DataTable
    ============================================================ */
    $(function() {

        $('#sfcn_table').DataTable({
            dom: 'lBfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            rowReorder: {
                selector: 'td:nth-child(2)'
            },
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "<?= base_url('manifest_container_details/sfcn_indexlist'); ?>",
                type: "POST"
            }
        });
    });


    /* ============================================================
       ICEGATE Modal
       🔥 Fixed: jobNo and reportingEvent now correctly set in modal
    ============================================================ */
    let selectedRecordId = null;

    function openUploadModal(recordId, jobNo, reportingEvent) {

        selectedRecordId = recordId;

        // 🔥 This was the problem — use innerText not .text()
        document.getElementById('modal_job_no').innerText = jobNo || '-';
        document.getElementById('modal_event').innerText = reportingEvent || '-';

        // Clear previous file and status
        document.getElementById('icegate_file').value = '';
        document.getElementById('icegate-status').innerHTML = '';

        $('#icegateModal').modal('show');
    }


    /* ============================================================
       Submit File to ICEGATE
    ============================================================ */
    function submitIcegateFile() {

        let fileInput = document.getElementById('icegate_file').files[0];
        let statusEl = document.getElementById('icegate-status');

        if (!fileInput) {
            alert("Please select a JSON file.");
            return;
        }

        let formData = new FormData();
        formData.append('file', fileInput);
        formData.append('record_id', selectedRecordId);

        $('#icegate_submit_btn').prop('disabled', true).html('Submitting...');
        statusEl.style.color = 'blue';
        statusEl.innerHTML = '⏳ Submitting to ICEGATE...';

        fetch("<?= site_url('icegate/submitWithFile') ?>", {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {

                console.log(data);
                $('#icegate_submit_btn').prop('disabled', false).html('Submit to ICEGATE');

                if (data.status === 'SUCCESS') {
                    statusEl.style.color = 'green';
                    statusEl.innerHTML = '✅ Submitted! UniqueId: ' + data.uniqueId;
                    $('#icegateModal').modal('hide');
                    $('#sfcn_table').DataTable().ajax.reload();
                } else {
                    statusEl.style.color = 'red';
                    statusEl.innerHTML = '❌ ' + data.message;
                }
            })
            .catch(err => {
                console.error(err);
                $('#icegate_submit_btn').prop('disabled', false).html('Submit to ICEGATE');
                statusEl.style.color = 'red';
                statusEl.innerHTML = '❌ Error: ' + err.message;
            });
    }


    /* ============================================================
       Get ACK — button click only
    ============================================================ */
    function getAck(recordId, uniqueId) {

        if (!uniqueId || uniqueId === 'null' || uniqueId === '') {
            alert("Please submit to ICEGATE first.");
            return;
        }

        fetch("<?= site_url('icegate/getAckByUniqueId') ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'record_id=' + recordId + '&uniqueId=' + uniqueId
            })
            .then(res => res.json())
            .then(data => {

                console.log(data);

                if (data.status === 'SUCCESS') {

                    // 🔥 Auto download ACK file
                    if (data.ackFileUrl) {
                        let a = document.createElement('a');
                        a.href = data.ackFileUrl;
                        a.download = data.ackFile;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    }

                    alert('✅ ACK Received!\n' +
                        'Response: ' + data.message + '\n' +
                        'ACK Code: ' + data.ackCode + '\n' +
                        'Message: ' + data.ackMessage);

                    $('#sfcn_table').DataTable().ajax.reload();

                } else if (data.status === 'PENDING') {
                    alert('⏳ ' + data.message);
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Something went wrong. Check console.');
            });
    }
</script>