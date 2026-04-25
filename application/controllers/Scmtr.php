<?php


class Scmtr extends CI_Controller
{

    protected $CI;
    function __construct()
    {
        parent::__construct();
        $this->load->model('Export_05_model');
        $this->load->model('Export_07_model');
        $this->load->model('User_model');
        $this->load->model('Manifest_container_model');
        $this->load->model('Cargo_detail_model');
        $this->load->model('Import_09_model');
        $this->CI = &get_instance();
        set_include_path(get_include_path() . PATH_SEPARATOR . 'phpseclib');
        include_once(APPPATH . 'third_party/phpseclib/Net/SFTP.php');
    }





    function fte_delete()
    {

        $userids =  $_SESSION['userid'];

        $data = $this->User_model->fetch_settings($userids);
        $hostname = $data['mftp-host-ip'];
        $ftp_username = $data['mftp-username'];
        $ftp_password = $data['mftp-password'];

        $sftp = new Net_SFTP($hostname, 2222);
        if (!$sftp->login($ftp_username, $ftp_password)) {
            exit('Login Failed');
        }


        $list = $sftp->nlist('live/outbound/');
        foreach ($list as $l) {

            $remote_file_path = 'live/outbound/' . $l;
            // $filename=explode("/",$l);
            echo $l . "<br>";
            $sftp->delete($remote_file_path);
        }
    }
    function test_sftp_connection()
    {

        $hostname = "sftp.cbec.gov.in"; //$_SESSION['ftp_hostname'];
        $ftp_username =  "inmaa1slp1_p"; //$_SESSION['ftp_username'];
        $ftp_password =  "^bfdM9vp"; //$_SESSION['ftp_password'];

        $sftp = new Net_SFTP($hostname, 2222);
        if (!$sftp->login($ftp_username, $ftp_password)) {
            exit('Login Failed');
        }


        $list = $sftp->nlist('live/outbound/'); // == $sftp->nlist('.')
        echo count($list); //($list);
    }

    function audit_cron_job()
    {
        $this->audit_export_7_cron();
        echo 'audit export 7 completed<br>';
        sleep(6);
        $this->audit_export_5_cron();
        echo 'audit export 5 completed';
    }

    function audit_export_7_cron()
    {
        $data = $this->Export_07_model->get_all_export_07();
        $mydate = date('Y-m-d');
        foreach ($data as $d) {
            $shipbill = $d['sb_no'];
            $mydata = $this->Export_05_model->get_audit_ship_bill($shipbill);
            if ($mydata > 0) {
                $params = array(
                    'audit_shipbill' => $d['sb_no'],
                    'audit_sender_id' => $d['sender_id'],
                    'audit_export_07' => 'yes',
                    'audit7_created_datetime' => $mydate,
                    'user_id' => $_SESSION['userid'],
                );

                $this->Export_05_model->audit_export_5_update($shipbill, $params);
            } else {

                $params = array(
                    'audit_shipbill' => $d['sb_no'],
                    'audit_sender_id' => $d['sender_id'],
                    'audit_export_07' => 'yes',
                    'audit7_created_datetime' => $mydate,
                    'user_id' => $_SESSION['userid'],
                );

                $this->Export_05_model->audit_export_5_add($params);
            }
        }
    }

    function audit_export_5_cron()
    {
        $data = $this->Export_05_model->get_all_export_05();
        $mydates = date('Y-m-d');
        foreach ($data as $d) {
            $shipbill = $d['sb_no'];
            $mydata = $this->Export_05_model->get_audit_ship_bill($shipbill);
            if ($mydata > 0) {
                $params = array(
                    'audit_shipbill' => $d['sb_no'],
                    'audit_sender_id' => $d['sender_id'],
                    'audit_export_05' => 'yes',
                    'audit5_created_datetime' => $mydates,
                    'user_id' => $_SESSION['userid'],
                );

                $this->Export_05_model->audit_export_5_update($shipbill, $params);
            } else {

                $params = array(
                    'audit_shipbill' => $d['sb_no'],
                    'audit_sender_id' => $d['sender_id'],
                    'audit_export_05' => 'yes',
                    'audit5_created_datetime' => $mydates,
                    'user_id' => $_SESSION['userid'],
                );

                $this->Export_05_model->audit_export_5_add($params);
            }
        }
    }

    function fetch_download_json()
    {
        $stuf_id = $this->input->post('myid');
        $data = $this->Manifest_container_model->fetch_download_json_url($stuf_id);

        echo $data['json_filename'];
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

        $manifest_id = $this->input->post('manifest_id');

        $params = array(
            'ftp_status' => 'Uploaded',
        );

        $data = $this->Manifest_container_model->update_manifest_container_details($manifest_id, $params);

        echo 'success';
    }

    function move_file($path, $to)
    {
        if (copy($path, $to)) {
            unlink($path);
            return true;
        } else {
            return false;
        }
    }



    function ack_download()
    {
        echo 'started...';

        $localpath = "uploads/" . $_SESSION['username'] . "/ACK_json/";
        $userids =  $_SESSION['userid'];

        $data = $this->User_model->fetch_settings($userids);
        $hostname = $data['mftp-host-ip'];
        $ftp_username = $data['mftp-username'];
        $ftp_password = $data['mftp-password'];

        $sftp = new Net_SFTP($hostname, 2222);
        if (!$sftp->login($ftp_username, $ftp_password)) {
            exit('Login Failed');
        }
        $list = $sftp->nlist('live/SCMTR/outbound/');
        foreach ($list as $l) {

            $remote_file_path = 'live/SCMTR/outbound/' . $l;
            // $filename=explode("/",$l);
            $filename = $l;
            // echo $filename."<br>";

            $mydata = $this->Export_07_model->check_xml_file($filename);

            if ($mydata > 0) {
                echo $filename . " already exists..<br>";
            } else {
                $params = array(
                    'xml_filename' => $filename,
                );

                $this->Export_07_model->add_xml_files($params);
                // $this->ftp->download($l, $localpath.$filename, 'ascii');
                $sftp->get($remote_file_path, $localpath . $filename);
            }
        }
    }

    function fte_download()
    {


        echo 'started...';

        $localpath = "uploads/" . $_SESSION['username'] . "/Outbound/";
        $newpath = "uploads/" . $_SESSION['username'] . "/Outbound_old/";
        $files = array_diff(scandir(FCPATH . $localpath), array('.', '..'));
        foreach ($files as $f) {
            //   unlink($localpath.$f);
            $path = $localpath . $f;
            $to = $newpath . $f;
            $this->move_file($path, $to);
        }

        echo 'Moved the Existing Files to the Outbound old Folder...<br>';

        // $hostname="sftp.cbec.gov.in";//$_SESSION['ftp_hostname'];
        // $ftp_username =  "inmaa1shc1_p";//$_SESSION['ftp_username'];
        // $ftp_password =  "4sT!wmgm";//$_SESSION['ftp_password'];

        $userids =  $_SESSION['userid'];

        $data = $this->User_model->fetch_settings($userids);
        $hostname = $data['mftp-host-ip'];
        $ftp_username = $data['mftp-username'];
        $ftp_password = $data['mftp-password'];

        $sftp = new Net_SFTP($hostname, 2222);
        try {
            if (!$sftp->login($ftp_username, $ftp_password)) {
                exit('Login Failed');
            }
        } catch (Exception $e) {
            echo "Error with the sftp connection";
            $this->fte_download();
        }


        $list = $sftp->nlist('live/outbound/'); // == $sftp->nlist('.')
        // for($j=0;$j< 1;$j++){
        // $l=$list[$j];
        // echo $l;
        foreach ($list as $l) {

            $localpath = "uploads/" . $_SESSION['username'] . "/Outbound/";
            $remote_file_path = 'live/outbound/' . $l;
            // $filename=explode("/",$l);
            $filename = $l;
            // echo $filename."<br>";

            $mydata = $this->Export_07_model->check_xml_file($filename);

            if ($mydata > 0) {
                echo $filename . " already exists..<br>";
            } else {
                $params = array(
                    'xml_filename' => $filename,
                );

                $this->Export_07_model->add_xml_files($params);
                // $this->ftp->download($l, $localpath.$filename, 'ascii');
                $sftp->get('live/outbound/' . $l, $localpath . $filename);
                $sftp->delete('live/outbound/' . $l);
            }
        }

        // // $this->ftp->download('/fte_test/myfile.html', '/local/path/to/myfile.html', 'ascii');

        // $this->ftp->close();

        echo 'Files Moved Successfully...<br>';

        // $this->list_of_xml();

        // $this->export5_list_of_xml();

        $this->export7_list_of_xml();

        $this->import9_list_of_xml();

        $this->import10_list_of_xml();

        echo 'Files Imported to the Database List...<br>';
    }

