<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactMessageModel extends Model
{
    protected $table         = 'contact_messages';
    protected $primaryKey    = 'id_message';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'email', 'subject', 'message'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $validationRules = [
        'name'    => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
        'email'   => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]'],
        'subject' => ['label' => 'Subjek', 'rules' => 'required|min_length[5]|max_length[150]'],
        'message' => ['label' => 'Pesan', 'rules' => 'required|min_length[10]|max_length[2000]'],
    ];
}
