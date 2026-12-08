<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lab_managment extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        if (!$this->session->userdata('adminlogin')) {
            redirect('manage-website', 'refresh');
        }
        $this->load->model('lab_model');
        if (!$this->lab_model->ensure_tables()) {
            show_error('The lab tables are missing and could not be created. Please check the database user permissions.');
        }
    }

    // Machine list, with the page title and intro form on top
    public function index()
    {
        if ($this->input->post('btnSubmit') == "intro") {
            $this->form_validation->set_rules('txtTitle', 'Page Title', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->session->set_flashdata('error_message', validation_errors());
            } else {
                $this->lab_model->save_page($this->input->post('txtTitle', true), $this->input->post('txtContent', false));
                $this->session->set_flashdata('success_message', 'Lab Page Intro Updated Successfully');
            }
            redirect('manage-lab', 'refresh');
        }
        $data = array(
            'title' => "Manage lab page",
            'pageName' => 'LAB MANAGEMENT',
            'mainContent' => 'admin/lab-list-view',
            'labPage' => $this->lab_model->get_page(),
            'machineList' => $this->lab_model->get_machines()
        );
        $this->load->view('admin/layout/layout', $data);
    }

    public function create()
    {
        if ($this->input->post('btnSubmit') == "submit") {
            $this->form_validation->set_rules('txtTitle', 'Machine Name', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->session->set_flashdata('error_message', validation_errors());
                redirect('create-lab', 'refresh');
            }
            $order = (int) $this->input->post('txtOrder');
            $this->db->insert('ju_lab_machine', array(
                'title' => $this->input->post('txtTitle', true),
                'content' => $this->input->post('txtContent', false),
                'sortOrder' => $order > 0 ? $order : $this->lab_model->next_machine_order(),
                'publisher' => 1,
                'created' => date('Y-m-d H:i:s')
            ));
            $id = $this->db->insert_id();
            $errors = $this->saveNewImages($id);
            if ($errors) {
                // The machine is saved; open it again so the images that failed can be added
                $this->session->set_flashdata('error_message', 'Machine saved, but some images were not uploaded: ' . $errors);
                redirect('admin/lab_managment/editLab/' . $id, 'refresh');
            }
            $this->session->set_flashdata('success_message', 'Machine Added Successfully');
            redirect('manage-lab', 'refresh');
        }
        $data = array(
            'title' => "Add new machine",
            'pageName' => 'NEW MACHINE',
            'mainContent' => 'admin/add-edit-lab-view',
            'nextOrder' => $this->lab_model->next_machine_order()
        );
        $this->load->view('admin/layout/layout', $data);
    }

    public function editLab($id)
    {
        $machine = $this->lab_model->get_machine($id);
        if (!$machine) {
            $this->session->set_flashdata('error_message', 'Machine not found');
            redirect('manage-lab', 'refresh');
        }
        if ($this->input->post('btnSubmit') == "submit") {
            $this->form_validation->set_rules('txtTitle', 'Machine Name', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->session->set_flashdata('error_message', validation_errors());
                redirect('admin/lab_managment/editLab/' . $id, 'refresh');
            }
            $order = (int) $this->input->post('txtOrder');
            $this->db->where('id', $machine->id)->update('ju_lab_machine', array(
                'title' => $this->input->post('txtTitle', true),
                'content' => $this->input->post('txtContent', false),
                'sortOrder' => $order > 0 ? $order : $machine->sortOrder,
                'created' => date('Y-m-d H:i:s')
            ));

            // Images already on the machine: remove the ticked ones, save caption and order of the rest
            $remove = (array) $this->input->post('removeImage');
            $captions = (array) $this->input->post('existingCaption', true);
            $orders = (array) $this->input->post('existingOrder');
            foreach ($machine->images as $image) {
                if (in_array($image->id, $remove)) {
                    $this->lab_model->delete_image($image->id, $machine->id);
                } elseif (isset($captions[$image->id])) {
                    $this->db->where('id', $image->id)->update('ju_lab_machine_image', array(
                        'caption' => trim($captions[$image->id]),
                        'sortOrder' => isset($orders[$image->id]) ? (int) $orders[$image->id] : $image->sortOrder
                    ));
                }
            }

            $errors = $this->saveNewImages($machine->id);
            if ($errors) {
                $this->session->set_flashdata('error_message', 'Machine saved, but some images were not uploaded: ' . $errors);
                redirect('admin/lab_managment/editLab/' . $id, 'refresh');
            }
            $this->session->set_flashdata('success_message', 'Machine Updated Successfully');
            redirect('manage-lab', 'refresh');
        }
        $data = array(
            'title' => "Update machine",
            'pageName' => 'EDIT MACHINE',
            'mainContent' => 'admin/add-edit-lab-view',
            'machineData' => $machine
        );
        $this->load->view('admin/layout/layout', $data);
    }

    public function deleteLab($id)
    {
        $this->lab_model->delete_machine($id);
        $this->session->set_flashdata('error_message', 'Machine Deleted');
        redirect('manage-lab', 'refresh');
    }

    public function changeLabStatus($id, $status)
    {
        $this->db->where('id', (int) $id)->update('ju_lab_machine', array('publisher' => $status ? 1 : 0));
        $this->session->set_flashdata('success_message', 'Status Update Successfully');
        redirect('manage-lab', 'refresh');
    }

    // Uploads the newImage[] files with their newCaption[] texts to the machine.
    // Returns the upload errors as text, empty when every chosen file was saved.
    private function saveNewImages($machineId)
    {
        if (empty($_FILES['newImage']['name']) || !is_array($_FILES['newImage']['name'])) {
            return '';
        }
        $path = './' . Lab_model::IMAGE_DIR;
        if (!is_dir($path)) {
            @mkdir($path, 0755, true);
        }
        $this->load->library('upload');
        $captions = (array) $this->input->post('newCaption', true);
        $order = $this->lab_model->next_image_order($machineId);
        $errors = array();
        foreach ($_FILES['newImage']['name'] as $i => $name) {
            if ($name === '' || $_FILES['newImage']['error'][$i] == UPLOAD_ERR_NO_FILE) {
                continue;
            }
            // The upload library reads one file per field, so hand it each file in turn
            $_FILES['labImage'] = array(
                'name' => $name,
                'type' => $_FILES['newImage']['type'][$i],
                'tmp_name' => $_FILES['newImage']['tmp_name'][$i],
                'error' => $_FILES['newImage']['error'][$i],
                'size' => $_FILES['newImage']['size'][$i]
            );
            $this->upload->initialize(array(
                'upload_path' => $path,
                'allowed_types' => 'gif|jpg|png|jpeg'
            ));
            if (!$this->upload->do_upload('labImage')) {
                $errors[] = html_escape($name) . ' - ' . $this->upload->display_errors('', '');
                continue;
            }
            $fileData = $this->upload->data();
            $this->db->insert('ju_lab_machine_image', array(
                'machineId' => $machineId,
                'image' => $fileData['file_name'],
                'caption' => isset($captions[$i]) ? trim($captions[$i]) : '',
                'sortOrder' => $order++
            ));
        }
        return implode('; ', $errors);
    }
}
