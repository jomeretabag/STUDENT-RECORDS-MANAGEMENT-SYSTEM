<?php
declare(strict_types=1);

final class Students extends Controller
{
    private Student $students;

    public function __construct()
    {
        $this->students = new Student();
    }

    public function index(): void
    {
        if (!$this->requireMethod('GET')) {
            return;
        }

        $search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
        $sex = isset($_GET['sex']) && is_string($_GET['sex']) ? $_GET['sex'] : '';
        $filterError = '';

        if ($this->characterLength($search) > 100) {
            $search = '';
            $filterError = 'Search text must be 100 characters or fewer.';
        }
        if ($sex !== '' && !in_array($sex, ['Male', 'Female'], true)) {
            $sex = '';
            $filterError = 'Choose a valid sex filter.';
        }

        $this->view('students/index', [
            'title' => 'Student Directory',
            'activeNav' => 'students',
            'students' => $this->students->all($search, $sex),
            'search' => $search,
            'sexFilter' => $sex,
            'filterError' => $filterError,
        ]);
    }

    public function create(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (!in_array($method, ['GET', 'POST'], true)) {
            http_response_code(405);
            header('Allow: GET, POST');
            echo 'Method not allowed.';
            return;
        }

        $errors = [];
        $values = $this->emptyStudent();

        if ($method === 'POST') {
            if (!$this->csrfIsValid()) {
                $this->csrfFailure('add-student');
                return;
            }

            [$values, $errors] = $this->validatedInput();
            if ($errors === []) {
                $this->students->create($values);
                $this->flash('success', 'Student record added successfully.');
                $this->redirect('students');
            }
            http_response_code(422);
        }

        $this->view('students/create', [
            'title' => 'Add Student',
            'activeNav' => 'add-student',
            'values' => $values,
            'errors' => $errors,
        ]);
    }

    public function show(?int $id = null): void
    {
        if (!$this->requireMethod('GET')) {
            return;
        }

        $student = $this->requireStudent($id);
        $this->view('students/show', [
            'title' => 'Student Profile',
            'activeNav' => 'students',
            'student' => $student,
        ]);
    }

    public function edit(?int $id = null): void
    {
        if (!$this->requireMethod('GET')) {
            return;
        }

        $student = $this->requireStudent($id);
        $this->view('students/update', [
            'title' => 'Edit Student',
            'activeNav' => 'add-student',
            'student' => $student,
            'values' => $student,
            'errors' => [],
        ]);
    }

    public function update(?int $id = null): void
    {
        if (!$this->requireMethod('POST')) {
            return;
        }
        if (!$this->csrfIsValid()) {
            $this->csrfFailure('add-student');
            return;
        }

        $student = $this->requireStudent($id);
        [$values, $errors] = $this->validatedInput();
        if ($errors !== []) {
            http_response_code(422);
            $this->view('students/update', [
                'title' => 'Edit Student',
                'activeNav' => 'add-student',
                'student' => $student,
                'values' => $values,
                'errors' => $errors,
            ]);
            return;
        }

        $this->students->update($id, $values);
        $this->flash('success', 'Student record updated successfully.');
        $this->redirect('students/' . $id);
    }

    public function delete(?int $id = null): void
    {
        if (!$this->requireMethod('POST')) {
            return;
        }
        if (!$this->csrfIsValid()) {
            $this->csrfFailure('students');
            return;
        }

        $student = $this->requireStudent($id);
        $this->students->delete($id);
        $this->flash(
            'success',
            sprintf('Record for %s was deleted.', studentFullName($student))
        );
        $this->redirect('students');
    }

    private function validatedInput(): array
    {
        $values = [
            'first_name' => $this->postString('first_name'),
            'middle_name' => $this->postString('middle_name'),
            'last_name' => $this->postString('last_name'),
            'suffix' => $this->postString('suffix'),
            'sex' => $this->postString('sex', false),
            'birth_day' => $this->postString('birth_day', false),
        ];
        $errors = [];
        $limits = [
            'first_name' => 100,
            'middle_name' => 100,
            'last_name' => 100,
            'suffix' => 20,
        ];

        foreach (['first_name', 'last_name'] as $required) {
            if ($values[$required] === '') {
                $errors[] = ucfirst(str_replace('_', ' ', $required)) . ' is required.';
            }
        }
        foreach ($limits as $field => $limit) {
            if ($this->characterLength($values[$field]) > $limit) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . " must be {$limit} characters or fewer.";
            }
            if (preg_match('//u', $values[$field]) !== 1) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' contains invalid text encoding.';
            }
        }
        if (!in_array($values['sex'], ['Male', 'Female'], true)) {
            $errors[] = 'Select either Male or Female.';
        }

        $date = DateTime::createFromFormat('!Y-m-d', $values['birth_day']);
        $dateErrors = DateTime::getLastErrors();
        if (
            $date === false
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
            || $date->format('Y-m-d') !== $values['birth_day']
        ) {
            $errors[] = 'Enter a valid birth date.';
        }

        return [$values, $errors];
    }

    private function postString(string $field, bool $trim = true): string
    {
        $value = $_POST[$field] ?? '';
        if (!is_string($value)) {
            return '';
        }

        return $trim ? trim($value) : $value;
    }

    private function characterLength(string $value): int
    {
        $count = preg_match_all('/./us', $value);

        return $count === false ? PHP_INT_MAX : $count;
    }

    private function emptyStudent(): array
    {
        return [
            'first_name' => '',
            'middle_name' => '',
            'last_name' => '',
            'suffix' => '',
            'sex' => '',
            'birth_day' => '',
        ];
    }

    private function requireStudent(?int $id): array
    {
        $student = $id === null ? null : $this->students->find($id);
        if ($student === null) {
            http_response_code(404);
            echo 'Student record not found.';
            exit;
        }

        return $student;
    }
}