    public function cron_ack()
    {
        date_default_timezone_set('Asia/Kolkata');
        echo "ACK Cron started at " . date('Y-m-d H:i:s') . "<br>";

        try {
            $this->ack_download();
        } catch (Exception $e) {
            echo "ACK Cron Error: " . $e->getMessage();
        }

        echo "<br>ACK Cron finished at " . date('Y-m-d H:i:s');
    }
    public function cron_fte()
    {
        date_default_timezone_set('Asia/Kolkata');
        echo "FTE Cron started at " . date('Y-m-d H:i:s') . "<br>";

        try {
            $this->fte_download();
        } catch (Exception $e) {
            echo "FTE Cron Error: " . $e->getMessage();
        }

        echo "<br>FTE Cron finished at " . date('Y-m-d H:i:s');
    }


    function test_curl()
    {
        echo 'hi';
    }

    function generate_json()
    {

        $cargo_sequence_no = $this->input->post('cargo_sequence_no');
        $document_type = $this->input->post('document_type');
        $document_site = $this->input->post('document_site');
        $document_number = $this->input->post('document_number');
        $shipbill_number = implode(",", $document_number);

        $document_date = $this->input->post('document_date');
        $shipment_load_status = $this->input->post('shipment_load_status');
        $package_type = $this->input->post('package_type');
        $quantity = $this->input->post('quantity');

        $packets_from = $this->input->post('packets_from');
        $packets_to = $this->input->post('packets_to');
        $pack_uqc = $this->input->post('pack_uqc');
        $mcin = $this->input->post('mcin');

        $jobdates = $this->input->post('job_date');
        $jobdates = date('Ymd', strtotime($jobdates));

        $cargodetail_array = array();
        $second_array = array();
        for ($j = 0; $j < count($cargo_sequence_no); $j++) {
            $test_array["messageType"] = "F";
            $test_array["cargoSequenceNo"] = ((int)$cargo_sequence_no[$j]);
            $test_array["documentType"] = $document_type[$j];
            $test_array["documentSite"] = $document_site[$j];
            $test_array["documentNumber"] = ((int)$document_number[$j]);
            $test_array["documentDate"] = $document_date[$j];
            $test_array["shipmentLoadStatus"] = $shipment_load_status[$j];
            $test_array["packageType"] = $package_type[$j];
            $test_array["quantity"] = ((int)$quantity[$j]);
            $test_array["packetsFrom"] = ((int)$packets_from[$j]);
            $test_array["packetsTo"] = ((int)$packets_to[$j]);
            $test_array["packUQC"] = $pack_uqc[$j];
            $test_array["mcinPcin"] = $mcin[$j];

            $second_array[$j] = $test_array;
        }

        //  $cargodetail_array['cargoDetails']=$second_array;

        // data strored in array
        $array = array(
            "headerField" => array(
                "indicator" => "P",
                "messageID" => "CUCHE01",
                "sequenceOrControlNumber" => ((int)$this->input->post('job_number')),
                "date" => $jobdates,
                "time" => "T" . date('H:i'),
                "reportingEvent" => $this->input->post('reporting_event'),
                "senderID" =>  $_SESSION['sender_id'],
                "receiverID" => $this->input->post('port_of_reporting'),
                "versionNo" => "1.0"
            ),
            "master" =>   array(
                "declaration" => array(
                    "messageType" => $this->input->post('msg_type'),
                    "portOfReporting" => $this->input->post('port_of_reporting'),
                    "jobNo" => ((int)$this->input->post('job_number')),
                    "jobDate" => $jobdates,
                    "reportingEvent" => $this->input->post('reporting_event')
                ),
                "location" => array(
                    "reportingPartyType" => $this->input->post('reporting_party_type'),
                    "reportingPartyCode" => $this->input->post('reporting_party_code'),
                    "reportingLocationCode" => $this->input->post('reporting_location_code'),
                    "reportingLocationName" => $this->input->post('reporting_location_name'),
                    "authorisedPersonPAN" => $this->input->post('authorised_person_pan')
                ),
                "cargoContainer" => array(
                    "0" => array(
                        "messageType" => $this->input->post('msg_type'),
                        "equipmentSequenceNo" => ((int)$this->input->post('equipment_seq_no')),
                        "equipmentID" => $this->input->post('container_id'),
                        "equipmentType" => $this->input->post('equipment_type'),
                        "equipmentSize" => $this->input->post('equipment_size'),
                        "equipmentLoadStatus" => $this->input->post('equipment_load_status'),
                        "finalDestinationLocation" => $this->input->post('final_dest_loc'),
                        "eventDate" => $this->input->post('event_date'),
                        "equipmentSealType" => $this->input->post('equipment_seal_type'),
                        "equipmentSealNumber" => $this->input->post('equipment_seal_number'),
                        "equipmentStatus" => $this->input->post('equipment_status'),
                        "equipmentPkg" => $this->input->post('equip_package'),
                        "equipmentQuantity" => ((int)$this->input->post('equip_qty')),
                        "equipmentQUC" => $this->input->post('equipment_uqc'),
                        "cargoDetails" =>  $second_array
                    )
                )

            )

        );

        $message_type = "F";
        $message_id = "CUCHE01";
        $reporting_event = $this->input->post('reporting_event');
        $sender_id = $_SESSION['sender_id'];
        $job_number = $this->input->post('job_number');
        $dateformat = date('Ymd') . '_DEC.json';

        $jsonfilename = $message_type . "_" . $message_id . "_" . $reporting_event . "_" . $sender_id . "_" . $job_number . "_" . $dateformat;

        $time = time() . ".json";
        $session_name = $_SESSION['username'];
        $path = "uploads/$session_name/unsigned_json/$jsonfilename";

        $json = json_encode($array);

        file_put_contents($path, $json);

        $params = array(
            'SenderID' => $_SESSION['sender_id'],
            'user_id' => $_SESSION['userid'],
            'messageType' => $this->input->post('msg_type'),
            'portOfReporting' => $this->input->post('port_of_reporting'),
            'jobNo' => $this->input->post('job_number'),
            'jobDate' => $this->input->post('job_date'),
            'reportingEvent' => $this->input->post('reporting_event'),
            'reportingPartyType' => $this->input->post('reporting_party_type'),
            'reportingPartyCode' => $this->input->post('reporting_party_code'),
            'reportingLocationCode' => $this->input->post('reporting_location_code'),
            'reportingLocationName' => $this->input->post('reporting_location_name'),
            'authorisedPersonPAN' => $this->input->post('authorised_person_pan'),

            'equipmentSequenceNo0' => $this->input->post('equipment_seq_no'),
            'containerid' => $this->input->post('container_id'),
            'stuffing_shipping_bill_no' => $shipbill_number,
            'equipmentType0' => $this->input->post('equipment_type'),
            'equipmentSize0' => $this->input->post('equipment_size'),
            'equipmentLoadStatus0' => $this->input->post('equipment_load_status'),
            'additionalEquipmentHold0' => $this->input->post('add_equipment_hold'),
            'finalDestinationLocation0' => $this->input->post('final_dest_loc'),
            'eventDate0' => $this->input->post('event_date'),
            'equipmentSealType0' => $this->input->post('equipment_seal_type'),
            'equipmentSealNumber0' => $this->input->post('equipment_seal_number'),
            'otherEquipmentID0' => $this->input->post('other_equipment_id'),
            'equipment_status' => $this->input->post('equipment_status'),
            'equipmentPkg0' => $this->input->post('equip_package'),
            'equipmentQuantity0' => $this->input->post('equip_qty'),
            'equipmentQUC0' => $this->input->post('equipment_uqc'),
            'json_path' => $path,
            'json_filename' => $jsonfilename,
        );

        $manifest_container_details_id = $this->Manifest_container_model->add_manifest_container_details($params);

        for ($j = 0; $j < count($cargo_sequence_no); $j++) {
            $params_container = array(
                'cargoSequenceNo' => $cargo_sequence_no[$j],
                'documentType' => $document_type[$j],
                'documentSite' => $document_site[$j],
                'documentNumber' => $document_number[$j],
                'documentDate' => $document_date[$j],
                'shipmentLoadStatus' => $shipment_load_status[$j],
                'packageType' => $package_type[$j],
                'quantity' => $quantity[$j],
                'packetsFrom' => $packets_from[$j],
                'packetsTo' => $packets_to[$j],
                'packUQC' => $pack_uqc[$j],
                'MCINPCIN' => $mcin[$j],
                'stuffing_report_id' => $manifest_container_details_id,
            );
            $cargo_detail_id = $this->Cargo_detail_model->add_cargo_detail($params_container);
        }





        $_SESSION['job_number'] = $this->input->post('job_number');
        // echo $json;

        redirect('scmtr/index');



        // print_r($cargo_sequence_no);
        // echo 'working..!';
    }


