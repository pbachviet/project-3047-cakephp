# team201-app_fit3047

This repository contains the source code for **Team201's application**, developed for Monash University's FIT3047 course. The application is built using **PHP** and the **CakePHP framework**.

This README provides an overview of the project, setup instructions, and a map of the codebase to help future developers explore and contribute.

## Table of Contents

- [Description](#description)
- [Repository Structure](#repository-structure)
- [Getting Started](#getting-started)
- [Usage](#usage)
- [Contributing](#contributing)
- [Authors and Acknowledgment](#authors-and-acknowledgment)
- [License](#license)
- [Project Status](#project-status)

## Description

Team201's application is a web-based system designed to manage products, orders, user accounts, and other functionalities typical of an e-commerce or information system.  

Key Features:

- User registration, login, and profile management  
- Product catalog and categories  
- Shopping cart functionality  
- Orders and inquiry handling  
- Admin dashboard for management  
- Error handling for application robustness  

## Repository Structure
src/
├── Console/
│ └── Installer.php # CLI script to set up the application and database
├── Controller/ # Handles HTTP requests and business logic
│ ├── Admin/ # Admin-specific controllers
│ ├── Component/ # Reusable controller logic (e.g., authentication)
│ ├── AppController.php # Base controller for shared logic
│ ├── CartController.php # Shopping cart actions
│ ├── CategoriesController.php # Product categories management
│ ├── ErrorController.php # Error page handling
│ ├── FindOutMoreController.php # Informational pages
│ ├── HomePageController.php # Homepage content
│ ├── InquiryPageController.php # Handles customer inquiries
│ ├── OrdersController.php # Order processing
│ ├── PagesController.php 
│ ├── ProductsController.php # Product catalog management
│ └── UsersController.php
├── Model/ # Database models and data logic
└── View/ # Templates and presentation logic

### Request Flow

1. **User Request** Routed to a **Controller**  
2. **Controller** interacts with **Models** to access or manipulate data  
3. **Controller** passes data to **Views** for rendering  
4. **Components** provide reusable logic across controllers  
5. **Console scripts** run separately for setup or maintenance

## Getting Started

### Project set up

- Clone project: 
git clone https://git.infotech.monash.edu/UGIE/ugie-2025/team201/team201-app_fit3047.git
cd team201-app_fit3047
- Configure your local web server to point to CakePHP's webroot/.
- Access the application via http://localhost/ or your configured domain.

### Usage

- Add new pages via Controller and corresponding templates in View.
- Admin-specific functionality should be added under Controller/Admin.
- Reusable logic should go into Component or Model.

### Contributing

- Follow MVC principles when adding functionality.
- Ensure all database interactions are handled in Models.
- Document new features and update this README if folder structure changes.

### Authors and Acknowledgment

- Team201, FIT3047, Monash University
- Thanks to CakePHP community for the framework and best practices