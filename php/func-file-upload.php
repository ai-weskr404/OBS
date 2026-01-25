<?php

function upload_file($files, $allowed_exs, $path){

    $file_name = $files['name'];
    $file_tmp = $files['tmp_name'];
    $error = $files['error'];

    if ($error === 0) {
        $file_ex = pathinfo($file_name, PATHINFO_EXTENSION);

        $file_ex_lc = strtolower($file_ex);

        if(in_array($file_ex_lc, $allowed_exs)) {
            $new_file_name = uniqid("file-", true).'.'.$file_ex_lc;
            $file_upload_path = '../uploads/'.$path . '/' . $new_file_name;
            move_uploaded_file($file_tmp, $file_upload_path);
            $sm['status'] = 'success';
            $sm['data'] = $new_file_name;
            return $sm;
        } else {
            $em['status'] = 'error';
            $em['data'] = 'You can not upload files of this type';
            return $em;
        }

    } else {
        $em['status'] = 'error';
        $em['data'] = 'There was an error uploading the file.';
        return $em;
    }


}