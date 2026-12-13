<?php
require_once __DIR__ . '/BaseRepository.php';

class AdminRepository extends BaseRepository
{
    public function findByUsername(string $username): ?array
    {
        return $this->fetchOne('SELECT * FROM admins WHERE username = ?', [$username]);
    }
}
