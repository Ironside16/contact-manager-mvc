<?php

require_once __DIR__ . '/../models/Contact.php';

class ContactController
{
    private Contact $contactModel;

    public function __construct(PDO $db)
    {
        $this->contactModel = new Contact($db);
    }

    private function requireAuth(): void
    {
        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    private function validate(string $name, string $email, string $phone): array
    {
        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors[] = 'Name must be at least 2 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
            $errors[] = 'Please provide a valid phone number.';
        }
        return $errors;
    }

    public function index(): void
    {
        $contacts = $this->contactModel->getAll();
        require __DIR__ . '/../views/contacts/index.php';
    }

    public function create(): void
    {
        $this->requireAuth();
        $errors = [];
        $old = ['name' => '', 'email' => '', 'phone' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $old   = compact('name', 'email', 'phone');

            $errors = $this->validate($name, $email, $phone);
            if (empty($errors)) {
                $this->contactModel->create($name, $email, $phone);
                header('Location: index.php?action=index');
                exit;
            }
        }

        require __DIR__ . '/../views/contacts/create.php';
    }

    public function edit(): void
    {
        $this->requireAuth();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: index.php?action=index');
            exit;
        }

        $contact = $this->contactModel->getById($id);
        if (!$contact) {
            header('Location: index.php?action=index');
            exit;
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');

            $errors = $this->validate($name, $email, $phone);
            if (empty($errors)) {
                $this->contactModel->update($id, $name, $email, $phone);
                header('Location: index.php?action=index');
                exit;
            }

            $contact['name']  = $name;
            $contact['email'] = $email;
            $contact['phone'] = $phone;
        }

        require __DIR__ . '/../views/contacts/edit.php';
    }

    public function delete(): void
    {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id) {
                $this->contactModel->delete($id);
            }
        }
        header('Location: index.php?action=index');
        exit;
    }
}
