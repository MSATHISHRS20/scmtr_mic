<?php


class Asr extends CI_Controller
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


    function fetch_shipping_bills()
    {
        $overall_array = array();

        $data = $this->Export_07_model->fetch_shipping_bills_asr();
        foreach ($data as $d) {
            $val = $d['stuffing_shipping_bill_no'];
            $cache_data = explode(",", $val);
            foreach ($cache_data as $cd) {
                array_push($overall_array, $cd);
            }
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

        $data['_view'] = 'asr/form';
        $this->load->view('layouts/main', $data);
    }


    function dynamic_read_content()
    {

        $userid = $_SESSION['userid'];
        $current_date = date('Y-m-d');
        $data['job_number_array'] = $this->Manifest_container_model->get_latest_asr_job_number($userid, $current_date);

        $shipping_bill = $this->input->post('shipbill');
        $overall_data = $this->Export_07_model->fetch_asr_shipbill($shipping_bill);
        //print_r($overall_data);
        //die;
        $data['manifest_container_details'] = $overall_data[0];
        $data['cargo_details'] = $overall_data;
        //   $data['_view'] = 'asr/dynamic_content';
        $data = $this->load->view('asr/dynamic_content', $data);
        //   header('Content-type:application/json');
        echo json_encode($data);
    }


    function dynamic_read_content_edit($id)
    {

        $userid = $_SESSION['userid'];
        $current_date = date('Y-m-d');
        $data['job_number_array'] = $this->Manifest_container_model->get_latest_asr_job_number($userid, $current_date);

        $shipping_bill = $this->input->post('shipbill');
        $overall_data = $this->Export_07_model->fetch_asr_shipbill($shipping_bill);
        $data['manifest_container_details'] = $overall_data[0];
        $data['cargo_details'] = $overall_data;
        $data['asr_data'] = $this->Manifest_container_model->get_asr_details($id);
        //   $data['_view'] = 'asr/dynamic_content';
        $data = $this->load->view('asr/dynamic_content_edit', $data);
        //   header('Content-type:application/json');


        echo json_encode($data);
    }

    function edit($id)
    {
        $userid = $_SESSION['userid'];
        $current_date = date('Y-m-d');
        $data['asr_data'] = $this->Manifest_container_model->get_asr_details($id);
        $data['job_number_array'] = $this->Manifest_container_model->get_latest_asr_job_number($userid, $current_date);
        $data['_view'] = 'asr/edit_forms';
        $this->load->view('layouts/main', $data);
    }


    // function generate_asr_json()
    // {

    //     $shipping_bill = $this->input->post('doc_sb_no');
    //     $data = $this->Export_07_model->fetch_asr_shipbill($shipping_bill);

    //     $second_array = array();

    //     for ($j = 0; $j < count($data); $j++) {

    //         $testdata = $data[$j];

    //         $test_array["cargoSequenceNo"] = $j + 1; // FIXED

    //         $test_array["documentDate"] = $testdata['documentDate'];
    //         $test_array["packUQC"] = $testdata['packUQC'];
    //         $test_array["documentType"] = $testdata['documentType'];
    //         $test_array["shipmentLoadStatus"] = $testdata['shipmentLoadStatus'];
    //         $test_array["packageType"] = $testdata['packageType'];
    //         $test_array["documentSite"] = $testdata['documentSite'];
    //         $test_array["MCINPCIN"] = $testdata['MCINPCIN'];
    //         $test_array["packetsFrom"] = ((int)$testdata['packetsFrom']);
    //         $test_array["messageType"] = "F";
    //         $test_array["documentNo"] = ((int)$testdata['documentNumber']);
    //         $test_array["packetsTo"] = ((int)$testdata['packetsTo']);

    //         $test_array["cargoContainer"] = array(
    //             "0" => array(
    //                 "equipmentSealNumber" => $testdata['equipmentSealNumber0'],
    //                 "eventDate" => $testdata['eventDate0'],
    //                 "equipmentSealType" => $testdata['equipmentSealType0'],
    //                 "equipmentType" => $testdata['equipmentType0'],
    //                 "equipmentLoadStatus" => $testdata['equipmentLoadStatus0'],
    //                 "finalDestinationLocation" => $testdata['finalDestinationLocation0'],
    //                 "equipmentSequenceNo" => $j + 1, // FIXED
    //                 "equipmentStatus" => $testdata['equipment_status'],
    //                 "messageType" => "F",
    //                 "equipmentSize" => $testdata['equipmentSize0'],
    //                 "equipmentID" => $testdata['containerid'],
    //             )
    //         );

    //         $test_array["cargoItnry"] = array(
    //             "0" => array(
    //                 "prtOfCallCdd" => $this->input->post('port_of_call'),
    //                 "prtOfCallSeqNmbr" => ((int)$this->input->post('port_of_call_seq_no')),
    //                 "nxtPrtOfCallCdd" => $this->input->post('nxt_port_of_call'),
    //                 "prtOfCallName" => $this->input->post('port_of_call_name'),
    //                 "nxtPrtOfCallName" => $this->input->post('nxt_port_of_call_name'),
    //                 "modeOfTrnsprt" => $this->input->post('mode_of_transport')
    //             )
    //         );

    //         $second_array[$j] = $test_array;
    //     }

    //     $firstdata = $data[0];

    //     $array = array(
    //         "headerField" => array(
    //             "indicator" => "P",
    //             "time" => "T" . date('H:i'), // NOT CHANGED
    //             "messageID" => "TRCHE02",
    //             "receiverID" => $firstdata['portOfReporting'],
    //             "versionNo" => "ICES1_5", // FIXED
    //             "senderID" => $_SESSION['sender_id'],
    //             "reportingEvent" => "ASR",
    //             "date" => $this->input->post('job_date'),
    //             "sequenceOrControlNumber" => ((int)$this->input->post('port_of_call_seq_no')),
    //         ),

    //         "master" => array(

    //             "declaration" => array(
    //                 "jobDate" => $this->input->post('job_date'),
    //                 "reportingEvent" => $this->input->post('reporting_event'),
    //                 "portOfReporting" => $firstdata['portOfReporting'],
    //                 "messageType" => $this->input->post('msg_type'),
    //                 "jobNo" => ((int)$this->input->post('job_number')),
    //             ),

    //             "location" => array(
    //                 "authorisedPersonPAN" => $firstdata['authorisedPersonPAN'],
    //                 "reportingLocationCode" => $firstdata['reportingLocationCode'],
    //                 "reportingPartyType" => "ATP",
    //                 "reportingLocationName" => $firstdata['reportingLocationName'],
    //                 "reportingPartyCode" => $firstdata['reportingPartyCode'],
    //             ),

    //             "cargoDetails" => $second_array
    //         )
    //     );

    //     $message_type = $this->input->post('msg_type');
    //     $message_id = "TRCHE02";
    //     $reporting_event = $this->input->post('reporting_event');
    //     $sender_id = $_SESSION['sender_id'];
    //     $job_number = $this->input->post('job_number');

    //     $dateformat = date('Ymd') . '_DEC.json';

    //     $jsonfilename = $message_type . "_" . $message_id . "_" . $reporting_event . "_" . $sender_id . "_" . $job_number . "_" . $dateformat;

    //     $session_name = $_SESSION['username'];

    //     $path = "uploads/$session_name/ASR_json/$jsonfilename";

    //     $json = json_encode($array);

    //     file_put_contents($path, $json);

    //     $params = array(
    //         'user_id' => $_SESSION['userid'],
    //         'asr_messageType' => $this->input->post('msg_type'),
    //         'asr_job_no' => $this->input->post('job_number'),
    //         'asr_jobDate' => $this->input->post('job_date'),
    //         'asr_shipbill' => $this->input->post('doc_sb_no'),
    //         'asr_reportingEvent' => $this->input->post('reporting_event'),
    //         'asr_sequenceOrControlNumber' => $this->input->post('port_of_call_seq_no'),
    //         'asr_prtOfCallCdd' => $this->input->post('port_of_call'),
    //         'asr_prtOfCallSeqNmbr' => $this->input->post('port_of_call_seq_no'),
    //         'asr_nxtPrtOfCallCdd' => $this->input->post('nxt_port_of_call'),
    //         'asr_prtOfCallName' => $this->input->post('port_of_call_name'),
    //         'asr_nxtPrtOfCallName' => $this->input->post('nxt_port_of_call_name'),
    //         'asr_modeOfTrnsprt' => $this->input->post('mode_of_transport'),
    //         'asr_path' => $path,
    //         'asr_filename' => $jsonfilename,
    //     );

    //     $asr_register_id = $this->Manifest_container_model->add_asr_report($params);

    //     redirect('scmtr/acr_index');
    // }

    // function generate_asr_json()
    // {
    //     $shipping_bill = $this->input->post('doc_sb_no');
    //     $data = $this->Export_07_model->fetch_asr_shipbill($shipping_bill);

    //     if (empty($data)) {
    //         $this->session->set_flashdata('error', 'No data found');
    //         redirect('scmtr/acr_index');
    //         return;
    //     }

    //     $job_date = str_replace('-', '', $this->input->post('job_date'));

    //     /* COMMON ITINERARY */
    //     $common_itinerary = array(
    //         array(
    //             "prtOfCallSeqNmbr" => (int)$this->input->post('port_of_call_seq_no'),
    //             "prtOfCallCdd"     => $this->input->post('port_of_call'),
    //             "prtOfCallName"    => $this->input->post('port_of_call_name'),
    //             "nxtPrtOfCallCdd"  => $this->input->post('nxt_port_of_call'),
    //             "nxtPrtOfCallName" => $this->input->post('nxt_port_of_call_name'),
    //             "modeOfTrnsprt"    => $this->input->post('mode_of_transport')
    //         )
    //     );

    //     $cargoDetails = array();

    //     /* ================= MULTIPLE CARGO ================= */
    //     foreach ($data as $j => $row) {

    //         $containers = array();

    //         if (!empty($row['container_list'])) {

    //             $container_list = json_decode($row['container_list'], true);

    //             foreach ($container_list as $i => $cont) {
    //                 $containers[] = array(
    //                     "messageType" => "F",
    //                     "equipmentSequenceNo" => $i + 1,
    //                     "equipmentID" => $cont['equipmentID'],
    //                     "equipmentType" => $cont['equipmentType'],
    //                     "equipmentSize" => $cont['equipmentSize'],
    //                     "equipmentLoadStatus" => $cont['equipmentLoadStatus'],
    //                     "finalDestinationLocation" => $cont['finalDestinationLocation'],
    //                     "eventDate" => $this->format_event_date($cont['eventDate']),
    //                     "equipmentSealType" => $cont['equipmentSealType'],
    //                     "equipmentSealNumber" => $cont['equipmentSealNumber'],
    //                     "equipmentStatus" => $cont['equipmentStatus'],
    //                 );
    //             }
    //         } else {

    //             $containers[] = array(
    //                 "messageType" => "F",
    //                 "equipmentSequenceNo" => 1,
    //                 "equipmentID" => $row['containerid'],
    //                 "equipmentType" => $row['equipmentType0'],
    //                 "equipmentSize" => $row['equipmentSize0'],
    //                 "equipmentLoadStatus" => $row['equipmentLoadStatus0'],
    //                 "finalDestinationLocation" => $row['finalDestinationLocation0'],
    //                 "eventDate" => $this->format_event_date($row['eventDate0']),
    //                 "equipmentSealType" => $row['equipmentSealType0'],
    //                 "equipmentSealNumber" => $row['equipmentSealNumber0'],
    //                 "equipmentStatus" => $row['equipment_status'],
    //             );
    //         }

    //         $cargoDetails[] = array(
    //             "messageType"        => "F",
    //             "cargoSequenceNo"    => $j + 1,
    //             "documentType"       => $row['documentType'],
    //             "documentSite"       => $row['documentSite'],
    //             "documentNo"         => (int)$row['documentNumber'],
    //             "documentDate"       => str_replace('-', '', $row['documentDate']),
    //             "shipmentLoadStatus" => $row['shipmentLoadStatus'],
    //             "packageType"        => $row['packageType'],
    //             "quantity"           => (int)$row['packetsTo'],
    //             "MCINPCIN"           => $row['MCINPCIN'],
    //             "cargoContainer"     => $containers
    //         );
    //     }

    //     /* ✅ ADD cargoItnry AT LAST */
    //     $cargoDetails[] = array(
    //         "cargoItnry" => $common_itinerary
    //     );

    //     $first = $data[0];

    //     /* ================= FINAL JSON ================= */
    //     $array = array(
    //         "headerField" => array(
    //             "indicator" => "P",
    //             "messageID" => "TRCHE02",
    //             "sequenceOrControlNumber" => (int)$this->input->post('port_of_call_seq_no'),
    //             "date" => $job_date,
    //             "time" => "T" . date('H:i'),
    //             "reportingEvent" => "ASR",
    //             "senderID" => $_SESSION['sender_id'],
    //             "receiverID" => $first['portOfReporting'],
    //             "versionNo" => "1.0"
    //         ),

    //         "master" => array(
    //             "declaration" => array(
    //                 "messageType" => "F",
    //                 "portOfReporting" => $first['portOfReporting'],
    //                 "jobNo" => (int)$this->input->post('job_number'),
    //                 "jobDate" => $job_date,
    //                 "reportingEvent" => "ASR"
    //             ),

    //             "location" => array(
    //                 "reportingPartyType" => "ATP",
    //                 "reportingPartyCode" => $first['reportingPartyCode'],
    //                 "reportingLocationCode" => $first['reportingLocationCode'],
    //                 "reportingLocationName" => trim($first['reportingLocationName']),
    //                 "authorisedPersonPAN" => $first['authorisedPersonPAN']
    //             ),

    //             "cargoDetails" => $cargoDetails
    //         )
    //     );
    // }
    function generate_asr_json()
    {
        $shipping_bill = $this->input->post('doc_sb_no');
        $data = $this->Export_07_model->fetch_asr_shipbill($shipping_bill);

        if (empty($data)) {
            $this->session->set_flashdata('error', 'No data found');
            redirect('scmtr/acr_index');
            return;
        }

        $seq_no   = $this->input->post('port_of_call_seq_no') ?: 1;
        $job_date = str_replace('-', '', $this->input->post('job_date'));

        $first = $data[0];

        /* ================= DETECT MULTIPLE SB ================= */
        $sb_numbers = explode(',', $first['stuffing_shipping_bill_no']);
        $is_multiple_sb = count($sb_numbers) > 1;

        /* ================= MERGE CONTAINERS + SUM ================= */
        $containers = array();
        $total_quantity = 0;

        foreach ($data as $i => $row) {

            /* ================= QUANTITY LOGIC ================= */
            if ($is_multiple_sb) {
                // ✅ Multiple SB in single container → use cargo quantity
                $total_quantity = (int)$row['quantity'];
            } else {
                // ✅ Normal case
                $total_quantity += (int)$row['equipmentQuantity0'];
            }

            /* ================= CONTAINER ================= */
            $containers[] = array(
                "messageType"              => "F",
                "equipmentSequenceNo"      => $i + 1,
                "equipmentID"              => $row['containerid'],
                "equipmentType"            => $row['equipmentType0'],
                "equipmentSize"            => $row['equipmentSize0'],
                "equipmentLoadStatus"      => $row['equipmentLoadStatus0'],
                "finalDestinationLocation" => $row['finalDestinationLocation0'],
                "eventDate"                => $this->format_event_date($row['eventDate0']),
                "equipmentSealType"        => $row['equipmentSealType0'],
                "equipmentSealNumber"      => $row['equipmentSealNumber0'],
                "equipmentStatus"          => $row['equipment_status']
            );
        }

        /* ================= DEBUG PRINT ================= */
        // echo "<pre>";
        // print_r([
        //     'raw_data' => $data,
        //     'stuffing_shipping_bill_no' => $first['stuffing_shipping_bill_no'],
        //     'split_shipping_bills' => $sb_numbers,
        //     'is_multiple_sb' => $is_multiple_sb,
        //     'selected_quantity_source' => $is_multiple_sb ? 'cargo_quantity' : 'equipmentQuantity0',
        //     'row_quantity' => $row['quantity'],
        //     'equipment_quantity' => $row['equipmentQuantity0'],
        //     'final_total_quantity' => $total_quantity,
        //     'containers' => $containers
        // ]);
        // exit;

        /* ================= DOCUMENT DATE FIX ================= */
        $documentDate = date('Ymd', strtotime($first['documentDate']));

        /* ================= SINGLE CARGO ================= */
        $cargo = array(
            "messageType"        => "F",
            "cargoSequenceNo"    => 1,
            "documentType"       => $first['documentType'],
            "documentSite"       => $first['documentSite'],
            "documentNo"         => (int)$first['documentNumber'],
            "documentDate"       => $documentDate,
            "shipmentLoadStatus" => $first['shipmentLoadStatus'],
            "packageType"        => $first['packageType'],
            "quantity"           => $total_quantity,
            "MCINPCIN"           => $first['MCINPCIN'],
            "cargoContainer"     => $containers,

            "cargoItnry" => array(
                array(
                    "prtOfCallSeqNmbr" => (int)$seq_no,
                    "prtOfCallCdd"     => $this->input->post('port_of_call'),
                    "prtOfCallName"    => $this->input->post('port_of_call_name'),
                    "nxtPrtOfCallCdd"  => $this->input->post('nxt_port_of_call'),
                    "nxtPrtOfCallName" => $this->input->post('nxt_port_of_call_name'),
                    "modeOfTrnsprt"    => $this->input->post('mode_of_transport')
                )
            )
        );

        $cargoDetails = array($cargo);

        /* ================= FINAL JSON ================= */
        $array = array(
            "headerField" => array(
                "indicator"               => "P",
                "messageID"               => "TRCHE02",
                "sequenceOrControlNumber" => (int)$seq_no,
                "date"                    => $job_date,
                "time"                    => "T" . date('H:i'),
                "reportingEvent"          => "ASR",
                "senderID"                => $_SESSION['sender_id'],
                "receiverID"              => $first['portOfReporting'],
                "versionNo"               => "1.0"
            ),

            "master" => array(
                "declaration" => array(
                    "messageType"     => $this->input->post('msg_type'),
                    "portOfReporting" => $first['portOfReporting'],
                    "jobNo"           => (int)$this->input->post('job_number'),
                    "jobDate"         => $job_date,
                    "reportingEvent"  => $this->input->post('reporting_event')
                ),

                "location" => array(
                    "reportingPartyType"     => "ATP",
                    "reportingPartyCode"     => $first['reportingPartyCode'],
                    "reportingLocationCode"  => $first['reportingLocationCode'],
                    "reportingLocationName"  => trim($first['reportingLocationName']),
                    "authorisedPersonPAN"    => $first['authorisedPersonPAN']
                ),

                "cargoDetails" => $cargoDetails
            )
        );

        /* ================= FILE SAVE ================= */
        $message_type    = $this->input->post('msg_type');
        $message_id      = "TRCHE02";
        $reporting_event = $this->input->post('reporting_event');
        $sender_id       = $_SESSION['sender_id'];
        $job_number      = $this->input->post('job_number');

        $dateformat   = date('Ymd') . '_DEC.json';
        $jsonfilename = $message_type . "_" . $message_id . "_" . $reporting_event . "_" . $sender_id . "_" . $job_number . "_" . $dateformat;

        $folder = "uploads/" . $_SESSION['username'] . "/ASR_json/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $path = $folder . $jsonfilename;

        if (file_put_contents($path, json_encode($array, JSON_PRETTY_PRINT))) {

            $params = array(
                'user_id'                        => $_SESSION['userid'],
                'asr_messageType'                => $message_type,
                'asr_job_no'                     => $job_number,
                'asr_jobDate'                    => $job_date,
                'asr_shipbill'                   => $shipping_bill,
                'asr_reportingEvent'             => $reporting_event,
                'asr_sequenceOrControlNumber'    => $seq_no,
                'asr_prtOfCallCdd'               => $this->input->post('port_of_call'),
                'asr_prtOfCallSeqNmbr'           => $seq_no,
                'asr_nxtPrtOfCallCdd'            => $this->input->post('nxt_port_of_call'),
                'asr_prtOfCallName'              => $this->input->post('port_of_call_name'),
                'asr_nxtPrtOfCallName'           => $this->input->post('nxt_port_of_call_name'),
                'asr_modeOfTrnsprt'              => $this->input->post('mode_of_transport'),
                'asr_path'                       => $path,
                'asr_filename'                   => $jsonfilename,
            );

            $this->Manifest_container_model->add_asr_report($params);

            $this->session->set_flashdata('success', 'ASR JSON generated successfully');
        } else {
            $this->session->set_flashdata('error', 'File generation failed');
        }

        redirect('scmtr/acr_index');
    }


    /* ================= EVENT DATE FORMAT ================= */
    private function format_event_date($raw)
    {
        $normalised = str_replace('T', ' ', trim($raw));
        $parts = explode(' ', $normalised);

        $date_part = isset($parts[0]) ? str_replace('-', '', $parts[0]) : '';
        $time_part = isset($parts[1]) ? substr($parts[1], 0, 5) : '';

        if ($date_part && $time_part) {
            return $date_part . 'T' . $time_part;
        }

        return str_replace('-', '', $raw);
    }

    function edit_generate_asr_json()
    {
        $shipping_bill = $this->input->post('doc_sb_no');
        $data = $this->Export_07_model->fetch_asr_shipbill($shipping_bill);

        if (empty($data)) {
            $this->session->set_flashdata('error', 'No data found');
            redirect('scmtr/acr_index');
            return;
        }

        $seq_no   = $this->input->post('port_of_call_seq_no') ?: 1;
        $job_date = str_replace('-', '', $this->input->post('job_date'));

        $first = $data[0];

        /* ================= DETECT MULTIPLE SB ================= */
        $sb_numbers = explode(',', $first['stuffing_shipping_bill_no']);
        $is_multiple_sb = count($sb_numbers) > 1;

        /* ================= MERGE CONTAINERS + SUM ================= */
        $containers = array();
        $total_quantity = 0;

        foreach ($data as $i => $row) {

            /* ================= QUANTITY LOGIC ================= */
            if ($is_multiple_sb) {
                $total_quantity = (int)$row['quantity'];
            } else {
                $total_quantity += (int)$row['equipmentQuantity0'];
            }

            /* ================= CONTAINER ================= */
            $containers[] = array(
                "messageType"              => "F",
                "equipmentSequenceNo"      => $i + 1,
                "equipmentID"              => $row['containerid'],
                "equipmentType"            => $row['equipmentType0'],
                "equipmentSize"            => $row['equipmentSize0'],
                "equipmentLoadStatus"      => $row['equipmentLoadStatus0'],
                "finalDestinationLocation" => $row['finalDestinationLocation0'],
                "eventDate"                => $this->format_event_date($row['eventDate0']),
                "equipmentSealType"        => $row['equipmentSealType0'],
                "equipmentSealNumber"      => $row['equipmentSealNumber0'],
                "equipmentStatus"          => $row['equipment_status']
            );
        }

        /* ================= DOCUMENT DATE ================= */
        $documentDate = date('Ymd', strtotime($first['documentDate']));

        /* ================= SINGLE CARGO ================= */
        $cargo = array(
            "messageType"        => "F",
            "cargoSequenceNo"    => 1,
            "documentType"       => $first['documentType'],
            "documentSite"       => $first['documentSite'],
            "documentNo"         => (int)$first['documentNumber'],
            "documentDate"       => $documentDate,
            "shipmentLoadStatus" => $first['shipmentLoadStatus'],
            "packageType"        => $first['packageType'],
            "quantity"           => $total_quantity,
            "MCINPCIN"           => $first['MCINPCIN'],
            "cargoContainer"     => $containers,

            "cargoItnry" => array(
                array(
                    "prtOfCallSeqNmbr" => (int)$seq_no,
                    "prtOfCallCdd"     => $this->input->post('port_of_call'),
                    "prtOfCallName"    => $this->input->post('port_of_call_name'),
                    "nxtPrtOfCallCdd"  => $this->input->post('nxt_port_of_call'),
                    "nxtPrtOfCallName" => $this->input->post('nxt_port_of_call_name'),
                    "modeOfTrnsprt"    => $this->input->post('mode_of_transport')
                )
            )
        );

        $cargoDetails = array($cargo);

        /* ================= FINAL JSON ================= */
        $array = array(
            "headerField" => array(
                "indicator"               => "P",
                "messageID"               => "TRCHE02",
                "sequenceOrControlNumber" => (int)$seq_no,
                "date"                    => $job_date,
                "time"                    => "T" . date('H:i'),
                "reportingEvent"          => "ASR",
                "senderID"                => $_SESSION['sender_id'],
                "receiverID"              => $first['portOfReporting'],
                "versionNo"               => "1.0"
            ),

            "master" => array(
                "declaration" => array(
                    "messageType"     => $this->input->post('msg_type'),
                    "portOfReporting" => $first['portOfReporting'],
                    "jobNo"           => (int)$this->input->post('job_number'),
                    "jobDate"         => $job_date,
                    "reportingEvent"  => $this->input->post('reporting_event')
                ),

                "location" => array(
                    "reportingPartyType"     => "ATP",
                    "reportingPartyCode"     => $first['reportingPartyCode'],
                    "reportingLocationCode"  => $first['reportingLocationCode'],
                    "reportingLocationName"  => trim($first['reportingLocationName']),
                    "authorisedPersonPAN"    => $first['authorisedPersonPAN']
                ),

                "cargoDetails" => $cargoDetails
            )
        );

        /* ================= FILE SAVE ================= */
        $message_type    = $this->input->post('msg_type');
        $message_id      = "TRCHE02";
        $reporting_event = $this->input->post('reporting_event');
        $sender_id       = $_SESSION['sender_id'];
        $job_number      = $this->input->post('job_number');

        $dateformat   = date('Ymd') . '_DEC.json';
        $jsonfilename = $message_type . "_" . $message_id . "_" . $reporting_event . "_" . $sender_id . "_" . $job_number . "_" . $dateformat;

        $folder = "uploads/" . $_SESSION['username'] . "/ASR_json/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $path = $folder . $jsonfilename;

        if (file_put_contents($path, json_encode($array, JSON_PRETTY_PRINT))) {

            /* ================= UPDATE DB ================= */
            $params = array(
                'user_id'                        => $_SESSION['userid'],
                'asr_messageType'                => $message_type,
                'asr_job_no'                     => $job_number,
                'asr_jobDate'                    => $job_date,
                'asr_shipbill'                   => $shipping_bill,
                'asr_reportingEvent'             => $reporting_event,
                'asr_sequenceOrControlNumber'    => $seq_no,
                'asr_prtOfCallCdd'               => $this->input->post('port_of_call'),
                'asr_prtOfCallSeqNmbr'           => $seq_no,
                'asr_nxtPrtOfCallCdd'            => $this->input->post('nxt_port_of_call'),
                'asr_prtOfCallName'              => $this->input->post('port_of_call_name'),
                'asr_nxtPrtOfCallName'           => $this->input->post('nxt_port_of_call_name'),
                'asr_modeOfTrnsprt'              => $this->input->post('mode_of_transport'),
                'asr_path'                       => $path,
                'asr_filename'                   => $jsonfilename
            );

            $id = $this->input->post('asr_id');
            $this->Manifest_container_model->update_asr_details($id, $params);

            $this->session->set_flashdata('success', 'ASR JSON updated successfully');
        } else {
            $this->session->set_flashdata('error', 'File update failed');
        }

        redirect('scmtr/acr_index');
    }



    // function acr_indexlist()
    // {

    //     $fetch_data = $this->Manifest_container_model->make_datatables_asr();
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

    //         $downloadid = $row->asr_id;
    //         $si = $si + 1;
    //         $sub_array = array();
    //         $edit_url = base_url('asr/edit/') . $row->asr_id;
    //         $sub_array[] = $si;
    //         // ✅ ACK BUTTON FIRST
    //                            if (empty($row->icegate_unique_id)) {
    //                                $ackBtn = '<button class="btn btn-info btn-xs" disabled>Get ACK</button>';
    //                            } else {
    //                                $ackBtn = '<button onclick="getAck(' . $row->asr_id . ', \'' . $row->icegate_unique_id . '\')" 
    //                                class="btn btn-info btn-xs">Get ACK</button>';
    //                            }

    //                            // ✅ FULL ACTION COLUMN
    //                            $sub_array[] = '
    //                            <a href="' . $edit_url . '" class="btn btn-info btn-xs">
    //                            <span class="fa fa-pencil"></span> Edit</a>

    //                            <a href="#" onclick="downloadjson(' . $downloadid . ')" class="btn btn-success btn-xs">
    //                            <span class="fa fa-download"></span> Download JSON</a>

    //                            <a href="#" onclick="downloadackjson(' . $downloadid . ')" class="btn btn-primary btn-xs">
    //                            <span class="fa fa-download"></span> Download ACK JSON</a>

    //                            <a href="#" onclick="session_id_upload(' . $downloadid . ')" 
    //                            data-toggle="modal" data-target="#modal-default" 
    //                            class="btn btn-warning btn-xs">
    //                            <span class="fa fa-upload"></span> Upload JSON to FTP</a>

    //                            <button onclick="openIcegateModal(' . $downloadid . ')" 
    //                            class="btn btn-danger btn-xs">
    //                            Submit ICEGATE</button>

    //                            ' . $ackBtn . '
    //                            ';
    //         $sub_array[] = $row->asr_messageType;
    //         $sub_array[] = $row->asr_job_no;
    //         $sub_array[] = $row->asr_jobDate;
    //         $sub_array[] = $row->asr_shipbill;
    //         $sub_array[] = $row->asr_status;
    //         $sub_array[] = $row->asr_upload_date;
    //         $sub_array[] = $row->asr_ack_received_date;
    //         $sub_array[] = $row->asr_approved_date;
    //         $sub_array[] = $row->asr_ack_error_description;
    //         // $sub_array[] = $created;
    //         $data[] = $sub_array;
    //     }
    //     $output = array(
    //         "draw"                    =>     intval($_POST["draw"]),
    //         "recordsTotal"          =>      $this->Manifest_container_model->get_all_data_asr(),
    //         "recordsFiltered"     =>     $this->Manifest_container_model->get_filtered_data_asr(),
    //         "data"                    =>     $data
    //     );
    //     echo json_encode($output);
    // }

    public function acr_indexlist()
    {
        $fetch_data = $this->Manifest_container_model->make_datatables_asr();
        $data       = array();
        $si         = 0;

        foreach ($fetch_data as $row) {

            $downloadid = $row->asr_id;
            $si++;

            $sub_array = array();
            $edit_url  = base_url('asr/edit/') . $row->asr_id;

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

            <button onclick="openIcegateModal(' . $downloadid . ', \'' . $row->asr_job_no . '\', \'' . $row->asr_reportingEvent . '\')"
                class="btn btn-danger btn-xs">
                <span class="fa fa-upload"></span> Submit ICEGATE
            </button>

            ' . $ackBtn . '
        ';

            // 3. Other Columns
            $sub_array[] = $row->asr_messageType;
            $sub_array[] = $row->asr_job_no;
            $sub_array[] = $row->asr_jobDate;
            $sub_array[] = $row->asr_shipbill;
            $sub_array[] = $row->asr_status;
            $sub_array[] = $row->asr_upload_date;
            $sub_array[] = $row->asr_ack_received_date;
            $sub_array[] = $row->asr_approved_date;
            $sub_array[] = $row->asr_ack_error_description;

            $data[] = $sub_array;
        }

        $output = array(
            "draw"            => intval($_POST["draw"]),
            "recordsTotal"    => $this->Manifest_container_model->get_all_data_asr(),
            "recordsFiltered" => $this->Manifest_container_model->get_filtered_data_asr(),
            "data"            => $data
        );

        echo json_encode($output);
    }



    function fetch_download_json()
    {
        $stuf_id = $this->input->post('myid');
        $data = $this->Manifest_container_model->fetch_asr_download_json_url($stuf_id);

        echo $data['asr_path'];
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

        $asr_id = $this->input->post('asr_id');

        $params = array(
            'asr_status' => 'Uploaded',
        );

        $data = $this->Manifest_container_model->update_asr_details($asr_id, $params);

        echo 'success';
    }
}
