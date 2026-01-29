<?php
namespace App\Core\AIDefense;

class ChallengeResponse {
    
    public function generateChallenge() {
        $challengeType = $this->selectChallengeType();
        $challenge = $this->createChallenge($challengeType);
        
        $_SESSION['active_challenge'] = [
            'type' => $challengeType,
            'data' => $challenge,
            'created_at' => time(),
            'attempts' => 0
        ];
        
        return $challenge;
    }

    protected function selectChallengeType() {
        $types = ['math', 'logic', 'visual', 'temporal'];
        return $types[array_rand($types)];
    }

    protected function createChallenge($type) {
        switch ($type) {
            case 'math':
                return $this->createMathChallenge();
            case 'logic':
                return $this->createLogicChallenge();
            case 'visual':
                return $this->createVisualChallenge();
            case 'temporal':
                return $this->createTemporalChallenge();
            default:
                return $this->createMathChallenge();
        }
    }

    protected function createMathChallenge() {
        $a = rand(1, 20);
        $b = rand(1, 20);
        $operations = ['+', '-', '*'];
        $op = $operations[array_rand($operations)];
        
        $answer = match($op) {
            '+' => $a + $b,
            '-' => $a - $b,
            '*' => $a * $b,
        };
        
        return [
            'question' => "What is $a $op $b?",
            'answer' => $answer,
            'type' => 'math'
        ];
    }

    protected function createLogicChallenge() {
        $sequences = [
            ['sequence' => [2, 4, 6, 8], 'next' => 10],
            ['sequence' => [1, 4, 9, 16], 'next' => 25],
            ['sequence' => [5, 10, 15, 20], 'next' => 25],
        ];
        
        $selected = $sequences[array_rand($sequences)];
        
        return [
            'question' => 'What comes next: ' . implode(', ', $selected['sequence']) . ', ?',
            'answer' => $selected['next'],
            'type' => 'logic'
        ];
    }

    protected function createVisualChallenge() {
        $colors = ['red', 'blue', 'green', 'yellow'];
        $color = $colors[array_rand($colors)];
        
        return [
            'question' => "Click the $color circle",
            'answer' => $color,
            'type' => 'visual',
            'options' => $colors
        ];
    }

    protected function createTemporalChallenge() {
        $delay = rand(3, 7);
        
        return [
            'question' => "Wait $delay seconds, then click submit",
            'answer' => $delay,
            'type' => 'temporal',
            'required_delay' => $delay
        ];
    }

    public function validateResponse($userAnswer) {
        if (!isset($_SESSION['active_challenge'])) {
            return ['valid' => false, 'reason' => 'No active challenge'];
        }
        
        $challenge = $_SESSION['active_challenge'];
        $challenge['attempts']++;
        
        // Check if challenge expired (5 minutes)
        if (time() - $challenge['created_at'] > 300) {
            unset($_SESSION['active_challenge']);
            return ['valid' => false, 'reason' => 'Challenge expired'];
        }
        
        // Check attempt limit
        if ($challenge['attempts'] > 3) {
            unset($_SESSION['active_challenge']);
            return ['valid' => false, 'reason' => 'Too many attempts'];
        }
        
        // Validate based on type
        $isValid = false;
        switch ($challenge['type']) {
            case 'temporal':
                $actualDelay = time() - $challenge['created_at'];
                $requiredDelay = $challenge['data']['required_delay'];
                $isValid = abs($actualDelay - $requiredDelay) <= 2;
                break;
            default:
                $isValid = $userAnswer == $challenge['data']['answer'];
        }
        
        if ($isValid) {
            unset($_SESSION['active_challenge']);
            $_SESSION['challenge_passed'] = time();
        } else {
            $_SESSION['active_challenge']['attempts'] = $challenge['attempts'];
        }
        
        return [
            'valid' => $isValid,
            'attempts' => $challenge['attempts'],
            'remaining' => 3 - $challenge['attempts']
        ];
    }
}