    function generate_json_edit($id)
    {

        $cargo_sequence_no = $this->input->post('cargo_sequence_no');
        $document_type = $this->input->post('document_type');
        $document_site = $this->input->post('document_site');
        $document_number = $this->input->post('document_number');

        $shipbill_number = implode(",", $document_number);

        $document_date = $this->input->post('document_date');
        $shipment_load_status = $this->input->post('shipment_load_status');
        $package_type = $this->input->post('package_type');
        $quantity = $this->input->post('quantity');

        $packets_from = $this->input->post('packets_from');
        $packets_to = $this->input->post('packets_to');
        $pack_uqc = $this->input->post('pack_uqc');
        $mcin = $this->input->post('mcin');


        $jobdates = $this->input->post('job_date');
        $jobdates = date('Ymd', strtotime($jobdates));

        $cargodetail_array = array();
        $second_array = array();
        for ($j = 0; $j < count($cargo_sequence_no); $j++) {
            $test_array["messageType"] = "F";
            $test_array["cargoSequenceNo"] = ((int)$cargo_sequence_no[$j]);
            $test_array["documentType"] = $document_type[$j];
            $test_array["documentSite"] = $document_site[$j];
            $test_array["documentNumber"] = ((int)$document_number[$j]);
            $test_array["documentDate"] = $document_date[$j];
            $test_array["shipmentLoadStatus"] = $shipment_load_status[$j];
            $test_array["packageType"] = $package_type[$j];
            $test_array["quantity"] = ((int)$quantity[$j]);
            $test_array["packetsFrom"] = ((int)$packets_from[$j]);
            $test_array["packetsTo"] = ((int)$packets_to[$j]);
            $test_array["packUQC"] = $pack_uqc[$j];
            $test_array["mcinPcin"] = $mcin[$j];

            $second_array[$j] = $test_array;
        }

        //  $cargodetail_array['cargoDetails']=$second_array;

        // data strored in array
        $array = array(
            "headerField" => array(
                "indicator" => "P",
                "messageID" => "CUCHE01",
                "sequenceOrControlNumber" => ((int)$this->input->post('job_number')),
                "date" => $jobdates,
                "time" => "T" . date('H:i'),
                "reportingEvent" => $this->input->post('reporting_event'),
                "senderID" =>  $_SESSION['sender_id'],
                "receiverID" => $this->input->post('port_of_reporting'),
                "versionNo" => "1.0"
            ),
            "master" =>   array(
                "declaration" => array(
                    "messageType" => $this->input->post('msg_type'),
                    "portOfReporting" => $this->input->post('port_of_reporting'),
                    "jobNo" => ((int)$this->input->post('job_number')),
                    "jobDate" => $jobdates,
                    "reportingEvent" => $this->input->post('reporting_event')
                ),
                "location" => array(
                    "reportingPartyType" => $this->input->post('reporting_party_type'),
                    "reportingPartyCode" => $this->input->post('reporting_party_code'),
                    "reportingLocationCode" => $this->input->post('reporting_location_code'),
                    "reportingLocationName" => $this->input->post('reporting_location_name'),
                    "authorisedPersonPAN" => $this->input->post('authorised_person_pan')
                ),
                "cargoContainer" => array(
                    "0" => array(
                        "messageType" => $this->input->post('msg_type'),
                        "equipmentSequenceNo" => ((int)$this->input->post('equipment_seq_no')),
                        "equipmentID" => $this->input->post('container_id'),
                        "equipmentType" => $this->input->post('equipment_type'),
                        "equipmentSize" => $this->input->post('equipment_size'),
                        "equipmentLoadStatus" => $this->input->post('equipment_load_status'),
                        "finalDestinationLocation" => $this->input->post('final_dest_loc'),
                        "eventDate" => $this->input->post('event_date'),
                        "equipmentSealType" => $this->input->post('equipment_seal_type'),
                        "equipmentSealNumber" => $this->input->post('equipment_seal_number'),
                        "equipmentStatus" => $this->input->post('equipment_status'),
                        "equipmentPkg" => $this->input->post('equip_package'),
                        "equipmentQuantity" => ((int)$this->input->post('equip_qty')),
                        "equipmentQUC" => $this->input->post('equipment_uqc'),
                        "cargoDetails" =>  $second_array
                    )
                )

            )

        );

        $message_type = "F";
        $message_id = "CUCHE01";
        $reporting_event = $this->input->post('reporting_event');
        $sender_id = $_SESSION['sender_id'];
        $job_number = $this->input->post('job_number');
        $dateformat = date('Ymd') . '_DEC.json';

        $jsonfilename = $message_type . "_" . $message_id . "_" . $reporting_event . "_" . $sender_id . "_" . $job_number . "_" . $dateformat;

        $time = time() . ".json";
        $session_name = $_SESSION['username'];
        $path = "uploads/$session_name/unsigned_json/$jsonfilename";

        $json = json_encode($array);

        file_put_contents($path, $json);

        $params = array(
            'SenderID' => $_SESSION['sender_id'],
            'user_id' => $_SESSION['userid'],
            'messageType' => $this->input->post('msg_type'),
            'portOfReporting' => $this->input->post('port_of_reporting'),
            'jobNo' => $this->input->post('job_number'),
            'jobDate' => $this->input->post('job_date'),
            'reportingEvent' => $this->input->post('reporting_event'),
            'reportingPartyType' => $this->input->post('reporting_party_type'),
            'reportingPartyCode' => $this->input->post('reporting_party_code'),
            'reportingLocationCode' => $this->input->post('reporting_location_code'),
            'reportingLocationName' => $this->input->post('reporting_location_name'),
            'authorisedPersonPAN' => $this->input->post('authorised_person_pan'),

            'equipmentSequenceNo0' => $this->input->post('equipment_seq_no'),
            'containerid' => $this->input->post('container_id'),
            'stuffing_shipping_bill_no' => $shipbill_number,
            'equipmentType0' => $this->input->post('equipment_type'),
            'equipmentSize0' => $this->input->post('equipment_size'),
            'equipmentLoadStatus0' => $this->input->post('equipment_load_status'),
            'additionalEquipmentHold0' => $this->input->post('add_equipment_hold'),
            'finalDestinationLocation0' => $this->input->post('final_dest_loc'),
            'eventDate0' => $this->input->post('event_date'),
            'equipmentSealType0' => $this->input->post('equipment_seal_type'),
            'equipmentSealNumber0' => $this->input->post('equipment_seal_number'),
            'otherEquipmentID0' => $this->input->post('other_equipment_id'),
            'equipment_status' => $this->input->post('equipment_status'),
            'equipmentPkg0' => $this->input->post('equip_package'),
            'equipmentQuantity0' => $this->input->post('equip_qty'),
            'equipmentQUC0' => $this->input->post('equipment_uqc'),
            'json_path' => $path,
            'json_filename' => $jsonfilename,
        );

        $manifest_container_details_id = $this->Manifest_container_model->update_manifest_container_details($id, $params);

        $mydata = $this->Cargo_detail_model->delete_cargo_detail($id);

        for ($j = 0; $j < count($cargo_sequence_no); $j++) {
            $params_container = array(
                'cargoSequenceNo' => $cargo_sequence_no[$j],
                'documentType' => $document_type[$j],
                'documentSite' => $document_site[$j],
                'documentNumber' => $document_number[$j],
                'documentDate' => $document_date[$j],
                'shipmentLoadStatus' => $shipment_load_status[$j],
                'packageType' => $package_type[$j],
                'quantity' => $quantity[$j],
                'packetsFrom' => $packets_from[$j],
                'packetsTo' => $packets_to[$j],
                'packUQC' => $pack_uqc[$j],
                'MCINPCIN' => $mcin[$j],
                'stuffing_report_id' => $id,
            );
            $cargo_detail_id = $this->Cargo_detail_model->add_cargo_detail($params_container);
        }





        // echo $json;

        redirect('scmtr/index');



        // print_r($cargo_sequence_no);
        // echo 'working..!';
    }

