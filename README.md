# 📚 BookHub

### Key Features
- 📖 Book management (Create, Read, Update, Delete)
- 👥 Author management with detailed information
- 🔍 Advanced search and filtering capabilities
- 📱 Responsive design using Bootstrap 5
- ⚡ AJAX-powered forms for smooth user experience
- 🖼️ Image upload and management for books
- 🔄 Real-time table updates without page refresh

### Technical Stack
- **Backend:** Laravel 12
- **Frontend:** 
  - Bootstrap 5
  - jQuery
  - Select2
  - SweetAlert2
- **Database:** MySQL
- **Development:** Docker
- **Build Tools:** Vite

## Installation and Setup

### Prerequisites
- Docker and Docker Compose
- Git
- Make (optional, but recommended)

### Quick Installation

1. Clone the repository
```bash
git clone https://github.com/illiatasminskyi/book_hub_vrg.git
cd book_hub_vrg
```

2. Run initialization command
```bash
make init
```

This command will automatically:
- Create and configure `.env` file
- Start Docker containers
- Install all dependencies
- Generate application key
- Run database migrations and seeders
- Build frontend assets
- Optimize the application

### Running the Application

The application will be available at:
- Application: http://localhost:8080
- Database GUI (phpMyAdmin): http://localhost:8081
- Database: MySQL (configured in .env file)

### Available Make Commands
- `make up` - Start Docker containers
- `make down` - Stop Docker containers
- `make restart` - Restart Docker containers
- `make bash` - Access the application container shell
- `make artisan cmd="command"` - Run Artisan commands
- `make composer cmd="command"` - Run Composer commands
- `make npm cmd="command"` - Run NPM commands
- `make optimize` - Clear cache and optimize application