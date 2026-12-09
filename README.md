# Gym Membership Management System

## Project Description

The Gym Membership Management System is a web-based application developed as a group project for the Server Side Web Development module at TU Dublin. It allows gym staff to register members, manage membership packages and assign memberships to registered members. Information is stored and retrieved using a MySQL database.

## Technologies Used

- PHP and MySQLi
- MySQL
- HTML and CSS
- JavaScript
- Git and GitHub
- Visual Studio Code

## Main Features

- Staff login using a username and hashed password.
- Register and display gym members.
- Create and display membership packages with different durations and prices.
- Automatically calculate the package price based on the selected membership type and duration.
- Select members and membership packages using database-populated dropdown lists.
- Assign membership packages and start dates to members.
- Calculate membership expiry dates and display membership status using PHP DateTime.
- Shared dashboard, navigation and login protection.

## Group Members and Contributions

### Shannon Member Management

- Developed the member registration form.
- Created the initial members table structure.
- Implemented INSERT statements to save member details.
- Implemented SELECT statements to retrieve and display registered members.
- Used prepared statements when inserting member information.
- Worked on the `members` Git branch.

### Gordon Membership Management, Database and Group Integration

- Led the group and coordinated the development and merging of the project.
- Developed the membership creation form, package durations and automatic pricing.
- Implemented INSERT and SELECT functionality for membership packages.
- Consolidated the database creation scripts and established a shared MySQLi connection.
- Added the primary key and foreign key relationship between members and membership packages.
- Developed membership assignment using dynamic dropdown lists and a prepared UPDATE statement.
- Worked on membership start dates, expiry calculations and membership status.
- Integrated the individual group members' work into the main application.
- Worked on the `memberships` Git branch and final integration on `main`.

### Amaechi Staff Login, Dashboard and Website Design

- Developed the staff login page and initial staff table structure.
- Implemented password verification and session-based authentication.
- Developed the dashboard and login protection for staff pages.
- Created the shared header, footer and navigation.
- Developed the CSS stylesheet and overall website layout.
- Worked on the `staff` Git branch.

## Database Structure

The database is called `gym_membership` and contains three tables:

| Table | Purpose |
| --- | --- |
| `members` | Stores registered gym members, their assigned membership ID and start date. |
| `membership` | Stores membership types, prices and durations. |
| `staff` | Stores staff usernames, hashed passwords and account status. |

The `membership_id` foreign key in the `members` table connects a member to a membership package. One membership package can be assigned to multiple members.

### Database Versions

- `sql/createDBV1.sql` Initial database development.
- `sql/createDBV2.sql` Consolidated membership, members and staff tables.
- `sql/createDBV3.sql` Final database structure with membership assignment and start dates.

## Username = admin
### Password = GymDemo2026!


## Conclusion

This project demonstrates the use of PHP and MySQL to develop a database-driven website. It combines database queries, prepared statements, HTML forms, dynamic dropdown lists, related database tables, sessions and date calculations into a gym membership management application.

