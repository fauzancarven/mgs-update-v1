<?php

namespace App\Controllers;

use App\Models\ProjectKeuanganModel;
use Config\Services;
use Mpdf\Mpdf; 

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\master\UserModel;
use App\Models\ProjectModel;
use App\Models\master\StoreModel;
use App\Models\DeliveryModel;
use App\Models\ProjectcategoryModel;
use App\Models\master\ProdukModel;
use App\Models\master\produk\ProdukvarianModel;
use App\Models\master\produk\ProdukvarianvalueModel;
use App\Models\master\VendorModel; 
use App\Models\master\produk\ProdukcategoryModel;
use App\Models\SphModel;
use App\Models\InvoiceModel; 
use App\Models\PembelianModel; 


use \App\Models\AuthgroupModel;
use CodeIgniter\Session\Session;
use Myth\Auth\Config\Auth as AuthConfig;
use Myth\Auth\Entities\User; 
 

use App\Libraries\Nextcloud;

class ProjectKeuanganController extends BaseController
{
    protected $model; 

    protected $auth;
    protected $authgroup;

    /**
     * @var AuthConfig
     */
    protected $config;

    /**
     * @var Session
     */
    protected $session;


    public function __construct()
    {
        $this->model = new UserModel(); 
        helper(['form', 'url', 'akuntansi']);
        $this->authgroup = new AuthgroupModel();
        $this->session = \Config\Services::session();
        $this->config = config('Auth');
        $this->auth   = service('authentication');
    }
    public function index()
    {
        $data = [
            'notif' => [],
            'session' => $this->session,
            'title' => 'Project Keuangan & Progress',
            'menu' => 'Sales',
        ];
        return view('app/02_sales/project_v2/index', $data);
    }

    public function list()
    {
        $request = Services::request();
        $model = new ProjectKeuanganModel();
        $search = trim((string) $request->getPost('search'));
        $page = (int) ($request->getPost('page') ?? 1);
        $status = trim((string) $request->getPost('status'));
        return $this->response->setJSON($model->get_project_list($search, $page, 10, $status));
    }

