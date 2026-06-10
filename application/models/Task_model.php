<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model
{
    public function getAll($user_id)
    {
        return $this->db->get_where('tasks', ['user_id' => $user_id])->result();
    }

    public function getById($id, $user_id)
    {
        return $this->db->get_where('tasks', ['id' => $id, 'user_id' => $user_id])->row();
    }

    public function insert($data)
    {
        $this->db->insert('tasks', $data);
        return $this->db->insert_id();
    }

    public function update($id, $user_id, $data)
    {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('tasks', $data);
    }

    public function delete($id, $user_id)
    {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->delete('tasks');
    }

    public function countTodayTasks($user_id)
    {
        $today = date('Y-m-d');
        return $this->db->where('user_id', $user_id)->where('DATE(created_at)', $today)->from('tasks')->count_all_results();
    }
}
