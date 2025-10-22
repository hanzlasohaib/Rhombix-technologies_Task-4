# Reddify - A Reddit Clone

Reddify is a full-featured Reddit clone built with PHP and MySQL, featuring a modern Bootstrap-based UI that replicates the core functionality of Reddit. Users can create communities, post content, comment, vote, and interact in a familiar social media environment.

## 🚀 Features

### Core Functionality
- **User Authentication**: Registration, login, and session management
- **Community Management**: Create and manage subreddit-style communities
- **Post Creation**: Create posts with text content and file attachments
- **File Uploads**: Support for multiple file types including images, documents, and media
- **Image Editing**: Built-in image cropping and editing tools using Cropper.js
- **Voting System**: Upvote/downvote posts and comments
- **Commenting**: Threaded comments with file attachments
- **Search**: Full-text search across posts and content
- **User Profiles**: Comprehensive user profiles with post history and karma

### Advanced Features
- **Sorting Options**: Hot, New, Top, and Rising post sorting algorithms
- **Save Posts**: Bookmark posts for later viewing
- **File Management**: Upload, edit, and manage multiple files per post/comment
- **Responsive Design**: Mobile-friendly Bootstrap interface
- **Real-time Updates**: AJAX-powered voting and interactions
- **Community Statistics**: Track post counts, user engagement, and trending content

## 🛠️ Technology Stack

- **Backend**: PHP 8.2+
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5.3, Font Awesome icons
- **JavaScript Libraries**: 
  - Cropper.js for image editing
  - Bootstrap JavaScript components
- **File Handling**: PHP file upload with validation
- **Security**: Password hashing, SQL injection prevention with PDO

## 📁 Project Structure

```
reddify/
├── config/
│   └── database.php          # Database configuration and helper functions
├── scripts/
│   └── create_comment_files_table.sql
├── uploads/                  # File upload directory
│   ├── post_*/              # Post-specific upload folders
│   └── comment_*/           # Comment-specific upload folders
├── category.php             # Community/subreddit pages
├── create_category.php      # Community creation
├── create_post.php          # Post creation with file uploads
├── edit_category.php        # Community editing
├── edit_post.php            # Post editing with image tools
├── file_manager.php         # File management API
├── index.php                # Main homepage with feed
├── login.php                # User authentication
├── logout.php               # Session termination
├── post.php                 # Individual post view with comments
├── profile.php              # User profile pages
├── register.php             # User registration
├── save_post.php            # Save/unsave posts API
├── vote.php                 # Post voting API
├── vote_comment.php         # Comment voting API
└── reddify_db.sql           # Database schema
```

## 🗄️ Database Schema

The application uses a comprehensive MySQL database with the following key tables:

- **users**: User accounts and authentication
- **user_profiles**: Extended user information and profiles
- **categories**: Communities/subreddits
- **posts**: Main content posts
- **comments**: Post comments and replies
- **votes**: Post voting system
- **comment_votes**: Comment voting system
- **files**: File attachments for posts
- **comment_files**: File attachments for comments
- **saved_posts**: User bookmarks
- **post_tags**: Post categorization
- **tags**: Available tag system

## 🚀 Installation

### Prerequisites
- PHP 8.2 or higher
- MySQL/MariaDB
- Web server (Apache/Nginx)
- XAMPP/WAMP/LAMP stack recommended

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd reddify
   ```

2. **Database Setup**
   - Create a MySQL database named `reddify_db`
   - Import the database schema:
     ```bash
     mysql -u root -p reddify_db < reddify_db.sql
     ```

3. **Configuration**
   - Update database credentials in `config/database.php`:
     ```php
     $host = 'localhost';
     $dbname = 'reddify_db';
     $username = 'your_username';
     $password = 'your_password';
     ```

4. **File Permissions**
   - Ensure the `uploads/` directory is writable:
     ```bash
     chmod 755 uploads/
     ```

5. **Web Server**
   - Place the project in your web server's document root
   - Access via `http://localhost/reddify/`

## 🎯 Usage

### For Users
1. **Register**: Create an account with username, email, and password
2. **Browse**: Explore posts sorted by Hot, New, Top, or Rising
3. **Search**: Use the search bar to find specific content
4. **Create Communities**: Start your own subreddit-style communities
5. **Post Content**: Share text posts with optional file attachments
6. **Interact**: Vote on posts/comments, save posts, and comment
7. **Manage Profile**: View your post history, karma, and saved content

### For Developers
- **File Uploads**: Supports multiple file types with validation
- **Image Editing**: Built-in cropping and basic editing tools
- **AJAX Integration**: Real-time voting and interactions
- **Responsive Design**: Mobile-first Bootstrap implementation
- **Security**: PDO prepared statements prevent SQL injection

## 🔧 Key Features Explained

### Voting System
- Implements Reddit-style upvote/downvote functionality
- Real-time vote count updates via AJAX
- Prevents duplicate voting from same user
- Separate voting systems for posts and comments

### File Management
- Multiple file upload support per post/comment
- Image preview and editing capabilities
- File type validation and security checks
- Organized file storage in post/comment-specific directories

### Community System
- Create and manage communities (subreddits)
- Community-specific post feeds
- Owner privileges for community management
- Community statistics and member counts

### Search & Sorting
- Full-text search across post titles and content
- Multiple sorting algorithms (Hot, New, Top, Rising)
- Filter options for different content types
- Trending posts sidebar

## 🎨 UI/UX Features

- **Reddit-inspired Design**: Familiar interface mimicking Reddit's layout
- **Responsive Layout**: Works seamlessly on desktop, tablet, and mobile
- **Interactive Elements**: Hover effects, smooth transitions, and visual feedback
- **Accessibility**: Proper ARIA labels and keyboard navigation support
- **Modern Styling**: Clean Bootstrap-based design with custom CSS enhancements

## 🔒 Security Features

- **Password Hashing**: Secure password storage using PHP's password_hash()
- **SQL Injection Prevention**: PDO prepared statements throughout
- **File Upload Security**: File type validation and secure upload handling
- **Session Management**: Proper session handling and user authentication
- **Input Validation**: Server-side validation for all user inputs

## 📱 Mobile Support

- Fully responsive design using Bootstrap 5
- Touch-friendly interface elements
- Mobile-optimized navigation and layouts
- Responsive image handling and file uploads

## 🚀 Performance Features

- **Efficient Queries**: Optimized database queries with proper indexing
- **AJAX Loading**: Real-time updates without page refreshes
- **Image Optimization**: Automatic image resizing and compression
- **Caching**: Session-based caching for frequently accessed data

## 🔮 Future Enhancements

- Real-time notifications system
- Advanced moderation tools
- User following system
- Enhanced search with filters
- API endpoints for mobile apps
- Dark mode support
- Advanced image editing tools

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

## 📞 Support

If you encounter any issues or have questions about the project, please open an issue on the GitHub repository.

---

**Reddify** - Bringing the Reddit experience to your local development environment! 🚀
