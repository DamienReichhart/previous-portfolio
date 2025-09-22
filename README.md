# Portfolio Website - Damien Reichhart

> **Note: This is the code for an old portfolio website**

This repository contains the source code for a personal portfolio website built during my studies. The website showcases my projects, professional experience, and includes a blog section.

## Project Overview

This portfolio website was developed as part of my academic journey and demonstrates various web development skills including:

- **Backend**: PHP with custom MVC architecture
- **Frontend**: HTML5, CSS3, JavaScript with responsive design
- **Templating**: Twig for dynamic content rendering
- **Database**: MySQL/MariaDB for data persistence
- **Containerization**: Docker for development environment
- **Additional Features**: Blog system, file management, user authentication

## 🛠️ Technology Stack

### Backend
- **PHP 8+** - Server-side programming
- **Custom MVC Framework** - Self-built routing and controller system
- **Twig** - Template engine for dynamic content
- **MySQL/MariaDB** - Database management
- **PDO** - Database abstraction layer

### Frontend
- **HTML5 & CSS3** - Structure and styling
- **JavaScript (ES6+)** - Interactive functionality
- **Boxicons** - Icon library
- **Font Awesome** - Additional icons
- **Responsive Design** - Mobile-first approach

### Development & Deployment
- **Docker** - Containerization
- **Composer** - PHP dependency management
- **Apache** - Web server
- **Git** - Version control

## 📁 Project Structure

```
├── assets/                 # Static assets
│   ├── css/               # Stylesheets
│   ├── img/               # Images and media
│   └── js/                # JavaScript files
├── docker/                # Docker configuration
├── public/                # Public web directory
├── src/                   # Source code
│   ├── Controller/        # MVC Controllers
│   ├── Model/             # Data models
│   ├── Middleware/        # Request middleware
│   └── Structure/         # Framework components
├── template/              # Twig templates
├── sql/                   # Database schemas
└── tests/                 # Unit tests
```

## 🚀 Features

### Portfolio Sections
- **Home** - Personal introduction with animated SVG
- **About** - Professional background and skills
- **Projects** - Showcase of development projects
- **Experience** - Professional work history
- **Blog** - Articles and posts system
- **Contact** - Contact form and information

### Admin Features
- **User Authentication** - Login/registration system
- **Content Management** - Add/edit projects and experiences
- **File Manager** - Upload and manage files
- **Blog Management** - Create and edit blog posts
- **Search Functionality** - Search through content

### Technical Features
- **Responsive Design** - Mobile-friendly interface
- **Dark/Light Theme** - User preference switching
- **View Counter** - Track page visits
- **Security Middleware** - Input validation and protection
- **Logging System** - Request and error logging

## 🐳 Docker Setup

The project includes Docker configuration for easy development:

```bash
# Build and run with Docker Compose
docker-compose up -d

# Or using the provided dev configuration
docker-compose -f dev.yaml up -d
```

## 📋 Requirements

- PHP 8.0+
- MySQL/MariaDB 10.3+
- Apache 2.4+
- Docker (optional)
- Composer

## 🔧 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd cci-sio23-portfolio-reichhartdamien
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Database setup**
   ```bash
   # Import the database schema
   mysql -u root -p < sql/create_tables.sql
   ```

4. **Environment configuration**
   ```bash
   # Copy and configure environment variables
   cp .env.example .env
   # Edit .env with your database credentials
   ```

5. **Web server configuration**
   - Point document root to `public/` directory
   - Ensure mod_rewrite is enabled for URL routing

## 🎨 Design Features

- **Modern UI/UX** - Clean, professional design
- **Animated Elements** - SVG animations and transitions
- **Skill Progress Bars** - Visual representation of technical skills
- **Project Gallery** - Image-based project showcase
- **Responsive Navigation** - Mobile-friendly menu system

## 📱 Responsive Design

The website is fully responsive and optimized for:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (320px - 767px)

## 🔒 Security Features

- Input validation and sanitization
- SQL injection prevention with PDO
- XSS protection
- CSRF token implementation
- Secure file upload handling
- User authentication and authorization

## 📊 Database Schema

The application uses several main entities:
- **Users** - User accounts and authentication
- **Projects** - Portfolio project information
- **ExperiencePro** - Professional experience entries
- **Posts** - Blog articles and content
- **Files** - File management system
- **Views** - Page view tracking

## 🧪 Testing

The project includes PHPUnit tests for core functionality:

```bash
# Run tests
./vendor/bin/phpunit tests/
```

## 📝 License

This project is for educational and portfolio purposes. All rights reserved.

## 👨‍💻 Author

**Damien Reichhart**
- GitHub: [@DamienREICHHART](https://github.com/DamienReichhart)

---

*This portfolio represents my early work in web development and serves as a demonstration of my learning journey in computer science and software development.*
