<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\PackageModel;
use App\Models\UserModel;
use App\Libraries\EmailService;
use CodeIgniter\HTTP\ResponseInterface;

class Admin extends BaseController
{
    protected $bookingModel;
    protected $packageModel;
    protected $userModel;
    protected $emailService;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->packageModel = new PackageModel();
        $this->userModel    = new UserModel();
        $this->emailService = new EmailService();
        helper(['form', 'url']);
    }

    public function login()
    {
        if (session()->get('user_role') == 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        return view('admin/login');
    }

    public function loginPost()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->where('role', 'admin')->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'user_role' => $user['role'],
            ]);
            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->back()->withInput()->with('error', 'Invalid credentials');
        }
    }

    public function dashboard()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $data['total_bookings'] = $this->bookingModel->countAll();
        $data['active_bookings'] = $this->bookingModel->where('status', 'confirmed')->countAllResults();
        $data['cancelled_bookings'] = $this->bookingModel->where('status', 'cancelled')->countAllResults();
        $data['users'] = $this->userModel->where('role', 'user')->countAllResults();
        return view('admin/dashboard', $data);
    }

    public function packages()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $data['packages'] = $this->packageModel->findAll();
        return view('admin/packages', $data);
    }

    public function addPackage()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        return view('admin/add_package');
    }

    public function addPackagePost()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $rules = [
            'location' => 'required',
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|decimal',
            'duration' => 'required',
            'images' => 'permit_empty|uploaded[images]|max_size[images,2048]|is_image[images]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'location' => $this->request->getPost('location'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'duration' => $this->request->getPost('duration'),
        ];

        $files = $this->request->getFiles();
        $images = [];
        if (isset($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'uploads/packages', $newName);
                    $images[] = 'uploads/packages/' . $newName;
                }
            }
        }
        $data['images'] = json_encode($images);

        $this->packageModel->save($data);
        return redirect()->to('/admin/packages')->with('success', 'Package added.');
    }

    public function editPackage($id)
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $package = $this->packageModel->find($id);
        if (!$package) {
            return redirect()->to('/admin/packages')->with('error', 'Package not found.');
        }
        $data['package'] = $package;
        return view('admin/edit_package', $data);
    }

    public function editPackagePost($id)
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $rules = [
            'location' => 'required',
            'title' => 'required',
            'description' => 'required',
            'price' => 'required|decimal',
            'duration' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'location' => $this->request->getPost('location'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'duration' => $this->request->getPost('duration'),
        ];

        $files = $this->request->getFiles();
        $images = [];
        if (isset($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'uploads/packages', $newName);
                    $images[] = 'uploads/packages/' . $newName;
                }
            }
        }
        if (!empty($images)) {
            $data['images'] = json_encode($images);
        }

        $this->packageModel->update($id, $data);
        return redirect()->to('/admin/packages')->with('success', 'Package updated.');
    }

    public function deletePackage($id)
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $this->packageModel->delete($id);
        return redirect()->to('/admin/packages')->with('success', 'Package deleted.');
    }

    public function bookings()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $data['bookings'] = $this->bookingModel->findAll();
        return view('admin/bookings', $data);
    }

    public function updateBookingStatus($id)
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }

        $status = $this->request->getPost('status');
        $this->bookingModel->update($id, ['status' => $status]);

        // Send email only for confirmed or cancelled status
        if (in_array($status, ['confirmed', 'cancelled'])) {
            $booking = $this->bookingModel->find($id);
            $user    = $this->userModel->find($booking['user_id']);
            $package = $this->packageModel->find($booking['package_id']);

            if ($user && $package) {
                $this->emailService->sendBookingStatusUpdate($user['email'], [
                    'booking_id'   => $id,
                    'user_name'    => $user['name'],
                    'status'       => $status,
                    'package_title'=> $package['title'],
                    'package_desc' => $package['description'],
                    'location'     => $package['location'],
                    'duration'     => $package['duration'],
                    'price'        => $package['price'],
                    'persons'      => $booking['persons'] ?? 1,
                    'total_amount' => $booking['total_amount'] ?? $package['price'],
                    'travel_date'  => $booking['booking_date'],
                ]);
            }
        }

        return redirect()->to('/admin/bookings')->with('success', 'Status updated.');
    }

    public function users()
    {
        if (session()->get('user_role') != 'admin') {
            return redirect()->to('/admin/login');
        }
        $data['users'] = $this->userModel->where('role', 'user')->findAll();
        return view('admin/users', $data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
