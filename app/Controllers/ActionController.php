<?php

namespace App\Controllers;  
use App\Models\master\StoreModel;
use App\Models\master\UserModel;
use App\Models\master\CustomerModel;
use App\Models\master\CustomercategoryModel;
use App\Models\ProjectModel;
use App\Models\SurveyModel;
use App\Models\SphModel;
use App\Models\DeliveryModel;
use App\Models\PaymentModel;
use App\Models\master\produk\ProdukunitModel;
use App\Models\master\produk\ProdukcategoryModel;
use App\Models\master\produk\ProdukvarianModel;
use App\Models\master\produk\ProdukvarianvalueModel;
use App\Models\InvoiceModel;
use App\Models\PembelianModel; 
use App\Models\master\ProdukModel;
use App\Models\master\VendorModel;
use App\Models\LampiranModel;
use App\Models\TemplatefooterModel; 
use Config\Services; 

class ActionController extends BaseController
{  
    protected $modelproduk;
    protected $modelproject;
    public function __construct()
    { 
        $this->helpers = ['form', 'url'];   

    }
    public function test(){
        $models = new ProjectModel(); 
        return view('app/test');
    }
    public function store_add(){   
        $request = Services::request();
        $models = new StoreModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->add_store($postData);
        }
        
    }  
    public function store_edit($id){   
        $request = Services::request();
        $models = new StoreModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->edit_store($postData,$id);
        }
        
    }  
    public function store_delete(){   
        $request = Services::request();
        $models = new StoreModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->delete_store($postData);
        }
        
    }  
 
    public function account_add(){
        $request = Services::request();
        $models = new UserModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->add_account($postData);
        }
    } 
    public function account_edit($id){
        $request = Services::request();
        $models = new UserModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->edit_account($postData,$id);
        }
    } 
    public function account_reset_password(){
        $request = Services::request();
        $models = new UserModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->reset_password_account($postData);
        }
    }

    public function customer_code(){
        $request = Services::request();
        $models = new CustomerModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->get_next_code($postData);
        }
    }
    public function customer_category_add(){
        $request = Services::request();
        $models = new CustomercategoryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert($postData); 

            $models->selectMax('CustomerCategoryId');
            $query = $models->get()->getRow();
            echo json_encode(array("status"=>true,"data"=>$query));
        }
    }
    public function customer_add(){
        $request = Services::request();
        $models = new CustomerModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->add_customer($postData); 
        } 
    }
    public function customer_edit($id){
        $request = Services::request();
        $models = new CustomerModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->edit_customer($postData,$id); 
        }  
    } 
    public function customer_delete(){   
        $request = Services::request();
        $models = new CustomerModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->delete_customer($postData);
        }
        
    }  

    public function vendor_add(){
        $request = Services::request();
        $models = new VendorModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert($postData); 

            $models->selectMax('VendorId');
            $query = $models->get()->getRow();
            $id = $query->VendorId;
            $data = $models->getWhere(["VendorId"=>$id])->getRow();
            echo json_encode(array("status"=>true,"data"=>$data));
        }
    }
    public function vendor_edit($id){
        $request = Services::request();
        $models = new VendorModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update($id, $postData); 

            $models->where('VendorId',$id);
            $query = $models->get()->getRow();
            echo json_encode(array("status"=>true,"data"=>$query));
        }
    }
    public function vendor_delete(){   
        $request = Services::request();
        $models = new VendorModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->delete_vendor($postData);
        } 
    }  
    

    public function update_status_project($id,$status){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->update_project_status($id,$status);
        }

    }
    public function project_tab(){ 
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->load_data_project_tab($postData);  
        } 
    }
    
    public function project($id){ 
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {    
            echo json_encode($models->load_data_project($id));  
        } 
    }
    
    public function project_add(){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->insert_data_project($postData); 
        }
    }
    
    public function project_edit($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->update_data_project($postData,$id); 
        }
    }
    
    public function project_delete($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_project($id);  
        }
    }

    public function project_add_category(){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->insert_data_project_category($postData); 
        }
    }


    public function survey_add(){
        $request = Services::request();
        $models = new SurveyModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_survey($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function survey_edit($id){
        $request = Services::request();
        $models = new SurveyModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_survey($id,$postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function survey_delete($id){
        $request = Services::request();
        $models = new SurveyModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_survey($id);  
        }
    }
    public function survey_status($id,$status){
        $request = Services::request();
        $models = new SurveyModel(); 
        if ($request->getMethod(true) === 'POST') {    
            echo $models->update_status_survey($id,$status);  
        }
    } 

    public function survey_finish($id){
        $request = Services::request();
        $models = new SurveyModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $files = $request->getFiles(); 
            $data = $request->getPost(); 
            echo $models->insert_data_survey_finish($id,$files,$data);  
        }
    }
    public function survey_finish_edit($id){
        $request = Services::request();
        $models = new SurveyModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $files = $request->getFiles(); 
            $data = $request->getPost(); 
            echo $models->update_data_survey_finish_file($id,$files,$data);  
        }
    }
    public function sample_add(){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_sample($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function sample_edit($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_sample($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    }
    public function sample_delete($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_sample($id);  
        }
    }
    public function sample_update_delivery($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->update_data_sample_delivery($postData,$id);  
        }
    }
    public function penawaran_add(){
        $request = Services::request();
        $models = new SphModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_sph($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function penawaran_edit($id){
        $request = Services::request();
        $models = new SphModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_sph($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    } 
    public function penawaran_delete($id){
        $request = Services::request();
        $models = new SphModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_sph($id);  
        }
    }
    public function penawaran_status($id,$status){
        $request = Services::request();
        $models = new SphModel(); 
        if ($request->getMethod(true) === 'POST') {    
            echo $models->update_status_sph($id,$status);  
        }
    } 
    public function penawaran_comment($id){
        $request = Services::request();
        $models = new SphModel(); 
        if ($request->getMethod(true) === 'POST') {     
            $postData = $request->getPost();  
            echo $models->update_comment($postData["SphNote"],$id);  
        }
    } 
 
    public function invoice_add(){
        $request = Services::request();
        $models = new InvoiceModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_invoice($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function invoice_edit($id){
        $request = Services::request();
        $models = new InvoiceModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_invoice($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    }
    public function invoice_delete($id){
        $request = Services::request();
        $models = new InvoiceModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_invoice($id);  
        }
    }
    public function invoice_status($id,$status){
        $request = Services::request();
        $models = new InvoiceModel(); 
        if ($request->getMethod(true) === 'POST') {    
            echo $models->update_status_invoice($id,$status);  
        }
    } 
    public function invoice_comment($id){
        $request = Services::request();
        $models = new InvoiceModel(); 
        if ($request->getMethod(true) === 'POST') {     
            $postData = $request->getPost();  
            echo $models->update_comment($postData["InvNote"],$id);  
        }
    } 

    public function invoice_update_delivery($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->update_data_invoice_delivery($postData,$id);  
        }
    }
    public function payment_add(){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_payment($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function payment_edit($id){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_payment($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    }
    public function payment_delete($id){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_payment_request($id);  
        }
    }
    public function payment_request(){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_payment_request($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function payment_request_edit($id){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_payment_request($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    }
    public function payment_request_delete($id){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_payment_request($id);  
        }
    }
    public function proforma_add(){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_proforma($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function proforma_edit($id){
        $request = Services::request();
        $models = new PaymentModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_proforma($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    }

    public function delivery_add(){
        $request = Services::request();
        $models = new DeliveryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_delivery($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function delivery_edit($id){
        $request = Services::request();
        $models = new DeliveryModel();
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_delivery($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    }
    public function delivery_delete($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_delivery($id);  
        }
    }

    public function delivery_status($id,$status){
        $request = Services::request();
        $models = new DeliveryModel(); 
        if ($request->getMethod(true) === 'POST') {    
            echo $models->update_status_delivery($id,$status);  
        }
    } 
    public function delivery_proses($id){
        $request = Services::request();
        $models = new DeliveryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->proses_data_delivery($postData,$id);  
        }
    }
    public function delivery_proses_edit_date($id){
        $request = Services::request();
        $models = new DeliveryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->edit_proses_date_delivery($postData,$id);  
            echo json_encode(array("status"=>true));
        }
    }
    public function get_delivery_proses_status($id){ 
        $models = new DeliveryModel();   
        $delivery = $models->get_data_delivery($id);
        echo json_encode(array("status"=>true,"data"=>$models->get_data_status_delivery($delivery))); 
    }

    public function delivery_proses_edit($id){
        $request = Services::request();
        $models = new DeliveryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->edit_proses_data_delivery($postData,$id);  
            echo json_encode(array("status"=>true));
        }
    }


    public function delivery_finish($id){
        $request = Services::request();
        $models = new DeliveryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->finish_data_delivery($postData,$id);  
        }
    }
    public function delivery_finish_edit($id){
        $request = Services::request();
        $models = new DeliveryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->finish_data_delivery_edit($postData,$id);  
        }
    }
    
    public function pembelian_add(){
        $request = Services::request();
        $models = new PembelianModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_pembelian($postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function pembelian_edit($id){
        $request = Services::request();
        $models = new PembelianModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_pembelian($postData,$id); 
            echo json_encode(array("status"=>true));
        }
    }
    public function pembelian_delete($id){
        $request = Services::request();
        $models = new PembelianModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_pembelian($id);  
        }
    }
    public function pembelian_status($id,$status){
        $request = Services::request();
        $models = new PembelianModel(); 
        if ($request->getMethod(true) === 'POST') {    
            echo $models->update_status_pembelian($id,$status);  
        }
    } 

    public function pembelian_comment($id){
        $request = Services::request();
        $models = new PembelianModel(); 
        if ($request->getMethod(true) === 'POST') {     
            $postData = $request->getPost();  
            echo $models->update_comment($postData["PONote"],$id);  
        }
    } 
    public function project_accounting_add($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert_data_accounting($postData);  
            echo json_encode(array("status"=>true));
        }
    }
    public function project_accounting_edit($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->update_data_accounting($id,$postData);  
            echo json_encode(array("status"=>true));
        }
    }
    public function project_accounting_delete($id){
        $request = Services::request();
        $models = new ProjectModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            echo $models->delete_data_accounting($id);   
        }
    }

    public function project_opname_add($id){
        $request = Services::request();
        $models = new \App\Models\ProjectOpnameModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->insert_opname($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_opname_edit($id){
        $request = Services::request();
        $models = new \App\Models\ProjectOpnameModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->update_opname($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_opname_delete($id){
        $request = Services::request();
        $models = new \App\Models\ProjectOpnameModel();
        if ($request->getMethod(true) === 'POST') {
            echo $models->delete_opname($id);
        }
    }

    public function project_material_purchase_add($id){
        $request = Services::request();
        $models = new \App\Models\ProjectMaterialModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->insert_purchase($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_material_purchase_edit($id){
        $request = Services::request();
        $models = new \App\Models\ProjectMaterialModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->update_purchase($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_material_purchase_delete($id){
        $request = Services::request();
        $models = new \App\Models\ProjectMaterialModel();
        if ($request->getMethod(true) === 'POST') {
            echo $models->delete_purchase($id);
        }
    }

    public function project_material_usage_add($id){
        $request = Services::request();
        $models = new \App\Models\ProjectMaterialModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->insert_usage($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_material_usage_edit($id){
        $request = Services::request();
        $models = new \App\Models\ProjectMaterialModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->update_usage($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_material_usage_delete($id){
        $request = Services::request();
        $models = new \App\Models\ProjectMaterialModel();
        if ($request->getMethod(true) === 'POST') {
            echo $models->delete_usage($id);
        }
    }

    public function project_payroll_add($id){
        $request = Services::request();
        $models = new \App\Models\ProjectPayrollModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->insert_payroll($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_payroll_edit($id){
        $request = Services::request();
        $models = new \App\Models\ProjectPayrollModel();
        if ($request->getMethod(true) === 'POST') {
            $postData = $request->getPost();
            $models->update_payroll($id, $postData);
            echo json_encode(["status" => true]);
        }
    }
    public function project_payroll_delete($id){
        $request = Services::request();
        $models = new \App\Models\ProjectPayrollModel();
        if ($request->getMethod(true) === 'POST') {
            echo $models->delete_payroll($id);
        }
    }
    
    public function lampiran_add(){
        $request = Services::request();
        $models = new LampiranModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $data = $models->insert($postData); 
            
            $models->select('*');
            $models->orderBy('Id', 'DESC'); 
            $models->limit(1);
            $query = $models->get()->getRow();
            echo json_encode(array("status"=>true,"data"=>$query)); 
        }
    }
    public function template_footer_add(){
        $request = Services::request();
        $models = new TemplatefooterModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $data = $models->insert_data_template_footer($postData); 
            echo json_encode(array("status"=>true,"data"=>$data));
        }
    }
    public function template_footer_edit($id){
        $request = Services::request();
        $models = new TemplatefooterModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $data =  $models->update_data_template_footer($postData,$id); 
            echo json_encode(array("status"=>true,"data"=>$data));
        }
    }
    
    public function produk_category_add(){
        $request = Services::request();
        $models = new ProdukcategoryModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert($postData); 

            $models->selectMax('id');
            $query = $models->get()->getRow();
            echo json_encode(array("status"=>true,"data"=>$query));
        }
    }
    public function produk_varian_add(){
        $request = Services::request();
        $models = new ProdukvarianModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert($postData); 

            $models->select('*');
            $models->orderBy('id', 'DESC'); 
            $models->limit(1);
            $query = $models->get()->getRow();
            echo json_encode(array("status"=>true,"data"=>$query));
        }
    }
    public function produk_varian_value_add(){
        $request = Services::request();
        $models = new ProdukvarianvalueModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert($postData); 

            $models->select('*');
            $models->orderBy('id', 'DESC'); 
            $models->limit(1);
            $query = $models->get()->getRow();
            echo json_encode(array("status"=>true,"data"=>$query));
        }
    }
    public function produk_get(){
        $request = Services::request();
        $models = new ProdukModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->get_produk($postData); 
        }
    }
    public function produk_add(){
        $request = Services::request();
        $models = new ProdukModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->add_produk($postData); 
        }
    }
    public function produk_delete($id){
        $request = Services::request();
        $models = new ProdukModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $models->delete_produk($id); 
            echo json_encode(array("status"=>true));
        }
    }
    public function produk_rename($id){
        $request = Services::request();
        $models = new ProdukModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->rename_produk($id,$postData); 
            echo json_encode(array("status"=>true));
        }
    }
    public function item_unit_add(){ 
        $request = Services::request();
        $models = new ProdukunitModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost(); 
            $models->insert($postData); 

            $models->selectMax('id');
            $query = $models->get()->getRow();
            echo json_encode(array("status"=>true,"data"=>$query));
        }
    }
    public function item_unit_get($id){ 
        $request = Services::request();
        $models = new ProdukModel(); 
        if ($request->getMethod(true) === 'POST') {   
            $postData = $request->getPost("varian"); 
 
            $data = $models->getDetailProduk($postData,$id);  
            echo json_encode(array("status"=>true,"data"=>$data));
        }
    }
    public function produk_edit($id){
        $request = Services::request();
        $models = new ProdukModel(); 
        if ($request->getMethod(true) === 'POST') {  
            $postData = $request->getPost(); 
            echo $models->edit_produk($postData,$id); 
        }
    }
    
}