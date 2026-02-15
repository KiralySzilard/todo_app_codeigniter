<?php

namespace App\Controllers;

use App\Models\TaskModel;

class Tasks extends BaseController
{
    protected $taskModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
        //
        $session = session();
        if (!$session->get('logged_in')) {
            redirect()->to('/auth/login')->send();
            exit;
        }
        //
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('auth/login'));
    }



    public function index()
    {
        $model = new \App\Models\TaskModel();

        $query = $this->request->getGet('q');
        $status = $this->request->getGet('status');

        if ($query) {
            $model->like('title', $query);
        }
        if ($status && in_array($status, ['pending', 'done'])) {
            $model->where('status', $status);
        }
        $tasks = $model->findAll();

        return view('tasks/index', [
            'tasks' => $tasks,
            'query' => $query,
            'statusFilter' => $status
        ]);
    }



    public function new()
    {
        return view('tasks/new');
    }

    public function create()
    {
        if (!$this->validate([
            'title' => 'required|min_length[5]',
            'status' => 'required|in_list[pending,done]',
        ])) {
            return view('tasks/new', [
                'validation' => $this->validator
            ]);
        }


        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status'),
        ];

        $this->taskModel->insert($data);
        session()->setFlashdata('success', 'Uj feladat sikeresen letrehozva!');
        return redirect()->to('/tasks');
    }

    public function edit($id)
    {
        $task = $this->taskModel->find($id);

        if (!$task) {
            session()->setFlashdata('error', "A feladat nem található (ID: $id).");
            return redirect()->to('/tasks');
        }

        return view('tasks/edit', [
            'task' => $task
        ]);
    }


    public function update($id)
    {
        $task = $this->taskModel->find($id);

        if (!$task) {
            session()->setFlashdata('error', "A feladat nem található (ID: $id).");
            return redirect()->to('/tasks');
        }

        // Validáció
        if (!$this->validate([
            'title'  => 'required|min_length[5]',
            'status' => 'required|in_list[pending,done]',
        ])) {
            return view('tasks/edit', [
                'task'       => $task,
                'validation' => $this->validator
            ]);
        }

        $data = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
        ];

        $this->taskModel->update($id, $data);
        session()->setFlashdata('success', 'A feladat sikeresen frissítve!');
        return redirect()->to('/tasks');
    }

    public function delete($id)
    {
        $task = $this->taskModel->find($id);

        if (!$task) {
            session()->setFlashdata('error', "A feladat nem található (ID: $id).");
            return redirect()->to('/tasks');
        }

        $this->taskModel->delete($id);
        session()->setFlashdata('success', 'A feladat sikeresen törölve!');
        return redirect()->to('/tasks');
    }


    public function toggleStatus($id)
    {
        $task = $this->taskModel->find($id);

        if (!$task) {
            return $this->response->setJSON(['success' => false]);
        }

        $newStatus = $task['status'] === 'pending' ? 'done' : 'pending';

        $this->taskModel->update($id, ['status' => $newStatus]);

        return $this->response->setJSON([
            'success' => true,
            'status' => $newStatus
        ]);
    }
}
