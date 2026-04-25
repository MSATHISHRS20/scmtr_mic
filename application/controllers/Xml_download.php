<?php

class Xml_download extends CI_Controller
{
    private $log_file;
    private $sftp_timeout = 60;
    private $max_retries = 3;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Export_05_model');
        $this->load->model('Export_07_model');
        $this->load->model('User_model');
        $this->load->model('Manifest_container_model');
        $this->load->model('Cargo_detail_model');
        $this->load->model('Import_09_model'); // Added missing model

        set_include_path(get_include_path() . PATH_SEPARATOR . 'phpseclib');
        include_once(APPPATH . 'third_party/phpseclib/Net/SFTP.php');

        // Initialize logging
        $this->log_file = FCPATH . "uploads/" . USER_FOLDER . "/cron_logs/cron_" . date('Y-m-d') . ".log";
        $this->ensure_directory(dirname($this->log_file));
    }

    private function log_message($message, $type = 'INFO')
    {
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[$timestamp] [$type] $message" . PHP_EOL;
        file_put_contents($this->log_file, $log_entry, FILE_APPEND | LOCK_EX);
        echo $message . "<br>";
        flush();
    }

    private function ensure_directory($path)
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
            $this->log_message("Created directory: $path");
        }
    }

    private function get_sftp_connection()
    {
        $userids = USER_DOWNLOAD_ID;
        $data = $this->User_model->fetch_settings($userids);

        if (!$data) {
            throw new Exception('Could not fetch user settings');
        }

        $hostname = $data['mftp-host-ip'];
        $ftp_username = $data['mftp-username'];
        $ftp_password = $data['mftp-password'];
        $port = isset($data['mftp-port']) ? $data['mftp-port'] : 2222;

        $this->log_message("Connecting to SFTP: $hostname:$port");

        $sftp = new Net_SFTP($hostname, $port);
        $sftp->setTimeout($this->sftp_timeout);

        if (!$sftp->login($ftp_username, $ftp_password)) {
            throw new Exception('SFTP Login Failed');
        }

        $this->log_message("SFTP connection established successfully");
        return $sftp;
    }

    function ack_download()
    {
        $this->log_message('=== ACK Download Process Started ===');

        try {
            $localpath = "uploads/" . USER_FOLDER . "/ACK_json/";
            $this->ensure_directory($localpath);

            $sftp = $this->get_sftp_connection();

            // Check remote directory
            $remote_path = 'live/SCMTR/outbound/';
            $list = $sftp->nlist($remote_path);

            if (!$list) {
                $this->log_message("No files found in remote directory: $remote_path");
                $sftp->disconnect();
                return true;
            }

            $files = array_filter($list, function ($item) {
                return $item !== '.' && $item !== '..' && !empty($item);
            });

            $this->log_message("Found " . count($files) . " ACK files to download");

            $downloaded_count = 0;
            foreach ($files as $filename) {
                $remote_file_path = $remote_path . $filename;
                $local_file_path = $localpath . $filename;

                if ($this->safe_download_file($sftp, $remote_file_path, $local_file_path)) {
                    // Verify file was downloaded successfully before deleting remote
                    if (file_exists($local_file_path) && filesize($local_file_path) > 0) {
                        $sftp->delete($remote_file_path);
                        $downloaded_count++;
                        $this->log_message("Downloaded and deleted: $filename");
                    } else {
                        $this->log_message("ERROR: Local file not created properly: $filename", 'ERROR');
                    }
                } else {
                    $this->log_message("ERROR: Failed to download: $filename", 'ERROR');
                }
            }

            $sftp->disconnect();
            $this->log_message("ACK Download completed. Downloaded $downloaded_count files");

            // Process acknowledgements
            $this->ack_errorcode_updation();
            $this->log_message('=== ACK Download Process Completed ===');
            return true;
        } catch (Exception $e) {
            $this->log_message("ERROR in ack_download: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    private function safe_download_file($sftp, $remote_path, $local_path, $max_retries = 3)
    {
        for ($attempt = 1; $attempt <= $max_retries; $attempt++) {
            try {
                $this->log_message("Download attempt $attempt for: " . basename($remote_path));

                // Get remote file size first
                $remote_size = $sftp->size($remote_path);
                if ($remote_size === false) {
                    $this->log_message("Attempt $attempt: Cannot get remote file size for $remote_path");
                    continue;
                }

                // Download file
                if ($sftp->get($remote_path, $local_path)) {
                    clearstatcache(true, $local_path);

                    if (!file_exists($local_path)) {
                        $this->log_message("Attempt $attempt: Local file not created: $local_path");
                        continue;
                    }

                    $local_size = filesize($local_path);

                    if ($local_size === $remote_size && $local_size > 0) {
                        $this->log_message("Download successful: " . basename($remote_path) . " ($local_size bytes)");
                        return true;
                    } else {
                        $this->log_message("Attempt $attempt: Size mismatch - Remote: $remote_size, Local: $local_size");
                        if (file_exists($local_path)) {
                            unlink($local_path);
                        }
                    }
                } else {
                    $this->log_message("Attempt $attempt: SFTP get operation failed");
                }

                if ($attempt < $max_retries) {
                    sleep(2); // Wait before retry
                }
            } catch (Exception $e) {
                $this->log_message("Attempt $attempt failed: " . $e->getMessage());
            }
        }

        $this->log_message("All download attempts failed for: " . basename($remote_path), 'ERROR');
        return false;
    }

    function ack_errorcode_updation()
    {
        $this->log_message('=== ACK Error Code Processing Started ===');

        $localpath = "uploads/" . USER_FOLDER . "/ACK_json/";
        $oldpath = "uploads/" . USER_FOLDER . "/ACK_json_old/";
        $this->ensure_directory($oldpath);

        if (!is_dir($localpath)) {
            $this->log_message("ACK directory not found: $localpath");
            return;
        }

        $files = array_diff(scandir($localpath), array('.', '..'));

        if (empty($files)) {
            $this->log_message("No ACK files to process");
            return;
        }

        $processed_count = 0;
        $error_count = 0;

        foreach ($files as $filename) {
            try {
                $frompath = $localpath . $filename;
                $topath = $oldpath . $filename;

                if (!file_exists($frompath)) {
                    $this->log_message("File not found: $filename", 'ERROR');
                    continue;
                }

                $filename_array = explode('_', $filename);
                if (count($filename_array) < 5) {
                    $this->log_message("Invalid filename format: $filename", 'ERROR');
                    continue;
                }

                $file_type = $filename_array[2];
                $file_job_number = $filename_array[4];

                $this->log_message("Processing: $filename (Type: $file_type, Job: $file_job_number)");

                if (strpos($filename, "APRVL") !== false) {
                    $this->process_approval_file($file_type, $file_job_number, $frompath, $topath);
                } else {
                    $this->process_ack_file($file_type, $file_job_number, $frompath, $topath);
                }

                $processed_count++;
            } catch (Exception $e) {
                $error_count++;
                $this->log_message("ERROR processing file $filename: " . $e->getMessage(), 'ERROR');
            }
        }

        $this->log_message("ACK processing completed. Processed: $processed_count, Errors: $error_count");
        $this->log_message('=== ACK Error Code Processing Completed ===');
    }

    private function process_approval_file($file_type, $job_number, $frompath, $topath)
    {
        $params = array(
            'approved_date' => date('Y-m-d H:i:s'),
        );

        switch ($file_type) {
            case 'SF':
            case 'SFCN':
                $params = array('sf_approved_date' => date('Y-m-d H:i:s'));
                $result = $this->Manifest_container_model->update_manifest_container_details_job_number($job_number, $params);
                break;

            case 'ASR':
                $params = array('asr_approved_date' => date('Y-m-d H:i:s'));
                $result = $this->Manifest_container_model->update_asr_details_job_number($job_number, $params);
                break;

            case 'DP':
                $params = array('dp_approved_date' => date('Y-m-d H:i:s'));
                $result = $this->Manifest_container_model->update_dp_details_job_number($job_number, $params);
                break;

            default:
                throw new Exception("Unknown file type: $file_type");
        }

        if ($result) {
            $this->move_file($frompath, $topath);
            $this->log_message("Approval processed successfully for $file_type Job: $job_number");
        } else {
            throw new Exception("Database update failed for $file_type Job: $job_number");
        }
    }

    private function process_ack_file($file_type, $job_number, $frompath, $topath)
    {
        $source = $frompath;
        $data = file_get_contents($source);

        if (!$data) {
            throw new Exception("Could not read file content");
        }

        $ack_error_array = array();
        $ack_error_desc = array();

        // Get error codes from DB
        $error_code_array = $this->Manifest_container_model->fetch_ack_error_codes($file_type);

        foreach ($error_code_array as $code) {
            $search_pattern = '"errorCode" : "' . $code['error_code'] . '"';
            if (strpos($data, $search_pattern) !== false) {
                $ack_error_array[] = $code['error_code'];
                $ack_error_desc[] = $code['error_code'] . "=>" . $code['error_msg'];
            }
        }

        $ack_error_array = array_unique($ack_error_array);
        $ack_error_desc = array_unique($ack_error_desc);
        $ack_error_string = implode(",", $ack_error_array);
        $ack_error_desc_string = implode(", ", $ack_error_desc);

        $params = array(
            'ack_error_description' => $ack_error_desc_string,
            'ack_error_code' => $ack_error_string,
            'ack_received_date' => date('Y-m-d H:i:s'),
        );

        switch ($file_type) {
            case 'SF':
            case 'SFCN':
                $params = array(
                    'sf_ack_error_description' => $ack_error_desc_string,
                    'sf_ack_error_code' => $ack_error_string,
                    'sf_ack_received_date' => date('Y-m-d H:i:s'),
                );
                $result = $this->Manifest_container_model->update_manifest_container_details_job_number($job_number, $params);
                break;

            case 'ASR':
                $params = array(
                    'asr_ack_error_description' => $ack_error_desc_string,
                    'asr_ack_error_code' => $ack_error_string,
                    'asr_ack_received_date' => date('Y-m-d H:i:s'),
                );
                $result = $this->Manifest_container_model->update_asr_details_job_number($job_number, $params);
                break;

            case 'DP':
                $params = array(
                    'dp_ack_error_description' => $ack_error_desc_string,
                    'dp_ack_error_code' => $ack_error_string,
                    'dp_ack_received_date' => date('Y-m-d H:i:s'),
                );
                $result = $this->Manifest_container_model->update_dp_details_job_number($job_number, $params);
                break;

            default:
                throw new Exception("Unknown file type: $file_type");
        }

        if ($result) {
            $this->move_file($frompath, $topath);
            $error_count = count($ack_error_array);
            $this->log_message("ACK processed for $file_type Job: $job_number - Found $error_count error(s)");
        } else {
            throw new Exception("Database update failed for $file_type Job: $job_number");
        }
    }

    function fte_upload()
    {
        $this->log_message('=== FTE Upload Process Started ===');

        try {
            $path = FCPATH . "uploads/" . USER_FOLDER . "/signed_json/";
            $oldpath = FCPATH . "uploads/" . USER_FOLDER . "/signed_json_old/";
            $this->ensure_directory($oldpath);

            if (!is_dir($path)) {
                $this->log_message("No signed JSON directory found: $path");
                return false;
            }

            $files = array_diff(scandir($path), array('.', '..'));

            if (empty($files)) {
                $this->log_message("No files to upload");
                return true;
            }

            $sftp = $this->get_sftp_connection();
            $uploaded_count = 0;

            foreach ($files as $filename) {
                try {
                    $frompath = $path . $filename;
                    $topath = $oldpath . $filename;

                    if (!file_exists($frompath)) {
                        $this->log_message("File not found: $filename", 'ERROR');
                        continue;
                    }

                    $source = $frompath;
                    $destination = 'live/SCMTR/inbound/' . $filename;

                    $this->log_message("Uploading: $filename");

                    // Upload file
                    if ($sftp->put($destination, $source, NET_SFTP_LOCAL_FILE)) {
                        $filename_array = explode('_', $filename);
                        $file_type = isset($filename_array[2]) ? $filename_array[2] : '';
                        $file_job_number = isset($filename_array[4]) ? $filename_array[4] : '';

                        $this->update_upload_status($file_type, $file_job_number);
                        $this->move_file($frompath, $topath);
                        $uploaded_count++;

                        $this->log_message("Uploaded successfully: $filename");
                    } else {
                        $this->log_message("ERROR: Failed to upload: $filename", 'ERROR');
                    }
                } catch (Exception $e) {
                    $this->log_message("ERROR uploading file $filename: " . $e->getMessage(), 'ERROR');
                }
            }

            $sftp->disconnect();
            $this->log_message("FTE Upload completed. Uploaded $uploaded_count files");
            $this->log_message('=== FTE Upload Process Completed ===');
            return true;
        } catch (Exception $e) {
            $this->log_message("ERROR in fte_upload: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    private function update_upload_status($file_type, $job_number)
    {
        $today = date('Y-m-d H:i:s');

        switch ($file_type) {
            case 'SF':
            case 'SFCN':
                $params = array(
                    'ftp_status' => 'Uploaded',
                    'sf_upload_date' => $today,
                );
                $this->Manifest_container_model->update_manifest_container_details_job_number($job_number, $params);
                break;

            case 'ASR':
                $params = array(
                    'asr_status' => 'Uploaded',
                    'asr_upload_date' => $today,
                );
                $this->Manifest_container_model->update_asr_details_job_number($job_number, $params);
                break;

            case 'DP':
                $params = array(
                    'dp_status' => 'Uploaded',
                    'dp_uploaded_date' => $today,
                );
                $this->Manifest_container_model->update_dp_details_job_number($job_number, $params);
                break;
        }
    }

    function fte_download()
    {
        $this->log_message('=== FTE Download Process Started ===');
        set_time_limit(0);

        try {
            $localpath = FCPATH . "uploads/" . USER_FOLDER . "/Outbound/";
            $this->ensure_directory($localpath);

            $sftp = $this->get_sftp_connection();

            // Check remote directory
            $remote_path = 'live/outbound/';
            $list = $sftp->nlist($remote_path);

            if (!$list) {
                $this->log_message("No files found in remote directory: $remote_path");
                $sftp->disconnect();
                return true;
            }

            $files = array_filter($list, function ($item) {
                return $item !== '.' && $item !== '..' && !empty($item);
            });

            $this->log_message("Found " . count($files) . " files in FTE outbound");

            $downloaded_count = 0;
            foreach ($files as $filename) {
                $remote_file_path = $remote_path . $filename;
                $local_file_path = $localpath . $filename;

                if ($this->safe_download_file($sftp, $remote_file_path, $local_file_path)) {
                    // Verify file was downloaded successfully before deleting remote
                    if (file_exists($local_file_path) && filesize($local_file_path) > 0) {
                        $sftp->delete($remote_file_path);
                        $downloaded_count++;
                        $this->log_message("Downloaded and deleted: $filename");
                    } else {
                        $this->log_message("ERROR: Local file not created properly: $filename", 'ERROR');
                    }
                } else {
                    $this->log_message("ERROR: Failed to download: $filename", 'ERROR');
                }
            }

            $sftp->disconnect();
            $this->log_message("FTE Download completed. Downloaded $downloaded_count files");

            // Process downloaded files
            if ($downloaded_count > 0) {
                $this->process_downloaded_files();
            } else {
                $this->log_message("No new files to process");
            }

            $this->log_message('=== FTE Download Process Completed ===');
            return true;
        } catch (Exception $e) {
            $this->log_message("ERROR in fte_download: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    private function process_downloaded_files()
    {
        $this->log_message("Starting to process downloaded files...");

        $success = true;

        try {
            // $export5_count = $this->export5_list_of_xml();
            // $this->log_message("Export5 processing completed. Processed: $export5_count files");
        } catch (Exception $e) {
            $this->log_message("ERROR in export5 processing: " . $e->getMessage(), 'ERROR');
            $success = false;
        }

        try {
            $export7_count = $this->export7_list_of_xml();
            $this->log_message("Export7 processing completed. Processed: $export7_count files");
        } catch (Exception $e) {
            $this->log_message("ERROR in export7 processing: " . $e->getMessage(), 'ERROR');
            $success = false;
        }

        try {
            $import9_count = $this->import9_list_of_xml();
            $this->log_message("Import9 processing completed. Processed: $import9_count files");
        } catch (Exception $e) {
            $this->log_message("ERROR in import9 processing: " . $e->getMessage(), 'ERROR');
            $success = false;
        }

        try {
            $import10_count = $this->import10_list_of_xml();
            $this->log_message("Import10 processing completed. Processed: $import10_count files");
        } catch (Exception $e) {
            $this->log_message("ERROR in import10 processing: " . $e->getMessage(), 'ERROR');
            $success = false;
        }

        // Move processed files to archive
        $this->archive_processed_files();

        if ($success) {
            $this->log_message("All file processing completed successfully");
        } else {
            $this->log_message("File processing completed with errors", 'WARNING');
        }

        return $success;
    }

    private function archive_processed_files()
    {
        $localpath = FCPATH . "uploads/" . USER_FOLDER . "/Outbound/";
        $newpath = FCPATH . "uploads/" . USER_FOLDER . "/Outbound_old/";
        $this->ensure_directory($newpath);

        if (!is_dir($localpath)) {
            return;
        }

        $files = array_diff(scandir($localpath), array('.', '..'));
        $moved_count = 0;

        foreach ($files as $filename) {
            $path = $localpath . $filename;
            $to = $newpath . $filename;

            if ($this->move_file($path, $to)) {
                $moved_count++;
            } else {
                $this->log_message("ERROR: Failed to move file: $filename", 'ERROR');
            }
        }

        $this->log_message("Moved $moved_count files to Outbound_old folder");
    }

    function export5_list_of_xml()
    {
        $this->log_message("CHPOE05 processing is temporarily disabled", 'INFO');
        return 0;
        // $dir = FCPATH . "uploads/" . USER_FOLDER . "/Outbound/";

        // if (!is_dir($dir)) {
        //     $this->log_message("Export5 directory not found: $dir", 'ERROR');
        //     return 0;
        // }

        // $files = array_diff(scandir($dir), array('.', '..'));
        // $export_05_array = array();

        // foreach ($files as $file) {
        //     if (strpos($file, "CHPOE05") !== false) {
        //         $export_05_array[] = $file;
        //     }
        // }

        // $export_05_array = array_unique($export_05_array);
        // $this->log_message("Found " . count($export_05_array) . " Export5 files to process");

        // $processed_count = 0;
        // foreach ($export_05_array as $filename) {
        //     $filepath = $dir . $filename;

        //     if (!$this->is_valid_xml($filepath)) {
        //         $this->log_message("Skipping invalid XML file: $filename", 'WARNING');
        //         continue;
        //     }

        //     try {
        //         libxml_use_internal_errors(true);
        //         $xml = simplexml_load_file($filepath);

        //         if ($xml === false) {
        //             $this->log_message("ERROR: Failed to parse XML: $filename", 'ERROR');
        //             continue;
        //         }

        //         // Start database transaction
        //         $this->db->trans_start();

        //         $xml1 = $xml->DocumentHeader;
        //         $xml2 = $xml->shippingbill;
        //         $xml3 = $xml2->sbmaster;
        //         $xml4 = $xml3->sbitem;

        //         $params = array(
        //             'sender_id' => (string)$xml1->SenderId,
        //             'user_id' => USER_DOWNLOAD_ID,
        //             'receiver_id' => (string)$xml1->ReceiverId,
        //             'version_number' => (string)$xml1->VersionNumber,
        //             'test_production_flag' => (string)$xml1->TestProductionFlag,
        //             'msg_id' => (string)$xml1->MessageId,
        //             'control_number' => (string)$xml1->ControlNumber,
        //             'sent_date' => (string)$xml1->SentDate,
        //             'sent_time' => (string)$xml1->SentTime,
        //             'pcs_common_reference_number' => (string)$xml1->PCSCommonRefNumber,
        //             'message_type' => (string)$xml3->MessageType,
        //             'site_id' => (string)$xml3->SiteID,
        //             'sb_no' => (string)$xml3->SBNO,
        //             'sb_date' => (string)$xml3->SBDate,
        //             'nature_of_cargo' => (string)$xml3->NatureOfCargo,
        //             'gross_quantity' => (string)$xml3->GrossQuantity,
        //             'unity_quantity' => (string)$xml3->UnitOfQuantity,
        //             'total_fob_quantity' => (string)$xml3->TotalFOBValue,
        //             'total_no_pkgs' => (string)$xml3->TotalNoofPkgs,
        //             'port_destination' => (string)$xml3->PortOfDestination,
        //             'port_origin' => (string)$xml3->PortOfOrigin,
        //             'iec' => (string)$xml3->IEC,
        //             'exporter_name' => (string)$xml3->ExporterName,
        //             'address1' => (string)$xml3->Address1,
        //             'city' => (string)$xml3->City,
        //             'pincode' => (string)$xml3->PINCode,
        //             'chano' => (string)$xml3->CHANO,
        //             'marks_and_numbers' => (string)$xml3->MarksAndNumbers,
        //             'created_date_time' => date('Y-m-d H:i:s'),
        //         );

        //         $export_05_id = $this->Export_05_model->add_export_05($params);

        //         // Process shipping bill items
        //         $sbitem_count = 0;
        //         foreach ($xml4 as $x4) {
        //             $params1 = array(
        //                 'sbi_msg_type' => (string)$x4->MessageType,
        //                 'sbi_site_id' => (string)$x4->SiteID,
        //                 'sbi_sb_no' => (string)$x4->SBNO,
        //                 'sbi_sb_date' => (string)$x4->SBDate,
        //                 'sbi_invoice_serial_number' => (string)$x4->InvoiceSerialNumber,
        //                 'sbi_item_no' => (string)$x4->ItemNo,
        //                 'sbi_itc' => (string)$x4->ITC,
        //                 'sbi_item_description' => (string)$x4->Itemdescription,
        //                 'sbi_quantity' => (string)$x4->Quantity,
        //                 'sbi_unity_of_measurement' => (string)$x4->UnitofMeasurement,
        //                 'sbi_fob_value' => (string)$x4->FOBValue,
        //             );
        //             $this->Export_05_model->add_sbitem($params1);
        //             $sbitem_count++;
        //         }

        //         $this->db->trans_complete();

        //         if ($this->db->trans_status() === FALSE) {
        //             $this->log_message("ERROR: Database transaction failed for: $filename", 'ERROR');
        //         } else {
        //             $processed_count++;
        //             $this->log_message("Processed Export5 file: $filename (Items: $sbitem_count)");
        //         }

        //     } catch (Exception $e) {
        //         $this->db->trans_rollback();
        //         $this->log_message("ERROR processing Export5 file $filename: " . $e->getMessage(), 'ERROR');
        //     }
        // }

        // return $processed_count;
    }

    function export7_list_of_xml()
    {
        $dir = FCPATH . "uploads/" . USER_FOLDER . "/Outbound/";

        if (!is_dir($dir)) {
            $this->log_message("Export7 directory not found: $dir", 'ERROR');
            return 0;
        }

        $files = array_diff(scandir($dir), array('.', '..'));
        $export_07_array = array();

        foreach ($files as $file) {
            if (strpos($file, "CHPOE07") !== false) {
                $export_07_array[] = $file;
            }
        }

        $export_07_array = array_unique($export_07_array);
        $this->log_message("Found " . count($export_07_array) . " Export7 files to process");

        $processed_count = 0;
        foreach ($export_07_array as $filename) {
            $filepath = $dir . $filename;

            if (!$this->is_valid_xml($filepath)) {
                $this->log_message("Skipping invalid XML file: $filename", 'WARNING');
                continue;
            }

            try {
                libxml_use_internal_errors(true);
                $xml = simplexml_load_file($filepath);

                if ($xml === false) {
                    $this->log_message("ERROR: Failed to parse XML: $filename", 'ERROR');
                    continue;
                }

                $xml1 = $xml->DocumentHeader;
                $xml2 = $xml->Leo;

                $params = array(
                    'sender_id' => (string)$xml1->SenderId,
                    'user_id' => USER_DOWNLOAD_ID,
                    'receiver_id' => (string)$xml1->ReceiverId,
                    'version_number' => (string)$xml1->VersionNumber,
                    'test_production_flag' => (string)$xml1->TestProductionFlag,
                    'msg_id' => (string)$xml1->MessageId,
                    'control_number' => (string)$xml1->ControlNumber,
                    'sent_date' => (string)$xml1->SentDate,
                    'sent_time' => (string)$xml1->SentTime,
                    'pcs_common_ref_number' => (string)$xml1->PCSCommonRefNumber,
                    'msg_type' => (string)$xml2->MessageType,
                    'site_id' => (string)$xml2->SiteID,
                    'sb_no' => (string)$xml2->SBNo,
                    'sb_date' => (string)$xml2->SBDate,
                    'rotation_no' => (string)$xml2->RotationNo,
                    'rotation_date' => (string)$xml2->RotationDate,
                    'leo_date' => (string)$xml2->LEODate,
                    'nature_of_cargo' => (string)$xml2->NatureOfCargo,
                    'gateway_port' => (string)$xml2->GatewayPort,
                    'trans_cd' => (string)$xml2->TransCd,
                    'cin_no' => (string)$xml2->CinNo,
                    'created_datetime' => date('Y-m-d H:i:s'),
                );

                $export_07_id = $this->Export_07_model->add_export_07($params);
                $processed_count++;
                $this->log_message("Processed Export7 file: $filename");
            } catch (Exception $e) {
                $this->log_message("ERROR processing Export7 file $filename: " . $e->getMessage(), 'ERROR');
            }
        }

        return $processed_count;
    }

    function import9_list_of_xml()
    {
        $dir = FCPATH . "uploads/" . USER_FOLDER . "/Outbound/";

        if (!is_dir($dir)) {
            $this->log_message("Import9 directory not found: $dir", 'ERROR');
            return 0;
        }

        $files = array_diff(scandir($dir), array('.', '..'));
        $import_09_array = array();

        foreach ($files as $file) {
            if (strpos($file, "CHPOI09") !== false) {
                $import_09_array[] = $file;
            }
        }

        $import_09_array = array_unique($import_09_array);
        $this->log_message("Found " . count($import_09_array) . " Import9 files to process");

        $processed_count = 0;
        foreach ($import_09_array as $filename) {
            $filepath = $dir . $filename;

            if (!$this->is_valid_xml($filepath)) {
                $this->log_message("Skipping invalid XML file: $filename", 'WARNING');
                continue;
            }

            try {
                libxml_use_internal_errors(true);
                $xml = simplexml_load_file($filepath);

                if ($xml === false) {
                    $this->log_message("ERROR: Failed to parse XML: $filename", 'ERROR');
                    continue;
                }

                // Start database transaction
                $this->db->trans_start();

                $xml1 = $xml->DocumentHeader;
                $xml2 = $xml->manifest->be;
                $containers = $xml2->becont;

                $params = array(
                    'SenderIdQualifier' => (string)$xml1->SenderIdQualifier,
                    'SenderId' => (string)$xml1->SenderId,
                    'ReceiverIdQualifier' => (string)$xml1->ReceiverIdQualifier,
                    'ReceiverId' => (string)$xml1->ReceiverId,
                    'VersionNumber' => (string)$xml1->VersionNumber,
                    'TestProductionFlag' => (string)$xml1->TestProductionFlag,
                    'MessageId' => (string)$xml1->MessageId,
                    'ControlNumber' => (string)$xml1->ControlNumber,
                    'SentDate' => (string)$xml1->SentDate,
                    'SentTime' => (string)$xml1->SentTime,
                    'PCSCommonRefNumber' => (string)$xml1->PCSCommonRefNumber,
                    'MessageType' => (string)$xml2->MessageType,
                    'CustomHouseCode' => (string)$xml2->CustomHouseCode,
                    'IGMNO' => (string)$xml2->IGMNO,
                    'IGMDate' => (string)$xml2->IGMDate,
                    'LineNumber' => (string)$xml2->LineNumber,
                    'SubLineNo' => (string)$xml2->SubLineNo,
                    'BillofEntryNo' => (string)$xml2->BillofEntryNo,
                    'BillofEntryDate' => (string)$xml2->BillofEntryDate,
                    'DocumentType' => (string)$xml2->DocumentType,
                    'IECode' => (string)$xml2->IECode,
                    'ImportersName' => (string)$xml2->ImportersName,
                    'ImportersAddress' => (string)$xml2->ImporterAddressType->ImportersAddress,
                    'ImpoetersCity' => (string)$xml2->ImporterAddressType->ImpoetersCity,
                    'PINCode' => (string)$xml2->PINCode,
                    'CHACode' => (string)$xml2->CHACode,
                    'NatureOfCargo' => (string)$xml2->NatureOfCargo,
                    'GrossWeight' => (string)$xml2->GrossWeight,
                    'UnitofQuantity' => (string)$xml2->UnitofQuantity,
                    'NumberofPackages' => (string)$xml2->NumberofPackages,
                    'CountryofOrigin' => (string)$xml2->CountryofOrigin,
                    'DeclaredAssessableValue' => (string)$xml2->DeclaredAssessableValue,
                    'CIFValueImporterDeclared' => (string)$xml2->CIFValueImporterDeclared,
                    'TotalCustomsDutyImporterCalculated' => (string)$xml2->TotalCustomsDutyImporterCalculated,
                    'HSSIEC' => (string)$xml2->HSSIEC,
                    'HSSImporterName' => (string)$xml2->HSSImporterName,
                    'HSSImporterAddress' => (string)$xml2->HSSImporterAddress,
                    'HSSImporterAddress2' => (string)$xml2->HSSImporterAddress2,
                    'HSSImporterCity' => (string)$xml2->HSSImporterCity,
                    'HSSImporterPIN' => (string)$xml2->HSSImporterPIN,
                    'created_date' => date('Y-m-d H:i:s'),
                );

                $import9_id = $this->Import_09_model->insert_import9($params);

                // Process containers
                $container_count = 0;
                $item_count = 0;

                foreach ($containers as $container) {
                    $params_container = array(
                        'i9_id' => $import9_id,
                        'MessageType' => (string)$container->MessageType,
                        'CustomHouseCode' => (string)$container->CustomHouseCode,
                        'IGMNO' => (string)$container->IGMNO,
                        'IGMDate' => (string)$container->IGMDate,
                        'LineNumber' => (string)$container->LineNumber,
                        'SubLineNo' => (string)$container->SubLineNo,
                        'BillofEntryNo' => (string)$container->BillofEntryNo,
                        'BillofEntryDate' => (string)$container->BillofEntryDate,
                        'DocumentType' => (string)$container->DocumentType,
                        'ContainerNo' => (string)$container->ContainerNo,
                    );

                    $import9_container_id = $this->Import_09_model->insert_import9_container($params_container);
                    $container_count++;

                    // Process container items
                    $container_items = $container->beitems;
                    foreach ($container_items as $container_item) {
                        $params_container_items = array(
                            'i9_ids' => $import9_id,
                            'i9_container_ids' => $import9_container_id,
                            'MessageType' => (string)$container_item->MessageType,
                            'CustomHouseCode' => (string)$container_item->CustomHouseCode,
                            'IGMNO' => (string)$container_item->IGMNO,
                            'IGMDate' => (string)$container_item->IGMDate,
                            'LineNumber' => (string)$container_item->LineNumber,
                            'SubLineNo' => (string)$container_item->SubLineNo,
                            'BillofEntryNo' => (string)$container_item->BillofEntryNo,
                            'BillofEntryDate' => (string)$container_item->BillofEntryDate,
                            'InvoiceNumber' => (string)$container_item->InvoiceNumber,
                            'ItemSrNoInInvoice' => (string)$container_item->ItemSrNoInInvoice,
                            'ItemDescriptionAsDeclared' => (string)$container_item->ItemDescriptionAsDeclared,
                            'HSClassification' => (string)$container_item->HSClassification,
                            'CIFValue' => (string)$container_item->CIFValue,
                            'AssessableValueDeclared' => (string)$container_item->AssessableValueDeclared,
                        );

                        $this->Import_09_model->insert_import9_container_items($params_container_items);
                        $item_count++;
                    }
                }

                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    $this->log_message("ERROR: Database transaction failed for: $filename", 'ERROR');
                } else {
                    $processed_count++;
                    $this->log_message("Processed Import9 file: $filename (Containers: $container_count, Items: $item_count)");
                }
            } catch (Exception $e) {
                $this->db->trans_rollback();
                $this->log_message("ERROR processing Import9 file $filename: " . $e->getMessage(), 'ERROR');
            }
        }

        return $processed_count;
    }

    function import10_list_of_xml()
    {
        $dir = FCPATH . "uploads/" . USER_FOLDER . "/Outbound/";

        if (!is_dir($dir)) {
            $this->log_message("Import10 directory not found: $dir", 'ERROR');
            return 0;
        }

        $files = array_diff(scandir($dir), array('.', '..'));
        $import_10_array = array();

        foreach ($files as $file) {
            if (strpos($file, "CHPOI10") !== false) {
                $import_10_array[] = $file;
            }
        }

        $import_10_array = array_unique($import_10_array);
        $this->log_message("Found " . count($import_10_array) . " Import10 files to process");

        $processed_count = 0;
        foreach ($import_10_array as $filename) {
            $filepath = $dir . $filename;

            if (!$this->is_valid_xml($filepath)) {
                $this->log_message("Skipping invalid XML file: $filename", 'WARNING');
                continue;
            }

            try {
                libxml_use_internal_errors(true);
                $xml = simplexml_load_file($filepath);

                if ($xml === false) {
                    $this->log_message("ERROR: Failed to parse XML: $filename", 'ERROR');
                    continue;
                }

                // Start database transaction
                $this->db->trans_start();

                $xml1 = $xml->DocumentHeader;
                $xml2 = $xml->manifest->ooc;

                $params = array(
                    'SenderIdQualifier' => (string)$xml1->SenderIdQualifier,
                    'SenderId' => (string)$xml1->SenderId,
                    'ReceiverIdQualifier' => (string)$xml1->ReceiverIdQualifier,
                    'ReceiverId' => (string)$xml1->ReceiverId,
                    'VersionNumber' => (string)$xml1->VersionNumber,
                    'TestProductionFlag' => (string)$xml1->TestProductionFlag,
                    'MessageId' => (string)$xml1->MessageId,
                    'ControlNumber' => (string)$xml1->ControlNumber,
                    'SentDate' => (string)$xml1->SentDate,
                    'SentTime' => (string)$xml1->SentTime,
                    'PCSCommonRefNumber' => (string)$xml1->PCSCommonRefNumber,
                    'MessageType' => (string)$xml2->MessageType,
                    'CustomsHouseCode' => (string)$xml2->CustomsHouseCode,
                    'IGMNo' => (string)$xml2->IGMNo,
                    'IGMDate' => (string)$xml2->IGMDate,
                    'LineNumber' => (string)$xml2->LineNumber,
                    'SubLineNo' => (string)$xml2->SubLineNo,
                    'BillOfEntryNo' => (string)$xml2->BillOfEntryNo,
                    'BillOfEntryDate' => (string)$xml2->BillOfEntryDate,
                    'DocumentType' => (string)$xml2->DocumentType,
                    'IECode' => (string)$xml2->IECode,
                    'ImporterName' => (string)$xml2->ImporterName,
                    'ImporterAddress' => (string)$xml2->ImporterAddress,
                    'ImporterCity' => (string)$xml2->ImporterCity,
                    'PINCode' => (string)$xml2->PINCode,
                    'CHACode' => (string)$xml2->CHACode,
                    'OutOfChargeNo' => (string)$xml2->OutOfChargeNo,
                    'OutOfChargeDate' => (string)$xml2->OutOfChargeDate,
                    'OutOfChargeType' => (string)$xml2->OutOfChargeType,
                    'NatureOfCargo' => (string)$xml2->NatureOfCargo,
                    'QuantityOutOfCharged' => (string)$xml2->QuantityOutOfCharged,
                    'UnitOfQuantity' => (string)$xml2->UnitOfQuantity,
                    'NumberOfPackages' => (string)$xml2->NumberOfPackages,
                    'CountryOfOrigin' => (string)$xml2->CountryOfOrigin,
                    'AssessableValueCustomsassessed' => (string)$xml2->AssessableValueCustomsassessed,
                    'CIFValueCustomsAssessed' => (string)$xml2->CIFValueCustomsAssessed,
                    'TotalCustomsDutyPaidAmount' => (string)$xml2->TotalCustomsDutyPaidAmount,
                    'created_date' => date('Y-m-d H:i:s'),
                );

                $import10_id = $this->Import_09_model->insert_import10($params);

                // Process containers
                $container_count = 0;
                $containers = $xml2->ooccont;

                foreach ($containers as $container) {
                    $params_container = array(
                        'import10_ids' => $import10_id,
                        'MessageType' => (string)$container->MessageType,
                        'CustomsHouseCode' => (string)$container->CustomsHouseCode,
                        'IGMNO' => (string)$container->IGMNO,
                        'IGMDate' => (string)$container->IGMDate,
                        'LineNumber' => (string)$container->LineNumber,
                        'SubLineNo' => (string)$container->SubLineNo,
                        'BillOfEntryNo' => (string)$container->BillOfEntryNo,
                        'BillOfEntryDate' => (string)$container->BillOfEntryDate,
                        'ContainerNo' => (string)$container->ContainerNo,
                    );

                    $this->Import_09_model->insert_import10_container($params_container);
                    $container_count++;
                }

                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    $this->log_message("ERROR: Database transaction failed for: $filename", 'ERROR');
                } else {
                    $processed_count++;
                    $this->log_message("Processed Import10 file: $filename (Containers: $container_count)");
                }
            } catch (Exception $e) {
                $this->db->trans_rollback();
                $this->log_message("ERROR processing Import10 file $filename: " . $e->getMessage(), 'ERROR');
            }
        }

        return $processed_count;
    }

    private function is_valid_xml($filepath)
    {
        if (!file_exists($filepath)) {
            return false;
        }

        if (filesize($filepath) == 0) {
            $this->log_message("File is empty: " . basename($filepath), 'WARNING');
            return false;
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_file($filepath);
        $errors = libxml_get_errors();
        libxml_clear_errors();

        if ($xml === false) {
            $error_messages = [];
            foreach ($errors as $error) {
                $error_messages[] = $error->message;
            }
            $this->log_message("XML validation failed for " . basename($filepath) . ": " . implode(", ", $error_messages), 'WARNING');
            return false;
        }

        return true;
    }

    function move_file($path, $to)
    {
        if (file_exists($path)) {
            if (copy($path, $to)) {
                unlink($path);
                return true;
            } else {
                $this->log_message("ERROR: Failed to copy file from $path to $to", 'ERROR');
            }
        } else {
            $this->log_message("ERROR: Source file not found: $path", 'ERROR');
        }
        return false;
    }

    // Cron job status method
    function get_cron_status()
    {
        $log_content = "No log file found";

        if (file_exists($this->log_file)) {
            $log_content = file_get_contents($this->log_file);
        }

        return [
            'log_file' => $this->log_file,
            'log_content' => $log_content,
            'last_modified' => file_exists($this->log_file) ? date('Y-m-d H:i:s', filemtime($this->log_file)) : 'Never'
        ];
    }

    // Manual trigger methods for testing
    function run_ack_download()
    {
        $this->ack_download();
    }

    function run_fte_download()
    {
        $this->fte_download();
    }

    function run_fte_upload()
    {
        $this->fte_upload();
    }

    function run_all()
    {
        $this->log_message('=== MANUAL TRIGGER - ALL PROCESSES STARTED ===');
        $this->ack_download();
        $this->fte_download();
        $this->fte_upload();
        $this->log_message('=== MANUAL TRIGGER - ALL PROCESSES COMPLETED ===');
    }
}