    function fetch_shipping_bills()
    {
        $data = $this->Export_07_model->fetch_shipping_bills();
        header('Content-type:application/json');


        echo json_encode($data);
    }

    function fetch_bill_details()
    {
        //$shipbill=8757216;
        $shipbill = $this->input->post('shipbill');
        $data = $this->Export_07_model->fetch_bills($shipbill);
        // print_r($data);
        // die;
        header('Content-type:application/json');


        echo json_encode($data);
    }

    function audit_index()
    {
        $params['limit'] = RECORDS_PER_PAGE;
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;

        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('manifest_container_details/index?');
        $config['total_rows'] = $this->Manifest_container_model->get_all_manifest_container_details_count();
        $this->pagination->initialize($config);

        $data['manifest_container_details'] = $this->Manifest_container_model->get_all_manifest_container_details($params);

        $data['_view'] = 'manifest_container_details/index';
        $this->load->view('layouts/main', $data);
    }

    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE;
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;

        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('manifest_container_details/index?');
        $config['total_rows'] = $this->Manifest_container_model->get_all_manifest_container_details_count();
        $this->pagination->initialize($config);

        $data['manifest_container_details'] = $this->Manifest_container_model->get_all_manifest_container_details($params);

        $data['_view'] = 'manifest_container_details/index';
        $this->load->view('layouts/main', $data);
    }

    function acr_index()
    {
        $params['limit'] = RECORDS_PER_PAGE;
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;

        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('manifest_container_details/index?');
        $config['total_rows'] = $this->Manifest_container_model->get_all_manifest_container_details_count();
        $this->pagination->initialize($config);

        $data['manifest_container_details'] = $this->Manifest_container_model->get_all_manifest_container_details($params);

        $data['_view'] = 'manifest_container_details/acr_index';
        $this->load->view('layouts/main', $data);
    }

    function dp_index()
    {
        $data['_view'] = 'manifest_container_details/dp_index';
        // print_r($data['_view']);
        // die;
        $this->load->view('layouts/main', $data);
    }

    function add()
    {
        $userid = $_SESSION['userid'];

        // Get latest SF job number
        $last = $this->Manifest_container_model->get_latest_job_number($userid, 'SF');

        $data['job_number'] = 1;

        if (!empty($last) && isset($last->jobNo)) {
            $data['job_number'] = $last->jobNo + 1;
        }

        // SEND ONLY job_number to view
        $data['_view'] = 'stuffing_report/form';
        $this->load->view('layouts/main', $data);
    }

    // In your Scmtr controller
    public function get_job_number_by_event()
    {
        // Set JSON header
        $this->output->set_content_type('application/json');

        // Get userid from session
        $userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : null;
        $event = $this->input->post('event');

        // Validate inputs
        if (empty($userid)) {
            echo json_encode(['job_number' => 1]);
            return;
        }

        if (empty($event) || !in_array($event, ['SF', 'ST'])) {
            echo json_encode(['job_number' => 1]);
            return;
        }

        try {
            // Get latest job number
            $last = $this->Manifest_container_model->get_latest_job_number($userid, $event);

            $job_number = 1; // Default

            if (!empty($last) && isset($last->jobNo)) {
                $job_number = intval($last->jobNo) + 1;
            }

            echo json_encode(['job_number' => $job_number]);
        } catch (Exception $e) {
            error_log('Error in get_job_number_by_event: ' . $e->getMessage());
            echo json_encode(['job_number' => 1]);
        }
    }
    public function get_next_job_number()
    {
        // Get the maximum job number from database
        $max_job_no = $this->Manifest_container_model->get_max_job_number();

        // Calculate next job number
        $next_job_no = $max_job_no + 1;

        // Return as JSON
        echo json_encode(['next_job_number' => $next_job_no]);
        exit;
    }

    public function check_shipping_bill_multi_container()
    {
        $this->output->set_content_type('application/json');

        $userid = $_SESSION['userid'] ?? null;
        $shipping_bill_no = $this->input->post('shipping_bill_no');

        if (empty($userid) || empty($shipping_bill_no)) {
            echo json_encode([
                'exists' => false,
                'equipment_seq_no' => 1
            ]);
            return;
        }

        $row = $this->Manifest_container_model
            ->get_max_equipment_sequence_by_sb($userid, $shipping_bill_no);

        if (!empty($row) && $row->max_seq !== null) {
            echo json_encode([
                'exists' => true,
                'equipment_seq_no' => ((int)$row->max_seq + 1)
            ]);
        } else {
            echo json_encode([
                'exists' => false,
                'equipment_seq_no' => 1
            ]);
        }
    }



    function edit($id)
    {
        // Get container header + cargo details
        $data['manifest_container_details'] = $this->Manifest_container_model->get_manifest_container_details($id);
        $data['cargo_details'] = $this->Manifest_container_model->fetch_cargo_details($id);

        // NO need to generate new job number for edit
        // Use the existing job number from DB
        $data['job_number'] = $data['manifest_container_details']['jobNo'];

        $data['_view'] = 'stuffing_report/edit_forms';
        $this->load->view('layouts/main', $data);
    }

    function list_of_xml()
    {

        $session_name = $_SESSION['username'];

        $dir = "uploads/$session_name/Outbound/";

        $files = array_diff(scandir(FCPATH . $dir), array('.', '..'));

        $export_05_array = array();
        $export_07_array = array();
        $ack_signed_array = array();

        foreach ($files as $file) {



            if (strpos($file, "CHPOE05") !== false) {
                array_push($export_05_array, $file);
            } elseif (strpos($file, "CHPOE07") !== false) {
                array_push($export_07_array, $file);
            } elseif (strpos($file, "ACKSigned") !== false) {
                array_push($ack_signed_array, $file);
            } else {
                echo 'nothing matched' . $file . "<br>";
            }
        }

        libxml_use_internal_errors(TRUE);

        // foreach ($export_05_array as $files) {
        //     $path = FCPATH . $dir;
        //     $filename = $path . $files; //"CHPOE05_1000177_24-05-2021-142739277.xml";
        //     // try{
        //     $xml = simplexml_load_file($filename);
        //     if ($xml === FALSE) {
        //         echo "There were errors parsing the XML file.\n";
        //         foreach (libxml_get_errors() as $error) {
        //             echo $error->message;
        //         }
        //         exit;
        //     }


        //     //if  () {


        //     //  print_r($xml);
        //     //} else {
        //     //  exit('Failed to open test.xml.');
        //     //}
        //     $xml = simplexml_load_file($filename) or die("Error: Cannot create object");

        //     $xml1 = $xml->DocumentHeader;


        //     $xml2 = $xml->shippingbill;

        //     $xml3 = $xml2->sbmaster;
        //     $xml4 = $xml3->sbitem;



        //     $params = array(
        //         'sender_id' => $xml1->SenderId,
        //         'user_id' => $_SESSION['userid'],
        //         'receiver_id' => $xml1->ReceiverId,
        //         'version_number' =>   $xml1->VersionNumber,
        //         'test_production_flag' => $xml1->TestProductionFlag,
        //         'msg_id' => $xml1->MessageId,
        //         'control_number' =>  $xml1->ControlNumber,
        //         'sent_date' => $xml1->SentDate,
        //         'sent_time' => $xml1->SentTime,
        //         'pcs_common_reference_number' => $xml1->PCSCommonRefNumber,
        //         'message_type' => $xml3->MessageType,
        //         'site_id' => $xml3->SiteID,
        //         'sb_no' =>  $xml3->SBNO,
        //         'sb_date' =>  $xml3->SBDate,
        //         'nature_of_cargo' =>   $xml3->NatureOfCargo,
        //         'gross_quantity' =>    $xml3->GrossQuantity,
        //         'unity_quantity' =>    $xml3->UnitOfQuantity,
        //         'total_fob_quantity' =>   $xml3->TotalFOBValue,
        //         'total_no_pkgs' =>   $xml3->TotalNoofPkgs,
        //         'port_destination' =>   $xml3->PortOfDestination,
        //         'port_origin' =>   $xml3->PortOfOrigin,
        //         'iec' =>    $xml3->IEC,
        //         'exporter_name' =>   $xml3->ExporterName,
        //         'address1' =>    $xml3->Address1,
        //         'city' =>    $xml3->City,
        //         'pincode' =>    $xml3->PINCode,
        //         'chano' =>    $xml3->CHANO,
        //         'marks_and_numbers' =>    $xml3->MarksAndNumbers,
        //     );

        //     $export_05_id = $this->Export_05_model->add_export_05($params);



        //     foreach ($xml4 as $x4) {
        //         $params1 = array(
        //             'sbi_msg_type' =>  $x4->MessageType,
        //             'sbi_site_id' =>  $x4->SiteID,
        //             'sbi_sb_no' =>  $x4->SBNO,
        //             'sbi_sb_date' =>  $x4->SBDate,
        //             'sbi_invoice_serial_number' =>  $x4->InvoiceSerialNumber,
        //             'sbi_item_no' =>  $x4->ItemNo,
        //             'sbi_itc' =>  $x4->ITC,
        //             'sbi_item_description' =>  $x4->Itemdescription,
        //             'sbi_quantity' =>  $x4->Quantity,
        //             'sbi_unity_of_measurement' =>  $x4->UnitofMeasurement,
        //             'sbi_fob_value' =>  $x4->FOBValue,
        //         );

        //         $export_sb_item = $this->Export_05_model->add_sbitem($params1);
        //     }
        //     // }catch(Exception $e) {
        //     // echo "Error with the export 5 : $files";// .$e->getMessage();
        //     // }    
        //     //  echo 'success';
        // }

        foreach ($export_07_array as $files) {
            $path = FCPATH . $dir;
            $filename = $path . $files; //"CHPOE07_8684486_%date%.xml";
            // try {
            $xmls = simplexml_load_file($filename) or die("Error: Cannot create object");

            $xmls1 = $xmls->DocumentHeader;

            $xmls2 = $xmls->Leo;

            $params = array(

                'sender_id' => $xmls1->SenderId,
                'user_id' => $_SESSION['userid'],
                'receiver_id' =>   $xmls1->ReceiverId,
                'version_number' =>  $xmls1->VersionNumber,
                'test_production_flag' =>  $xmls1->TestProductionFlag,
                'msg_id' =>  $xmls1->MessageId,
                'control_number' =>  $xmls1->ControlNumber,
                'sent_date' =>  $xmls1->SentDate,
                'sent_time' =>  $xmls1->SentTime,
                'pcs_common_ref_number' =>  $xmls1->PCSCommonRefNumber,

                'msg_type' => $xmls2->MessageType,
                'site_id' => $xmls2->SiteID,
                'sb_no' => $xmls2->SBNo,
                'sb_date' => $xmls2->SBDate,
                'rotation_no' => $xmls2->RotationNo,
                'rotation_date' => $xmls2->RotationDate,
                'leo_date' => $xmls2->LEODate,
                'nature_of_cargo' => $xmls2->NatureOfCargo,
                'gateway_port' => $xmls2->GatewayPort,
                'trans_cd' => $xmls2->TransCd,
                'cin_no' => $xmls2->CinNo,
            );

            $export_07_id = $this->Export_07_model->add_export_07($params);
            // }catch(Exception $e) {
            // echo "Error with the export 7 : $files";// .$e->getMessage();
            // }
        }


        foreach ($ack_signed_array as $files) {

            $flag = 0;
            $path = FCPATH . $dir;
            try {
                $filename = $path . $files; //"CHPOE05_9007352_04-03-2021-172545391.xml";
                $json_value = '';
                $json_value = file_get_contents($filename);
                $jsonDecode = json_decode(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $json_value), true);

                $master_array = $jsonDecode['master'];
                $master_array_error = $master_array['errorCode'][0];
                if ($master_array_error['errorMessage'] == 'Successful') {
                    $master_flag = 0;
                } else {
                    $master_flag = 1;
                }

                $cargoContainer = $master_array['cargoContainer'][0];
                $cargoContainer_error = $cargoContainer['errorCode'][0];
                if ($cargoContainer_error['errorMessage'] == 'Successful') {
                    $cargo_container_flag = 0;
                } else {
                    $cargo_container_flag = 1;
                }

                $cargoDetails = $cargoContainer['cargoDetails'];
                $cargo_detail_flag = 0;
                foreach ($cargoDetails as $cd) {

                    $cargoDetail_error = $cd['errorCode'][0];
                    if ($cargoContainer_error['errorMessage'] == 'Successful') {
                        $cargo_details_each_flag = 0;
                        $cargo_detail_flag = $cargo_detail_flag + $cargo_details_each_flag;
                    } else {
                        $cargo_details_each_flag = 1;
                        $cargo_detail_flag = $cargo_detail_flag + $cargo_details_each_flag;
                    }
                }
                $flag = $master_flag + $cargo_container_flag + $cargo_detail_flag;

                $filename = str_replace("_ACKSigned", "", $files);
                if ($flag == 0) {
                    $params = array(
                        'ftp_status' => 'Successful',
                    );
                    $this->Manifest_container_model->update_manifest_container_details_filename($filename, $params);
                } else {
                    $params = array(
                        'ftp_status' => 'Error',
                    );
                    $this->Manifest_container_model->update_manifest_container_details_filename($filename, $params);
                }

                echo $filename . " status updated successfully...";
            } catch (Exception $e) {
                echo "Error with the Acknowledgment : $files"; // .$e->getMessage();
            }
        }
    }

    function export5_list_of_xml()
    {
        echo "CHPOE05 processing is temporarily disabled<br>";
        return;
        // $session_name = $_SESSION['username'];

        // $dir = "uploads/$session_name/Outbound/";

        // $files = array_diff(scandir(FCPATH . $dir), array('.', '..'));

        // $export_05_array = array();
        // $export_07_array = array();
        // $ack_signed_array = array();

        // foreach ($files as $file) {



        //     if (strpos($file, "CHPOE05") !== false) {
        //         array_push($export_05_array, $file);
        //     } elseif (strpos($file, "CHPOE07") !== false) {
        //         array_push($export_07_array, $file);
        //     } elseif (strpos($file, "ACKSigned") !== false) {
        //         array_push($ack_signed_array, $file);
        //     } else {
        //         // echo 'nothing matched'.$file."<br>";
        //     }
        // }

        // $export_05_array = array_unique($export_05_array);

        // foreach ($export_05_array as $files) {

        //     $path = FCPATH . $dir;
        //     $filename = $path . $files; //"CHPOE05_1000177_24-05-2021-142739277.xml";
        //     libxml_use_internal_errors(TRUE);
        //     // try{
        //     //  $xml=simplexml_load_file($filename);// or die("Error: Cannot create object");
        //     //  print_r($xml);
        //     // }  



        //     try {
        //         $xml = simplexml_load_file($filename); // or die("Error: Cannot create object");
        //         if ($xml === false) {
        //             echo 'error with the export 5 file:' . $files . '<br>';
        //         } else {
        //             $xml1 = $xml->DocumentHeader;


        //             $xml2 = $xml->shippingbill;

        //             $xml3 = $xml2->sbmaster;
        //             $xml4 = $xml3->sbitem;



        //             $params = array(
        //                 'sender_id' => $xml1->SenderId,
        //                 'user_id' => $_SESSION['userid'],
        //                 'receiver_id' => $xml1->ReceiverId,
        //                 'version_number' =>   $xml1->VersionNumber,
        //                 'test_production_flag' => $xml1->TestProductionFlag,
        //                 'msg_id' => $xml1->MessageId,
        //                 'control_number' =>  $xml1->ControlNumber,
        //                 'sent_date' => $xml1->SentDate,
        //                 'sent_time' => $xml1->SentTime,
        //                 'pcs_common_reference_number' => $xml1->PCSCommonRefNumber,
        //                 'message_type' => $xml3->MessageType,
        //                 'site_id' => $xml3->SiteID,
        //                 'sb_no' =>  $xml3->SBNO,
        //                 'sb_date' =>  $xml3->SBDate,
        //                 'nature_of_cargo' =>   $xml3->NatureOfCargo,
        //                 'gross_quantity' =>    $xml3->GrossQuantity,
        //                 'unity_quantity' =>    $xml3->UnitOfQuantity,
        //                 'total_fob_quantity' =>   $xml3->TotalFOBValue,
        //                 'total_no_pkgs' =>   $xml3->TotalNoofPkgs,
        //                 'port_destination' =>   $xml3->PortOfDestination,
        //                 'port_origin' =>   $xml3->PortOfOrigin,
        //                 'iec' =>    $xml3->IEC,
        //                 'exporter_name' =>   $xml3->ExporterName,
        //                 'address1' =>    $xml3->Address1,
        //                 'city' =>    $xml3->City,
        //                 'pincode' =>    $xml3->PINCode,
        //                 'chano' =>    $xml3->CHANO,
        //                 'marks_and_numbers' =>    $xml3->MarksAndNumbers,
        //             );

        //             $export_05_id = $this->Export_05_model->add_export_05($params);



        //             foreach ($xml4 as $x4) {
        //                 $params1 = array(
        //                     'sbi_msg_type' =>  $x4->MessageType,
        //                     'sbi_site_id' =>  $x4->SiteID,
        //                     'sbi_sb_no' =>  $x4->SBNO,
        //                     'sbi_sb_date' =>  $x4->SBDate,
        //                     'sbi_invoice_serial_number' =>  $x4->InvoiceSerialNumber,
        //                     'sbi_item_no' =>  $x4->ItemNo,
        //                     'sbi_itc' =>  $x4->ITC,
        //                     'sbi_item_description' =>  $x4->Itemdescription,
        //                     'sbi_quantity' =>  $x4->Quantity,
        //                     'sbi_unity_of_measurement' =>  $x4->UnitofMeasurement,
        //                     'sbi_fob_value' =>  $x4->FOBValue,
        //                 );

        //                 $export_sb_item = $this->Export_05_model->add_sbitem($params1);
        //             }
        //         }
        //     } catch (Exception $e) {
        //         echo 'Caught exception: ' . $e->getMessage() . chr(10);
        //         echo 'Failed loading XML: ' . chr(10);
        //         foreach (libxml_get_errors() as $error) {
        //             echo '- ' . $error->message;
        //         }
        //     }
        // }
    }

    function import9_list_of_xml()
    {
        $session_name = $_SESSION['username'];

        $dir = "uploads/$session_name/Outbound/";


        $files = array_diff(scandir(FCPATH . $dir), array('.', '..'));

        $import_09_array = array();

        foreach ($files as $file) {
            if (strpos($file, "CHPOI09") !== false) {
                array_push($import_09_array, $file);
            } else {
                // echo 'nothing matched'.$file."<br>";
            }
        }

        $import_09_array = array_unique($import_09_array);

        foreach ($import_09_array as $files) {

            $path = FCPATH . $dir;
            $filename = $path . $files; //"CHPOE05_1000177_24-05-2021-142739277.xml";
            libxml_use_internal_errors(TRUE);

            try {
                $xml = simplexml_load_file($filename); // or die("Error: Cannot create object");
                if ($xml === false) {
                    echo 'error with the export 5 file:' . $files . '<br>';
                } else {
                    $xml1 = $xml->DocumentHeader;
                    $xml2 = $xml->manifest->be;
                    $containers = $xml2->becont;

                    $params = array(
                        'SenderIdQualifier' => $xml1->SenderIdQualifier,
                        'SenderId' => $xml1->SenderId,
                        'ReceiverIdQualifier' => $xml1->ReceiverIdQualifier,
                        'ReceiverId' => $xml1->ReceiverId,
                        'VersionNumber' => $xml1->VersionNumber,
                        'TestProductionFlag' => $xml1->TestProductionFlag,
                        'MessageId' => $xml1->MessageId,
                        'ControlNumber' => $xml1->ControlNumber,
                        'SentDate' => $xml1->SentDate,
                        'SentTime' => $xml1->SentTime,
                        'PCSCommonRefNumber' => $xml1->PCSCommonRefNumber,
                        'MessageType' => $xml2->MessageType,
                        'CustomHouseCode' => $xml2->CustomHouseCode,
                        'IGMNO' => $xml2->IGMNO,
                        'IGMDate' => $xml2->IGMDate,
                        'LineNumber' => $xml2->LineNumber,
                        'SubLineNo' => $xml2->SubLineNo,
                        'BillofEntryNo' => $xml2->BillofEntryNo,
                        'BillofEntryDate' => $xml2->BillofEntryDate,
                        'DocumentType' => $xml2->DocumentType,
                        'IECode' => $xml2->IECode,
                        'ImportersName' => $xml2->ImportersName,
                        'ImportersAddress' => $xml2->ImporterAddressType->ImportersAddress,
                        'ImpoetersCity' => $xml2->ImporterAddressType->ImpoetersCity,
                        'PINCode' => $xml2->PINCode,
                        'CHACode' => $xml2->CHACode,
                        'NatureOfCargo' => $xml2->NatureOfCargo,
                        'GrossWeight' => $xml2->GrossWeight,
                        'UnitofQuantity' => $xml2->UnitofQuantity,
                        'NumberofPackages' => $xml2->NumberofPackages,
                        'CountryofOrigin' => $xml2->CountryofOrigin,
                        'DeclaredAssessableValue' => $xml2->DeclaredAssessableValue,
                        'CIFValueImporterDeclared' => $xml2->CIFValueImporterDeclared,
                        'TotalCustomsDutyImporterCalculated' => $xml2->TotalCustomsDutyImporterCalculated,
                        'HSSIEC' => $xml2->HSSIEC,
                        'HSSImporterName' => $xml2->HSSImporterName,
                        'HSSImporterAddress' => $xml2->HSSImporterAddress,
                        'HSSImporterAddress2' => $xml2->HSSImporterAddress2,
                        'HSSImporterCity' => $xml2->HSSImporterCity,
                        'HSSImporterPIN' => $xml2->HSSImporterPIN

                    );


                    $import9_id = $this->Import_09_model->insert_import9($params);
                    foreach ($containers as $container) {
                        $params_container = array(
                            'i9_id' => $import9_id,
                            'MessageType' => $container->MessageType,
                            'CustomHouseCode' => $container->CustomHouseCode,
                            'IGMNO' => $container->IGMNO,
                            'IGMDate' => $container->IGMDate,
                            'LineNumber' => $container->LineNumber,
                            'SubLineNo' => $container->SubLineNo,
                            'BillofEntryNo' => $container->BillofEntryNo,
                            'BillofEntryDate' => $container->BillofEntryDate,
                            'DocumentType' => $container->DocumentType,
                            'ContainerNo' => $container->ContainerNo,
                        );

                        $import9_container_id = $this->Import_09_model->insert_import9_container($params_container);

                        $container_items = $container->beitems;
                        foreach ($container_items as $container_item) {
                            $params_container_items = array(
                                'i9_ids' => $import9_id,
                                'i9_container_ids' => $import9_container_id,
                                'MessageType' => $container_item->MessageType,
                                'CustomHouseCode' => $container_item->CustomHouseCode,
                                'IGMNO' => $container_item->IGMNO,
                                'IGMDate' => $container_item->IGMDate,
                                'LineNumber' => $container_item->LineNumber,
                                'SubLineNo' => $container_item->SubLineNo,
                                'BillofEntryNo' => $container_item->BillofEntryNo,
                                'BillofEntryDate' => $container_item->BillofEntryDate,
                                'InvoiceNumber' => $container_item->InvoiceNumber,
                                'ItemSrNoInInvoice' => $container_item->ItemSrNoInInvoice,
                                'ItemDescriptionAsDeclared' => $container_item->ItemDescriptionAsDeclared,
                                'HSClassification' => $container_item->HSClassification,
                                'CIFValue' => $container_item->CIFValue,
                                'AssessableValueDeclared' => $container_item->AssessableValueDeclared,
                            );

                            $import9_container_items_data = $this->Import_09_model->insert_import9_container_items($params_container_items);
                        }
                    }

                    //   echo $import9_id;

                }

                echo 'success';
            } catch (Exception $e) {
                echo 'Caught exception: ' . $e->getMessage() . chr(10);
                echo 'Failed loading XML: ' . chr(10);
                foreach (libxml_get_errors() as $error) {
                    echo '- ' . $error->message;
                }
            }
        }
    }



    function import10_list_of_xml()
    {
        $session_name = $_SESSION['username'];

        $dir = "uploads/$session_name/Outbound/";


        $files = array_diff(scandir(FCPATH . $dir), array('.', '..'));

        $import_10_array = array();

        foreach ($files as $file) {
            if (strpos($file, "CHPOI10") !== false) {
                array_push($import_10_array, $file);
            } else {
                // echo 'nothing matched'.$file."<br>";
            }
        }

        $import_10_array = array_unique($import_10_array);

        foreach ($import_10_array as $files) {

            $path = FCPATH . $dir;
            $filename = $path . $files; //"CHPOE05_1000177_24-05-2021-142739277.xml";
            libxml_use_internal_errors(TRUE);

            try {
                $xml = simplexml_load_file($filename); // or die("Error: Cannot create object");
                if ($xml === false) {
                    echo 'error with the export 5 file:' . $files . '<br>';
                } else {
                    $xml1 = $xml->DocumentHeader;
                    $xml2 = $xml->manifest->ooc;
                    $params = array(
                        'SenderIdQualifier' => $xml1->SenderIdQualifier,
                        'SenderId' => $xml1->SenderId,
                        'ReceiverIdQualifier' => $xml1->ReceiverIdQualifier,
                        'ReceiverId' => $xml1->ReceiverId,
                        'VersionNumber' => $xml1->VersionNumber,
                        'TestProductionFlag' => $xml1->TestProductionFlag,
                        'MessageId' => $xml1->MessageId,
                        'ControlNumber' => $xml1->ControlNumber,
                        'SentDate' => $xml1->SentDate,
                        'SentTime' => $xml1->SentTime,
                        'PCSCommonRefNumber' => $xml1->PCSCommonRefNumber,
                        'MessageType' => $xml2->MessageType,
                        'CustomsHouseCode' => $xml2->CustomsHouseCode,
                        'IGMNo' => $xml2->IGMNo,
                        'IGMDate' => $xml2->IGMDate,
                        'LineNumber' => $xml2->LineNumber,
                        'SubLineNo' => $xml2->SubLineNo,
                        'BillOfEntryNo' => $xml2->BillOfEntryNo,
                        'BillOfEntryDate' => $xml2->BillOfEntryDate,
                        'DocumentType' => $xml2->DocumentType,
                        'IECode' => $xml2->IECode,
                        'ImporterName' => $xml2->ImporterName,
                        'ImporterAddress' => $xml2->ImporterAddress,
                        'ImporterCity' => $xml2->ImporterCity,
                        'PINCode' => $xml2->PINCode,
                        'CHACode' => $xml2->CHACode,
                        'OutOfChargeNo' => $xml2->OutOfChargeNo,
                        'OutOfChargeDate' => $xml2->OutOfChargeDate,
                        'OutOfChargeType' => $xml2->OutOfChargeType,
                        'NatureOfCargo' => $xml2->NatureOfCargo,
                        'QuantityOutOfCharged' => $xml2->QuantityOutOfCharged,
                        'UnitOfQuantity' => $xml2->UnitOfQuantity,
                        'NumberOfPackages' => $xml2->NumberOfPackages,
                        'CountryOfOrigin' => $xml2->CountryOfOrigin,
                        'AssessableValueCustomsassessed' => $xml2->AssessableValueCustomsassessed,
                        'CIFValueCustomsAssessed' => $xml2->CIFValueCustomsAssessed,
                        'TotalCustomsDutyPaidAmount' => $xml2->TotalCustomsDutyPaidAmount,
                    );

                    $import10_id = $this->Import_09_model->insert_import10($params);
                    $containers = $xml2->ooccont;
                    foreach ($containers as $container) {
                        $params_container = array(
                            'import10_ids' => $import10_id,
                            'MessageType'  => $container->MessageType,
                            'CustomsHouseCode'  => $container->CustomsHouseCode,
                            'IGMNO'  => $container->IGMNO,
                            'IGMDate'  => $container->IGMDate,
                            'LineNumber'  => $container->LineNumber,
                            'SubLineNo'  => $container->SubLineNo,
                            'BillOfEntryNo'  => $container->BillOfEntryNo,
                            'BillOfEntryDate'  => $container->BillOfEntryDate,
                            'ContainerNo'  => $container->ContainerNo,
                        );

                        $import10_id = $this->Import_09_model->insert_import10_container($params_container);
                    }
                }
            } catch (Exception $e) {
                echo 'Caught exception: ' . $e->getMessage() . chr(10);
                echo 'Failed loading XML: ' . chr(10);
                foreach (libxml_get_errors() as $error) {
                    echo '- ' . $error->message;
                }
            }

            echo 'success';
        }
    }

    function export7_list_of_xml()
    {

        $session_name = $_SESSION['username'];

        $dir = "uploads/$session_name/Outbound/";

        $files = array_diff(scandir(FCPATH . $dir), array('.', '..'));

        $export_05_array = array();
        $export_07_array = array();
        $ack_signed_array = array();

        foreach ($files as $file) {

            if (strpos($file, "CHPOE05") !== false) {
                array_push($export_05_array, $file);
            } elseif (strpos($file, "CHPOE07") !== false) {
                array_push($export_07_array, $file);
            } elseif (strpos($file, "ACKSigned") !== false) {
                array_push($ack_signed_array, $file);
            } else {
                echo 'nothing matched' . $file . "<br>";
            }
        }


        $export_07_array = array_unique($export_07_array);

        foreach ($export_07_array as $files) {
            $path = FCPATH . $dir;
            $filename = $path . $files; //"CHPOE07_8684486_%date%.xml";
            libxml_use_internal_errors(TRUE);
            try {
                $xmls = simplexml_load_file($filename) or die("Error: Cannot create object");
                if ($xmls === false) {
                    echo 'error with the export 7 file:' . $files . '<br>';
                } else {

                    $xmls1 = $xmls->DocumentHeader;

                    $xmls2 = $xmls->Leo;

                    $params = array(

                        'sender_id' => $xmls1->SenderId,
                        'user_id' => $_SESSION['userid'],
                        'receiver_id' =>   $xmls1->ReceiverId,
                        'version_number' =>  $xmls1->VersionNumber,
                        'test_production_flag' =>  $xmls1->TestProductionFlag,
                        'msg_id' =>  $xmls1->MessageId,
                        'control_number' =>  $xmls1->ControlNumber,
                        'sent_date' =>  $xmls1->SentDate,
                        'sent_time' =>  $xmls1->SentTime,
                        'pcs_common_ref_number' =>  $xmls1->PCSCommonRefNumber,

                        'msg_type' => $xmls2->MessageType,
                        'site_id' => $xmls2->SiteID,
                        'sb_no' => $xmls2->SBNo,
                        'sb_date' => $xmls2->SBDate,
                        'rotation_no' => $xmls2->RotationNo,
                        'rotation_date' => $xmls2->RotationDate,
                        'leo_date' => $xmls2->LEODate,
                        'nature_of_cargo' => $xmls2->NatureOfCargo,
                        'gateway_port' => $xmls2->GatewayPort,
                        'trans_cd' => $xmls2->TransCd,
                        'cin_no' => $xmls2->CinNo,
                    );

                    $export_07_id = $this->Export_07_model->add_export_07($params);
                }
            } catch (Exception $e) {
                echo 'Caught exception: ' . $e->getMessage() . chr(10);
                echo 'Failed loading XML: ' . chr(10);
                foreach (libxml_get_errors() as $error) {
                    echo '- ' . $error->message;
                }
            }
        }
    }

    // Save SFCN — builds JSON with only the allowed fields and saves record (no extra static fields)
    public function save_sfc()
    {
        // -----------------------------
        // BASIC INPUTS
        // -----------------------------
        $sf_id                    = $this->input->post('sf_id');
        $sender_id                = $this->input->post('sender_id');
        $msg_type                 = $this->input->post('msg_type');
        $port_of_reporting        = $this->input->post('port_of_reporting');
        $job_number               = $this->input->post('job_number');
        $job_date                 = $this->input->post('job_date');
        $reporting_event          = "SFCN";
        $reporting_party_code     = $this->input->post('reporting_party_code');
        $reporting_location_code  = $this->input->post('reporting_location_code');
        $reporting_location_name  = $this->input->post('reporting_location_name');
        $authorised_person_pan    = $this->input->post('authorised_person_pan');
        $container_id             = $this->input->post('container_id');

        // -----------------------------
        // MCIN/PCIN PROCESSING (MULTIPLE)
        // -----------------------------
        $mcin_raw = $this->input->post('mcin');  // comma-separated

        $mcin_list = [];
        if (!empty($mcin_raw)) {
            foreach (explode(',', $mcin_raw) as $v) {
                $v = trim($v);
                if ($v !== "") {
                    $mcin_list[] = $v;
                }
            }
        }

        // -----------------------------
        // BUILD cargoDetails ARRAY
        // -----------------------------
        $cargoDetails = [];
        foreach ($mcin_list as $m) {
            $cargoDetails[] = [
                "equipmentID" => $container_id,
                "mcinPcin"    => $m
            ];
        }

        // -----------------------------
        // DATE FORMAT
        // -----------------------------
        $job_date_fmt = date("Ymd", strtotime($job_date));

        // -----------------------------
        // FINAL JSON STRUCTURE (MATCHES EXACTLY YOUR SAMPLE)
        // -----------------------------
        $json_array = [
            "headerField" => [
                "indicator"               => "P",
                "messageID"               => "CUCHE01",
                "sequenceOrControlNumber" => (int)$job_number,
                "date"                    => $job_date_fmt,
                "time"                    => "T" . date('H:i'),
                "reportingEvent"          => $reporting_event,
                "senderID"                => $sender_id,
                "receiverID"              => $port_of_reporting,
                "versionNo"               => "1.0"
            ],

            "master" => [
                "declaration" => [
                    "messageType"     => $msg_type,
                    "portOfReporting" => $port_of_reporting,
                    "jobNo"           => (int)$job_number,
                    "jobDate"         => $job_date_fmt,
                    "reportingEvent"  => $reporting_event
                ],

                "location" => [
                    "reportingPartyCode"   => $reporting_party_code,
                    "reportingLocationCode" => $reporting_location_code,
                    "authorisedPersonPAN"   => $authorised_person_pan
                ],

                "cargoContainer" => [
                    [
                        "equipmentID"   => $container_id,
                        "cargoDetails"  => $cargoDetails
                    ]
                ]
            ]
        ];

        // -----------------------------
        // JSON FILENAME
        // -----------------------------
        $message_type   = "F";
        $message_id     = "CUCHE01";
        $event          = $reporting_event;
        $sender_id_sess = $_SESSION['sender_id'];

        $dateFormat = date("Ymd") . "_DEC.json";

        $jsonfilename = $message_type . "_" . $message_id . "_" . $event . "_" .
            $sender_id_sess . "_" . $job_number . "_" . $dateFormat;

        $session_name = $_SESSION['username'];
        $dir = "uploads/$session_name/unsigned_json/";

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $path = $dir . $jsonfilename;

        // Save JSON file
        file_put_contents($path, json_encode($json_array, JSON_PRETTY_PRINT));

        // -----------------------------
        // SAVE TO DATABASE
        // -----------------------------
        $params = [
            'SenderID'               => $sender_id,
            'user_id'                => $_SESSION['userid'],
            'messageType'            => $msg_type,
            'portOfReporting'        => $port_of_reporting,
            'jobNo'                  => $job_number,
            'jobDate'                => $job_date,
            'reportingEvent'         => $reporting_event,
            'reportingPartyCode'     => $reporting_party_code,
            'reportingLocationCode'  => $reporting_location_code,
            'reportingLocationName'  => $reporting_location_name,
            'authorisedPersonPAN'    => $authorised_person_pan,
            'containerid'            => $container_id,
            'json_filename'          => $jsonfilename,
            'json_path'              => $path,
            'created_datetime'       => date('Y-m-d H:i:s')
        ];

        $this->Manifest_container_model->add_manifest_container_details($params);

        // Redirect
        $this->session->set_flashdata('success', 'SFCN Saved & JSON Generated.');
        redirect('scmtr/sfc');
    }



    public function save_st()
    {
        $this->load->model('Manifest_container_model');

        $sf_id = $this->input->post('sf_id');
        $sf = $this->Manifest_container_model->get_by_id($sf_id);

        if (!$sf) {
            $this->session->set_flashdata('error', 'SF record not found.');
            redirect('scmtr/st');
        }

        $params = array(
            'SenderID' => $sf->SenderID,
            'user_id' => $_SESSION['userid'],
            'messageType' => $this->input->post('msg_type'),
            'portOfReporting' => $sf->portOfReporting,
            'jobNo' => $this->input->post('job_number'),
            'jobDate' => $this->input->post('job_date'),
            'reportingEvent' => 'ST',

            'reportingPartyType' => $sf->reportingPartyType,
            'reportingPartyCode' => $sf->reportingPartyCode,
            'reportingLocationCode' => $sf->reportingLocationCode,
            'reportingLocationName' => $sf->reportingLocationName,
            'authorisedPersonPAN' => $sf->authorisedPersonPAN,

            // ST fields
            'containerid' => $this->input->post('container_id'),
            'eventDate0' => $this->input->post('event_date'),
            'equipmentStatus0' => $this->input->post('equipment_status'),

            'created_at' => date('Y-m-d H:i:s'),
        );

        $this->Manifest_container_model->add_manifest_container_details($params);

        $this->session->set_flashdata('success', 'ST Created Successfully.');
        redirect('scmtr/st');
    }

    public function sfc()
    {
        $data['list'] = $this->Manifest_container_model->get_by_event('SFCN');
        // print_r($data['list']);
        // die;
        $data['_view'] = 'manifest_container_details/index_sfc';

        $this->load->view('layouts/main', $data);
    }

    public function get_sf_details()
    {
        $sf_id = $this->input->post('sf_id');
        // print_r($sf_id);
        // die;
        $details = $this->Manifest_container_model->get_sf_details_minc($sf_id);
        echo json_encode($details);
    }

    public function st()
    {
        $data['list'] = $this->Manifest_container_model->get_by_event('ST');
        $data['_view'] = 'manifest_container_details/index_st';

        $this->load->view('layouts/main', $data);
    }

    public function add_sfc()
    {
        // Fetch SF list
        $data['sf_list'] = $this->Manifest_container_model->get_by_event('SF');

        $userid = $_SESSION['userid'];
        $current_date = date('Y-m-d');

        // Latest job number for this user on today's date
        $job_info = $this->Manifest_container_model->get_latest_job_number($userid, 'SFCN');


        // DEFAULT → start from 1
        $data['job_number'] = 1;

        if (!empty($job_info)) {

            // object
            if (isset($job_info->jobNo)) {
                $data['job_number'] = $job_info->jobNo + 1;
            }

            // array
            elseif (isset($job_info['jobNo'])) {
                $data['job_number'] = $job_info['jobNo'] + 1;
            }

            // array of objects
            elseif (isset($job_info[0]->jobNo)) {
                $data['job_number'] = $job_info[0]->jobNo + 1;
            }
        }

        $data['_view'] = 'manifest_container_details/add_sfc';
        $this->load->view('layouts/main', $data);
    }





    public function add_st()
    {
        // Fetch only SF rows
        $data['sf_list'] = $this->Manifest_container_model->get_by_event('SF');
        $data['_view'] = 'manifest_container_details/add_st';
        $this->load->view('layouts/main', $data);
    }
}
