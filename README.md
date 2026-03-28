# 🌳 Interactive Family Tree Application

A modern, responsive, and lightweight web application to build, manage, and visualize your family lineage. Built with native PHP, this project uses a clean MVC architecture and leverages Tailwind CSS and Alpine.js via CDN for a highly interactive user experience without the need for complex build tools.

## ✨ Features

- **📊 Dashboard Overview:** Get a bird's-eye view of your family statistics, including total members, gender distribution, life status, and recently added relatives.
- **👥 Member Management:** Add, edit, and manage family members with detailed profiles (Name, Gender, Birth Date, Status, Child Order).
- **🔍 Smart Search & Pagination:** Easily navigate through hundreds of family members with built-in pagination and real-time search filtering.
- **⌨️ Keyboard-Navigable Dropdowns:** Link Fathers, Mothers, and Spouses using custom, searchable dropdown menus powered by Alpine.js that fully support keyboard navigation (Arrow keys + Enter).
- **🕸️ Interactive Tree Visualization:** View your lineage in a beautiful hierarchy tree powered by Treant.js. Features include:
  - Native trackpad swiping/scrolling.
  - Ctrl + Scroll to zoom in and out.
  - Floating control buttons to reset the view.
  - Smart layout spacing that accommodates couples perfectly.

## 🛠️ Tech Stack

- **Backend:** Native PHP 8.x (Object-Oriented MVC Pattern)
- **Database:** MySQL (PDO for secure queries)
- **Frontend Styling:** Tailwind CSS (via CDN)
- **Frontend Logic:** Alpine.js (via CDN)
- **Tree Visualization:** Treant.js & Raphael.js

## 🚀 Installation Guide

Follow these steps to run the application on your local machine using XAMPP, WAMP, or any standard PHP/MySQL server environment.

### 1. Clone the Repository

Clone this repository into your local server's document root (e.g., the `htdocs` folder if you are using XAMPP).

### 2. Database

- Open phpMyAdmin and create a new database named family_tree_app.
- Go to the SQL tab and run the following command to create the table structure:

```
    CREATE TABLE family_members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        gender ENUM('Male', 'Female') NOT NULL,
        birth_date DATE NULL,
        sort_order INT DEFAULT 0,
        status ENUM('Alive', 'Deceased') DEFAULT 'Alive',
        photo VARCHAR(255) NULL,
        father_id INT NULL,
        mother_id INT NULL,
        spouse_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
```

### 3. Run the Application

- Open your web browser and navigate to the public directory of the app:

```
    http://localhost/family-tree-app/public/
```

### 4. Folder Structure

```
family-tree-app/
├── config/
│   └── database.php                 # Database connection & PDO setup
├── public/
│   └── index.php                    # Main entry point & Native routing logic
├── src/
│   ├── Controllers/
│   │   ├── DashboardController.php  # Handles home page stats & recent members
│   │   ├── MemberController.php     # Handles member CRUD & searchable dropdowns
│   │   └── TreeController.php       # Handles Treant.js data formatting & node sizing
│   ├── Models/
│   │   └── FamilyMember.php         # Database queries (insert, update, fetch, pagination)
│   └── Views/
│       ├── dashboard/
│       │   └── index.php            # Dashboard UI grid (Tailwind)
│       ├── members/
│       │   └── index.php            # Member table, pagination & Alpine.js modal
│       └── tree/
│           └── index.php            # Interactive Treant.js family tree canvas
├── README.md                        # Project documentation
└── family_tree_app.sql              # MySQL database export file for easy setup
```

#### the application is still in further development stage, You can develop it yourself based on the needs you want to provide to the general public.
