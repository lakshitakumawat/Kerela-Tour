<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\PasswordResetModel;
use App\Libraries\EmailService;

class Auth extends BaseController
{
    protected $userModel;
    protected $resetModel;
    protected $emailService;

    public function __construct()
    {
        $this->userModel    = new UserModel();
        $this->resetModel   = new PasswordResetModel();
        $this->emailService = new EmailService();
        helper(['form', 'url']);
    }

    public function login()
    {
        if (session()->get('user_id')) {
            $redirect = $this->request->getGet('redirect');
            return redirect()->to($redirect ?: '/');
        }
        $redirect = $this->request->getGet('redirect');
        if ($redirect) {
            session()->setFlashdata('redirect_after_login', $redirect);
        }
        return view('auth/login');
    }

    public function loginPost()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->where('email', $this->request->getPost('email'))->first();
        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            session()->set([
                'user_id'    => $user['id'],
                'user_name'  => $user['name'],
                'user_email' => $user['email'],
                'user_role'  => $user['role'],
            ]);
            if ($user['role'] === 'admin') {
                return redirect()->to('/admin/dashboard');
            }
            $redirect = session()->getFlashdata('redirect_after_login');
            return redirect()->to($redirect ?: '/');
        }
        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    public function register()
    {
        if (session()->get('user_id')) return redirect()->to('/');
        return view('auth/register');
    }

    public function registerPost()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[255]',
            'email'            => 'required|valid_email',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'mobile'           => 'permit_empty|regex_match[/^[0-9]{10}$/]',
            'address'          => 'permit_empty',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Check email uniqueness manually (model validation disabled)
        if ($this->userModel->where('email', $this->request->getPost('email'))->first()) {
            return redirect()->back()->withInput()->with('errors', ['email' => 'This email is already registered.']);
        }

        $name  = $this->request->getPost('name');
        $email = $this->request->getPost('email');

        $this->userModel->save([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'mobile'   => $this->request->getPost('mobile'),
            'address'  => $this->request->getPost('address'),
            'role'     => 'user',
        ]);

        // Send welcome email (non-blocking — log error if it fails)
        $this->emailService->sendWelcome($email, $name);

        return redirect()->to('/login')->with('success', 'Registration successful! Welcome to Kerala Tours. Please login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    // ----------------------------------------------------------------
    // FORGOT PASSWORD — Step 1: Request Reset
    // ----------------------------------------------------------------
    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    public function forgotPasswordPost()
    {
        $rules = ['email' => 'required|valid_email'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $user  = $this->userModel->where('email', $email)->first();

        // Always show success message (security: don't reveal if email exists)
        if ($user) {
            $token = $this->resetModel->createToken($email);
            $sent  = $this->emailService->sendPasswordReset($email, $user['name'], $token);

            if (!$sent) {
                log_message('error', '[Auth] Password reset email failed for: ' . $email);
            }
        }

        return redirect()->to('/login')->with('success', 'If this email is registered, a password reset link has been sent. Check your inbox (and spam folder).');
    }

    // ----------------------------------------------------------------
    // RESET PASSWORD — Step 2: Set New Password
    // ----------------------------------------------------------------
    public function resetPassword(string $token)
    {
        $record = $this->resetModel->findValidToken($token);
        if (!$record) {
            return redirect()->to('/forgot-password')->with('error', 'This reset link is invalid or has expired. Please request a new one.');
        }
        return view('auth/reset_password', ['token' => $token]);
    }

    public function resetPasswordPost(string $token)
    {
        $record = $this->resetModel->findValidToken($token);
        if (!$record) {
            return redirect()->to('/forgot-password')->with('error', 'This reset link is invalid or has expired.');
        }

        $rules = [
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Update password
        $this->userModel
            ->where('email', $record['email'])
            ->set(['password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)])
            ->update();

        // Delete used token
        $this->resetModel->deleteToken($token);

        return redirect()->to('/login')->with('success', 'Password reset successful! You can now login with your new password.');
    }
}
