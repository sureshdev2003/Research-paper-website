# Research Paper Submission & Review System

A comprehensive web-based platform for academic paper submission, peer review, and scholarly collaboration. Built with PHP, MySQL, and modern web technologies.

## 🚀 Features

### Core Functionality
- **User Management**: Role-based access control (Admin, Author, Reviewer)
- **Paper Submission**: Secure file upload with PDF support
- **Peer Review System**: Structured review process with ratings and recommendations
- **Status Tracking**: Real-time progress tracking for submitted papers
- **Admin Dashboard**: Comprehensive system management and analytics

### Enhanced Features
- **Modern UI/UX**: Bootstrap/Tailwind-inspired responsive design
- **Video Banner**: Professional academic-themed home page
- **Progress Tracking**: Visual status progression for paper submissions
- **Advanced Reports**: Interactive charts and analytics with Chart.js
- **Single Admin Control**: Restricted admin account creation
- **Sample Data**: Pre-loaded papers and users for testing

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Web browser with JavaScript enabled

### Setup Instructions

1. **Clone/Download the Project**
   ```bash
   git clone <repository-url>
   cd research_paper_system
   ```

2. **Database Setup**
   - Create a MySQL database
   - Import the database schema with sample data:
   ```sql
   mysql -u your_username -p < database/setup_with_samples.sql
   ```

3. **Configure Database Connection**
   - Edit `backend/config.php`
   - Update database credentials:
   ```php
   $servername = "localhost";
   $username = "your_db_username";
   $password = "your_db_password";
   $dbname = "research_paper_system";
   ```

4. **Set Permissions**
   - Ensure the `uploads/` directory is writable by the web server
   ```bash
   chmod 755 uploads/
   ```

5. **Web Server Configuration**
   - Point your web server to the project root directory
   - Ensure PHP is properly configured
   - Enable mod_rewrite if using Apache

## 🔐 Default Login Credentials

After running the setup script, you can use these test accounts:

| Role | Username | Password | Email |
|------|----------|----------|-------|
| Admin | admin | password123 | admin@research.edu |
| Author | john_author | password123 | john@research.edu |
| Reviewer | jane_reviewer | password123 | jane@research.edu |

## 📁 Project Structure

```
research_paper_system/
├── assets/
│   ├── style.css              # Modern CSS with responsive design
│   └── academic-bg.jpg        # Background image for video banner
├── backend/
│   ├── config.php             # Database configuration
│   ├── login.php              # User authentication
│   ├── register.php           # User registration (with admin restriction)
│   ├── submit_paper.php       # Paper submission handling
│   └── update_paper_status.php # Status update functionality
├── database/
│   ├── schema.sql             # Original database schema
│   └── setup_with_samples.sql # Complete setup with sample data
├── frontend/
│   ├── index.html             # Home page with video banner
│   ├── admin_dashboard.php    # Enhanced admin dashboard
│   ├── admin_reports.php      # Analytics and reporting page
│   ├── add_user.php           # Add new user functionality
│   ├── edit_user.php          # Edit user functionality
│   ├── paper_tracking.php     # Paper progress tracking
│   ├── manage_users.php       # User management (updated styling)
│   ├── browse_papers.php      # Public paper browsing
│   └── ...                    # Other frontend pages
└── uploads/                   # Paper file storage directory
```

## 🎯 User Roles & Permissions

### Admin
- Manage all users (create, edit, delete)
- Oversee all papers and their statuses
- Update paper statuses through the system
- View comprehensive analytics and reports
- Assign reviewers to papers
- **Restriction**: Only one admin account allowed

### Author
- Submit research papers with abstracts and keywords
- Track submission progress through visual indicators
- View status history and reviews
- Download their submitted papers
- Update profile information

### Reviewer
- Access assigned papers for review
- Submit structured reviews with ratings (1-5)
- Provide recommendations (Accept, Reject, Revise)
- View review history and assignments

## 📊 System Features

### Paper Status Workflow
1. **Submitted** - Initial submission by author
2. **Under Review** - Assigned to reviewers
3. **Reviewed** - Reviews completed
4. **Accepted/Rejected** - Final decision

### Analytics Dashboard
- User distribution charts
- Paper status statistics  
- Monthly submission trends
- Review recommendation analysis
- Top authors by submission count
- Recent activity tracking

### Modern UI Components
- Responsive grid layouts
- Interactive progress trackers
- Status badges and indicators
- Modern form styling
- Professional color scheme
- Mobile-friendly design

## 🔧 Customization

### Styling
- Edit `assets/style.css` for visual customizations
- CSS variables for easy color theme changes
- Responsive breakpoints for mobile optimization

### Database
- Modify `database/schema.sql` for structural changes
- Add custom fields to tables as needed
- Update PHP files to handle new fields

### Functionality
- Add new user roles by updating ENUM values
- Extend paper statuses for custom workflows
- Implement additional review criteria

## 🚨 Security Features

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- Role-based access control
- File upload restrictions (PDF only, size limits)
- Input sanitization and validation

## 📱 Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Mobile browsers (responsive design)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open source and available under the MIT License.

## 🆘 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `backend/config.php`
   - Ensure MySQL service is running
   - Check database name and user permissions

2. **File Upload Issues**
   - Check `uploads/` directory permissions
   - Verify PHP `upload_max_filesize` setting
   - Ensure sufficient disk space

3. **Video Banner Not Loading**
   - Video files are optional; background image will show as fallback
   - Check video file paths in `frontend/index.html`
   - Ensure video files are properly encoded

4. **Charts Not Displaying**
   - Ensure internet connection for Chart.js CDN
   - Check browser console for JavaScript errors
   - Verify database has sample data

### Support

For additional support or questions, please check the documentation or create an issue in the project repository.

---

**Version**: 2.0  
**Last Updated**: December 2023  
**Developed with**: PHP, MySQL, HTML5, CSS3, JavaScript, Chart.js

