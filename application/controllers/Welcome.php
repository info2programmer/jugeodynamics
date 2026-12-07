<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	public function index()
	{
		$data = array(
			'newsList' => $this->db->query("SELECT * FROM ju_news WHERE publish=1 ORDER BY id DESC")->result()
		);
		$this->load->view('front/home-view', $data);
	}

	public function research()
	{
		$data = array(
			'researchList' => $this->db->query("SELECT * FROM ju_research WHERE publisher=1 ORDER BY id ASC")->result()
		);
		$this->load->view('front/research-view', $data);
	}

	// Publications, newest year first, a fixed number per page: /publication, /publication/2, ...
	public function publication($page = 1)
	{
		$perPage = 10;
		$total = (int) $this->db->query("SELECT COUNT(*) AS total FROM ju_publication")->row()->total;
		$lastPage = max(1, (int) ceil($total / $perPage));
		$page = min(max(1, (int) $page), $lastPage);

		$this->pagination->initialize(array(
			'base_url' => base_url('publication'),
			'first_url' => base_url('publication'),
			'total_rows' => $total,
			'per_page' => $perPage,
			'use_page_numbers' => true,
			'uri_segment' => 2,
			'num_links' => 2,
			// Bootstrap 4 pagination markup
			'full_tag_open' => '<ul class="pagination justify-content-center flex-wrap">',
			'full_tag_close' => '</ul>',
			'attributes' => array('class' => 'page-link'),
			'first_link' => 'First',
			'last_link' => 'Last',
			'prev_link' => '&laquo;',
			'next_link' => '&raquo;',
			'first_tag_open' => '<li class="page-item">',
			'first_tag_close' => '</li>',
			'last_tag_open' => '<li class="page-item">',
			'last_tag_close' => '</li>',
			'prev_tag_open' => '<li class="page-item">',
			'prev_tag_close' => '</li>',
			'next_tag_open' => '<li class="page-item">',
			'next_tag_close' => '</li>',
			'num_tag_open' => '<li class="page-item">',
			'num_tag_close' => '</li>',
			'cur_tag_open' => '<li class="page-item active"><span class="page-link">',
			'cur_tag_close' => '</span></li>'
		));

		$data = array(
			'publicationList' => $this->db->query("SELECT * FROM ju_publication ORDER BY `date` DESC, id DESC LIMIT ? OFFSET ?", [$perPage, ($page - 1) * $perPage])->result(),
			'paginationLinks' => $this->pagination->create_links()
		);
		$this->load->view('front/publication-view', $data);
	}

	public function lab()
	{
		$this->load->view('front/lab-view');
	}

	public function pageNotFound()
	{
		$this->load->view('front/page-not-found-view');
	}
	public function group($memberType)
	{
		$groupType = $this->db->query("SELECT group_name FROM ju_grouptype WHERE id = ?", [(int) $memberType])->row();
		$data = array(
			'groupList' =>  $this->db->query("SELECT * FROM ju_group WHERE publisher=1 AND memberType=? ORDER BY " . $this->common_model->group_order_by(), [(int) $memberType])->result(),
			// "Past ..." member types are shown as a plain list without photos
			'isPastGroup' => $groupType && stripos($groupType->group_name, 'past') !== false
		);
		// The page is headed with the name of the member type being shown
		if ($groupType) {
			$data['pageHeading'] = $groupType->group_name;
		}
		$this->load->view('front/group-view', $data);
	}

	// "Past Group Members": every "Past ..." member type on one page, one section per type
	public function pastGroup()
	{
		$types = $this->db->query("SELECT * FROM ju_grouptype WHERE id != 3 AND group_name LIKE '%past%' ORDER BY id ASC")->result();
		$sections = [];
		foreach ($types as $type) {
			$sections[] = [
				'title' => $type->group_name,
				'members' => $this->db->query("SELECT * FROM ju_group WHERE publisher=1 AND memberType=? ORDER BY " . $this->common_model->group_order_by(), [(int) $type->id])->result()
			];
		}
		$data = array(
			'groupList' => [],
			'groupSections' => $sections,
			'isPastGroup' => true
		);
		$this->load->view('front/group-view', $data);
	}

	public function contact()
	{
		$this->load->view('front/contact-view');
	}

	public function memberDetails()
	{
		$memberId = (int) $this->input->post('memberId', true);
		$memberDetails = $this->db->query("SELECT * FROM ju_group WHERE id = ? AND publisher=1", [$memberId])->row();

		echo json_encode(['memberDetails' => $memberDetails]);
	}

	public function SendMessage()
	{
		$name = $this->input->post('name', true);
		$email = $this->input->post('email', true);
		$phone = $this->input->post('phone', true);
		$message = $this->input->post('message', true);

		$msgBody = '';

		$msgBody .= '<strong>Name : </strong> ' . $name . '<br>';
		$msgBody .= '<strong>Email : </strong> ' . $email . '<br>';
		$msgBody .= '<strong>Phone : </strong> ' . $phone . '<br>';
		$msgBody .= '<strong>Message : </strong> ' . $message . '<br>';

		$subject = 'Website Enquiry ' . date('Y-m-d h:i:s a');
		$email = 'jugeodynamics@gmail.com';

		$this->common_model->send_smtpmail($email, $subject, $msgBody);

		echo json_encode(['status' => 1]);
	}
}
