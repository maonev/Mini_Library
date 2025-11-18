<?php

class Flasher {
    public static function setFlash($title, $text, $icon) {
        $_SESSION['flash'] = [
            'title' => $title,
            'text' => $text,
            'icon' => $icon,
        ];
    }

    public static function flash() {
        if(isset($_SESSION['flash'])) {
            echo 
            "<script>
                Swal.fire({
                    title: '". $_SESSION['flash']['title'] ."',
                    text: '". $_SESSION['flash']['text'] ."',
                    icon: '". $_SESSION['flash']['icon'] ."',
                    confirmButtonText: 'OK'
                });
            </script>";

            unset($_SESSION['flash']);
        }
    }

}