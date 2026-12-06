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
    ![alt text](screenshots/books-list.png)

2. Add Book Page
    ![alt text](screenshots/add-book.png)

3. Edit Book Page
    ![alt text](screenshots/edit-books.png)

4. Book Details Page
    ![alt text](screenshots/book-details.png)

5. Borrowings Page
    ![alt text](screenshots/borrowings.png)

6. Add Borrowing Page
    ![alt text](screenshots/add-borrowing.png)

7. Borrowing Log    
    ![alt text](screenshots/borrowing-filters.png)