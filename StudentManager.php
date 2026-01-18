<?php

class StudentManager {

  private $file = 'students.json';

  public function getAllStudents() {

    if (!file_exists($this->file)) {
      return [];
    }

    $json = file_get_contents($this->file);
    $students = json_decode($json, true);

    if (!is_array($students)) {
      return [];
    }

    return $students;
  }

  public function getStudentById($id) {

    $students = $this->getAllStudents();

    foreach ($students as $student) {
      if ($student['id'] == $id) {
        return $student;
      }
    }

    return null;
  }

  public function create($data) {

    $students = $this->getAllStudents();

    // prevent duplicate id (auto id)
    $newId = 1;
    foreach ($students as $s) {
      if ($s['id'] >= $newId) {
        $newId = $s['id'] + 1;
      }
    }

    $data['id'] = $newId;
    $students[] = $data;

    file_put_contents($this->file, json_encode($students, JSON_PRETTY_PRINT));
    return true;
  }

  public function update($id, $data) {

    $students = $this->getAllStudents();
    $found = false;

    for ($i = 0; $i < count($students); $i++) {
      if ($students[$i]['id'] == $id) {
        $data['id'] = $id; // keep same id
        $students[$i] = $data;
        $found = true;
        break;
      }
    }

    if ($found) {
      file_put_contents($this->file, json_encode($students, JSON_PRETTY_PRINT));
      return true;
    }

    return false;
  }

  public function delete($id) {

    $students = $this->getAllStudents();
    $newStudents = [];

    foreach ($students as $student) {
      if ($student['id'] != $id) {
        $newStudents[] = $student;
      }
    }

    file_put_contents($this->file, json_encode($newStudents, JSON_PRETTY_PRINT));
    return true;
  }
}

?>