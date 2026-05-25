<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\PackageModel;
use App\Models\UserModel;
use App\Libraries\EmailService;

class User extends BaseController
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

    public function dashboard()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');
        $data['bookings'] = $this->bookingModel->where('user_id', session()->get('user_id'))->orderBy('created_at', 'DESC')->findAll();
        return view('user/dashboard', $data);
    }

    public function book($packageId)
    {
        if (!session()->get('user_id')) return redirect()->to('/login');
        $package = $this->packageModel->find($packageId);
        if (!$package) return redirect()->to('/')->with('error', 'Package not found.');
        return view('user/book', ['package' => $package]);
    }

    public function bookPost($packageId)
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        $rules = [
            'booking_date' => 'required|valid_date[Y-m-d]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookingDate = $this->request->getPost('booking_date');
        if (strtotime($bookingDate) <= strtotime(date('Y-m-d'))) {
            return redirect()->back()->withInput()->with('errors', ['booking_date' => 'Booking date must be a future date.']);
        }

        $package = $this->packageModel->find($packageId);
        if (!$package) return redirect()->to('/')->with('error', 'Package not found.');

        $travelDate  = $this->request->getPost('booking_date');
        $persons     = max(1, (int)$this->request->getPost('persons'));
        $totalAmount = $package['price'] * $persons;
        $specialReq  = $this->request->getPost('special_req');

        $this->bookingModel->save([
            'user_id'        => session()->get('user_id'),
            'package_id'     => $packageId,
            'booking_date'   => $travelDate,
            'persons'        => $persons,
            'total_amount'   => $totalAmount,
            'special_req'    => $specialReq,
            'status'         => 'pending',
            'payment_method' => 'cash',
        ]);

        $bookingId = $this->bookingModel->getInsertID();

        // Send booking confirmation email
        $user = $this->userModel->find(session()->get('user_id'));
        if ($user) {
            $this->emailService->sendBookingConfirmation($user['email'], [
                'booking_id'    => $bookingId,
                'user_name'     => $user['name'],
                'package_title' => $package['title'],
                'package_desc'  => $package['description'],
                'location'      => $package['location'],
                'duration'      => $package['duration'],
                'price'         => $package['price'],
                'persons'       => $persons,
                'total_amount'  => $totalAmount,
                'travel_date'   => $travelDate,
            ]);
        }

        return redirect()->to('/user/dashboard')->with('success', '🎉 Booking confirmed! A confirmation email has been sent to ' . ($user['email'] ?? 'your email') . '.');
    }

    public function cancelBooking($bookingId)
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        $booking = $this->bookingModel->find($bookingId);
        if (!$booking || $booking['user_id'] != session()->get('user_id')) {
            return redirect()->to('/user/dashboard')->with('error', 'Booking not found.');
        }
        if ($booking['status'] === 'cancelled') {
            return redirect()->to('/user/dashboard')->with('error', 'Booking is already cancelled.');
        }
        if ($booking['booking_date'] <= date('Y-m-d')) {
            return redirect()->to('/user/dashboard')->with('error', 'Cannot cancel — tour date has already started or passed.');
        }

        $this->bookingModel->update($bookingId, ['status' => 'cancelled']);

        $package = $this->packageModel->find($booking['package_id']);
        $user    = $this->userModel->find(session()->get('user_id'));
        if ($user && $package) {
            $this->emailService->sendBookingStatusUpdate($user['email'], [
                'booking_id'    => $bookingId,
                'user_name'     => $user['name'],
                'status'        => 'cancelled',
                'package_title' => $package['title'],
                'package_desc'  => $package['description'],
                'location'      => $package['location'],
                'duration'      => $package['duration'],
                'price'         => $package['price'],
                'persons'       => $booking['persons'] ?? 1,
                'total_amount'  => $booking['total_amount'] ?? $package['price'],
                'travel_date'   => $booking['booking_date'],
            ]);
        }

        return redirect()->to('/user/dashboard')->with('success', 'Booking cancelled successfully. A confirmation email has been sent.');
    }

    public function profile()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');
        return view('user/profile', ['user' => $this->userModel->find(session()->get('user_id'))]);
    }

    public function updateProfile()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        $rules = [
            'name'           => 'required|min_length[3]|max_length[255]',
            'mobile'         => 'permit_empty|regex_match[/^[0-9]{10}$/]',
            'address'        => 'permit_empty',
            'profile_image'  => 'permit_empty|is_image[profile_image]|max_size[profile_image,1024]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'    => $this->request->getPost('name'),
            'mobile'  => $this->request->getPost('mobile'),
            'address' => $this->request->getPost('address'),
        ];

        $file = $this->request->getFile('profile_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/profiles', $newName);
            $data['profile_image'] = 'uploads/profiles/' . $newName;
        }

        $this->userModel->update(session()->get('user_id'), $data);
        session()->set('user_name', $data['name']);
        return redirect()->to('/user/profile')->with('success', 'Profile updated successfully.');
    }

    // Custom validator: booking date must be future
    public function check_future_date(string $date): bool
    {
        return strtotime($date) > strtotime(date('Y-m-d'));
    }
}
