<?php

require_once "../classes/book.php";
$bookObj = new Book();

if($_SERVER["REQUEST_METHOD"]=="GET"){

    if(isset($_GET["id"])){
        $bookId = trim(htmlspecialchars($_GET["id"]));
        $book = $bookObj->fetchBook($bookId);

        if(!$book){
            echo "<a href='viewbook.php'>View Books</a>";
            exit("No product found");
        }else{
         $bookObj->deletebook($bookId);
         header("Location: viewbook.php");
    }
    }else{
          echo "<a href='viewbook.php'>View Books</a>";
         exit("No product found");
    }
}