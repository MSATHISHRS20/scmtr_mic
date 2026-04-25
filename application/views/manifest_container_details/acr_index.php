<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.7/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.dataTables.min.css">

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
        <h3 class="box-title">ASR Report List</h3>
        <div class="box-tools">
          <a href="<?php echo site_url('asr/add'); ?>" class="btn btn-success btn-sm">Add</a>
        </div>
      </div>

      <div class="box-body">
        <div class="table-responsive">
          <table id="example1" class="table table-striped">
            <thead>
              <tr>
                <th>Si.No</th>
                <th>Actions</th>
                <th>Message Type</th>
                <th>Job No</th>
                <th>Job Date</th>
                <th>Shipping Bill</th>
                <th>MFTP Status</th>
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


<!-- Modal: FTP Upload -->
<div class="modal fade" id="modal-default">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Upload FTP File</h4>
      </div>

      <div class="modal-body">
        <input type="file" id="ftp_file" name="ftp_file" class="form-control" accept=".json">
      </div>

      <div class="modal-footer">
        <button type="button" id="ftp_modal_close" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
        <button type="button" id="ftp_file_btn" class="btn btn-primary">Upload JSON</button>
      </div>

    </div>
  </div>
</div>


<!-- Modal: Submit to ICEGATE -->
<div class="modal fade" id="icegateModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Submit to ICEGATE</h4>
      </div>

      <div class="modal-body">

        <!-- Show Job No and Event so user can verify -->
        <div class="alert alert-info">
          <strong>Selected Job No:</strong> <span id="modal_job_no">-</span>
          &nbsp;|&nbsp;
          <strong>Event:</strong> <span id="modal_event">-</span>
        </div>

        <div class="form-group">
          <label>Select Signed JSON File</label>
          <input type="file" id="icegate_file" class="form-control" accept=".json">
        </div>

        <div id="icegate-status" style="font-size:13px; margin-top:8px;"></div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" id="icegate_submit_btn" onclick="submitIcegate()" class="btn btn-primary">
          Submit
        </button>
      </div>

    </div>
  </div>
</div>


<script>
  /* ============================================================
       Download DEC JSON
    ============================================================ */
  function downloadjson(ids) {

    let function_url = "<?php echo site_url(); ?>";
    let myurl = "<?php echo site_url('asr/fetch_download_json/'); ?>";

    $.post(myurl, {
      myid: ids
    }, function(data) {

      let download_url = function_url + data;
      let urlsplit = data.split('/');
      let filename = urlsplit[3];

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
  function downloadackjson(ids) {

    let function_url = "<?php echo site_url(); ?>";
    let myurl = "<?php echo site_url('asr/fetch_download_json/'); ?>";

    $.post(myurl, {
      myid: ids
    }, function(data) {

      data = data.replace("DEC.json", "DEC_ACKSigned.json");
      data = data.replace("ASR_json", "ACK_json");
      let download_url = function_url + data;
      let urlsplit = data.split('/');
      let filename = urlsplit[3];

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
     FTP Upload
     🔥 Fixed: removed allert(id) typo
  ============================================================ */
  function session_id_upload(id) {
    sessionStorage.setItem("asr_id", id);
  }

  $('#ftp_file_btn').click(function() {

    let urls = "<?php echo site_url('asr/fte_upload/'); ?>";
    let asr_id = sessionStorage.getItem("asr_id");
    let fd = new FormData();
    let files = $('#ftp_file')[0].files;

    if (files.length > 0) {
      fd.append('file', files[0]);
      fd.append('asr_id', asr_id);

      $.ajax({
        url: urls,
        type: 'post',
        data: fd,
        contentType: false,
        processData: false,
        success: function() {
          alert('File Uploaded in the Remote Server.');
          $('#ftp_modal_close').click();
        }
      });
    } else {
      alert("Please select a file.");
    }
  });


  /* ============================================================
     DataTable
  ============================================================ */
  $(function() {

    $('#example1').DataTable({
      dom: 'lBfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
      rowReorder: {
        selector: 'td:nth-child(2)'
      },
      responsive: true,
      lengthMenu: [
        [10, 25, 50, -1],
        [10, 25, 50, "All"]
      ],
      processing: true,
      serverSide: true,
      order: [],
      ajax: {
        url: "<?php echo base_url() . 'asr/acr_indexlist'; ?>",
        type: "POST"
      }
    });
  });


  /* ============================================================
     ICEGATE Modal
     🔥 Fixed: now accepts jobNo and reportingEvent
  ============================================================ */
  let currentRecordId = null;

  function openIcegateModal(id, jobNo, reportingEvent) {

    currentRecordId = id;

    document.getElementById('modal_job_no').innerText = jobNo || '-';
    document.getElementById('modal_event').innerText = reportingEvent || '-';

    // Clear previous file and status
    document.getElementById('icegate_file').value = '';
    document.getElementById('icegate-status').innerHTML = '';

    $('#icegateModal').modal('show');
  }


  /* ============================================================
     Submit to ICEGATE
  ============================================================ */
  function submitIcegate() {

    let file = $('#icegate_file')[0].files[0];
    let statusEl = document.getElementById('icegate-status');

    if (!file) {
      alert("Please select a JSON file.");
      return;
    }

    let fd = new FormData();
    fd.append('file', file);
    fd.append('record_id', currentRecordId);

    $('#icegate_submit_btn').prop('disabled', true).html('Submitting...');
    statusEl.style.color = 'blue';
    statusEl.innerHTML = '⏳ Submitting to ICEGATE...';

    fetch("<?= site_url('icegate/submitWithFile') ?>", {
        method: 'POST',
        body: fd
      })
      .then(res => res.json())
      .then(data => {

        $('#icegate_submit_btn').prop('disabled', false).html('Submit');
        console.log(data);

        if (data.status === 'SUCCESS') {
          statusEl.style.color = 'green';
          statusEl.innerHTML = '✅ Submitted! UniqueId: ' + data.uniqueId;
          $('#example1').DataTable().ajax.reload();
        } else {
          statusEl.style.color = 'red';
          statusEl.innerHTML = '❌ ' + data.message;
        }
      })
      .catch(err => {
        $('#icegate_submit_btn').prop('disabled', false).html('Submit');
        statusEl.style.color = 'red';
        statusEl.innerHTML = '❌ Error: ' + err.message;
      });
  }


  /* ============================================================
     Get ACK — button click only, no auto polling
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

          // Auto download ACK file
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

          $('#example1').DataTable().ajax.reload();

        } else if (data.status === 'PENDING') {
          alert('⏳ ' + data.message);
        } else {
          alert('❌ ' + data.message);
        }
      })
      .catch(err => {
        console.error(err);
        alert('Something went wrong: ' + err.message);
      });
  }
</script>