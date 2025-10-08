<?php

class model extends CI_Model {

    public function my_insert($table, $data) {
        return $this->db->insert($table, $data);
    }

    public function my_select($table, $column, $where = NULL) {
        $this->db->select($column);
        $this->db->from($table);

        if (isset($where)) {
            $this->db->where($where);
        }
        $record = $this->db->get();

        return $record->result();
    }

    public function my_query($sql) {
        return $this->db->query($sql)->result();
    }

    public function my_delete($table, $where) {
        return $this->db->delete($table, $where);
    }

    public function my_update($table, $data, $where) {
        return $this->db->update($table, $data, $where);
    }

    public function mailer($to, $subject, $msg) {
        $config = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'ssl://smtp.gmail.com',
            'smtp_port' => 465,
            'smtp_user' => 'sweetliving2288@gmail.com',
            'smtp_pass' => '8200220082',
            'mailtype' => 'html',
            'charset' => 'iso-8859-1',
            'wordwrap' => TRUE
        );
        $message = "$msg";
        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");
        $this->email->from('sweetliving2288@gmail.com');
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($message);
        if ($this->email->send()) {
            return 1;
        } else {
            show_error($this->email->print_debugger());
        }
    }

//    public function get_all($table,$limit=NULL,$offset=NULL)
//    {
//        
//    $query= $this->db->get($table,$limit,$offset);
//    return $query->result();
//        
//    }
//    
//    public function count_all($table) {
//        
//        $query=$this->db->get($table);
//        return $query->num_rows();
//        
//    }
}
