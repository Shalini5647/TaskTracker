<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginHook
{
    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    public function generateRandomTask()
    {
        $class = $this->CI->router->fetch_class();
        $method = $this->CI->router->fetch_method();

        if ($class !== 'auth' || !in_array($method, ['checkLogin', 'storeUser'])) {
            return;
        }

        $user_id = $this->CI->session->userdata('user_id');

        $last_date = $this->CI->session->userdata('last_task_date');
        $today = date('Y-m-d');

        if ($last_date === $today) {
            return;
        }

        if (!$user_id) {
            return;
        }

        $existing = $this->CI->db->where('user_id', $user_id)->where('DATE(created_at)', $today)->from('tasks')->count_all_results();
        if ($existing > 0) {
            $this->CI->session->set_userdata('last_task_date', $today);
            return;
        }

        $titles = [
            'Review pending reports',
            'Update project documentation',
            'Send weekly status email',
            'Prepare meeting agenda',
            'Test new feature',
            'Fix login page bug',
            'Complete code review',
            'Update database schema',
            'Write unit tests',
            'Deploy hotfix',
        ];

        $descriptions = [
            'Review the pending reports for the week and send summary.',
            'Keep project documentation up to date with latest changes.',
            'Send the weekly status email to the team.',
            'Prepare the agenda for tomorrow\'s meeting.',
            'Test the newly developed feature before release.',
            'Fix the bug reported on the login page.',
            'Review the pull request and leave comments.',
            'Update the database schema with the latest changes.',
            'Write unit tests for the new module.',
            'Deploy the hotfix to the production server.',
        ];

        $index = array_rand($titles);
        $dueDate = date('Y-m-d', strtotime('+' . rand(1, 7) . ' days'));

        $data = [
            'user_id' => $user_id,
            'title' => $titles[$index],
            'description' => $descriptions[$index],
            'status' => 'Pending',
            'due_date' => $dueDate,
        ];

        $this->CI->db->insert('tasks', $data);
        $this->CI->session->set_userdata('last_task_date', $today);
    }
}
