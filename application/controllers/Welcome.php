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

	public function publication()
	{
		$this->load->view('front/publication-view');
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
			'groupList' =>  $this->db->query("SELECT * FROM ju_group WHERE publisher=1 AND memberType=? ORDER BY dateTime ASC", [(int) $memberType])->result(),
			// "Past ..." member types are shown as a plain list without photos
			'isPastGroup' => $groupType && stripos($groupType->group_name, 'past') !== false
		);
		if ($data['isPastGroup']) {
			$data['pageHeading'] = $groupType->group_name;
		}
		$this->load->view('front/group-view', $data);
	}

	// "Past Group Members": every "Past ..." member type on one page, one section per type
	public function pastGroup()
	{
		// Post-doctoral types first, then the rest in the order they were created
		$types = $this->db->query("SELECT * FROM ju_grouptype WHERE id != 3 AND group_name LIKE '%past%' ORDER BY (group_name LIKE '%post%') DESC, id ASC")->result();
		$sections = [];
		foreach ($types as $type) {
			$sections[] = [
				'title' => trim(preg_replace('/\bpast\b/i', '', $type->group_name)),
				'members' => $this->db->query("SELECT * FROM ju_group WHERE publisher=1 AND memberType=? ORDER BY dateTime ASC", [(int) $type->id])->result()
			];
		}
		$data = array(
			'groupList' => [],
			'groupSections' => $sections,
			'isPastGroup' => true,
			'pageHeading' => 'Past Group Members'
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
