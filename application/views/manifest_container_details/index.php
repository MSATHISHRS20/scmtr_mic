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
        <h3 class="box-title">Stuffing Report List</h3>
        <div class="box-tools">
          <a href="<?php echo site_url('scmtr/add'); ?>" class="btn btn-success btn-sm">Add</a>


        </div>
      </div>
      <div class="box-body">
        <div class="table-responsive">
          <table id="example1" class="table table-striped">
            <thead>
              <th>Si.No</th>
              <th>Actions</th>
              <th>Message Type</th>
              <th>Job No</th>
              <th>Con Size</th>
              <th>Job Date</th>
              <th>Container No</th>
              <th>Shipping Bill No</th>
              <th>MFTP Status</th>
              <th>Uploaded Date</th>
              <th>ACK Received Date</th>
              <th> Approval Date</th>
              <th> ACK Error Code</th>
            </thead>

          </table>

        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modal-default" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span></button>
        <h4 class="modal-title">Upload FTP File </h4>
      </div>
      <div class="modal-body">

        <input type="file" id="ftp_file" name="ftp_file" class="form-control" accept=".json" />


      </div>
      <div class="modal-footer">
        <button type="button" id="ftp_modal_close" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
        <button type="button" id="ftp_file_btn" class="btn btn-primary">Upload JSON</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="icegate-modal">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Upload Signed SF to ICEGATE</h4>
      </div>

      <div class="modal-body">

        <input type="file" id="icegate_file"
          class="form-control" accept=".json" />

        <br>

        <div id="icegate-status" style="font-size:12px;"></div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">
          Close
        </button>

        <button type="button" id="icegate_upload_btn"
          class="btn btn-primary">
          Upload to ICEGATE
        </button>
      </div>

    </div>
  </div>
</div>

<script>
  function downloadjson(ids) {
    function_url = "<?php echo site_url() . 'uploads/' . $_SESSION['username'] . '/unsigned_json/'; ?>";
    var myurl = "<?php echo site_url('scmtr/fetch_download_json/'); ?>"
    $.post(myurl, {
      myid: ids
    }, function(data) {

      download_url = function_url + data;
      // urlsplit=data.split('/');
      filename = data; //urlsplit[3];
      // alert(download_url);
      $.getJSON(download_url, function(result) {

        $("<a />", {
            "download": filename,
            "href": "data:application/json;charset=utf-8," + encodeURIComponent(JSON.stringify(result)),
          }).appendTo("body")
          .click(function() {
            $(this).remove()
          })[0].click()
      });

    })

  }


  function downloadackjson(ids) {
    function_url = "<?php echo site_url() . 'uploads/' . $_SESSION['username'] . '/ACK_json_old/'; ?>";
    var myurl = "<?php echo site_url('scmtr/fetch_download_json/'); ?>"
    $.post(myurl, {
      myid: ids
    }, function(data) {
      data = data.replace("DEC.json", "ACKSigned.json");
      download_url = function_url + data;
      // 			alert(download_url);
      // urlsplit=data.split('/');
      filename = data; //urlsplit[3];
      // alert(download_url);
      $.getJSON(download_url, function(result) {

        $("<a />", {
            "download": filename,
            "href": "data:application/json;charset=utf-8," + encodeURIComponent(JSON.stringify(result)),
          }).appendTo("body")
          .click(function() {
            $(this).remove()
          })[0].click()
      });

    })

  }
</script>

<script>
  function session_id_upload(id) {
    sessionStorage.setItem("stuff_id", id);
  }
  $('#ftp_file_btn').click(function() {
    var urls = "<?php echo site_url('scmtr/fte_upload/'); ?>";
    //   alert('msk'); 
    manifest_id = sessionStorage.getItem("stuff_id");
    //   alert(manifest_id);
    var fd = new FormData();
    var files = $('#ftp_file')[0].files;
    // Check file selected or not
    if (files.length > 0) {
      fd.append('file', files[0]);
      fd.append('manifest_id', manifest_id);

      $.ajax({
        url: urls,
        type: 'post',
        data: fd,
        contentType: false,
        processData: false,
        success: function(response) {
          alert('File Uploaded in the Remote Server.');
          $('#ftp_modal_close').click();
          //   alert(response)
          //  if(response != 0){
          //     $("#img").attr("src",response); 
          //     $(".preview img").show(); // Display image element
          //  }else{
          //     alert('file not uploaded');
          //  }
        },
      });
    } else {
      alert("Please select a file.");
    }

  });
</script>

<script>
  $(function() {
    var table = $('#example1').DataTable({
      dom: 'lBfrtip',
      buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
      ],
      rowReorder: {
        selector: 'td:nth-child(2)'
      },
      "responsive": true,
      "lengthMenu": [
        [10, 25, 50, -1],
        [10, 25, 50, "All"]
      ],
      "processing": true,
      "serverSide": true,
      "order": [],
      "ajax": {
        url: "<?php echo base_url() . 'manifest_container_details/stuffing_indexlist'; ?>",
        type: "POST"
      },
    });

  })
</script>

<script>
  var selectedRecordId = null;

  // when button clicked
  function openIcegateModal(recordId) {
    selectedRecordId = recordId;

    document.getElementById('icegate_file').value = '';
    document.getElementById('icegate-status').innerHTML = '';
  }

  // upload click
  $(document).ready(function() {

    $('#icegate_upload_btn').click(function() {

      var fileInput = document.getElementById('icegate_file');
      var file = fileInput.files[0];
      var statusEl = document.getElementById('icegate-status');

      if (!file) {
        alert("Please select signed JSON file");
        return;
      }

      var formData = new FormData();
      formData.append('file', file);
      formData.append('record_id', selectedRecordId);

      this.disabled = true;
      this.innerHTML = 'Uploading...';

      statusEl.style.color = 'blue';
      statusEl.innerHTML = 'Uploading to ICEGATE...';

      fetch('<?= site_url("icegate/submitWithFile") ?>', {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(data => {

          if (data.status === 'SUCCESS') {
            statusEl.style.color = 'green';
            statusEl.innerHTML = '✅ Success | ID: ' + data.uniqueId;
          } else {
            statusEl.style.color = 'red';
            statusEl.innerHTML = '❌ ' + data.message;
          }

          $('#icegate_upload_btn').prop('disabled', false).html('Upload to ICEGATE');

        })
        .catch(err => {
          statusEl.style.color = 'red';
          statusEl.innerHTML = '❌ Error: ' + err.message;
          $('#icegate_upload_btn').prop('disabled', false);
        });

    });

  });

  function getAck(recordId, uniqueId) {

    if (!uniqueId || uniqueId === 'null' || uniqueId === '') {
      alert("Please submit to ICEGATE first.");
      return;
    }

    // ✅ form-urlencoded + correct key 'uniqueId'
    fetch('<?= site_url("icegate/getAckByUniqueId") ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'record_id=' + recordId + '&uniqueId=' + uniqueId
      })
      .then(res => res.json())
      .then(data => {

        console.log('ACK Response:', data);

        if (data.status === 'SUCCESS') {
          alert('✅ ACK Received!\n' + data.message);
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
<!-- End ICEGATE script -->