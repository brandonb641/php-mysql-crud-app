# PHP MySQL CRUD Application

## Project Description
This project is a student management application developed using PHP and MySQL. It allows users to manage student records through a simple web interface.

## Features
- Add new student records
- View all student records
- Update existing student records
- Delete student records

## Technologies Used
- PHP 8.2
- MySQL
- Apache
- Docker
- HTML and CSS

## Database
Database name: php_crud_db

Table name: students

The database export is located in the `sql` folder as `database.sql`.

## Running the Application with Docker

1. Install Docker Desktop.
2. Open the project folder in VS Code.
3. Build the Docker image:

   `docker build -t php-crud-app .`

4. Run the container:

   `docker run -d -p 8080:80 --name php-crud-container php-crud-app`

5. Open http://localhost:8080 in your browser.

Note: The MySQL database must also be running and configured for the application.

## Developer
Student project developed for coursework at TAMCC.
