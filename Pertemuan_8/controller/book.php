<?php
require_once __DIR__ . '/../model/database.php';

class Book {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBooks() {
        return $this->db->table('books')->get();
    }

    public function getBookById($id) {
        $result = $this->db->table('books')->where(['id' => $id])->get();
        return count($result) > 0 ? $result[0] : null;
    }

    private function uploadImage() {
        if (!isset($_FILES['cover']) || $_FILES['cover']['error'] == UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $targetDir = __DIR__ . "/../images/";
        $fileName = time() . "_" . basename($_FILES["cover"]["name"]);
        $targetFile = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES["cover"]["tmp_name"], $targetFile)) {
            return $fileName;
        }
        return null;
    }

    public function addBook($data) {
        $coverName = $this->uploadImage();
        if ($coverName) {
            $data['cover'] = $coverName;
        }
        return $this->db->table('books')->insert($data);
    }

    public function updateBook($id, $data) {
        $coverName = $this->uploadImage();
        
        if ($coverName) {
            $oldBook = $this->getBookById($id);
            if ($oldBook && $oldBook['cover'] && file_exists(__DIR__ . "/../images/" . $oldBook['cover'])) {
                unlink(__DIR__ . "/../images/" . $oldBook['cover']);
            }
            $data['cover'] = $coverName;
        }
        return $this->db->table('books')->where(['id' => $id])->update($data);
    }

    public function deleteBook($id) {
        $book = $this->getBookById($id);
        if ($book && $book['cover'] && file_exists(__DIR__ . "/../images/" . $book['cover'])) {
            unlink(__DIR__ . "/../images/" . $book['cover']);
        }
        return $this->db->table('books')->where(['id' => $id])->delete();
    }
}
?>