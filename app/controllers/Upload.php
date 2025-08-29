<?php

use app\core\Controller;
use app\services\UploaderService;

class Upload extends Controller
{

    private $uploader;

    public function __construct()
    {
        $this->uploader = new UploaderService();
    }

    public function index($extra = [])
    {
        $data = array_merge([], $extra);

        $this->view('upload/index', $data);
    }

    public function uploader()
    {
        $data = [];
        $testName = $_POST['test_name'] ?: '';

        if (empty($testName)) {
            $errors['test_name'] = 'Please enter one name';
        }

        try {
            if (!$_FILES) {
                throw new UnexpectedValueException(
                    'There was a problem with the upload. Please try again.'
                );
            }
        } catch (Exception $exc) {
            echo $exc->getMessage();
            exit();
        }

        if (empty($errors)) {
            $uploadResult = $this->uploader->upload($_FILES['files']);

            if ($uploadResult !== TRUE) {
                $errors['files'] = $uploadResult;
            }
        }

        $data['test_name'] = $testName;
        $data['errors'] = !empty($errors) ? $errors : [];

        $this->index($data);
    }

}