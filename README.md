# To-Do App with Dark/Light Mode

A simple **PHP & MySQL To-Do application** with AJAX task management, dark/light mode, and user authentication (login & register).  

This project is perfect for beginners learning **PHP, MySQL, AJAX, and responsive UI design**.

---

## **Features**

- **User Authentication**
  - Register new users
  - Login for existing users
  - Secure password hashing with `password_hash()`
  
- **Dashboard**
  - Add, delete, and mark tasks as completed
  - Sort tasks by priority or date
  - Color-coded priority: High (red), Medium (orange), Low (green)
  
- **Dark/Light Mode**
  - Toggle button to switch between light and dark mode
  - Light mode: `bg.jpg`
  - Dark mode: `darkbg.jpeg`
  - Preference saved in browser `localStorage`
  
- **Responsive Design**
  - Works well on mobile and desktop
  - Smooth hover effects on buttons and tasks

- **AJAX Functionality**
  - Add tasks without page reload
  - Mark tasks as done or delete them dynamically
  - Real-time task updates

---

## **Screenshots**

![Dashboard Light Mode](screenshots/dashboard-light.png)  
![Dashboard Dark Mode](screenshots/dashboard-dark.png)  

> *Add your own screenshots under a `screenshots` folder.*

---

## **Project Structure**

```

todo-app/
│
├─ index.php         # Home page / Welcome
├─ login.php         # Login page
├─ register.php      # Registration page
├─ dashboard.php     # Main dashboard with To-Do list
├─ load_tasks.php    # Loads tasks via AJAX
├─ ajax.php          # Handles AJAX requests (add, done, delete)
├─ logout.php        # Logs out the user
├─ db.php            # Database connection
├─ bg.jpg            # Light mode background image
├─ darkbg.jpeg       # Dark mode background image
└─ README.md         # This file

````

---

## **Installation & Setup**

1. Clone the repository:

```bash
git clone https://github.com/AnaghaGAdiga/todo-app.git
````

2. Copy the project to your **XAMPP `htdocs`** folder (if not already):

```text
C:\xampp\htdocs\todo-app
```

3. Create a **MySQL database** (e.g., `todo_db`) and run the following SQL to create the `users` and `tasks` tables:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task VARCHAR(255) NOT NULL,
    priority ENUM('High','Medium','Low') DEFAULT 'Medium',
    status ENUM('pending','done') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

4. Update **`db.php`** with your MySQL credentials:

```php
<?php
$servername = "localhost";
$username = "root";    // your DB username
$password = "";        // your DB password
$dbname = "todo_db";   // your DB name

$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn) die("Connection failed: ".mysqli_connect_error());
?>
```

5. Open in browser:

```
http://localhost/todo-app/index.php
```

---

## **Usage**

1. Register a new account.
2. Login with your credentials.
3. Add tasks, set priority, mark as done, or delete tasks.
4. Toggle dark/light mode using the button.
5. Tasks update dynamically without page reload.

---

## **Technologies Used**

* PHP 8+
* MySQL / MariaDB
* AJAX (jQuery)
* HTML5 & CSS3
* Responsive design for mobile & desktop

---


## **Author**

**Anagha G Adiga**

* GitHub: [https://github.com/AnaghaGAdiga](https://github.com/AnaghaGAdiga)
