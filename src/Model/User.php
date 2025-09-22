<?php

namespace App\Model;

use App\Enum\UserRoleEnum;

class User extends Model
{
    protected int $id;
    protected string $pseudo;
    protected string $email;
    protected string $password;
    protected UserRoleEnum $role = UserRoleEnum::ROLE_VISITOR;
    protected ?DateTimeImmutable $lastConnection = null;


    protected function getFieldsList(): array
    {
        return [
            //ignore id
            'pseudo',
            'email',
            'password',
            'role',
            'lastConnection',
        ];
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): User
    {
        $this->pseudo = $pseudo;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): User
    {
        $this->email = $email;
        return $this;
    }

    public function setPassword(string $password): User
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        return $this;
    }

    public function getRole(): UserRoleEnum
    {
        return $this->role;
    }

    public function setRole(UserRoleEnum $role): User
    {
        $this->role = $role;
        return $this;
    }

    public function getLastConnection(): DateTimeImmutable
    {
        return $this->lastConnection;
    }

    public function setLastConnection(DateTimeImmutable $lastConnection): User
    {
        $this->lastConnection = $lastConnection;
        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): User
    {
        $this->id = $id;
        return $this;
    }

    public static function pseudoExists(string $pseudo): bool
    {
        $conn = self::getStaticConnection();

        $sql = 'SELECT count(id) AS count FROM `user` WHERE pseudo=:pseudo';


        // prepare to assume protection again SQL Injection attack
        $query = $conn->prepare($sql);

        $query->bindValue(':pseudo', $pseudo, \PDO::PARAM_STR);

        $query->execute();

        // renvoi false si pas de résultat trouvé dans la BDD
        $results = $query->fetch(\PDO::FETCH_ASSOC);

        return $results['count'] !== 0;
    }

    public static function emailExists(string $email): bool
    {
        $conn = self::getStaticConnection();

        $sql = 'SELECT count(id) AS count FROM `user` WHERE email=:email';

        // prepare to assume protection again SQL Injection attack
        $query = $conn->prepare($sql);

        $query->bindValue(':email', $email, \PDO::PARAM_STR);

        $query->execute();

        // renvoi false si pas de résultat trouvé dans la BDD
        $results = $query->fetch(\PDO::FETCH_ASSOC);

        return $results['count'] !== 0;
    }

    public static function getByIdentifier(string $pseudoOrEmail): self|false
    {
        $conn = self::getStaticConnection();
        $sql = 'SELECT id FROM `user` WHERE pseudo=:pseudo OR email=:pseudo';
        $query = $conn->prepare($sql);
        $query->bindValue(':pseudo', $pseudoOrEmail, \PDO::PARAM_STR);
        $query->execute();

        $results = $query->fetch(\PDO::FETCH_ASSOC);

        if (empty($results)) {
            return false;
        } else {
            return new self($results['id']);
        }
    }

    public function checkPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->password);
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRoleEnum::ROLE_ADMIN;
    }


}