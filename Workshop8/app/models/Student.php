<?php

class Student
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Get all students
    public function getAll()
    {
        return $this->pdo
            ->query("SELECT * FROM students")
            ->fetchAll();
    }

    // Get one student
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM students WHERE id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Insert student (FIXED)
    public function insert($name, $email, $course)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $email, $course]);
    }

    // Update student
    public function update($id, $name, $email, $course)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE students SET name=?, email=?, course=? WHERE id=?"
        );
        $stmt->execute([$name, $email, $course, $id]);
    }

    // Delete student
    public function remove($id)
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM students WHERE id=?"
        );
        $stmt->execute([$id]);
    }
}
