[![Work in Repl.it](https://classroom.github.com/assets/work-in-replit-14baed9a392b3a25080506f3b7b6d57f295ec2978f6f33ec97e36a161684cbe9.svg)](https://classroom.github.com/online_ide?assignment_repo_id=306261&assignment_repo_type=GroupAssignmentRepo)
# UPB BS Mathematics Checklist

This program creates a database including useful information about courses and students, and implements the database into a webpage with different functionalities/options depending on the type of the user (student or administrator).

## Prerequisites

This program requires [XAMPP](https://www.apachefriends.org/index.html) to handle server-side scripts (PHP codes) and to create the MySQL database.

## Installation

Follow the following instructions to install the program:
1. Download the repository as a .zip file.
2. Locate your XAMPP installation folder.
3. Go to XAMPP/htdocs and create a folder for the project. For uniformity, name the folder bsmathchecklist.
4. From the .zip file, open the folder and extract all php files and folders into XAMPP/htdocs/bsmathchecklist.

## Usage

Follow the instructions to use the program:
1. Open XAMPP and start Apache and MySQL modules.
2. See this [link](https://premium.wpmudev.org/blog/troubleshooting-xampp/#:~:text=Once%20you%20have%20the%20file,start%20up%20Apache%20and%20MySQL.) if apache does not start, or this [link](https://stackoverflow.com/questions/32173242/conflicting-ports-of-mysql-and-xampp) if MySQL refuses to start. If both modules work, proceed to the next step.
3. Go to browser and type
    ```
    localhost/bsmathchecklist/index.php
    ```
    or
    ```
    localhost:8080/bsmathchecklist/index.php
    ```
    depending on step 3.
4. For first initialization, some tables, especially STUDENT table, will be empty, so use the following credentials for logging in to be able to add information to the database.
    ```
    Student Number = admin
    Password = 1234
    ```
5. Once added, students can simply use their student number and the given password to log in and be redirected to the student page.
