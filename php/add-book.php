<?php
session_start();

#if the admin is logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {

    #DB connection file
    include "../db_conn.php";

    #Valdation helper func
    include "func-validation.php";

	if (isset($_POST['book_title'],
            $_POST['book_description'],
            $_POST['book_author'],
            $_POST['book_category'])) {

		$title       = $_POST['book_title'];
		$description = $_POST['book_description'];
		$author      = $_POST['book_author'];
		$category    = $_POST['book_category'];

		$user_input = 'title='.$title.'&category_id='.$category.'&desc='.$description.'&author_id='.$author;

        #validation
        $location = "../add-book.php";
        $ms = "error";

        $text = "Book title";
		is_empty($title, $text, $location, $ms, $user_input);

		$text = "Book description";
		is_empty($description, $text, $location, $ms, $user_input);

		$text = "Book author";
		is_empty($author, $text, $location, $ms, $user_input);

		$text = "Book category";
		is_empty($category, $text, $location, $ms, $user_input);

        #file validation
        if (!isset($_FILES['book_cover']) || $_FILES['book_cover']['error'] === UPLOAD_ERR_NO_FILE) {
            header("Location: ../add-book.php?error=Book cover is required");
            exit;
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
            header("Location: ../add-book.php?error=Book file is required");
            exit;
        }

        # INSERT TO DATABASE FUNCTION PROBABLY HERE


    }else{
        header("Location: ../admin.php");
        exit;
    }

}else{
  header("Location: login.php");
  exit;
}