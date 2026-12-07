<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Group_managment extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    date_default_timezone_set('Asia/Kolkata');
    if (!$this->session->userdata('adminlogin')) {
      redirect('manage-website', 'refresh');
    }
  }


  // This Function For Group Listing View
  public function index()
  {
    $data = array(
      'title' => "Manage home page group",
      'pageName' => 'GROUP MANAGEMENT',
      'mainContent' => 'admin/group-list-view',
      'groupList' => $this->common_model->find_data(['name' => 'ju_group'], 'array')
    );
    $this->load->view('admin/layout/layout', $data);
  }

  // This Function For Group ADD View
  public function create()
  {
    if ($this->input->post('btnSubmit') == "submit") {
      $this->form_validation->set_rules('name', 'Group Member Name', 'trim|required');


      if ($this->form_validation->run() == false) {
        $this->session->set_flashdata('error_message', validation_errors());
        redirect('create-group', 'refresh');
      } else {
        $data = array(
          'name' => $this->input->post('name', true),
          'memberType' => $this->input->post('memberType', true),
          'image' => $this->common_model->upload_image('imageFile', './assets/front/group-image/', 'create-group'),
          'about' => $this->input->post('about'),
          'link1' => $this->input->post('link1', true),
          'link2' => $this->input->post('link2', true),
          'publisher' => 1
        );
        $data = $this->withCurrentPosition($data);
        $data = $this->withSortOrder($data);
        $this->common_model->insert_record('ju_group', $data);
        $this->session->set_flashdata('success_message', 'Group Insert Successfully');
        redirect('manage-group', 'refresh');
      }
    }
    $data = array(
      'title' => "Create new group",
      'pageName' => 'NEW GROUP MEMBER',
      'mainContent' => 'admin/add-edit-group-view',
      'memberType' => $this->db->query("SELECT * FROM `ju_grouptype`")->result(),
    );
    $this->load->view('admin/layout/layout', $data);
  }



  // This function for delete Group
  public function deleteGroup($id, $image)
  {
    $this->common_model->delete_record('id', $id, 'ju_group');
    unlink("assets/front/group-image/" . $image);
    $this->session->set_flashdata('error_message', 'Group Image Deleted');
    redirect('manage-group', 'refresh');
  }

  public function changeGroupStatus($id, $status)
  {
    $object = array(
      'publisher' => $status
    );
    $this->common_model->updateData($id, 'id', $object, 'ju_group');
    $this->session->set_flashdata('success_message', 'Status Update Successfully');
    redirect('manage-group', 'refresh');
  }

  // This Function For Add Group
  public function editGroup($id)
  {
    if ($this->input->post('btnSubmit') == "submit") {
      $this->form_validation->set_rules('name', 'Group Member Name', 'trim|required');



      if ($this->form_validation->run() == false) {
        $this->session->set_flashdata('error_message', validation_errors());
        redirect('home/editGroup/' . $id, 'refresh');
      } else {
        $image = $this->input->post('txtOldImage');
        if (!empty($_FILES['imageFile']['tmp_name'])) {
          unlink("assets/front/group-image/" . $image);
          $image = $this->common_model->upload_image('imageFile', './assets/front/group-image/', 'home/editGroup/' . $id);
        }

        $data = array(
          'name' => $this->input->post('name', true),
          'memberType' => $this->input->post('memberType', true),
          'image' =>  $image,
          'about' => $this->input->post('about'),
          'link1' => $this->input->post('link1', true),
          'link2' => $this->input->post('link2', true),
          'publisher' => 1,

        );
        $data = $this->withCurrentPosition($data);
        $data = $this->withSortOrder($data, $id);
        $this->common_model->updateData($id, 'id', $data, 'ju_group');
        $this->session->set_flashdata('success_message', 'Group Edited Successfully');
        redirect('manage-group', 'refresh');
      }
    }
    $data = array(
      'title' => "Update group",
      'pageName' => 'EDIT GROUP',
      'mainContent' => 'admin/add-edit-group-view',
      'groupData' => $this->common_model->find_data(['name' => 'ju_group'], 'row', '', ['id' => $id]),

      'memberType' => $this->db->query("SELECT * FROM `ju_grouptype`")->result(),
    );
    $this->load->view('admin/layout/layout', $data);
  }

  // Arrange the order in which members are shown on the website, one list per member type
  public function order()
  {
    $hasColumn = $this->ensureSortOrderColumn();
    if ($this->input->post('btnSubmit') == "submit") {
      if (!$hasColumn) {
        $this->session->set_flashdata('error_message', 'The order could not be saved: the sortOrder column is missing from the ju_group table');
        redirect('order-group', 'refresh');
      }
      $order = $this->input->post('order');
      if (is_array($order)) {
        foreach ($order as $typeId => $memberIds) {
          if (!is_array($memberIds)) {
            continue;
          }
          $position = 0;
          foreach ($memberIds as $memberId) {
            $this->db->query("UPDATE ju_group SET sortOrder = ? WHERE id = ? AND memberType = ?", [++$position, (int) $memberId, (int) $typeId]);
          }
        }
      }
      $this->session->set_flashdata('success_message', 'Member Order Saved Successfully');
      redirect('order-group', 'refresh');
    }

    $sections = [];
    foreach ($this->db->query("SELECT * FROM `ju_grouptype` ORDER BY id ASC")->result() as $type) {
      $members = $this->db->query("SELECT id, name, image, publisher FROM ju_group WHERE memberType = ? ORDER BY " . $this->common_model->group_order_by(), [(int) $type->id])->result();
      if (count($members)) {
        $sections[] = ['type' => $type, 'members' => $members];
      }
    }
    $data = array(
      'title' => "Arrange group member order",
      'pageName' => 'ARRANGE MEMBER ORDER',
      'mainContent' => 'admin/group-order-view',
      'sections' => $sections,
      'hasColumn' => $hasColumn
    );
    $this->load->view('admin/layout/layout', $data);
  }

  // Creates the sortOrder column on first use. Returns false when it is missing and cannot be created.
  private function ensureSortOrderColumn()
  {
    if ($this->db->field_exists('sortOrder', 'ju_group')) {
      return true;
    }
    $dbDebug = $this->db->db_debug;
    $this->db->db_debug = false;
    try {
      $created = (bool) $this->db->query("ALTER TABLE ju_group ADD COLUMN sortOrder INT NOT NULL DEFAULT 0");
    } catch (Throwable $e) {
      $created = false;
    }
    $this->db->db_debug = $dbDebug;
    // field_exists() answers from a per-request cache, which still describes the table without the column
    unset($this->db->data_cache['field_names']);
    return $created;
  }

  // A new member, or one moved to another member type, goes to the end of that type's order
  private function withSortOrder($data, $id = null)
  {
    if (!$this->ensureSortOrderColumn()) {
      return $data;
    }
    if ($id !== null) {
      $current = $this->db->query("SELECT memberType FROM ju_group WHERE id = ?", [(int) $id])->row();
      if ($current && $current->memberType == $data['memberType']) {
        return $data;
      }
    }
    $last = $this->db->query("SELECT MAX(sortOrder) AS lastOrder FROM ju_group WHERE memberType = ?", [(int) $data['memberType']])->row();
    $data['sortOrder'] = (int) $last->lastOrder + 1;
    return $data;
  }

  // Adds the "what he/she is doing now" text to the row being saved.
  // It is kept only for a "Past ..." member type and cleared for every other type.
  private function withCurrentPosition($data)
  {
    if (!$this->db->field_exists('currentPosition', 'ju_group')) {
      return $data;
    }
    $type = $this->db->query("SELECT group_name FROM `ju_grouptype` WHERE id = ?", [(int) $data['memberType']])->row();
    $isPast = $type && stripos($type->group_name, 'past') !== false;
    $data['currentPosition'] = $isPast ? trim((string) $this->input->post('currentPosition', true)) : null;
    return $data;
  }
}
