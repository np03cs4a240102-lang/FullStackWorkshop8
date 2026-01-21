<?php
require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    private $student;
    private $blade;

    public function __construct($pdo, $blade)
    {
        $this->student = new Student($pdo);
        $this->blade = $blade;
    }

    public function index()
    {
        $students = $this->student->getAll();
        echo $this->blade->render(
            'students.index',
            ['students' => $students]
        );
    }

    public function create()
    {
        echo $this->blade->render('students.create');
    }

    public function store()
    {
        $this->student->insert(
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
    }

    public function edit($id)
    {
        $student = $this->student->getById($id);
        echo $this->blade->render(
            'students.edit',
            ['student' => $student]
        );
    }

    public function update($id)
    {
        $this->student->update(
            $id,
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
    }

    public function delete($id)
    {
        $this->student->remove($id);
        header("Location: index.php");
    }
}