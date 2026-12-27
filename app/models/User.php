<?php

class User extends Model
{
    public function findByUsername(string $username): ?array
    {
        return $this->run('SELECT * FROM users WHERE username = ?', [$username])->fetch() ?: null;
    }
}
