<?php 

class Books extends Controller {
    public function index() {
        $data['title'] = 'Books';
        $data['books'] = $this->model('Books_model')->getAllBooks();

        $this->view('templates/header', $data);
        $this->view('books/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id) {
        $data['title'] = 'Books Detail';
        $data['books'] = $this->model('Books_model')->getBooksById($id);
        
        $this->view('templates/header', $data);
        $this->view('books/detail', $data);
        $this->view('templates/footer');
    }

    public function add() {
        if($this->model('Books_model')->addDataBooks($_POST) > 0) {
            Flasher::setFlash('Success', 'Data Added Successfully', 'success');
            header('Location:' . BASEURL . '/books');
            exit;
        } else {
            Flasher::setFlash('Failed', 'Data Failed to Add', 'error');
            header('Location:' . BASEURL . '/books');
            exit;
        }

    }

    public function update() {
        if($this->model('Books_model')->updateDataBooks($_POST) > 0) {
            Flasher::setFlash('Success', 'Data Changed Successfully', 'success');
            header('Location:' . BASEURL . '/books');
            exit;
        } else {
            Flasher::setFlash('Failed', 'Data Failed to Change', 'error');
            header('Location:' . BASEURL . '/books');
            exit;
        }

    }

    public function jsonUpdate() {
        echo json_encode($this->model('Books_model')->getBooksById($_POST['id']));
    }

    public function delete($id) {
        if($this->model('Books_model')->deleteBooks($id) > 0) {
            Flasher::setFlash('Success', 'Data Deleted Successfully', 'success');
            header('Location:' . BASEURL . '/books');
            exit;
        } else {
            Flasher::setFlash('Failed', 'Data Failed to Delete', 'error');
            header('Location:' . BASEURL . '/books');
            exit;
        }
    }

    public function search() {
        $data['title'] = 'Books';
        $data['books'] = $this->model('Books_model')->searchBooks();

        if(!$data['books']) {
            $data['empty'] = true;
        }

        $this->view('templates/header', $data);
        $this->view('books/index', $data);
        $this->view('templates/footer');
    }

}