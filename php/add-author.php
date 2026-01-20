<?php
session_start();

#if the admin is logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {

    #DB connection file
    include "../db_conn.php";


    if (isset($_POST['author_name'])){


        $name = $_POST['author_name'];

        if (empty($name)){
            $em = "Author name is required";
            header("Location: ../add-author.php?error=$em");
            exit;
        }else{
            #insert to database
            $sql = "INSERT INTO authors (name)
                    VALUES (?)";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$name]);

            if ($res){
                $sm = "Successfully created!";
                header("Location: ../add-author.php?success=$sm");
                exit;
            }else{
                $em = "Unknown Error Occured!";
                header("Location: ../add-author.php?error=$em");
                exit;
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