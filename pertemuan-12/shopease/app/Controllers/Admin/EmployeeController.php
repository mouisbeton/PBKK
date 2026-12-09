<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Latihan: CRUD data karyawan memakai EmployeeModel. */
class EmployeeController extends BaseController
{
    protected EmployeeModel $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        $filters = [
            'q'        => trim((string) $this->request->getGet('q')),
            'position' => (string) $this->request->getGet('position'),
            'status'   => (string) $this->request->getGet('status'),
            'archived' => $this->request->getGet('archived') === '1',
        ];
        $model = $this->employeeModel->search($filters['q'], $filters['position'], $filters['status']);
        if ($filters['archived']) {
            $model->onlyDeleted();
        }

        return view('admin/employees/index', [
            'title'     => 'Data Karyawan',
            'employees' => $model->paginate(10),
            'pager'     => $this->employeeModel->pager,
            'filters'   => $filters,
            'archived'  => $this->employeeModel->onlyDeleted()->countAllResults(),
        ]);
    }

    public function create()
    {
        return view('admin/employees/form', ['title' => 'Tambah Karyawan', 'employee' => null]);
    }

    public function store()
    {
        $data = $this->payload();
        if (! $this->employeeModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->employeeModel->errors());
        }

        return redirect()->to('/admin/employees')->with('success', 'Karyawan ' . $data['name'] . ' berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin/employees/form', ['title' => 'Edit Karyawan', 'employee' => $this->findOrFail((int) $id)]);
    }

    public function update($id)
    {
        $employee = $this->findOrFail((int) $id);
        $data     = $this->payload() + ['id_employee' => $employee['id_employee']];
        if (! $this->employeeModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->employeeModel->errors());
        }

        return redirect()->to('/admin/employees')->with('success', 'Data ' . $data['name'] . ' berhasil diperbarui.');
    }

    /** Soft delete: baris tidak dihapus permanen, hanya diberi deleted_at. */
    public function delete($id)
    {
        $employee = $this->findOrFail((int) $id);
        $this->employeeModel->delete($employee['id_employee']);

        return redirect()->to('/admin/employees')->with('success', 'Karyawan ' . $employee['name'] . ' dipindahkan ke arsip.');
    }

    public function restore($id)
    {
        $employee = $this->employeeModel->onlyDeleted()->find((int) $id) ?? throw PageNotFoundException::forPageNotFound();
        // deleted_at tidak termasuk allowedFields, sehingga proteksi field dimatikan khusus untuk pemulihan.
        $this->employeeModel->protect(false)->update($employee['id_employee'], ['deleted_at' => null]);
        $this->employeeModel->protect(true);

        return redirect()->to('/admin/employees')->with('success', 'Karyawan ' . $employee['name'] . ' dipulihkan dari arsip.');
    }

    private function payload(): array
    {
        return [
            'nip'       => strtoupper(trim((string) $this->request->getPost('nip'))),
            'name'      => trim((string) $this->request->getPost('name')),
            'email'     => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'     => trim((string) $this->request->getPost('phone')),
            'position'  => (string) $this->request->getPost('position'),
            'hire_date' => (string) $this->request->getPost('hire_date'),
            'salary'    => (string) $this->request->getPost('salary'),
            'status'    => (string) $this->request->getPost('status'),
        ];
    }

    private function findOrFail(int $id): array
    {
        return $this->employeeModel->find($id) ?? throw PageNotFoundException::forPageNotFound('Karyawan tidak ditemukan.');
    }
}
