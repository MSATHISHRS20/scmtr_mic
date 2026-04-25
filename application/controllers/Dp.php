<?php


class Dp extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Export_05_model');
        $this->load->model('Export_07_model');
        $this->load->model('User_model');
        $this->load->model('Manifest_container_model');
        $this->load->model('Cargo_detail_model');
        set_include_path(get_include_path() . PATH_SEPARATOR . 'phpseclib');
        include_once(APPPATH . 'third_party/phpseclib/Net/SFTP.php');
    }


    function fetch_container_num()
    {
        $overall_array = array();

        $data = $this->Export_07_model->fetch_container_num_dp();
        foreach ($data as $d) {
            $val = $d['containerid'];
            array_push($overall_array, $val);
        }
        $final_data = array_unique($overall_array);

        $cache_array = array();
        foreach ($final_data as $fd) {
            array_push($cache_array, $fd);
        }
        header('Content-type:application/json');


        echo json_encode($cache_array);
    }


    function add()
    {

        $data['_view'] = 'dp/form';
        $this->load->view('layouts/main', $data);
    }


    function dynamic_read_content()
    {

        $userid = $_SESSION['userid'];
        $current_date = date('Y-m-d');
        $data['job_number_array'] = $this->Manifest_container_model->get_latest_dp_job_number($userid, $current_date);
        // print_r($data['job_number_array']);

        $shipping_bill = $this->input->post('shipbill');
        $overall_data = $this->Export_07_model->fetch_dp_container($shipping_bill);
        $data['manifest_container_details'] = $overall_data[0];
        $data['cargo_details'] = $overall_data;
        //   $data['_view'] = 'asr/dynamic_content';
        $data = $this->load->view('dp/dynamic_content', $data);
        //   header('Content-type:application/json');


        echo json_encode($data);
    }


    function dynamic_read_content_edit($id)
    {

        $userid = $_SESSION['userid'];
        $current_date = date('Y-m-d');
        $data['job_number_array'] = $this->Manifest_container_model->get_latest_dp_job_number($userid, $current_date);

        $shipping_bill = $this->input->post('shipbill');
        $overall_data = $this->Export_07_model->fetch_dp_container($shipping_bill);
        $data['manifest_container_details'] = $overall_data[0];
        $data['cargo_details'] = $overall_data;
        $data['asr_data'] = $this->Manifest_container_model->get_dp_details($id);
        //   $data['_view'] = 'asr/dynamic_content';
        $data = $this->load->view('dp/dynamic_content_edit', $data);
        //   header('Content-type:application/json');


        echo json_encode($data);
    }

    function edit($id)
    {
        $userid = $_SESSION['userid'];
        $current_date = date('Y-m-d');
        $data['asr_data'] = $this->Manifest_container_model->get_dp_details($id);
        $data['job_number_array'] = $this->Manifest_container_model->get_latest_dp_job_number($userid, $current_date);
        $data['_view'] = 'dp/edit_forms';
        $this->load->view('layouts/main', $data);
    }


    function generate_dp_json()
    {
        //  $container_no="CAXU2345678";
        $container_no = $this->input->post('doc_sb_no');
        $data = $this->Export_07_model->fetch_dp_container($container_no);
        $first_data = $data[0];


        $cargodetail_array = array();
        $second_array = array();
        for ($j = 0; $j < count($data); $j++) {
            $mydata = $data[$j];
            $test_array["messageType"] = "F";
            $test_array["cargoSequenceNo"] = ((int)$mydata['cargoSequenceNo']);
            $test_array["documentType"] = $mydata['documentType'];
            $test_array["documentSite"] = $mydata['documentSite'];
            $test_array["documentNumber"] = ((int)$mydata['documentNumber']);
            $test_array["documentDate"] = $mydata['documentDate'];
            $test_array["shipmentLoadStatus"] = $mydata['shipmentLoadStatus'];
            $test_array["packageType"] = $mydata['packageType'];
            $test_array["MCINPCIN"] = $mydata['MCINPCIN'];

            $second_array[$j] = $test_array;
        }


        $array = array(
            "headerField" => array(
                "indicator" => "P",
                "messageID" => "TRCHE01",
                "sequenceOrControlNumber" => ((int)$this->input->post('job_number')), //to be added in forms
                "date" => $this->input->post('job_date'), //to be added in forms
                "time" => "T" . date('H:i'),
                "reportingEvent" => $this->input->post('reporting_event'),  //to be added in forms
                "senderID" =>  $_SESSION['sender_id'],
                "receiverID" => $this->input->post('port_of_reporting'),
                "versionNo" => "1.0"
            ),
            "master" =>   array(
                "declaration" => array(
                    "messageType" => $this->input->post('msg_type'), //to be added in forms
                    "portOfReporting" => $this->input->post('port_of_reporting'),  //to be added in forms
                    "jobNo" => ((int)$this->input->post('job_number')), //to be added in forms
                    "jobDate" => $this->input->post('job_date'), //to be added in forms 
                    "reportingEvent" => $this->input->post('reporting_event'),  //to be added in forms
                ),
                "location" => array(
                    "reportingPartyType" => $this->input->post('reporting_party_type'),  //to be added in forms
                    "reportingPartyCode" => $first_data['reportingPartyCode'],
                    "reportingLocationCode" =>  $first_data['reportingLocationCode'],
                    "authorisedPersonPAN" =>  $first_data['authorisedPersonPAN'],
                    "nextDestinationOfUnlading" =>  $this->input->post('nextDestinationOfUnlading'), //to be added in forms 
                    "bondNumber" =>  $this->input->post('bond_number'), //to be added in forms 
                ),
                "transportMeans" => array(
                    "transportMeansType" => $this->input->post('transportMeansType'),  //to be added in forms 
                    "transportMeansNumber" =>  $this->input->post('transportMeansNumber'), //to be added in forms 
                    "totalEquipments" =>  $this->input->post('totalEquipments'), //to be added in forms 
                ),
                "events" => array(
                    "expectedTimeOfDeparture" => $this->input->post('expectedTimeOfDeparture'),  //to be added in forms  
                ),
                "cargoContainer" => array(
                    "0" => array(
                        "messageType" => $first_data['messageType'],
                        "equipmentSequenceNo" => ((int) $first_data['equipmentSequenceNo0']),
                        "equipmentID" =>  $first_data['otherEquipmentID0'],
                        "equipmentType" => $first_data['equipmentType0'],
                        "equipmentSize" => $first_data['equipmentSize0'],
                        "equipmentLoadStatus" => $first_data['equipmentLoadStatus0'],
                        "finalDestinationLocation" => $first_data['finalDestinationLocation0'],
                        "equipmentSealType" => $first_data['equipmentSealType0'],
                        "equipmentSealNumber" => $first_data['equipmentSealNumber0'],
                        "cargoDetails" =>  $second_array
                    )
                )

            )

        );


        $message_type = $this->input->post('msg_type');
        $message_id = "TRCHE01";
        $reporting_event = $this->input->post('reporting_event');
        $sender_id = $_SESSION['sender_id'];
        $job_number = $this->input->post('job_number');
        $dateformat = date('Ymd') . '_DEC.json';

        $jsonfilename = $message_type . "_" . $message_id . "_" . $reporting_event . "_" . $sender_id . "_" . $job_number . "_" . $dateformat;
        // $jsonfilename=date('Ymd')."asr.json";
        $session_name = $_SESSION['username'];
        $path = "uploads/$session_name/DP_json/$jsonfilename";

        $json = json_encode($array);

        file_put_contents($path, $json);

        $params = array(
            'user_id' => $_SESSION['userid'],
            'dp_messageType' => $this->input->post('msg_type'),
            'dp_job_no' => $this->input->post('job_number'),
            'dp_jobDate' => $this->input->post('job_date'),
            'dp_container' => $this->input->post('doc_sb_no'),
            'dp_reportingEvent' => $this->input->post('reporting_event'),
            'dp_reportingPartyType' => $this->input->post('reporting_party_type'),
            'dp_nextDestinationOfUnlading' => $this->input->post('nextDestinationOfUnlading'),
            'dp_bondNumber' => $this->input->post('bond_number'),
            'dp_transportMeansType' => $this->input->post('transportMeansType'),
            'dp_transportMeansNumber' => $this->input->post('transportMeansNumber'),
            'dp_totalEquipments' => $this->input->post('totalEquipments'),
            'dp_expectedTimeOfDeparture' => $this->input->post('expectedTimeOfDeparture'),
            'dp_path' => $path,
            'dp_filename' => $jsonfilename,
        );



        $asr_register_id = $this->Manifest_container_model->add_dp_report($params);

        redirect('scmtr/dp_index');
    }


    function edit_generate_dp_json()
    {

        $container_no = $this->input->post('doc_sb_no');
        $data = $this->Export_07_model->fetch_dp_container($container_no);
        $first_data = $data[0];


        $cargodetail_array = array();
        $second_array = array();
        for ($j = 0; $j < count($data); $j++) {
            $mydata = $data[$j];
            $test_array["messageType"] = "F";
            $test_array["cargoSequenceNo"] = ((int)$mydata['cargoSequenceNo']);
            $test_array["documentType"] = $mydata['documentType'];
            $test_array["documentSite"] = $mydata['documentSite'];
            $test_array["documentNumber"] = ((int)$mydata['documentNumber']);
            $test_array["documentDate"] = $mydata['documentDate'];
            $test_array["shipmentLoadStatus"] = $mydata['shipmentLoadStatus'];
            $test_array["packageType"] = $mydata['packageType'];
            $test_array["MCINPCIN"] = $mydata['MCINPCIN'];

            $second_array[$j] = $test_array;
        }


        $array = array(
            "headerField" => array(
                "indicator" => "P",
                "messageID" => "TRCHE01",
                "sequenceOrControlNumber" => ((int)$this->input->post('job_number')), //to be added in forms
                "date" => $this->input->post('job_date'), //to be added in forms
                "time" => "T" . date('H:i'),
                "reportingEvent" => $this->input->post('reporting_event'),  //to be added in forms
                "senderID" =>  $_SESSION['sender_id'],
                "receiverID" => $this->input->post('port_of_reporting'),
                "versionNo" => "1.0"
            ),
            "master" =>   array(
                "declaration" => array(
                    "messageType" => $this->input->post('msg_type'), //to be added in forms
                    "portOfReporting" => $this->input->post('port_of_reporting'),  //to be added in forms
                    "jobNo" => ((int)$this->input->post('job_number')), //to be added in forms
                    "jobDate" => $this->input->post('job_date'), //to be added in forms 
                    "reportingEvent" => $this->input->post('reporting_event'),  //to be added in forms
                ),
                "location" => array(
                    "reportingPartyType" => $this->input->post('reporting_party_type'),  //to be added in forms
                    "reportingPartyCode" => $first_data['reportingPartyCode'],
                    "reportingLocationCode" =>  $first_data['reportingLocationCode'],
                    "authorisedPersonPAN" =>  $first_data['authorisedPersonPAN'],
                    "nextDestinationOfUnlading" =>  $this->input->post('nextDestinationOfUnlading'), //to be added in forms 
                    "bondNumber" =>  $this->input->post('bond_number'), //to be added in forms 
                ),
                "transportMeans" => array(
                    "transportMeansType" => $this->input->post('transportMeansType'),  //to be added in forms 
                    "transportMeansNumber" =>  $this->input->post('transportMeansNumber'), //to be added in forms 
                    "totalEquipments" =>  $this->input->post('totalEquipments'), //to be added in forms 
                ),
                "events" => array(
                    "expectedTimeOfDeparture" => $this->input->post('expectedTimeOfDeparture'),  //to be added in forms  
                ),
                "cargoContainer" => array(
                    "0" => array(
                        "messageType" => $first_data['messageType'],
                        "equipmentSequenceNo" => ((int) $first_data['equipmentSequenceNo0']),
                        "equipmentID" =>  $first_data['otherEquipmentID0'],
                        "equipmentType" => $first_data['equipmentType0'],
                        "equipmentSize" => $first_data['equipmentSize0'],
                        "equipmentLoadStatus" => $first_data['equipmentLoadStatus0'],
                        "finalDestinationLocation" => $first_data['finalDestinationLocation0'],
                        "equipmentSealType" => $first_data['equipmentSealType0'],
                        "equipmentSealNumber" => $first_data['equipmentSealNumber0'],
                        "cargoDetails" =>  $second_array
                    )
                )

            )

        );


        $message_type = $this->input->post('msg_type');
        $message_id = "TRCHE01";
        $reporting_event = $this->input->post('reporting_event');
        $sender_id = $_SESSION['sender_id'];
        $job_number = $this->input->post('job_number');
        $dateformat = date('Ymd') . '_DEC.json';

        $jsonfilename = $message_type . "_" . $message_id . "_" . $reporting_event . "_" . $sender_id . "_" . $job_number . "_" . $dateformat;
        // $jsonfilename=date('Ymd')."asr.json";
        $session_name = $_SESSION['username'];
        $path = "uploads/$session_name/DP_json/$jsonfilename";

        $json = json_encode($array);

        file_put_contents($path, $json);

        $params = array(
            'user_id' => $_SESSION['userid'],
            'dp_messageType' => $this->input->post('msg_type'),
            'dp_job_no' => $this->input->post('job_number'),
            'dp_jobDate' => $this->input->post('job_date'),
            'dp_container' => $this->input->post('doc_sb_no'),
            'dp_reportingEvent' => $this->input->post('reporting_event'),
            'dp_reportingPartyType' => $this->input->post('reporting_party_type'),
            'dp_nextDestinationOfUnlading' => $this->input->post('nextDestinationOfUnlading'),
            'dp_bondNumber' => $this->input->post('bond_number'),
            'dp_transportMeansType' => $this->input->post('transportMeansType'),
            'dp_transportMeansNumber' => $this->input->post('transportMeansNumber'),
            'dp_totalEquipments' => $this->input->post('totalEquipments'),
            'dp_expectedTimeOfDeparture' => $this->input->post('expectedTimeOfDeparture'),
            'dp_path' => $path,
            'dp_filename' => $jsonfilename,
        );

        $id = $this->input->post('edit_id');

        $asr_register_id = $this->Manifest_container_model->update_dp_details($id, $params);

        redirect('scmtr/dp_index');
    }



    // function dp_indexlist()
    // {

    //     $fetch_data = $this->Manifest_container_model->make_datatables_dp();
    //     $data = array();
    //     $si = 0;
    //     foreach ($fetch_data as $row) {
    //         // $created=date('Y-m-d',strtotime($row->audit_created_datetime));
    //         // $edit_url=base_url('scmtr/edit/').$row->manifesto_container_id; 
    //         //  $sub_array[] = '<a href="'.$edit_url.'" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
    //         //                 <a href="#" onclick=downloadjson('.$downloadid.') class="btn btn-success btn-xs"><span class="fa fa-download"></span> Download JSON</a>
    //         //                 <a href="#" onclick=downloadjson('.$downloadid.') class="btn btn-primary btn-xs"><span class="fa fa-download"></span> Download ACK JSON</a>
    //         //                 <a href="#" onclick=session_id_upload('.$downloadid.') data-toggle="modal" data-target="#modal-default" class="btn btn-warning btn-xs"><span class="fa fa-upload"></span> Upload JSON to FTP</a> 
    //         //                  ';

    //         $downloadid = $row->dp_id;
    //         $si = $si + 1;
    //         $sub_array = array();
    //         $edit_url = base_url('dp/edit/') . $row->dp_id;
    //         $sub_array[] = $si;
    //         $sub_array[] = '<a href="' . $edit_url . '" class="btn btn-info btn-xs">
    //                      <span class="fa fa-pencil"></span> Edit</a>

    //                      <a href="#" onclick=downloadjson(' . $downloadid . ') class="btn btn-success btn-xs">
    //                      <span class="fa fa-download"></span> Download JSON</a>

    //                      <a href="#" onclick=downloadackjson(' . $downloadid . ') class="btn btn-primary btn-xs">
    //                      <span class="fa fa-download"></span> Download ACK JSON</a>

    //                      <a href="#" onclick=session_id_upload(' . $downloadid . ') data-toggle="modal" data-target="#modal-default" class="btn btn-warning btn-xs">
    //                      <span class="fa fa-upload"></span> Upload JSON to FTP</a>

    //                      <button onclick="openIcegateModal(' . $downloadid . ')" class="btn btn-danger btn-xs">
    //                      Submit ICEGATE</button>

    //                      <button onclick="getAck(' . $downloadid . ')" class="btn btn-info btn-xs">
    //                      Get ACK</button>
    //                      ';
    //         $sub_array[] = $row->dp_messageType;
    //         $sub_array[] = $row->dp_job_no;
    //         $sub_array[] = $row->dp_jobDate;
    //         $sub_array[] = $row->dp_container;
    //         $sub_array[] = $row->dp_status;
    //         $sub_array[] = $row->dp_uploaded_date;
    //         $sub_array[] = $row->dp_ack_received_date;
    //         $sub_array[] = $row->dp_approved_date;
    //         $sub_array[] = $row->dp_ack_error_description;
    //         // $sub_array[] = $created;
    //         $data[] = $sub_array;
    //     }
    //     $output = array(
    //         "draw"                    =>     intval($_POST["draw"]),
    //         "recordsTotal"          =>      $this->Manifest_container_model->get_all_data_dp(),
    //         "recordsFiltered"     =>     $this->Manifest_container_model->get_filtered_data_dp(),
    //         "data"                    =>     $data
    //     );
    //     echo json_encode($output);
    // }

    public function dp_indexlist()
    {
        $fetch_data = $this->Manifest_container_model->make_datatables_dp();
        $data       = array();
        $si         = 0;

        foreach ($fetch_data as $row) {

            $downloadid = $row->dp_id;
            $si++;

            $sub_array = array();
            $edit_url  = base_url('dp/edit/') . $row->dp_id;

            // 1. Serial Number
            $sub_array[] = $si;

            // ================= ACK BUTTON =================
            if (!empty($row->icegate_unique_id)) {

                // ACK file already fetched — show Download only, hide Get ACK
                if (!empty($row->icegate_ack_file)) {

                    $ackBtn = '<a href="' . base_url('uploads/icegate_acks/' . $row->icegate_ack_file) . '"
                    download="' . $row->icegate_ack_file . '"
                    class="btn btn-success btn-xs">
                    <span class="fa fa-download"></span> Download ACK
                </a>';
                } else {

                    // ACK not yet fetched — show Get ACK button
                    $ackBtn = '<button class="btn btn-warning btn-xs"
                    onclick="getAck(' . $downloadid . ', \'' . $row->icegate_unique_id . '\')">
                    <span class="fa fa-clock-o"></span> Get ACK
                </button>';
                }
            } else {

                $ackBtn = '<button class="btn btn-default btn-xs" disabled>
                Upload First
            </button>';
            }

            // 2. Action Column
            $sub_array[] = '
            <a href="' . $edit_url . '" class="btn btn-info btn-xs">
                <span class="fa fa-pencil"></span> Edit
            </a>

            <a href="#" onclick="downloadjson(' . $downloadid . ')" class="btn btn-success btn-xs">
                <span class="fa fa-download"></span> Download JSON
            </a>

            <a href="#" onclick="downloadackjson(' . $downloadid . ')" class="btn btn-primary btn-xs">
                <span class="fa fa-download"></span> Download ACK JSON
            </a>

            <a href="#" onclick="session_id_upload(' . $downloadid . ')"
                data-toggle="modal" data-target="#modal-default"
                class="btn btn-warning btn-xs">
                <span class="fa fa-upload"></span> Upload JSON to FTP
            </a>

            <button onclick="openIcegateModal(' . $downloadid . ', \'' . $row->dp_job_no . '\', \'' . $row->dp_reportingEvent . '\')"
                class="btn btn-danger btn-xs">
                <span class="fa fa-upload"></span> Submit ICEGATE
            </button>

            ' . $ackBtn . '
        ';

            // 3. Other Columns
            $sub_array[] = $row->dp_messageType;
            $sub_array[] = $row->dp_job_no;
            $sub_array[] = $row->dp_jobDate;
            $sub_array[] = $row->dp_container;
            $sub_array[] = $row->dp_status;
            $sub_array[] = $row->dp_uploaded_date;
            $sub_array[] = $row->dp_ack_received_date;
            $sub_array[] = $row->dp_approved_date;
            $sub_array[] = $row->dp_ack_error_description;

            $data[] = $sub_array;
        }

        $output = array(
            "draw"            => intval($_POST["draw"]),
            "recordsTotal"    => $this->Manifest_container_model->get_all_data_dp(),
            "recordsFiltered" => $this->Manifest_container_model->get_filtered_data_dp(),
            "data"            => $data
        );

        echo json_encode($output);
    }



    function fetch_download_json()
    {
        $stuf_id = $this->input->post('myid');
        $data = $this->Manifest_container_model->fetch_dp_download_json_url($stuf_id);

        echo $data['dp_path'];
    }


    function fte_upload()
    {

        $session_name = $_SESSION['username'];
        $filess = $_FILES["file"]["tmp_name"];
        $filename = $_FILES['file']['name'];
        $path = "uploads/$session_name/signed_json/$filename";

        move_uploaded_file($filess, $path);


        $config['allowed_types'] = '*';
        $this->load->library('upload', $config);


        // $filename="data.json";
        //File path at local server
        $source = $path; //'uploads/'.$filename;

        // $source = $fileName;

        //Load codeigniter FTP class
        $this->load->library('ftp');


        //FTP configuration
        $hostname = $_SESSION['ftp_hostname'];
        $ftp_username =  $_SESSION['ftp_username'];
        $ftp_password =  $_SESSION['ftp_password'];

        $sftp = new Net_SFTP($hostname, 2222);
        if (!$sftp->login($ftp_username, $ftp_password)) {
            exit('Login Failed');
        }

        //File upload path of remote server
        $destination = 'live/SCMTR/inbound/' . $filename;
        $data = file_get_contents($source);
        //Upload file to the remote server
        // $this->ftp->upload($source, ".".$destination);
        $sftp->put($destination, $data);
        //Close FTP connection
        // $this->ftp->close();

        $asr_id = $this->input->post('dp_id');

        $params = array(
            'dp_status' => 'Uploaded',
        );

        $data = $this->Manifest_container_model->update_dp_details($asr_id, $params);

        echo 'success';
    }
}
