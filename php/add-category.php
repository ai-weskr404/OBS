<?php
session_start();

#if the admin is logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {

    #DB connection file
    include "../db_conn.php";


    if (isset($_POST['category_name'])){


        $name = $_POST['category_name'];

        if (empty($name)){
            $em = "Category name is required";
            header("Location: ../add-category.php?error=$em");
            exit;
        }else{
            #insert to database
            $sql = "INSERT INTO categories (name)
                    VALUES (?)";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$name]);

            if ($res){
                $sm = "Successfully created!";
                header("Location: ../add-category.php?success=$sm");
                exit;
            }else{
                $em = "Unknown Error Occured!";
                header("Location: ../add-category.php?error=$em");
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