<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Task_model');
        $this->load->helper(['html', 'text']);

        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $this->load->view('dashboard');
    }

    public function get_tasks()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct script access allowed', 403);
        }

        $user_id = $this->session->userdata('user_id');
        $tasks = $this->Task_model->getAll($user_id);

        $data = [];
        foreach ($tasks as $task) {
            $data[] = [
                'id' => $task->id,
                'title' => html_escape($task->title),
                'description' => character_limiter(strip_tags($task->description), 50),
                'status' => $task->status,
                'due_date' => $task->due_date,
                'created_at' => date('Y-m-d', strtotime($task->created_at)),
            ];
        }

        echo json_encode(['status' => 'success', 'data' => $data]);
    }

    public function add_task()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct script access allowed', 403);
        }

        $user_id = $this->session->userdata('user_id');

        $this->form_validation->set_rules('title', 'Title', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('description', 'Description', 'trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Pending,Completed]');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required|callback_valid_future_date');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
            return;
        }

        $data = [
            'user_id' => $user_id,
            'title' => $this->input->post('title', TRUE),
            'description' => $this->input->post('description', TRUE),
            'status' => $this->input->post('status', TRUE),
            'due_date' => $this->input->post('due_date', TRUE),
        ];

        $this->Task_model->insert($data);
        echo json_encode(['status' => 'success', 'message' => 'Task added successfully']);
    }

    public function edit_task($id)
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct script access allowed', 403);
        }

        $user_id = $this->session->userdata('user_id');
        $task = $this->Task_model->getById($id, $user_id);

        if (!$task) {
            echo json_encode(['status' => 'error', 'message' => 'Task not found']);
            return;
        }

        echo json_encode(['status' => 'success', 'data' => [
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'due_date' => $task->due_date,
        ]]);
    }

    public function update_task($id)
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct script access allowed', 403);
        }

        $user_id = $this->session->userdata('user_id');
        $task = $this->Task_model->getById($id, $user_id);

        if (!$task) {
            echo json_encode(['status' => 'error', 'message' => 'Task not found']);
            return;
        }

        $this->form_validation->set_rules('title', 'Title', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('description', 'Description', 'trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Pending,Completed]');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required|callback_valid_future_date');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
            return;
        }

        $data = [
            'title' => $this->input->post('title', TRUE),
            'description' => $this->input->post('description', TRUE),
            'status' => $this->input->post('status', TRUE),
            'due_date' => $this->input->post('due_date', TRUE),
        ];

        $this->Task_model->update($id, $user_id, $data);
        echo json_encode(['status' => 'success', 'message' => 'Task updated successfully']);
    }

    public function delete_task($id)
    {
        if (!$this->input->is_ajax_request()) {
            show_error('No direct script access allowed', 403);
        }

        $user_id = $this->session->userdata('user_id');
        $this->Task_model->delete($id, $user_id);

        echo json_encode(['status' => 'success', 'message' => 'Task deleted successfully']);
    }

    public function valid_future_date($date)
    {
        if (strtotime($date) < strtotime(date('Y-m-d'))) {
            $this->form_validation->set_message('valid_future_date', 'The Due Date field must be today or in the future.');
            return FALSE;
        }
        return TRUE;
    }
}
