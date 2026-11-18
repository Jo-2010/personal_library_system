<?php
    require_once __DIR__ . "/../model/BookModel.php";

    class BookController {
        public function getAll():array {
            $model = new BookModel();

            try {
                $books = $model->getAll();
            } catch(Exception $e) {
                throw new Exception($e->getMessage());
            }

            return $books;
        }

        public function save($title, $author, $year, $period, $status):void {
            $validatedTitle = $this->validateTitle($title);
            $validatedAuthor = $this->validateAuthor($author);
            $validatedYear = $this->validateYear($year, $period);
            $validatedPeriod = $this->validatePeriod($period);
            $validatedStatus = $this->validateStatus($status);

            if(!($validatedTitle && $validatedAuthor && $validatedYear && $validatedPeriod && $validatedStatus)) {
                $_SESSION['oldValues'] = [
                    'title' => $title,
                    'author' => $author,
                    'year' => $year,
                    'period' => $period,
                    'status' => $status
                ];

                header("Location: index.php");
                exit();
            } else {
                $model = new BookModel();

                try {
                    if($model->exists(trim($title), trim($author)) && !isset($_SESSION['possibleDuplicate'])) {
                        $_SESSION['possibleDuplicate'] = true;
                        $_SESSION['oldValues'] = [
                            'title' => $title,
                            'author' => $author,
                            'year' => $year,
                            'period' => $period,
                            'status' => $status
                        ];

                        header("Location: index.php");
                        exit();
                    } else {
                        $model->save(trim($title), trim($author), trim($year), trim($period), trim($status));
                        unset($_SESSION['possibleDuplicate'], $_SESSION['oldValues']);
                        
                        $_SESSION['messageFormSave'] = [
                            'text' => "The book was saved successfully.",
                            'type' => "success"
                        ];

                        header("Location: index.php#titleFormSaveBook");
                        exit();
                    }
                } catch(Exception $e) {
                    switch($e->getMessage()) {
                        case "OPEN_FILE":
                            $_SESSION['messageFormSave'] = [
                                'text' => "An internal error occurred while accessing the library data. Please try again later.",
                                'type' => "error"
                            ];
                        break;
                        
                        case "WRITE_FILE":
                            $_SESSION['messageFormSave'] = [
                                'text' => "The book could not be saved due to an internal error. Please try again later.",
                                'type' => "error"
                            ];
                        break;

                        case "CLOSE_FILE":
                            $_SESSION['messageFormSave'] = [
                                'text' => "The book was saved successfully, but a minor system warning occurred while finishing the operation.",
                                'type' => "warning"
                            ];
                        break;

                        case "READ_FILE_EXISTS":
                            $_SESSION['messageFormSave'] = [
                                'text' => "We couldn't verify whether this book is already registered. Please try again later.",
                                'type' => "error"
                            ];
                        break;

                        case "CLOSE_FILE_EXISTS":
                            $_SESSION['messageFormSave'] = [
                                'text' => "The book was not saved because the system encountered an issue while checking the library records.",
                                'type' => "warning"
                            ];
                        break;
                    }

                    header("Location: index.php");
                    exit();
                }
            }
        }
        
        //
        public function remove($indexBook):void {
            $model = new BookModel();

            $model->remove($indexBook);
        }

        public function search($indexBook):array {
            $model = new BookModel();
            $bookToSearch = $model->search($indexBook);

            return $bookToSearch;
        }

        public function edit($indexBook, $title, $author, $year, $status):void {
            $model = new BookModel();

            $model->edit($indexBook, $title, $author, $year, $status);
        }

        private function validateTitle($titleBook):bool {
            if(mb_strlen($titleBook) === 0) {
                $_SESSION['errors']['title'] = "Title is required.";

                return false;
            } else if(mb_strlen(trim($titleBook)) === 0) {
                $_SESSION['errors']['title'] = "Title cannot contain only spaces.";

                return false;
            } else if(mb_strlen(trim($titleBook)) > 250) {
                $_SESSION['errors']['title'] = "Title cannot exceed 250 characters.";

                return false;
            } else if(!preg_match("/^[\p{L}\p{N} .,;:!?&\'\(\)\-]+$/u", trim($titleBook))) {
                $_SESSION['errors']['title'] = "Title contains invalid characters.";

                return false;
            } else {
                return true;
            }
        }

        private function validateAuthor($authorBook):bool {
            if(mb_strlen($authorBook) === 0) {
                $_SESSION['errors']['author'] = "Author is required.";

                return false;
            } else if(mb_strlen(trim($authorBook)) === 0) {
                $_SESSION['errors']['author'] = "Author cannot contain only spaces.";

                return false;
            } else if(mb_strlen(trim($authorBook)) < 2) {
                $_SESSION['errors']['author'] = "Author cannot contain fewer than 2 characters.";

                return false;
            } else if(mb_strlen(trim($authorBook)) > 100) {
                $_SESSION['errors']['author'] = "Author cannot exceed 100 characters.";

                return false;
            } else if(!preg_match("/^[\p{L}\p{M} .'\-]+$/u", trim($authorBook))) {
                $_SESSION['errors']['author'] = "Author contains invalid characters.";

                return false;
            } else {
                return true;
            }
        }

        private function validateYear($yearBook, $periodBook):bool {
            if(mb_strlen($yearBook) === 0) {
                $_SESSION['errors']['year'] = "Year is required.";

                return false;
            } else if(mb_strlen(trim($yearBook)) === 0) {
                $_SESSION['errors']['year'] = "Year cannot contain only spaces.";

                return false;
            } else if((int) $yearBook <= 0) {
                $_SESSION['errors']['year'] = "Year must be a positive, non-null integer.";

                return false;
            } else if(preg_match("/[^0-9.,]/", trim($yearBook))) {
                $_SESSION['errors']['year'] = "Year must be numeric.";

                return false;
            } else if(preg_match("/^0[0-9]+/", trim($yearBook))) {
                $_SESSION['errors']['year'] = "Year cannot contain leading zeros.";

                return false;
            } else if(preg_match("/[.,]/", trim($yearBook))) {
                $_SESSION['errors']['year'] = "Year must be an integer.";

                return false;
            } else if($periodBook === "B.C." && (int) $yearBook > 3300) {
                $_SESSION['errors']['year'] = "Invalid year for the period B.C.";

                return false;
            } else if($periodBook === "A.C." && (int) $yearBook > (int) date("Y")) {
                $_SESSION['errors']['year'] = "Invalid year for the period A.C.";

                return false;
            } else {
                return true;
            }
        }

        private function validatePeriod($periodBook):bool {
            if(trim($periodBook) !== "B.C." && trim($periodBook) !== "A.C.") {
                $_SESSION['errors']['period'] = "Select the historical period.";

                return false;
            } else {
                return true;
            }
        }

        private function validateStatus($statusBook):bool {
            if(trim($statusBook) !== "I want to read" && trim($statusBook) !== "Reading" && trim($statusBook) !== "Read") {
                $_SESSION['errors']['status'] = "Select the book's status.";

                return false;
            } else {
                return true;
            }
        }
    }