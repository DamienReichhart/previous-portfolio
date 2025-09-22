<?php

namespace App\Model;

use App\Enum\CommentStateEnum;
use App\Enum\UserRoleEnum;
use PDOStatement;


abstract class Model
{
    private static \PDO $connection;

    private static function initializeConnection(): void
    {
        if (!isset(self::$connection)) {
            try {
                $dsn = $_ENV['DB_CONNECTION'] . ':host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_DATABASE'] . ';charset=utf8';
                $username = $_ENV['DB_USERNAME'];
                $password = $_ENV['DB_PASSWORD'];

                self::$connection = new \PDO($dsn, $username, $password);
                self::$connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            } catch (\PDOException $e) {
                // Handle connection error
                throw new \Exception('Database connection error: ' . $e->getMessage());
            }
        }
    }

    public function __construct(int $id = null)
    {
        self::initializeConnection();
        if ($id !== null) {

            $conn = $this->getConnection();

            $tableName = str_replace('app\\model\\','',strtolower(static::class));

            $query = $conn->query('SELECT * FROM ' . $tableName . ' WHERE id=' . $id);

            // renvoi false si pas de résultat trouvé dans la BDD
            $results = $query->fetch(\PDO::FETCH_ASSOC);

            // si j'ai un resultat
            if ($results === false) {
                throw new \RuntimeException('Object not found in database');
            } else {
                $fields = $this->getFieldsList();

                $this->setId($results['id']);

                foreach ($fields as $field) {
                    $rp = new \ReflectionProperty(static::class, $field);
                    $fieldType = $rp->getType()->getName();

                    switch ($fieldType) {
                        case 'DateTimeImmutable':
                            $this->$field = new \DateTimeImmutable($results[$field]);
                            break;
                        case 'App\Enum\UserRoleEnum':
                            $this->$field = UserRoleEnum::from($results[$field]);
                            break;
                        case 'int':
                        case 'float':
                        case 'double':
                        case 'bool':
                        case 'string':
                            $this->$field = $results[$field];
                            break;
                        default:
                            // just ignore this unknonw typage
                            break;
                    }
                }
            }
        }
    }

    abstract protected function getFieldsList(): array;


    public static function getList(
        ?string $orderByField = null,
        string $orderByDirection = 'DESC', // ASC or DESC
        int $page = 0,
        int $pageSize = 10,
        array $filters = []
    ): array
    {
        $conn = self::getStaticConnection();

        $tableName = str_replace('app\\model\\','',strtolower(static::class));

        $sql = 'SELECT id FROM ' . $tableName . ' WHERE 1=1';

        $filterCount = 0;
        $filterBindInfos = [];
        foreach ($filters as $field => $value) {
            $detectOperand = explode(' ', $field);

            switch (sizeof($detectOperand)) {
                case 2:
                    $field = $detectOperand[0];
                    $operator = $detectOperand[1];
                    break;
                case 1:
                default:
                    $operator = '=';
                    break;
            }

            if (!in_array($operator, ['=', '>', '>=', '<', '<=', '>=', 'in', 'not in', 'LIKE'])) {
                throw new \RuntimeException('Invalid operator: ' . $operator);
            }

            $sql .= ' AND ' . $field . ' ' . $operator . ' :filter' . $filterCount;

            if (is_a($value, 'App\Enum\CommentStateEnum')
                || is_a($value, 'App\Enum\UserRoleEnum')) {
                $value = $value->value;
            } elseif ( is_a($value, 'DateTimeImmutable')) {
                $value = $value->format('Y-m-d H:i:s');
            }

            $filterBindInfos[':filter' . $filterCount] = [$value, \PDO::PARAM_STR];

            $filterCount++;
        }

        if (isset($orderByField) && in_array($orderByDirection, ['DESC', 'ASC'])) {
            $sql .= " ORDER BY {$orderByField} {$orderByDirection}";
        }

        if (is_int($page) && is_int($pageSize)) {
            $sql .= ' LIMIT :page, :pageSize';
        }

        // prepare to assume protection again SQL Injection attack
        $query = $conn->prepare($sql);

        // bind filters vars
        foreach ($filterBindInfos as $filterIndex => $filterValues) {
            $query->bindValue($filterIndex, $filterValues[0], $filterValues[1]);
        }

        if (is_int($page) && is_int($pageSize)) {
            $query->bindValue(':page', $page * $pageSize, \PDO::PARAM_INT);
            $query->bindValue(':pageSize', $pageSize, \PDO::PARAM_INT);
        }

        $query->execute();

        // renvoi false si pas de résultat trouvé dans la BDD
        $results = $query->fetchAll(\PDO::FETCH_ASSOC);

        $posts = [];

        foreach ($results as $row) {
            $posts[] = new static($row['id']);
        }

        return $posts;
    }

    public function save(): true|string
    {
        if (isset($this->id)) {
            return $this->update();
        } else {
            return $this->insert();
        }
    }

    public function update(): true|string
    {
        $conn = self::getStaticConnection();

        if (method_exists(static::class, 'setUpdateAt')) {
            $this->updateAt = new \DateTimeImmutable();
        }

        // @TODO : refactor create a getTableNameFromClassName
        $tableName = str_replace('app\\model\\','',strtolower(static::class));

        $fields = $this->getFieldsList();

        foreach ($fields as $field) {
            // `title` = : title
            $colList[] = '`' . $field . '` = :' . $field;
        }

        // UPDATE post SET `title` = : title, `title` = : title, `content` = :content...
        //    WHERE id = :id
        $sql = "UPDATE `" . $tableName . "` SET " . implode(',', $colList) . "
                WHERE id = :id";

        // prepare to assume protection again SQL Injection attack
        $query = $conn->prepare($sql);

        $query->bindValue(':id', $this->id, \PDO::PARAM_INT);

        $this->bindValues($query);

        try {
            $query->execute();
        } catch (PDOException $e) {
            // @TODO if mode debug return real message unless false
            return $e->getMessage();
        }

        return true;
    }

    private function bindValues(PDOStatement $query)
    {
        $fields = $this->getFieldsList();

        foreach ($fields as $field) {
            $rp = new \ReflectionProperty(static::class, $field);
            $fieldType = $rp->getType()->getName();

            switch ($fieldType) {
                case 'App\Enum\UserRoleEnum':
                case 'App\Enum\CommentStateEnum':
                    $query->bindValue(':' . $field, $this->$field->value, \PDO::PARAM_STR);
                    break;
                case 'int':
                    $query->bindValue(':' . $field, $this->$field, \PDO::PARAM_INT);
                    break;
                case 'bool':
                    $query->bindValue(':' . $field, $this->$field, \PDO::PARAM_BOOL);
                    break;
                case 'DateTimeImmutable':
                    $query->bindValue(
                        ':' . $field,
                        ($this->$field)->format('Y-m-d H:i:s'),
                        \PDO::PARAM_STR
                    );
                    break;
                case 'float':
                case 'double':
                case 'string':
                default:
                    $query->bindValue(':' . $field, $this->$field, \PDO::PARAM_STR);
                    break;
            }
        }
    }

    /**
     * @return true|string true if save success, or message error
     */
    public function insert(): true|string
    {
        $conn = self::getStaticConnection();

        if (method_exists(static::class, 'setCreateAt')) {
            if (!isset($this->createAt)) {
                $this->createAt = new \DateTimeImmutable();
            }
        }

        $tableName = str_replace('app\\model\\','',strtolower(static::class));

        $fields = $this->getFieldsList();

        foreach ($fields as $field) {
            $colList[] = '`' . $field . '`';
            $valueList[] = ':' . $field;
        }

        $sql = "INSERT INTO `" . $tableName . "` (" . implode(',', $colList) . ")
                VALUES (" . implode(',', $valueList) . ")";

        // prepare to assume protection again SQL Injection attack
        $query = $conn->prepare($sql);

        $this->bindValues($query);

        try {
            $query->execute();
            $this->setId($conn->lastInsertId());
        } catch (PDOException $e) {
            // @TODO if mode debug return real message unless false
            return $e->getMessage();
        }

        return true;
    }

    public function delete(): true|string
    {
        $conn = $this->getConnection();

        $tableName = str_replace('app\\model\\','',strtolower(static::class));

        $sql = "DELETE FROM `" . $tableName . "` WHERE id = :id";

        $query = $conn->prepare($sql);

        $query->bindValue(':id', $this->id, \PDO::PARAM_INT);

        try {
            $query->execute();
        } catch (PDOException $e) {
            return $e->getMessage();
        }
        return true;
    }


    protected function getConnection(): \PDO
    {
        return self::getStaticConnection();
    }
    protected static function getStaticConnection(): \PDO
    {
        self::initializeConnection();
        return self::$connection;
    }

    static public function getIfExist(int $id): null|static {
        try {
            return new static($id);
        }catch (\RuntimeException $e) {
            return null;
        }
    }

    static public function count(): int
    {
        $conn = self::getStaticConnection();

        $tableName = str_replace('app\\model\\','',strtolower(static::class));

        $sql = "SELECT COUNT(*) FROM " . $tableName;

        $query = $conn->prepare($sql);

        $query->execute();

        return $query->fetch()[0];
    }
}






















