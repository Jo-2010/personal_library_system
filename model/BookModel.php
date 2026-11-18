<?php
    class BookModel {
        public function getAll():array {
            $fileBooks = @fopen(__DIR__ . "/../data/books.csv", "r");

            if($fileBooks === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] ERROR: Could not open 'books.csv' for reading." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");

                throw new Exception("OPEN_FILE");
            }

            $books = [];

            while(($lineBook = @fgetcsv($fileBooks, 1000, ",")) != false) {
                if(count($lineBook) !== 4) {
                    continue;
                }

                $books[] = $lineBook;
            }

            if(feof($fileBooks) === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] ERROR: Failed while reading records from 'books.csv'." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");
                @fclose($fileBooks);

                throw new Exception("READ_FILE");
            }

            $fileWasClosed = @fclose($fileBooks);

            if($fileWasClosed === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] WARNING: Could not properly close 'books.csv'." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");

                throw new Exception("CLOSE_FILE");
            }

            return $books;
        }

        public function save($title, $author, $year, $period, $status):void {
            $fileBooks = @fopen(__DIR__ . "/../data/books.csv", "a");

            if($fileBooks === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] ERROR: Could not open 'books.csv' for append mode." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");

                throw new Exception("OPEN_FILE");
            }

            $bookDatas = [$title, $author, "$year $period", $status];
            $fileWasWritten = @fputcsv($fileBooks, $bookDatas, ",");

            if($fileWasWritten === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] ERROR: Failed to write data to 'books.csv'." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");
                @fclose($fileBooks);

                throw new Exception("WRITE_FILE");
            }

            $fileWasClosed = @fclose($fileBooks);

            if($fileWasClosed === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] WARNING: Could not properly close 'books.csv'." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");

                throw new Exception("CLOSE_FILE");
            }
        }

        public function remove($indexBook):void {
            $fileBooks = fopen("../data/books.csv", "r");
            $indexActualBook = 0;
            $books = [];

            while(($lineBook = fgetcsv($fileBooks, 1000, ",")) != false) {
                if($indexActualBook != $indexBook) {
                    $books[] = $lineBook;   
                }

                $indexActualBook++;
            }

            fclose($fileBooks);

            $fileBooksEdited = fopen("../data/books.csv", "w");

            for($i = 0; $i < count($books); $i++) {
                fwrite($fileBooksEdited, $books[$i][0] . "," . $books[$i][1] . "," . $books[$i][2] . "," . $books[$i][3] . "\n");
            }

            fclose($fileBooksEdited);
        }

        public function search($indexBook):array {
            $fileBooks = fopen("../data/books.csv", "r");
            $indexActualBook = 0;
            $bookToSearch = [];

            while(($lineBook = fgetcsv($fileBooks, 1000, ",")) != false) {
                if($indexActualBook == $indexBook) {
                    $bookToSearch = $lineBook;
                    break;
                }

                $indexActualBook++;
            }

            fclose($fileBooks);

            return $bookToSearch;
        }

        public function edit($indexBook, $title, $author, $year, $status):void {
            $fileBooks = fopen("../data/books.csv", "r");
            $books = [];
            $indexActualBook = 0;

            while(($lineBook = fgetcsv($fileBooks, 1000, ",")) != false) {
                if($indexActualBook == $indexBook) {
                    $lineBook[0] = $title;
                    $lineBook[1] = $author;
                    $lineBook[2] = $year;
                    $lineBook[3] = $status;
                }

                $books[] = $lineBook;
                $indexActualBook++;
            }

            fclose($fileBooks);

            $fileBooksEdited = fopen("../data/books.csv", "w");

            for($i = 0; $i < count($books); $i++) {
                fwrite($fileBooksEdited, $books[$i][0] . "," . $books[$i][1] . "," . $books[$i][2] . "," . $books[$i][3] . "\n");
            }

            fclose($fileBooksEdited);
        }

        public function exists($title, $author):bool {
            $fileBooks = @fopen(__DIR__ . "/../data/books.csv", "r");

            if($fileBooks === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] ERROR: Could not open 'books.csv' for duplicate-book verification." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");

                throw new Exception("OPEN_FILE");
            }

            while(($lineBook = @fgetcsv($fileBooks, 1000, ",")) != false) {
                if((count($lineBook) === 4) && ((mb_strtoupper($title, "UTF-8") === mb_strtoupper($lineBook[0], "UTF-8")) && (mb_strtoupper($author, "UTF-8") === mb_strtoupper($lineBook[1], "UTF-8")))) {
                    @fclose($fileBooks);
                
                    return true;
                }
            }

            if(feof($fileBooks) === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] ERROR: Failed while reading 'books.csv' during duplicate-book verification." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");
                @fclose($fileBooks);

                throw new Exception("READ_FILE_EXISTS");
            }

            $fileWasClosed = @fclose($fileBooks);

            if($fileWasClosed === false) {
                error_log("[" . date("Y-m-d H:i:s") . "] WARNING: Could not properly close 'books.csv' after duplicate-book verification." . PHP_EOL, 3, __DIR__ . "/../logs/error.log");

                throw new Exception("CLOSE_FILE_EXISTS");
            }

            return false;
        }
    }