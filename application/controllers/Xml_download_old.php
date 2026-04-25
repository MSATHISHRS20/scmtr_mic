<?php


class Xml_download extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Export_05_model');
        $this->load->model('Export_07_model');
        $this->load->model('User_model');
        $this->load->model('Manifest_container_model');
        $this->load->model('Cargo_detail_model');
        set_include_path(get_include_path() . PATH_SEPARATOR . 'phpseclib');
        include_once(APPPATH.'third_party/phpseclib/Net/SFTP.php');
    } 
 

    function ack_download(){
        echo 'started...';                  
          
        $localpath="uploads/".USER_FOLDER."/ACK_json/";
         $userids=  USER_DOWNLOAD_ID;
          
          $data=$this->User_model->fetch_settings($userids);
          $hostname=$data['mftp-host-ip'];
          $ftp_username=$data['mftp-username'];
          $ftp_password=$data['mftp-password'];
          
          $sftp = new Net_SFTP($hostname,2222); 
            if (!$sftp->login($ftp_username, $ftp_password)) {
                exit('Login Failed');
            } 
            $list= $sftp->nlist('live/SCMTR/outbound/');

          $d=0;
          $mycount=count($list);
          echo $mycount;
          while($d < $mycount) {

             $l= $list[$d];
             $filename=$l;
             
            $remote_file_path='live/SCMTR/outbound/'.$l;
            $localfile=$localpath.$l;

            $sftp->get('live/SCMTR/outbound/'.$l, $localpath.$filename);

            $remote_size=$sftp->size($remote_file_path);
            $local_size=filesize($localfile);
            if($remote_size==$local_size){
                $sftp->delete('live/SCMTR/outbound/'.$l);
                $d=$d+1;
            }else{
                echo 'looped second time';
                unlink($localfile);
                $d=$d+0;
            }
            echo $filename."---".$remote_size." ---".$local_size."<br>";

          }

          echo "ACK/APRL  Download completed Successfully<br>";
            
          $this->ack_errorcode_updation();
    }

    function ack_errorcode_updation(){
        $localpath="uploads/".USER_FOLDER."/ACK_json/";
        $files = array_diff(scandir(FCPATH .$localpath), array('.', '..'));  
         
        foreach($files as $filename){
            // echo ($filename."<br>");
             $frompath=$localpath.$filename;
             $topath = "uploads/".USER_FOLDER."/ACK_json_old/".$filename;
             $filename_array=(explode('_',$filename));
             $file_type= $filename_array[2];
             $file_job_number=$filename_array[4];
             echo $file_type."----".$file_job_number."<br>";
             

             if(strpos($filename, "APRVL") !== false){
                  if($file_type=="SF"){
                        $params=array( 
                            'sf_approved_date' => date('Y-m-d H:i:s'),
                        );
                    
                        $data = $this->Manifest_container_model->update_manifest_container_details_job_number($file_job_number,$params);

                        $this->move_file($frompath,$topath);
                  }elseif($file_type=="ASR"){
                        $params=array( 
                            'asr_approved_date' => date('Y-m-d H:i:s'),
                        );
                    
                        $data = $this->Manifest_container_model->update_asr_details_job_number($file_job_number,$params);

                        $this->move_file($frompath,$topath);
                  }elseif($file_type=="DP"){
                        $params=array( 
                            'dp_approved_date' => date('Y-m-d H:i:s'),
                        );
                    
                        $data = $this->Manifest_container_model->update_dp_details_job_number($file_job_number,$params);

                        $this->move_file($frompath,$topath);
                    }else{
                        echo 'something went wrong...';
                    }
             }else{

                   $source=$localpath.$filename;
                    $data = file_get_contents($source);
            
                  if($file_type=="SF"){

                    $ack_error_array=array();
                    $ack_error_desc=array();
                     //to get error codes from DB..
                    $error_code_array=$this->Manifest_container_model->fetch_ack_error_codes("SF");
                    foreach($error_code_array as $code){
                        // "errorCode" : "B99",
                        $mycode='"errorCode" : '.'"'.$code['error_code'].'",';
                        // echo $mycode."<br>";
                        if(strpos($data, $mycode) !== false){
                            array_push($ack_error_array,$code['error_code']);
                            array_push($ack_error_desc,"<br>".$code['error_code']."=>".$code['error_msg']);
                        }
                    }
                    $ack_error_array=array_unique($ack_error_array);
                    $ack_error_desc=array_unique($ack_error_desc);
                    $ack_error_string=implode(",",$ack_error_array);
                    $ack_error_desc_string=implode(",",$ack_error_desc);

                    $params=array(
                        'sf_ack_error_description' => $ack_error_desc_string,
                        'sf_ack_error_code' => $ack_error_string,
                        'sf_ack_received_date' => date('Y-m-d H:i:s'),
                    );
                
                    $data = $this->Manifest_container_model->update_manifest_container_details_job_number($file_job_number,$params);

                    $this->move_file($frompath,$topath);
                }elseif($file_type=="ASR"){

                    $ack_error_array=array();
                    $ack_error_desc=array();
                    $error_code_array=$this->Manifest_container_model->fetch_ack_error_codes("ASR");
                    foreach($error_code_array as $code){
                        // "errorCode" : "B99",
                        $mycode='"errorCode" : '.'"'.$code['error_code'].'",';
                        // echo $mycode."<br>";
                        if(strpos($data, $mycode) !== false){
                            array_push($ack_error_array,$code['error_code']);
                            array_push($ack_error_desc,$code['error_msg']);
                        }
                    }
                    $ack_error_array=array_unique($ack_error_array);
                    $ack_error_desc=array_unique($ack_error_desc);
                    $ack_error_string=implode(",",$ack_error_array);
                    $ack_error_desc_string=implode(",",$ack_error_desc);

                    $params=array(
                        'asr_ack_error_description' => $ack_error_desc_string,
                        'asr_ack_error_code' => $ack_error_string,
                        'asr_ack_received_date' => date('Y-m-d H:i:s'),
                    );
                
                    $data = $this->Manifest_container_model->update_asr_details_job_number($file_job_number,$params);

                    $this->move_file($frompath,$topath);
                }elseif($file_type=="DP"){
                    $ack_error_array=array();
                    $ack_error_desc=array();
                    $error_code_array=$this->Manifest_container_model->fetch_ack_error_codes("DP");
                    foreach($error_code_array as $code){
                        // "errorCode" : "B99",
                        $mycode='"errorCode" : '.'"'.$code['error_code'].'",';
                        // echo $mycode."<br>";
                        if(strpos($data, $mycode) !== false){
                            array_push($ack_error_array,$code['error_code']);
                            array_push($ack_error_desc,$code['error_msg']);
                        }
                    }
                    $ack_error_array=array_unique($ack_error_array);
                    $ack_error_desc=array_unique($ack_error_desc);
                    $ack_error_string=implode(",",$ack_error_array);
                    $ack_error_desc_string=implode(",",$ack_error_desc);

 
                    $params=array(
                        'dp_ack_error_description' => $ack_error_desc_string,
                        'dp_ack_error_code' => $ack_error_string,
                        'dp_ack_received_date' => date('Y-m-d H:i:s'),
                    );
                
                    $data = $this->Manifest_container_model->update_dp_details_job_number($file_job_number,$params);

                    $this->move_file($frompath,$topath);
                }else{
                    echo 'something went wrong...';
                }
          }  


                 



        }
        // $filename="F_CUCHE01_SF_INMAA1SLP1_100_20210724_ACKSigned.json";
       
 
    }

 
 
    

     
    function fte_upload(){


              $userids=  USER_DOWNLOAD_ID;
          
              $data=$this->User_model->fetch_settings($userids);
              $hostname=$data['mftp-host-ip'];
              $ftp_username=$data['mftp-username'];
              $ftp_password=$data['mftp-password'];


          
              $sftp = new Net_SFTP($hostname,2222);
                if (!$sftp->login($ftp_username, $ftp_password)) {
                    exit('Login Failed');
                }
               
            $path="uploads/".USER_FOLDER."/signed_json/";  
            $files = array_diff(scandir(FCPATH .$path), array('.', '..'));     
         
             foreach($files as $filename){
                // echo $filename."<br>"; 
                $frompath=$path.$filename;
                $topath="uploads/".USER_FOLDER."/signed_json_old/".$filename; 
                $source=$path.$filename;
                $destination = 'live/SCMTR/inbound/'.$filename;
                 $data = file_get_contents($source);
                 $sftp->put($destination, $data,NET_SFTP_LOCAL_FILE | NET_SFTP_RESUME);
                 $filename_array=(explode('_',$filename));
                 $file_type= $filename_array[2];
                 $file_job_number=$filename_array[4];


                 if($file_type=="SF"){
                    $params=array(
                    'ftp_status' => 'Uploaded',
                    'sf_upload_date' => date('Y-m-d'),
                    );
                
                    $data = $this->Manifest_container_model->update_manifest_container_details_job_number($file_job_number,$params);

                    $this->move_file($frompath,$topath);
                 }elseif($file_type=="ASR"){
                    $params=array(
                    'asr_status' => 'Uploaded',
                    'asr_upload_date' => date('Y-m-d'),
                    );
                
                    $data = $this->Manifest_container_model->update_asr_details_job_number($file_job_number,$params);

                    $this->move_file($frompath,$topath);
                }elseif($file_type=="DP"){
                    $params=array(
                    'dp_status' => 'Uploaded',
                    'dp_uploaded_date' => date('Y-m-d'),
                    );
                
                    $data = $this->Manifest_container_model->update_dp_details_job_number($file_job_number,$params);

                    $this->move_file($frompath,$topath);
                }

                
                
             }    
 
                echo 'success'; 
       
    }
    
    

    
    function move_file($path,$to){
       if(copy($path, $to)){
          unlink($path);
          return true;
       } else {
         return false;
       }
    }

    /* function fte_download(){
        
          
          echo 'started...';                    
          
                 
         
            $userids=  USER_DOWNLOAD_ID;
          
          $data=$this->User_model->fetch_settings($userids);
          $hostname=$data['mftp-host-ip'];
          $ftp_username=$data['mftp-username'];
          $ftp_password=$data['mftp-password'];
          
          $sftp = new Net_SFTP($hostname,2222);
          try{
            if (!$sftp->login($ftp_username, $ftp_password)) {
                exit('Login Failed');
            } 
          }catch(Exception $e) {
                  echo "Error with the sftp connection";
                  $this->fte_download();
            }  


          $list= $sftp->nlist('live/outbound/'); // == $sftp->nlist('.')
            // for($j=0;$j< 1;$j++){
             // $l=$list[$j];
             // echo $l;

          $d=0;
          $mycount=count($list);
          echo $mycount;
          while($d < $mycount) {
          // foreach($list as $l){

             // echo $list[$d]."<br>";
            $l= $list[$d];
            $filename=$l;
            
            $localpath="uploads/".USER_FOLDER."/Outbound/";
            $remote_file_path='live/outbound/'.$l;
            $localfile=$localpath.$l;

            $sftp->get('live/outbound/'.$l, $localpath.$filename);

            $remote_size=$sftp->size($remote_file_path);
            $local_size=filesize($localfile);
            if($remote_size==$local_size){
                $sftp->delete('live/outbound/'.$l);
                $d=$d+1;
            }else{
                echo 'looped second time';
                unlink($localfile);
                $d=$d+0;
            }
            echo $filename."---".$remote_size." ---".$local_size."<br>";
            // print_r($sftp->stat($remote_file_path));
              
            
        }
        
        // // $this->ftp->download('/fte_test/myfile.html', '/local/path/to/myfile.html', 'ascii');
        
        // $this->ftp->close();
        
        // echo 'Files Moved Successfully...<br>';
        
        // $this->list_of_xml();
        
        $this->export5_list_of_xml();
        
        $this->export7_list_of_xml();


        $this->import9_list_of_xml();

        $this->import10_list_of_xml();
    
        
        echo 'Files Imported to the Database List...<br>';   


         $localpath="uploads/".USER_FOLDER."/Outbound/";
          $newpath="uploads/".USER_FOLDER."/Outbound_old/";
          $files = array_diff(scandir(FCPATH .$localpath), array('.', '..'));
          foreach  ($files as $f){
            //   unlink($localpath.$f);
              $path=$localpath.$f;
              $to=$newpath.$f;
              $this->move_file($path,$to);
          }
          
          echo 'Moved the Existing Files to the Outbound old Folder...<br>';        
    
    }
 */
    
	function fte_download(){
    set_time_limit(0);
    echo 'started...';

    $userids = USER_DOWNLOAD_ID;
    $data = $this->User_model->fetch_settings($userids);
    $hostname = $data['mftp-host-ip'];
    $ftp_username = $data['mftp-username'];
    $ftp_password = $data['mftp-password'];

    $sftp = new Net_SFTP($hostname,2222);
    if (!$sftp->login($ftp_username, $ftp_password)) {
        exit('Login Failed');
    }
    $sftp->setTimeout(60);

    $list = $sftp->nlist('live/outbound/');
    if ($list === false || empty($list)) {
        echo 'No files found or nlist failed.<br>';
        return;
    }

    $localpath = FCPATH . "uploads/".USER_FOLDER."/Outbound/";
    if (!is_dir($localpath)) mkdir($localpath, 0755, true);

    $files = array_filter($list, function($f) {
        return $f !== '.' && $f !== '..' && $f !== '';
    });
    $files = array_values($files);

    foreach ($files as $l) {
        $remote_file_path = 'live/outbound/'.$l;
        $localfile = $localpath . $l;

        $ok = $this->safe_sftp_get($sftp, $remote_file_path, $localfile, 3, 60);

        if ($ok) {
            $sftp->delete($remote_file_path);
            echo $l . " downloaded and removed remote.<br>";
        } else {
            echo $l . " failed to download after retries.<br>";
        }
    }

    // Proceed with the rest of your workflow
    $this->export5_list_of_xml();
    $this->export7_list_of_xml();
    $this->import9_list_of_xml();
    $this->import10_list_of_xml();

    echo 'Files Imported to the Database List...<br>';

    // Move downloaded files to Outbound_old
    $newpath = FCPATH . "uploads/".USER_FOLDER."/Outbound_old/";
    if (!is_dir($newpath)) mkdir($newpath, 0755, true);

    $files = array_diff(scandir($localpath), array('.', '..'));
    foreach ($files as $f) {
        $path = $localpath.$f;
        $to = $newpath.$f;
        $this->move_file($path,$to);
    }

    echo 'Moved the Existing Files to the Outbound old Folder...<br>';
}

     function import9_list_of_xml(){ 
        $session_name=$_SESSION['username'];
        
        $dir = "uploads/$session_name/Outbound/";


        $files = array_diff(scandir(FCPATH .$dir), array('.', '..'));
        
         $import_09_array=array(); 
         
        foreach ($files as $file) {                 
            if(strpos($file, "CHPOI09") !== false){
                array_push($import_09_array,$file);
            } else{
                // echo 'nothing matched'.$file."<br>";
            }
        } 

        $import_09_array=array_unique($import_09_array);
        
        foreach ($import_09_array as $files){
    
            $path=FCPATH.$dir;
            $filename=$path.$files;//"CHPOE05_1000177_24-05-2021-142739277.xml";
             libxml_use_internal_errors(TRUE);
       
              try{
                    $xml=simplexml_load_file($filename);// or die("Error: Cannot create object");
                    if ($xml === false) { 
                        echo 'error with the export 5 file:'.$files.'<br>';
                    }else{
                        $xml1=$xml->DocumentHeader;  
                        $xml2=$xml->manifest->be;   
                        $containers=$xml2->becont;
                     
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
                            
                        
                          $import9_id= $this->Import_09_model->insert_import9($params);
                        foreach($containers as $container){
                            $params_container=array(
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
                              
                              $import9_container_id= $this->Import_09_model->insert_import9_container($params_container);
                              
                              $container_items=$container->beitems; 
                              foreach($container_items as $container_item){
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
                                    
                                    $import9_container_items_data= $this->Import_09_model->insert_import9_container_items($params_container_items);
                              }
                        }
                          
                        //   echo $import9_id;
                             
                    }
                 
                    echo 'success';
                  
                } 
              catch (Exception $e) {
                        echo 'Caught exception: ' . $e->getMessage() . chr(10);
                        echo 'Failed loading XML: ' . chr(10);
                        foreach(libxml_get_errors() as $error) {
                            echo '- ' . $error->message;
                        }
                    }
        }
    }
    
    
    
    function import10_list_of_xml(){ 
        $session_name=$_SESSION['username'];
        
        $dir = "uploads/$session_name/Outbound/";


        $files = array_diff(scandir(FCPATH .$dir), array('.', '..'));
        
         $import_10_array=array(); 
         
        foreach ($files as $file) {                 
            if(strpos($file, "CHPOI10") !== false){
                array_push($import_10_array,$file);
            } else{
                // echo 'nothing matched'.$file."<br>";
            }
        } 

        $import_10_array=array_unique($import_10_array);
        
        foreach ($import_10_array as $files){
    
            $path=FCPATH.$dir;
            $filename=$path.$files;//"CHPOE05_1000177_24-05-2021-142739277.xml";
             libxml_use_internal_errors(TRUE); 
        
              try{
                    $xml=simplexml_load_file($filename);// or die("Error: Cannot create object");
                    if ($xml === false) { 
                        echo 'error with the export 5 file:'.$files.'<br>';
                    }else{
                        $xml1=$xml->DocumentHeader; 
                        $xml2=$xml->manifest->ooc;
                        $params=array(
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
                            
                           $import10_id= $this->Import_09_model->insert_import10($params);
                           $containers= $xml2->ooccont;
                           foreach($containers as $container){
                               $params_container=array(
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
                                   
                                 $import10_id= $this->Import_09_model->insert_import10_container($params_container);
                               
                           }
                    }
              }catch (Exception $e) {
                        echo 'Caught exception: ' . $e->getMessage() . chr(10);
                        echo 'Failed loading XML: ' . chr(10);
                        foreach(libxml_get_errors() as $error) {
                            echo '- ' . $error->message;
                        }
                    }
                    
            echo 'success';
        }
    }
    


    function export7_list_of_xml(){
         
        
        $dir = "uploads/".USER_FOLDER."/Outbound/";

       $files = array_diff(scandir(FCPATH .$dir), array('.', '..'));
         
        $export_07_array=array(); 
         
        foreach ($files as $file) {
        
            if(strpos($file, "CHPOE07") !== false){
                array_push($export_07_array,$file);
            }  
         
        } 
        
         
        $export_07_array=array_unique($export_07_array);
        
          foreach ($export_07_array as $files){
              $path=FCPATH.$dir;
              $filename=$path.$files;//"CHPOE07_8684486_%date%.xml";
              libxml_use_internal_errors(TRUE);
            try {
                  $xmls=simplexml_load_file($filename) or die("Error: Cannot create object");
                  if ($xmls === false) { 
                        echo 'error with the export 7 file:'.$files.'<br>';
                    }else{
                 
                          $xmls1=$xmls->DocumentHeader;
                         
                          $xmls2=$xmls->Leo ;
                       
                          $params = array(
                         
                            'sender_id' => $xmls1->SenderId,
                            'user_id' => USER_DOWNLOAD_ID,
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
                        foreach(libxml_get_errors() as $error) {
                            echo '- ' . $error->message;
                        }
                    }
          }
          
          
        
        
    }


    function export5_list_of_xml(){ 
        
        $dir = "uploads/".USER_FOLDER."/Outbound/";

        $files = array_diff(scandir(FCPATH .$dir), array('.', '..'));
        
        $export_05_array=array(); 
         
        foreach ($files as $file) {        
       
        
            if(strpos($file, "CHPOE05") !== false){
                array_push($export_05_array,$file);
            }  
         
        } 
        
        $export_05_array=array_unique($export_05_array);
        
        foreach ($export_05_array as $files){
    
            $path=FCPATH.$dir;
            $filename=$path.$files;//"CHPOE05_1000177_24-05-2021-142739277.xml";
             libxml_use_internal_errors(TRUE);                 

        
              try{
                    $xml=simplexml_load_file($filename);// or die("Error: Cannot create object");
                    if ($xml === false) { 
                        echo 'error with the export 5 file:'.$files.'<br>';
                    }else{
                        $xml1=$xml->DocumentHeader;
                         $xml2=$xml->shippingbill;
                       
                         $xml3=$xml2->sbmaster;
                         $xml4=$xml3->sbitem;
                            $params = array(
                                'sender_id' => $xml1->SenderId ,
                                'user_id' => USER_DOWNLOAD_ID,
                                'receiver_id' => $xml1->ReceiverId,
                                'version_number' =>   $xml1->VersionNumber,
                                'test_production_flag' => $xml1->TestProductionFlag,
                                'msg_id' => $xml1->MessageId,
                                'control_number' =>  $xml1->ControlNumber ,
                                'sent_date' => $xml1->SentDate,
                                'sent_time' => $xml1->SentTime,
                                'pcs_common_reference_number' => $xml1->PCSCommonRefNumber,
                                'message_type' => $xml3->MessageType,
                                'site_id' => $xml3->SiteID,
                                'sb_no' =>  $xml3->SBNO ,
                                'sb_date' =>  $xml3->SBDate ,
                                'nature_of_cargo' =>   $xml3->NatureOfCargo ,
                                'gross_quantity' =>    $xml3->GrossQuantity  ,
                                'unity_quantity' =>    $xml3->UnitOfQuantity   ,
                                'total_fob_quantity' =>   $xml3->TotalFOBValue ,
                                'total_no_pkgs' =>   $xml3->TotalNoofPkgs ,
                                'port_destination' =>   $xml3->PortOfDestination ,
                                'port_origin' =>   $xml3->PortOfOrigin  ,
                                'iec' =>    $xml3->IEC  ,
                                'exporter_name' =>   $xml3->ExporterName ,
                                'address1' =>    $xml3->Address1 ,
                                'city' =>    $xml3->City ,
                                'pincode' =>    $xml3->PINCode ,
                                'chano' =>    $xml3->CHANO ,
                                'marks_and_numbers' =>    $xml3->MarksAndNumbers ,
                            );
                
                            $export_05_id = $this->Export_05_model->add_export_05($params);


                            foreach ($xml4 as $x4){
                                $params1=array(
                                        'sbi_msg_type' =>  $x4->MessageType,
                                        'sbi_site_id' =>  $x4->SiteID,
                                        'sbi_sb_no' =>  $x4->SBNO,
                                        'sbi_sb_date' =>  $x4->SBDate,
                                        'sbi_invoice_serial_number' =>  $x4->InvoiceSerialNumber,
                                        'sbi_item_no' =>  $x4->ItemNo,
                                        'sbi_itc' =>  $x4->ITC,
                                        'sbi_item_description' =>  $x4->Itemdescription,
                                        'sbi_quantity' =>  $x4->Quantity,
                                        'sbi_unity_of_measurement' =>  $x4->UnitofMeasurement,
                                        'sbi_fob_value' =>  $x4->FOBValue ,
                                    );
                        
                            $export_sb_item = $this->Export_05_model->add_sbitem($params1);
                    }
                 
                 
                  }
            } 
              catch (Exception $e) {
                        echo 'Caught exception: ' . $e->getMessage() . chr(10);
                        echo 'Failed loading XML: ' . chr(10);
                        foreach(libxml_get_errors() as $error) {
                            echo '- ' . $error->message;
                        }
                    }
            
        }
    }

}

?>
	