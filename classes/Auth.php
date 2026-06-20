<?php

class Auth
{
    private ?PDO $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // FUNGSI SATU PINTU (UNIFIED LOGIN)
    public function loginUnified(string $email, string $password): string 
    {
        $email = clean_input($email);
        
        // 1. Cek Admin
        if ($this->db) {
            $stmt = $this->db->prepare('SELECT * FROM admin WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $admin = $stmt->fetch();
            
            // Cek hash atau teks biasa
            if ($admin && (password_verify($password, $admin['password']) || $password === $admin['password'])) {
                $_SESSION['admin'] = $admin;
                return 'admin';
            }
        }

        // 2. Cek Pelanggan
        if ($this->db) {
            $stmt = $this->db->prepare('SELECT * FROM pelanggan WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $customer = $stmt->fetch();
            
            // Cek hash atau teks biasa
            if ($customer && (password_verify($password, $customer['password']) || $password === $customer['password'])) {
                $_SESSION['customer'] = $customer;
                return 'customer';
            }
        }
        
        return 'failed';
    }

    public function register(array $data): bool
    {
        $payload = [
            'nama' => clean_input($data['nama'] ?? ''),
            'email' => clean_input($data['email'] ?? ''),
            'password' => password_hash((string) ($data['password'] ?? ''), PASSWORD_DEFAULT),
            'telepon' => clean_input($data['telepon'] ?? ''),
            'alamat' => clean_input($data['alamat'] ?? ''),
        ];

        if ($payload['nama'] === '' || $payload['email'] === '' || empty($data['password'])) {
            return false;
        }

        if ($this->db) {
            try {
                $stmt = $this->db->prepare('INSERT INTO pelanggan (nama, email, password, telepon, alamat) VALUES (:nama, :email, :password, :telepon, :alamat)');
                return $stmt->execute($payload);
            } catch (Throwable $exception) {
                return false;
            }
        }

        $customers = demo_store('customers');
        foreach ($customers as $customer) {
            if (strcasecmp($customer['email'], $payload['email']) === 0) {
                return false;
            }
        }

        $payload['id_pelanggan'] = count($customers) + 1;
        $payload['dibuat_pada'] = date('Y-m-d H:i:s');
        $customers[] = $payload;
        update_demo_store('customers', $customers);
        return true;
    }

    public function logoutCustomer(): void { unset($_SESSION['customer']); }
    public function logoutAdmin(): void { unset($_SESSION['admin']); }

    public function customers(): array
    {
        if ($this->db) {
            $stmt = $this->db->query('SELECT * FROM pelanggan ORDER BY dibuat_pada DESC');
            return $stmt->fetchAll();
        }
        return demo_store('customers');
    }

    public function countCustomers(): int { return count($this->customers()); }
}