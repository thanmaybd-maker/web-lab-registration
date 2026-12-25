# Workshop Registration Form

BCSL504 Web Technology Lab - Assignment 2

Name: Thanmay BD
USN: 4PM24CS165

Live link: https://saturday-workshops-start.onrender.com

The free server sleeps when it is not used. The live link opens a start page, which waits for the server and then opens the form. The form is at https://saturday-workshops.onrender.com

## Files

- public/index.php - registration form
- public/submit.php - checks the details and shows them in a table
- public/view.php - list of registrations with search and delete
- public/script.js - jQuery validation
- public/style.css - styles
- public/health.php - used by the start page
- start/index.html - start page
- Dockerfile - to run PHP on Render

## How to run

Install PHP and run this command in the project folder:

php -S localhost:8000 -t public

Then open http://localhost:8000 in the browser.

The details are stored in a PHP session. They are lost when the browser is closed or the server restarts.
