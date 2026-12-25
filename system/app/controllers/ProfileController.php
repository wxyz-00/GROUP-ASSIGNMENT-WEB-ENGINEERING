<?php
declare(strict_types=1);

final class ProfileController
{
    public function __construct(private Student $students, private Staff $staff) {}

    private function signIn(int $id, string $message = ''): never
    {
        $this->staff->assign($id); // Module 7: make sure the student has a supervisor
        session_regenerate_id(true);
        $_SESSION = ['id' => $id];
        redirect('dashboard', $message);
    }

    /** Module 7: staff use the same login form but get their own session key. */
    private function signInStaff(int $id): never
    {
        session_regenerate_id(true);
        $_SESSION = ['staff' => $id];
        redirect('supervisor');
    }

    public function login(): void
    {
        $error = '';
        $email = field('email');
        if (post()) {
            $failures = array_filter($_SESSION['attempts'] ?? [], fn($t) => $t > time() - 60);
            if (count($failures) >= 5) {
                http_response_code(429);
                $error = 'Too many attempts in this session. Wait one minute before trying again.';
            } else {
                $password = $_POST['password'] ?? '';
                $valid = is_string($password) && strlen($password) <= 72;
                $id = $valid ? $this->students->authenticate($email, $password) : false;
                if ($id) {
                    $this->signIn($id);
                }
                $staffId = $valid ? $this->staff->authenticate($email, $password) : false;
                if ($staffId) {
                    $this->signInStaff($staffId);
                }
                $failures[] = time();
                $_SESSION['attempts'] = $failures;
                $error = 'The email or password is incorrect. Please try again.';
            }
        }
        view('login', 'Sign in', compact('error', 'email'));
    }

    public function edit(?int $id): void
    {
        $register = $id === null;
        $values = $register ? [] : $_SESSION['profile'];
        $error = '';
        if (post()) {
            foreach (['full_name', 'matric', 'email', 'programme', 'semester', 'phone'] as $key) {
                $values[$key] = field($key);
            }
            $values['email'] = strtolower($values['email']);
            $values['matric'] = strtoupper($values['matric']);
            try {
                $this->validateProfile($values);
                $password = null;
                if ($register) {
                    $password = $_POST['password'] ?? '';
                    if (!is_string($password) || mb_strlen($password) < 8 || strlen($password) > 72
                        || str_contains($password, "\0") || trim($password) === '') {
                        throw new DomainException('Use at least 8 characters and no more than 72 bytes for your password.');
                    }
                    if ($password !== ($_POST['repeat_password'] ?? '')) {
                        throw new DomainException('The passwords do not match. Please enter them again.');
                    }
                }
                $saved = $this->students->save($values, $id, $password);
                if ($register) {
                    $this->signIn($saved, 'Account created. You can now check your eligibility.');
                }
                redirect('profile', 'Profile saved.');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }
        view($register ? 'register' : 'profile', $register ? 'Create account' : 'My profile',
            compact('values', 'error', 'register'));
    }

    private function validateProfile(array $fields): void
    {
        if (!preg_match("/^[\p{L}\p{M} .’'@\/-]{2,100}$/u", $fields['full_name'])
            || !preg_match('/\p{L}/u', $fields['full_name'])) {
            throw new DomainException('Enter your full name using 2 to 100 characters.');
        }
        if (!preg_match('/^[A-Z0-9][A-Z0-9-]{3,23}$/', $fields['matric'])) {
            throw new DomainException('Enter a matric number of 4 to 24 letters, numbers or hyphens.');
        }
        if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL) || strlen($fields['email']) > 160) {
            throw new DomainException('Enter a valid email address.');
        }
        if (mb_strlen($fields['programme']) < 2 || mb_strlen($fields['programme']) > 100
            || !preg_match('/\pL/u', $fields['programme'])) {
            throw new DomainException('Enter your programme name in 2 to 100 characters.');
        }
        if (!filter_var($fields['semester'], FILTER_VALIDATE_INT, ['options' => ['min_range'=>1, 'max_range'=>16]])) {
            throw new DomainException('Enter a semester from 1 to 16.');
        }
        if (!preg_match('/^\+?[0-9 ()-]{7,23}$/', $fields['phone'])
            || !preg_match('/^\d{7,15}$/', preg_replace('/\D/', '', $fields['phone']))) {
            throw new DomainException('Enter a phone number with 7 to 15 digits.');
        }
    }

    public function logout(): never
    {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $cookie['path']);
        session_destroy();
        redirect('login');
    }
}
