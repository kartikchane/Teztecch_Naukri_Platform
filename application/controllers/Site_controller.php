<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Site_controller extends CI_controller {
	public function __construct(){  
		parent::__construct(); 
		$this->load->helper("url");
		$this->load->library(array("form_validation","session"));
		$this->load->model('Job_model');
	}
	public function aboutus() {
		$rows['title'] = 'About Us - Teztecch Naukri';
		$rows['menu'] = array('name' => 'aboutus');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/aboutus', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function contactus() {
		$rows['title'] = 'Contact Us - Teztecch Naukri';
		$rows['menu'] = array('name' => 'contactus');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/contactus', $rows);
		$this->load->view('front/layout/footer', $rows);
	}

	public function setting() {
		$rows['title'] = 'Settings - Teztecch Naukri';
		$rows['menu'] = array('name' => 'setting');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/setting', $rows);
		$this->load->view('front/layout/footer', $rows);
	}

	public function founder() {
		$rows['title'] = 'Founder - Teztecch Naukri';
		$rows['menu'] = array('name' => 'founder');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/founder', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function home() {
		$rows['title'] = 'Home - Teztecch Naukri';
		$rows['menu'] = array('name' => 'home');
		$rows['featured_jobs'] = $this->Job_model->get_all_jobs(6);
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/home', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function index() {
		$rows['title'] = 'Teztecch Naukri - Home';
		$rows['menu'] = array('name' => 'index');
		$rows['featured_jobs'] = $this->Job_model->get_all_jobs(6);
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/index', $rows);
		$this->load->view('front/layout/footer', $rows);
		
	}
	public function profile() {
		$rows['title'] = 'Profile - Teztecch Naukri';
		$rows['menu'] = array('name' => 'profile');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/profile', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function privacy() {
		$rows['title'] = 'Privacy Policy - Teztecch Naukri';
		$rows['menu'] = array('name' => 'privacy');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/privacy', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function Termandcondition() {
		$rows['title'] = 'Terms and Conditions - Teztecch Naukri';
		$rows['menu'] = array('name' => 'Termandcondition');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/Termandcondition', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function login() {
		$rows['title'] = 'Login - Teztecch Naukri';
		$rows['menu'] = array('name' => 'login');
		$this->load->view('front/login', $rows);
	}
	public function register() {
		$rows['title'] = 'Register - Teztecch Naukri';
		$rows['menu'] = array('name' => 'register');
		$this->load->view('front/register', $rows);
	}
	public function config() {
		$rows['title'] = 'Configuration - Teztecch Naukri';
		$rows['menu'] = array('name' => 'config');
		$this->load->view('front/config', $rows);
	}
	public function post_a_job() {
		$rows['title'] = 'post_a_job - Teztecch Naukri';
		$rows['menu'] = array('name' => 'post_a_job');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/post_a_job', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function messages() {
		$rows['title'] = 'Messages - Teztecch Naukri';
		$rows['menu'] = array('name' => 'messages');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/messages', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function alerts() {
		$rows['title'] = 'Alerts - Teztecch Naukri';
		$rows['menu'] = array('name' => 'alerts');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/alerts', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function blog() {
		$rows['title'] = 'Blog - Teztecch Naukri';
		$rows['menu'] = array('name' => 'blog');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/blog', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function help() {
		$rows['title'] = 'Blog - Teztecch Naukri';
		$rows['menu'] = array('name' => 'Help');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/help', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function privacy_centre() {
		$rows['title'] = 'Blog - Teztecch Naukri';
		$rows['menu'] = array('name' => 'Privacy Centre');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/privacy_centre', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function my_reviews() {
		$rows['title'] = 'Blog - Teztecch Naukri';
		$rows['menu'] = array('name' => 'my reviews');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/my_reviews', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function pricing() {
		$rows['title'] = 'Blog - Teztecch Naukri';
		$rows['menu'] = array('name' => 'Pricing');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/pricing', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function careers() {
		$rows['title'] = 'Blog - Teztecch Naukri';
		$rows['menu'] = array('name' => 'Careers');
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/careers', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	
	// Category Jobs Page
	public function category($category_name = '') {
		if (empty($category_name)) {
			redirect('site_controller/index');
		}
		
		// Convert URL format back to category name (replace %20 with space, handle &)
		$category = urldecode(str_replace('-', ' & ', $category_name));
		$rows['title'] = $category . ' Jobs - Teztecch Naukri';
		$rows['menu'] = array('name' => 'jobs');
		$rows['category'] = $category;
		$rows['jobs'] = $this->Job_model->get_jobs_by_category($category);
		
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/category_jobs', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	
	// All Jobs Page
	public function all_jobs() {
		$rows['title'] = 'All Jobs - Teztecch Naukri';
		$rows['menu'] = array('name' => 'jobs');
		$rows['jobs'] = $this->Job_model->get_all_jobs();
		
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/all_jobs', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	
	// Job Details Page
	public function job_details($job_id = '') {
		if (empty($job_id)) {
			redirect('site_controller/index');
		}
		
		$job = $this->Job_model->get_job_by_id($job_id);
		
		if (empty($job)) {
			redirect('site_controller/index');
		}
		
		$rows['title'] = $job['title'] . ' - Teztecch Naukri';
		$rows['menu'] = array('name' => 'job_details');
		$rows['job'] = $job;
		
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/job_details', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	
	// Apply for Job
	public function apply_job($job_id = '') {
		if (empty($job_id)) {
			redirect('site_controller/index');
		}
		
		$job = $this->Job_model->get_job_by_id($job_id);
		
		if (empty($job)) {
			redirect('site_controller/index');
		}
		
		if ($this->input->method() == 'post') {
			$this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
			$this->form_validation->set_rules('phone', 'Phone', 'required|trim');
			$this->form_validation->set_rules('experience', 'Experience', 'required|trim');
			$this->form_validation->set_rules('notice_period', 'Notice Period', 'required|trim');
			
			if ($this->form_validation->run() == TRUE) {
				$data = array(
					'job_id' => $job_id,
					'full_name' => $this->input->post('full_name'),
					'email' => $this->input->post('email'),
					'phone' => $this->input->post('phone'),
					'experience' => $this->input->post('experience'),
					'current_ctc' => $this->input->post('current_ctc'),
					'expected_ctc' => $this->input->post('expected_ctc'),
					'notice_period' => $this->input->post('notice_period'),
					'cover_letter' => $this->input->post('cover_letter'),
					'applied_date' => date('Y-m-d H:i:s')
				);
				
				if ($this->Job_model->submit_application($data)) {
					$this->session->set_flashdata('success', 'Application submitted successfully!');
					redirect('site_controller/job_details/' . $job_id);
				} else {
					$this->session->set_flashdata('error', 'Failed to submit application. Please try again.');
				}
			}
		}
		
		$rows['title'] = 'Apply for ' . $job['title'] . ' - Teztecch Naukri';
		$rows['menu'] = array('name' => 'apply_job');
		$rows['job'] = $job;
		
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/apply_job', $rows);
		$this->load->view('front/layout/footer', $rows);
	}


}
