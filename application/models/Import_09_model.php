<?php

class Import_09_model extends CI_Model
{
     function __construct()
    {
        parent::__construct();
    }

    // import 10 query function starts
      function get_filtered_data_import10_master(){
               $this->make_query_import10_master();  
               $query = $this->db->get();  
               return $query->num_rows();  
          }
      
      
        function get_all_data_import10_master()  
          {  
                $usertype=$_SESSION['usertype'];
                $cfsids=$_SESSION['userid'];
               $this->db->select("*");  
                 $this->db->from('import_10'); 
               return $this->db->count_all_results();  
          } 
      
        
        function make_query_import10_master()  
          {  
                 $usertype=$_SESSION['usertype'];
                $cfsids=$_SESSION['userid'];
               $this->db->select('*');  
               $this->db->from('import_10');  
               // if($usertype==2){
               //     $this->db->where('user_id', $cfsids) ;
               // }
               if(isset($_POST["search"]["value"]))  
               {  
                    $this->db->like("IGMNo", $_POST["search"]["value"]);   
                    // $this->db->like("audit_sender_id", $_POST["search"]["value"]);   
               }  
               if(isset($_POST["order"]))  
               {  
                    $this->db->order_by($this->order_column[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);  
               }  
               else  
               {  
                    $this->db->order_by('import_10_id', 'DESC');  
               }  
          }  
      
    
      function make_datatables_import10(){
           $this->make_query_import10_master();  
           if($_POST["length"] != -1)  
           {  
                $this->db->limit($_POST['length'], $_POST['start']);  
           }  
           $query = $this->db->get();  
           return $query->result();  
       }
       

    // import 10 query functions endds
        
    // import 9 query function starts
      function get_filtered_data_import9_master(){
               $this->make_query_import9_master();  
               $query = $this->db->get();  
               return $query->num_rows();  
          }
      
      
        function get_all_data_import9_master()  
          {  
                $usertype=$_SESSION['usertype'];
                $cfsids=$_SESSION['userid'];
               $this->db->select("*");  
                 $this->db->from('import_09'); 
               return $this->db->count_all_results();  
          } 
      
        
        function make_query_import9_master()  
          {  
                 $usertype=$_SESSION['usertype'];
                $cfsids=$_SESSION['userid'];
               $this->db->select('*');  
               $this->db->from('import_09');  
               // if($usertype==2){
               //     $this->db->where('user_id', $cfsids) ;
               // }
               if(isset($_POST["search"]["value"]))  
               {  
                    $this->db->like("IECode", $_POST["search"]["value"]);   
                    // $this->db->like("audit_sender_id", $_POST["search"]["value"]);   
               }  
               if(isset($_POST["order"]))  
               {  
                    $this->db->order_by($this->order_column[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);  
               }  
               else  
               {  
                    $this->db->order_by('import9_id', 'DESC');  
               }  
          }  
      
    
      function make_datatables_import9(){
           $this->make_query_import9_master();  
           if($_POST["length"] != -1)  
           {  
                $this->db->limit($_POST['length'], $_POST['start']);  
           }  
           $query = $this->db->get();  
           return $query->result();  
       }
       

    // import 9 query functions endds
    
    function insert_import9($params){
        $this->db->insert('import_09',$params);
        return $this->db->insert_id(); 
    }
    
    function insert_import9_container($params){
        $this->db->insert('i9_container',$params);
        return $this->db->insert_id(); 
    }
    
    function insert_import9_container_items($params){
        $this->db->insert('i9_container_items',$params);
        return $this->db->insert_id(); 
    }
    
    
    
    function insert_import10($params){
        $this->db->insert('import_10',$params);
        return $this->db->insert_id(); 
    }
    
    
    function insert_import10_container($params){
         $this->db->insert('i10_container',$params);
        return $this->db->insert_id(); 
    }
    
    
    
}

?>