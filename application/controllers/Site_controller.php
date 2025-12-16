<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Site_controller extends CI_controller {
	public function __construct(){  
		parent::__construct(); 
		// $this->load->helper("url");
		// $this->load->library(array("form_validation","session"));
		// $this->load->model(array('User_model'));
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
		$this->load->view('front/layout/header', $rows);
		$this->load->view('front/home', $rows);
		$this->load->view('front/layout/footer', $rows);
	}
	public function index() {
		$rows['title'] = 'Teztecch Naukri - Home';
		$rows['menu'] = array('name' => 'index');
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


}
