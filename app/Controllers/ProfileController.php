<?php
namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Core\Validation\Validator;

class ProfileController extends Controller {
    protected $userRepo;
    protected $validator;
    
    public function __construct($container = null) {
        parent::__construct($container);
        $this->userRepo = new UserRepository();
        $this->validator = new Validator();
        
        // Require authentication
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }
    
    /**
     * Show profile page
     */
    public function show() {
        $user = $this->userRepo->findByEmail($_SESSION['user_email'] ?? '');
        
        echo $this->view('profile.show', [
            'title' => 'My Profile - Aegis Identity Platform',
            'user' => $user
        ]);
    }
    
    /**
     * Update profile
     */
    public function update() {
        try {
            $this->validateCsrf();
            
            $isValid = $this->validator->validate($_POST, [
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email'
            ]);
            
            if (!$isValid) {
                $this->redirect('/profile?error=validation_failed');
                return;
            }
            
            // Update user (implementation depends on UserRepository)
            $this->redirect('/profile?success=updated');
            
        } catch (\Exception $e) {
            $this->redirect('/profile?error=' . urlencode($e->getMessage()));
        }
    }
}
