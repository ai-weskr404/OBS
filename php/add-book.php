<?php
session_start();

#if the admin is logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {

    #DB connection file
    include "../db_conn.php";

    #Valdation helper func
    include "func-validation.php";

    #File upload helper func
    include "func-file-upload.php";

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
        if (!isset($_FILES['book_cover']) || $_FILES['book_cover']['error'] !== UPLOAD_ERR_OK) {
            header("Location: ../add-book.php?error=Book cover upload failed&".$user_input);
            exit;
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) { 
            header("Location: ../add-book.php?error=Book file upload failed&".$user_input);
            exit;
        }

        #file upload func
        $allowed_image_exs = array("jpg", "jpeg", "png");
        $path = "cover";
        $book_cover = upload_file($_FILES['book_cover'], $allowed_image_exs, $path);

        #check for errors when uploading book cover
        if ($book_cover['status'] === 'error') {
            $em = $book_cover['data'];
            header("Location: ../add-book.php?error=".$em."&".$user_input);
            exit;
        }else{
            $allowed_file_exs = array("pdf", "docx", "pptx");
            $path = "file";
            $file = upload_file($_FILES['file'], $allowed_file_exs, $path);

            #check for errors when uploading book file
            if ($file['status'] === 'error') {
                $em = $file['data'];
                header("Location: ../add-book.php?error=".$em."&".$user_input);
                exit;
            }else{
                #insert into DB
                $file_URL = $file['data'];
                $book_cover_URL = $book_cover['data'];

                $sql = "INSERT INTO books (title, author_id, description, category_id, cover, file)
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $res = $stmt->execute([$title, $author, $description, $category, $book_cover_URL, $file_URL]);

                if ($res) {
                    $sm = "Book added successfully";
                    header("Location: ../add-book.php?success=".$sm);
                    exit;
                }else{
                    $em = "Unknown error occurred. Please try again.";
                    header("Location: ../add-book.php?error=".$em."&".$user_input);
                    exit;
                }
            }
        }

    }else{
        header("Location: ../admin.php");
        exit;
    }

}else{
  header("Location: login.php");
  exit;
}