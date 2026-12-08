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
		$page = $this->clampPage($page, $total, $perPage);
		$data = array(
			'publicationList' => $this->db->query("SELECT * FROM ju_publication ORDER BY `date` DESC, id DESC LIMIT ? OFFSET ?", [$perPage, ($page - 1) * $perPage])->result(),
			'paginationLinks' => $this->paginationLinks(base_url('publication'), $total, $perPage, 2)
		);
		$this->load->view('front/publication-view', $data);
	}

	// The requested page number, kept between the first and the last page
	private function clampPage($page, $total, $perPage)
	{
		return min(max(1, (int) $page), max(1, (int) ceil($total / $perPage)));
	}

	// Page links for a list whose page number is the given URL segment: $baseUrl, $baseUrl/2, ...
	// Empty when everything fits on one page.
	private function paginationLinks($baseUrl, $total, $perPage, $uriSegment)
	{
		$this->pagination->initialize(array(
			'base_url' => $baseUrl,
			'first_url' => $baseUrl,
			'total_rows' => $total,
			'per_page' => $perPage,
			'use_page_numbers' => true,
			'uri_segment' => $uriSegment,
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
		return $this->pagination->create_links();
	}

	public function lab()
	{
		$this->load->model('lab_model');
		$ready = $this->lab_model->ensure_tables();
		$this->load->view('front/lab-view', array(
			'labPage' => $ready ? $this->lab_model->get_page() : (object) ['title' => 'Laboratory', 'intro' => ''],
			'machineList' => $ready ? $this->lab_model->get_machines(true) : []
		));
	}

	public function pageNotFound()
	{
		$this->load->view('front/page-not-found-view');
	}
	// One member type, a fixed number of members per page: /group/2, /group/2/2, ...
	public function group($memberType, $page = 1)
	{
		$memberType = (int) $memberType;
		$groupType = $this->db->query("SELECT group_name FROM ju_grouptype WHERE id = ?", [$memberType])->row();
		// "Past ..." member types are shown as a plain list without photos
		$isPastGroup = $groupType && stripos($groupType->group_name, 'past') !== false;
		// The photo cards sit three to a row, so their pages hold whole rows
		$perPage = $isPastGroup ? 10 : 9;
		$total = (int) $this->db->query("SELECT COUNT(*) AS total FROM ju_group WHERE publisher=1 AND memberType=?", [$memberType])->row()->total;
		$page = $this->clampPage($page, $total, $perPage);
		$data = array(
			'groupList' =>  $this->common_model->with_member_names($this->db->query("SELECT * FROM ju_group WHERE publisher=1 AND memberType=? ORDER BY " . $this->common_model->group_order_by() . " LIMIT ? OFFSET ?", [$memberType, $perPage, ($page - 1) * $perPage])->result()),
			'isPastGroup' => $isPastGroup,
			'paginationLinks' => $this->paginationLinks(base_url('group/' . $memberType), $total, $perPage, 3)
		);
		// The page is headed with the name of the member type being shown
		if ($groupType) {
			$data['pageHeading'] = $groupType->group_name;
		}
		$this->load->view('front/group-view', $data);
	}

	// "Past Group Members": every "Past ..." member type in one list, one section per type,
	// a fixed number of members per page: /group/past, /group/past/2, ...
	public function pastGroup($page = 1)
	{
		$perPage = 10;
		$typeNames = [];
		foreach ($this->db->query("SELECT * FROM ju_grouptype WHERE id != 3 AND group_name LIKE '%past%' ORDER BY id ASC")->result() as $type) {
			$typeNames[(int) $type->id] = $type->group_name;
		}
		$members = [];
		$total = 0;
		if (count($typeNames)) {
			$typeIds = implode(',', array_keys($typeNames));
			$total = (int) $this->db->query("SELECT COUNT(*) AS total FROM ju_group WHERE publisher=1 AND memberType IN ($typeIds)")->row()->total;
			$page = $this->clampPage($page, $total, $perPage);
			$members = $this->common_model->with_member_names($this->db->query("SELECT * FROM ju_group WHERE publisher=1 AND memberType IN ($typeIds) ORDER BY memberType ASC, " . $this->common_model->group_order_by() . " LIMIT ? OFFSET ?", [$perPage, ($page - 1) * $perPage])->result());
		}
		// A member type that runs over a page break is headed again on the next page
		$sections = [];
		foreach ($members as $member) {
			$typeId = (int) $member->memberType;
			if (!isset($sections[$typeId])) {
				$sections[$typeId] = ['title' => $typeNames[$typeId], 'members' => []];
			}
			$sections[$typeId]['members'][] = $member;
		}
		$data = array(
			'groupList' => [],
			'groupSections' => count($sections) ? array_values($sections) : [['title' => null, 'members' => []]],
			'isPastGroup' => true,
			'paginationLinks' => $this->paginationLinks(base_url('group/past'), $total, $perPage, 3)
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
		if ($memberDetails) {
			$this->common_model->with_member_names([$memberDetails]);
		}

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
