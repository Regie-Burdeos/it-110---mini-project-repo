TITLE:

Library Book Borrowing Log

DESCRIPTION:

This is a Laravel web app made for a school librarian. It keeps track of the books in the library, how many copies are left, who borrowed a book, when it is due, and whether it has been returned or is already overdue.

GROUP MEMBERS:

Regie Burdeos
Maerjun Riataza
Princess Nina Dane Barucca

HOW TO SET IT UP:

1. Clone the repository: "git clone https://github.com/Regie-Burdeos/it-110---mini-project-repo.git"
2. Go into the project folder: "cd it-110---mini-project-repo"
3. Install the dependencies: "composer install"
4. Make your own .env file: "copy .env.example .env"
5. Generate the app key: "php artisan key:generate"
6. Create an empty PostgreSQL database named "library_log" (I used pgAdmin for this).
7. Open the .env file and set DB_CONNECTION=pgsql, DB_HOST=127.0.0.1, DB_PORT=5432, DB_DATABASE=library_log, DB_USERNAME=postgres, and DB_PASSWORD to your own PostgreSQL password.
8. Create the tables and add the sample data: "php artisan migrate --seed"
9. Start the server: "php artisan serve"
10. Open http://127.0.0.1:8000 in your browser.

SCREENSHOTS:

Books List

![Book List](<book-list.jpg>)
Add Book

![Add Book](screenshots/books-create.png)

Book Details

![Book Details](screenshots/books-show.png)

Edit Book

![Edit Book](screenshots/books-edit.png)

Borrow a Book

![Borrow a Book](screenshots/borrow-form.png)

Borrowing Log

![Borrowing Log](screenshots/borrowing-log.png)

Borrowing Log (Overdue Filter)

![Overdue Filter](screenshots/borrowing-log-overdue.png)