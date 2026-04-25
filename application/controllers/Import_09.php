<?php

class Import_09 extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Import_09_model');
    } 


    function import_10_indexlist(){
         $fetch_data = $this->Import_09_model->make_datatables_import10();  
          $data = array();  
          $si=0;
          foreach($fetch_data as $row)  
          {   
                $created=date('Y-m-d',strtotime($row->import_10_created_datetime));
                $si=$si+1;
                $sub_array = array();  
                $sub_array[] = $si;
                $sub_array[] = $row->SenderId;   
                $sub_array[] = $row->ReceiverId;  
                $sub_array[] = $row->VersionNumber;  
                $sub_array[] = $row->TestProductionFlag;     
                $sub_array[] = $row->MessageId;  
                $sub_array[] = $row->ControlNumber;  
                $sub_array[] = $row->SentDate;  
                $sub_array[] = $row->SentTime;  
                $sub_array[] = $row->PCSCommonRefNumber;  
                $sub_array[] = $row->MessageType;  
                $sub_array[] = $row->CustomsHouseCode;  
                $sub_array[] = $row->LineNumber;  
                $sub_array[] = $row->ImporterName;  
                $sub_array[] = $row->NatureOfCargo;    
                $sub_array[] = $row->NumberOfPackages;  
                $sub_array[] = $row->AssessableValueCustomsassessed;  
                $sub_array[] = $row->CIFValueCustomsAssessed; 
                $sub_array[] = $row->TotalCustomsDutyPaidAmount;  
                $sub_array[] = $created;
                $data[] = $sub_array;  
          }  
          $output = array(  
                "draw"                    =>     intval($_POST["draw"]),  
                "recordsTotal"          =>      $this->Import_09_model->get_all_data_import10_master(),  
                "recordsFiltered"     =>     $this->Import_09_model->get_filtered_data_import10_master(),  
                "data"                    =>     $data  
          );  
          echo json_encode($output); 
    }

    function import_09_indexlist(){
         $fetch_data = $this->Import_09_model->make_datatables_import9();  
          $data = array();  
          $si=0;
          foreach($fetch_data as $row)  
          {   

                $created=date('Y-m-d',strtotime($row->i9_created_datetime));
                $si=$si+1;
                $sub_array = array();  
                $sub_array[] = $si;
                $sub_array[] = $row->SenderId;   
                $sub_array[] = $row->ReceiverId;  
                $sub_array[] = $row->VersionNumber;  
                $sub_array[] = $row->TestProductionFlag;   
                $sub_array[] = $row->MessageId;  
                $sub_array[] = $row->ControlNumber;  
                $sub_array[] = $row->SentDate;  
                $sub_array[] = $row->SentTime;  
                $sub_array[] = $row->PCSCommonRefNumber;  
                $sub_array[] = $row->MessageType;  
                $sub_array[] = $row->CustomHouseCode;  
                $sub_array[] = $row->LineNumber;  
                $sub_array[] = $row->ImportersName;  
                $sub_array[] = $row->NatureOfCargo;    
                $sub_array[] = $row->NumberofPackages;  
                $sub_array[] = $row->TotalCustomsDutyImporterCalculated;  
                $sub_array[] = $row->HSSImporterName;  
                $sub_array[] = $created;
                $data[] = $sub_array;  
          }  
          $output = array(  
                "draw"                    =>     intval($_POST["draw"]),  
                "recordsTotal"          =>      $this->Import_09_model->get_all_data_import9_master(),  
                "recordsFiltered"     =>     $this->Import_09_model->get_filtered_data_import9_master(),  
                "data"                    =>     $data  
          );  
          echo json_encode($output); 
    }

    function import_09_index(){
        $data['_view'] = 'import_09/index';
        $this->load->view('layouts/main',$data);
    }


    function import_10_index(){
        $data['_view'] = 'import_10/index';
        $this->load->view('layouts/main',$data);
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
     
    
}
?>