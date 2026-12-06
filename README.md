                                                            TITLE: LIBRARY BOOK BORROWING LOG
DEVELOPER: OBLIJANDA, CRYSTAL CARRYLE A.

Setup Instructions

1. Clone the Repository                 
        Open terminal and run:           
            git clone https://github.com/oblijandacrystal/Library-Book-Borrowing-Log.git

2. Navigate to the Project Directory                

        cd Library-Book-Borrowing-Log
    
3. Install Dependencies
        
        composer install
    
4. Configure the Environmental File
        
        Create a .env file in the project root directory.

        Add the following configuration: 
            
            APP_NAME=Laravel
            APP_ENV=local
            APP_KEY=
            APP_DEBUG=true
            APP_URL=http://localhost:8000

            DB_CONNECTION=pgsql
            DB_HOST=127.0.0.1
            DB_PORT=5432
            DB_DATABASE=library_log
            DB_USERNAME=postgres
            DB_PASSWORD=your_password

    Note: Replace your_password with your own PostgreSQL password. Make sure you have created a PostgreSQL database named library_log.
        
        Generate the application key:
            
            php artisan key:generate

5. Run Mirgration and Seeders
        
        php artisan migrate --seed
    
    This command will creates the database tables and insert the sample books and borrowing records.

6. Start the Server      
        php artisan serve    
            This opens your browser and visit:           
                https://172.0.0.1:8000
    
Screenshots of each main page:

1. Book List Page

    ![Book List Page](books-list.png)

2. Add Book Page
    
    ![Add Book Page](add-books.png)

3. Edit Book Page

    ![Edit Book Page](edit-books.png)

4. Book Details Page
    
    ![Book Details Page](book-details.png)

5. Borrowings Page
    
    ![Borrowings Page](borrow-book.png)

6. Add Borrowing Page

    ![Add Borrowing Page_Listing_Borrower](borrow_a_book.png)

    ![Add Borrowing Page_Showing_History](<borrow_a_book (2).png>)

7. Borrowing Log    
    ALL:
        ![Borrowing Log_ALL](borrowing_log_all.png)

    BORROWED:
        ![Borrowing Log_BORROWED](borrowing_log_borrowed.png)

    OVERDUE:
        ![Borrowing Log_OVERDUE](borrowing_log_overdue.png)

    RETURNED:
        ![Borrowing Log_RETURNED](borrowing_log_returned.png)