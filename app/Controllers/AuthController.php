<?php

namespace app\Controllers;

use app\Models\Guest;
use app\Core\Auth;

class AuthController
{
    public function loginPage(): void
    {
        if (Auth::isLoggedIn()) {
            header('Location: /granbell-system/public/');
            exit;
        }
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /granbell-system/public/auth/login');
            exit;
        }

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        $guest = Guest::findByEmail($email);

        if ($guest && password_verify($password, $guest['password_hash'])) {
            $_SESSION['guest_id'] = $guest['guest_id'];
            $_SESSION['guest'] = $guest;
            header('Location: /granbell-system/public/');
            exit;
        } else {
            $error = 'Invalid email or password.';
            require __DIR__ . '/../../views/auth/login.php';
        }
    }

    public function registerPage(): void
    {
        if (Auth::isLoggedIn()) {
            header('Location: /granbell-system/public/');
            exit;
        }
        require __DIR__ . '/../../views/auth/register.php';
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /granbell-system/public/auth/register');
            exit;
        }

        $first_name = trim($_POST['first_name'] ?? '');
        $last_name  = trim($_POST['last_name'] ?? '');
        $email      = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password   = $_POST['password'] ?? '';
        $phone      = trim($_POST['phone'] ?? '');
        $country    = trim($_POST['country'] ?? '');

        $errors = [];

        if (empty($first_name)) $errors[] = 'First name is required.';
        if (empty($last_name)) $errors[] = 'Last name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

        if (Guest::findByEmail($email)) {
            $errors[] = 'Email already registered.';
        }

        if (empty($errors)) {
            $guestId = Guest::create([
                'first_name' => htmlspecialchars($first_name),
                'last_name'  => htmlspecialchars($last_name),
                'email'      => $email,
                'password'   => $password,
                'phone'      => htmlspecialchars($phone),
                'country'    => htmlspecialchars($country)
            ]);

            $_SESSION['guest_id'] = $guestId;
            $_SESSION['guest'] = Guest::getById($guestId);
            header('Location: /granbell-system/public/');
            exit;
        } else {
            require __DIR__ . '/../../views/auth/register.php';
        }
    }

    public function logout(): void
    {
        unset($_SESSION['guest_id'], $_SESSION['guest']);
        header('Location: /granbell-system/public/');
        exit;
    }
}
