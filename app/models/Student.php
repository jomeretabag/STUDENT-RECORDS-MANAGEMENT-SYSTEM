<?php
declare(strict_types=1);

final class Student extends Model
{
    public function all(string $search = '', string $sex = ''): array
    {
        $conditions = [];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = "CONCAT_WS(' ', first_name, middle_name, last_name, suffix) LIKE :search ESCAPE '!'";
            $parameters['search'] = '%' . str_replace(
                ['!', '%', '_'],
                ['!!', '!%', '!_'],
                $search
            ) . '%';
        }
        if (in_array($sex, ['Male', 'Female'], true)) {
            $conditions[] = 'sex = :sex';
            $parameters['sex'] = $sex;
        }

        $sql = 'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at, updated_at
                FROM students';
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY last_name ASC, first_name ASC, id DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM students WHERE id = :id');
        $statement->execute(['id' => $id]);
        $student = $statement->fetch();

        return $student === false ? null : $student;
    }

    public function create(array $student): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO students (first_name, middle_name, last_name, suffix, sex, birth_day)
             VALUES (:first_name, :middle_name, :last_name, :suffix, :sex, :birth_day)'
        );
        $statement->execute($this->databaseValues($student));

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $student): bool
    {
        $statement = $this->db->prepare(
            'UPDATE students SET first_name = :first_name, middle_name = :middle_name,
             last_name = :last_name, suffix = :suffix, sex = :sex, birth_day = :birth_day
             WHERE id = :id'
        );
        $values = $this->databaseValues($student);
        $values['id'] = $id;

        return $statement->execute($values);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM students WHERE id = :id');

        return $statement->execute(['id' => $id]);
    }

    public function statistics(): array
    {
        $result = $this->db->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(sex = 'Male'), 0) AS male,
                    COALESCE(SUM(sex = 'Female'), 0) AS female
             FROM students"
        )->fetch();

        return [
            'total' => (int) $result['total'],
            'male' => (int) $result['male'],
            'female' => (int) $result['female'],
        ];
    }

    public function recent(int $limit = 5): array
    {
        $limit = max(1, min($limit, 20));
        $statement = $this->db->query(
            'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at
             FROM students ORDER BY created_at DESC, id DESC LIMIT ' . $limit
        );

        return $statement->fetchAll();
    }

    private function databaseValues(array $student): array
    {
        foreach (['middle_name', 'suffix'] as $field) {
            $student[$field] = $student[$field] === '' ? null : $student[$field];
        }

        return array_intersect_key($student, array_flip([
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'sex',
            'birth_day',
        ]));
    }
}
