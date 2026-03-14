# LAMP Stack DevOps Project

This project demonstrates setting up a production-ready **LAMP Stack (Linux, Apache, MySQL, PHP)** on an **AWS EC2 server** and automating the installation using **Bash scripting and Ansible**.

## What is This Project?

This project shows how to deploy and automate a web server environment in the cloud.  
It includes installing Apache, MySQL, and PHP, creating a database connection, and automating the setup using DevOps tools.

## Technologies Used

- Linux (Ubuntu)
- Apache Web Server
- MySQL Database
- PHP
- AWS EC2
- Bash Scripting
- Ansible
- Git & GitHub

## Project Files

lamp-setup.sh — Bash script to install LAMP stack  
lamp-playbook.yml — Ansible playbook for LAMP installation  
inventory.ini — Ansible inventory configuration  
index.php — PHP dashboard page  
dbtest.php — Database connection test  

## How to Run

Clone the repository:

git clone https://github.com/gollareshma/lamp-stack-devops-project.git

Move into the project folder:

cd lamp-stack-devops-project

Run the Bash automation script:

bash lamp-setup.sh

OR run the Ansible playbook:

ansible-playbook -i inventory.ini lamp-playbook.yml

## Screenshots

Project screenshots will be added in the screenshots folder.

## What I Learned

- Setting up and managing an AWS EC2 server
- Installing and configuring Apache web server
- Creating and managing a MySQL database
- Connecting PHP applications with MySQL
- Automating server setup using Bash scripts
- Using Ansible for configuration management
- Using Git and GitHub for version control

## Author

Name: Golla Reshma  
Degree: B.Tech (CSE - AI & ML)  
Goal: DevOps Engineer  

GitHub: https://github.com/gollareshma

⭐ This project is part of my DevOps learning journey.
