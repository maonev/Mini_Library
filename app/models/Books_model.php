<?php

class Books_model {
    private $table = 'books';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllBooks() {
        $query = ('SELECT * FROM ' . $this->table);
        $this->db->query($query);
        return $this->db->viewAllData();
    }

    public function getBooksById($id) {
        $query = "SELECT * FROM books
                    WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->viewData();
    }

    public function addDataBooks($data) {
        $data['title'] = $data['title'] ?: 'N/A';
        $data['author'] = $data['author'] ?: 'N/A';
        $data['year'] = $data['year'] ?: 1970;
        $data['category'] = $data['category'] ?: 'N/A';
        $data['description'] = $data['description'] ?: 'N/A';

        $query = "INSERT INTO books VALUES
                ('', :title_book, :author_name, :year, :description, :category_book)";

        $this->db->query($query);
        $this->db->bind('title_book', $data['title']);
        $this->db->bind('author_name', $data['author']);
        $this->db->bind('category_book', $data['category']);
        $this->db->bind('year', $data['year']);
        $this->db->bind('description', $data['description']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateDataBooks($data) {
        $query = "UPDATE books SET
                    title_book = :title,
                    author_name = :author,
                    category_book = :category,
                    year = :year,
                    description = :description -- titik koma jangan disini
                WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('author', $data['author']);
        $this->db->bind('category', $data['category']);
        $this->db->bind('year', $data['year']);
        $this->db->bind('description', $data['description']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteBooks($id) {
        $query = "DELETE FROM books
                    WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $id);
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function searchBooks() {
        $key = $_POST['keyword'];
        $query = "SELECT * FROM books WHERE title_book LIKE :keyword";

        $this->db->query($query);
        $this->db->bind('keyword', "%$key%");
        return $this->db->viewAllData();
    }

}