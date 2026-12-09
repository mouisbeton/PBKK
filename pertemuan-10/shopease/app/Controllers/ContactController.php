<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;

class ContactController extends BaseController
{
    public function index()
    {
        return view('pages/contact', ['title' => 'Hubungi Kami']);
    }

    public function send()
    {
        $data  = array_map(static fn ($v) => trim((string) $v), $this->request->getPost(['name', 'email', 'subject', 'message']));
        $model = new ContactMessageModel();
        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('/contact')->with('success', 'Terima kasih, ' . $data['name'] . '. Pesan Anda sudah kami terima.');
    }
}
