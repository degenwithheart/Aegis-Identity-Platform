<?php
namespace App\Controllers;

use App\Repositories\UserRepository;

class DashboardController extends Controller {
    protected $userRepo;
    
    public function __construct($container = null) {
        parent::__construct($container);
        $this->userRepo = new UserRepository();
        
        // Require authentication
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }
    
    /**
     * Show dashboard
     */
    public function index() {
        $user = $this->userRepo->findByEmail($_SESSION['user_email'] ?? '');
        
        echo $this->view('admin.dashboard', [
            'title' => 'Dashboard - Aegis Identity Platform',
            'user' => $user,
            'stats' => $this->getStats()
        ]);
    }
    
    /**
     * Get dashboard statistics
     */
    protected function getStats() {
        return [
            'total_users' => count($this->userRepo->getAllActive()),
            'session_duration' => time() - ($_SESSION['login_time'] ?? time()),
            'trust_score' => $_SESSION['trust_score'] ?? 50
        ];
    }
}