    public function save_project()
    {
        $request = Services::request();
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->save_project($request->getPost()));
    }

    public function delete_project($project_id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->delete_project($project_id));
    }

    public function detail($project_id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->get_project_detail_data($project_id));
    }

    public function save_rekening($project_id)
    {
        $request = Services::request();
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->save_rekening($project_id, $request->getPost()));
    }

    public function delete_rekening($project_id, $rek_id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->delete_rekening($project_id, $rek_id));
    }

    private function handleAttachmentUpload($request)
    {
        $file = $request->getFile('attachment');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['path' => null];
        }
        if (!$file->isValid()) {
            return ['error' => 'File lampiran tidak valid.'];
        }
        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            return ['error' => 'Format lampiran harus JPG, PNG, WEBP, atau PDF.'];
        }
        if ($file->getSizeByUnit('mb') > 10) {
            return ['error' => 'Ukuran file lampiran maksimal 10MB.'];
        }
        $uploadDir = FCPATH . 'assets/uploads/project_keuangan';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);
        return ['path' => 'assets/uploads/project_keuangan/' . $newName];
    }

    public function save_mutasi($project_id)
    {
        $request = Services::request();
        $upload = $this->handleAttachmentUpload($request);
        if (!empty($upload['error'])) {
            return $this->response->setJSON(['status' => false, 'message' => $upload['error']]);
        }
        $post = $request->getPost();
        if (!empty($upload['path'])) {
            $post['AttachmentPath'] = $upload['path'];
        }
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->save_mutasi($project_id, $post));
    }

    public function delete_mutasi($id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->delete_mutasi($id));
    }

    public function save_expense($project_id)
    {
        $request = Services::request();
        $upload = $this->handleAttachmentUpload($request);
        if (!empty($upload['error'])) {
            return $this->response->setJSON(['status' => false, 'message' => $upload['error']]);
        }
        $post = $request->getPost();
        if (!empty($upload['path'])) {
            $post['AttachmentPath'] = $upload['path'];
        }
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->save_expense($project_id, $post));
    }

    public function delete_expense($id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->delete_expense($id));
    }

    public function save_progress($project_id)
    {
        $request = Services::request();
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->save_progress($project_id, $request->getPost()));
    }

    public function delete_progress($id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->delete_progress($id));
    }

    public function export_pdf($project_id)
    {
        $model = new ProjectKeuanganModel();
        $data = $model->get_project_detail_data($project_id);
        if (isset($data['status']) && $data['status'] === false) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Project tidak ditemukan.');
        }

        $html = view('app/02_sales/project_v2/export_pdf', $data);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 12,
            'margin_right' => 12,
            'margin_top' => 14,
            'margin_bottom' => 14,
            'tempDir' => WRITEPATH . 'cache',
        ]);
        $mpdf->SetTitle('Laporan Keuangan - ' . ($data['project']->ProjectName ?? 'Project'));
        $mpdf->WriteHTML($html);

        $code = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($data['project']->ProjectCode ?? 'PRJ'));
        $name = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($data['project']->ProjectName ?? 'Project'));
        $filename = 'Laporan_Keuangan_' . $code . '_' . $name . '.pdf';

        $mpdf->Output($filename, 'I');
        exit;
    }

    // ======================= OPNAME PEKERJAAN =======================

    public function save_opname($project_id)
    {
        $request = Services::request();
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->save_opname($project_id, $request->getPost()));
    }

    public function delete_opname($id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->delete_opname($id));
    }

    public function opname_prev_items($project_id, $before_no)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->previous_opname_items($project_id, $before_no));
    }

    public function upload_opname_photo($opname_id)
    {
        $request = Services::request();
        $files = $request->getFileMultiple('photos') ?: [];
        if (empty($files)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Pilih foto terlebih dahulu.']);
        }
        $uploadDir = FCPATH . 'assets/uploads/project_opname';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $model = new ProjectKeuanganModel();
        $itemId = (int) $request->getPost('ItemId');
        $caption = (string) $request->getPost('Caption');
        $saved = 0;
        $errors = [];
        foreach ($files as $file) {
            if (!$file->isValid() || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $errors[] = $file->getClientName() . ': format harus JPG, PNG atau WEBP.';
                continue;
            }
            if ($file->getSizeByUnit('mb') > 10) {
                $errors[] = $file->getClientName() . ': maksimal 10MB.';
                continue;
            }
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $model->add_opname_photo($opname_id, $itemId, $caption, 'assets/uploads/project_opname/' . $newName);
            $saved++;
        }
        return $this->response->setJSON([
            'status' => $saved > 0,
            'saved' => $saved,
            'message' => $saved > 0 ? '' : (implode(' ', $errors) ?: 'Foto tidak valid.'),
        ]);
    }

    public function delete_opname_photo($id)
    {
        $model = new ProjectKeuanganModel();
        return $this->response->setJSON($model->delete_opname_photo($id));
    }

    public function opname_pdf($opname_id)
    {
        $model = new ProjectKeuanganModel();
        $op = $model->get_opname($opname_id);
        if (!$op) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Opname tidak ditemukan.');
        }
        $detail = $model->get_project_detail_data($op['ProjectId']);
        $html = view('app/02_sales/project_v2/opname_pdf', ['op' => $op, 'project' => $detail['project'] ?? null]);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 14,
            'margin_bottom' => 14,
            'tempDir' => WRITEPATH . 'cache',
        ]);
        $mpdf->SetTitle('Laporan Opname ' . $op['OpnameNo'] . ' - ' . ($detail['project']->ProjectName ?? ''));
        $mpdf->WriteHTML($html);
        $name = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($detail['project']->ProjectName ?? 'Project'));
        $mpdf->Output('Laporan_Opname_' . $op['OpnameNo'] . '_' . $name . '.pdf', 'I');
        exit;
    }
}