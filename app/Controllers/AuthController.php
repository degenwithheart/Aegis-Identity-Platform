<?php
namespace App\Controllers;

use App\Services\AuthService;
use App\Repositories\UserRepository;
use App\Core\Validation\Validator;
use App\Core\AIDefense\Honeypot;

class AuthController extends Controller {
    protected $authService;
    protected $validator;
    protected $honeypot;
    
    public function __construct($container = null) {
        parent::__construct($container);
        $this->authService = new AuthService(new UserRepository());
        $this->validator = new Validator();
        $this->honeypot = new Honeypot();
    }
    
    /**
     * Show login form
     */
    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        
        echo $this->view('auth.login', [
            'title' => 'Login - Aegis Identity Platform',
            'error' => $this->get('error')
        ]);
    }
    
    /**
     * Handle login
     */
    public function login() {
        try {
            $this->validateCsrf();
            
            $email = $this->post('email');
            $password = $this->post('password');
            
            $result = $this->authService->attemptLogin($email, $password);
            
            if ($result === true) {
                $this->redirect('/dashboard');
            } elseif ($result === 'requires_verification') {
                $this->redirect('/verify-2fa');
            } else {
                $this->redirect('/login?error=invalid_credentials');
            }
        } catch (\Exception $e) {
            $this->redirect('/login?error=' . urlencode($e->getMessage()));
        }
    }
    
    /**
     * Show registration form
     */
    public function showRegister() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        
        echo $this->view('auth.register', [
            'title' => 'Register - Aegis Identity Platform',
            'honeypot' => $this->honeypot->generateFields()
        ]);
    }
    
    /**
     * Handle registration
     */
    public function register() {
        try {
            $this->validateCsrf();
            
            // Validate input
            $isValid = $this->validator->validate($_POST, [
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:12'
            ]);
            
            if (!$isValid) {
                $errors = $this->validator->getErrors();
                $this->redirect('/register?error=' . urlencode(json_encode($errors)));
                return;
            }
            
            // Register user
            $userId = $this->authService->registerUser([
                'first_name' => $this->post('first_name'),
                'last_name' => $this->post('last_name'),
                'email' => $this->post('email'),
                'password' => $this->post('password')
            ]);
            
            $this->redirect('/login?success=registered');
            
        } catch (\Exception $e) {
            $this->redirect('/register?error=' . urlencode($e->getMessage()));
        }
    }
    
    /**
     * Handle logout
     */
    public function logout() {
        session_destroy();
        $this->redirect('/login?success=logged_out');
    }
}
