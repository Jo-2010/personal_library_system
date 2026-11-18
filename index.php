<?php
    session_start();
    date_default_timezone_set("America/Sao_Paulo");

    require_once "controller/BookController.php";

    $action = $_GET['action'] ?? "";
    $controller = new BookController();

    switch($action) {
        case "save":
            $title = $_POST['title'];
            $author = $_POST['author'];
            $year = $_POST['year'];
            $period = $_POST['period'];
            $status = $_POST['status'];

            $controller->save($title, $author, $year, $period, $status);
        case "confirmSave":
            if(isset($_POST['addAnyway'])) {
                $controller->save($_SESSION['oldValues']['title'], $_SESSION['oldValues']['author'], $_SESSION['oldValues']['year'], $_SESSION['oldValues']['period'], $_SESSION['oldValues']['status']);
            } else {
                unset($_SESSION['possibleDuplicate']);
                unset($_SESSION['oldValues']);
                header("Location: index.php#titleFormSaveBook");
                exit();
            }
        case "remove":

        break;

        case "search":

        break;

        case "edit":

        break;
    }

    try {
        $books = $controller->getAll();
    } catch(Exception $e) {
        $books = [];

        switch($e->getMessage()) {
            case "OPEN_FILE":
                $_SESSION['messageTableBooks'] = [
                    'text' => "Unable to access the book database. Please try again later.",
                    'type' => "error"
                ];
            break;
                        
            case "READ_FILE":
                $_SESSION['messageTableBooks'] = [
                    'text' => "An error occurred while loading the book list. Please try again later.",
                    'type' => "error"
                ];
            break;

            case "CLOSE_FILE":
                $_SESSION['messageTableBooks'] = [
                    'text' => "Books were loaded successfully, but the system encountered a minor issue while closing the file. Please try again later.",
                    'type' => "warning"
                ];
            break;
        }
    }

    include "view/home.php";