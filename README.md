# IAA Smart Campus Navigation System

A comprehensive web-based navigation and classroom locator system for the Institute of Accountancy Arusha (IAA) located in Njiro, Arusha, Tanzania.

## Features

### Core Navigation Features
- **Interactive Campus Map**: Full-screen interactive map centered at IAA campus coordinates
- **Real-Time User Tracking**: Live location tracking using browser Geolocation API
- **Building & Classroom Search**: Search for buildings, classrooms, and departments
- **Voice Navigation**: Spoken directions using Web Speech API
- **Route Calculation**: Walking routes with distance and time estimates
- **Mobile Responsive**: Works seamlessly on desktop and mobile devices

### Admin Dashboard Features
- **Buildings Management**: Add, edit, delete campus buildings
- **Classrooms Management**: Manage classrooms and assign to buildings
- **Navigation Analytics**: View usage statistics and popular destinations
- **System Settings**: Configure API keys and system preferences
- **Database Management**: Backup data and maintenance operations
- **Navigation Logs**: View and manage navigation request history

## Technologies Used

### Frontend
- **HTML5**: Semantic markup and structure
- **CSS3**: Modern styling with responsive design
- **JavaScript ES6+**: Interactive functionality
- **Bootstrap 5**: UI framework and components
- **Leaflet.js**: Interactive mapping library
- **Chart.js**: Analytics and data visualization

### Backend
- **PHP 8+**: Server-side logic and REST API
- **MySQL**: Database management
- **PDO**: Database connectivity and security

### External Services
- **OpenStreetMap**: Base map tiles
- **OpenRouteService API**: Route calculation (optional)
- **Web Speech API**: Voice navigation

## Installation Guide

### Prerequisites
- XAMPP (or similar web server with PHP and MySQL)
- Modern web browser with JavaScript enabled
- Internet connection for map tiles

### Step 1: Download and Extract
1. Download the project files
2. Extract to `C:\xampp\htdocs\smart-campus-navigation\`

### Step 2: Database Setup
1. Start XAMPP Control Panel
2. Start Apache and MySQL services
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Create a new database named `campus_navigation`
5. Import the database file:
   - Click on the `campus_navigation` database
   - Click "Import" tab
   - Choose `database/campus_navigation.sql`
   - Click "Go"

### Step 3: Configure Database
The database connection is pre-configured for XAMPP:
- Host: localhost
- Username: root
- Password: (empty)
- Database: campus_navigation

### Step 4: Access the System
1. **Main Navigation System**: http://localhost/smart-campus-navigation/
2. **Admin Panel**: http://localhost/smart-campus-navigation/admin/

### Step 5: Admin Login
- Username: `admin`
- Password: `admin123`

## Configuration

### API Keys (Optional)
For enhanced routing functionality:

1. **OpenRouteService API Key**:
   - Register at https://openrouteservice.org/
   - Get your free API key
   - Go to Admin Panel → Settings
   - Enter your API key in "OpenRouteService API Key" field

2. **Mapbox API Key** (Optional):
   - Register at https://mapbox.com/
   - Get your API key
   - Enter in "Mapbox API Key" field for enhanced map styling

### Campus Coordinates
The system is pre-configured for IAA Njiro campus:
- Latitude: -3.36667
- Longitude: 36.6833

To modify:
- Go to Admin Panel → Settings
- Update "Campus Center Latitude" and "Campus Center Longitude"

## Usage Instructions

### For Students and Visitors
1. Open the navigation system in your web browser
2. Allow location access when prompted
3. Use the search bar to find buildings or classrooms
4. Click on a result to see it on the map
5. Click "Navigate" to get walking directions
6. Use voice commands by clicking the microphone button

### For Administrators
1. Login to the admin panel
2. **Manage Buildings**: Add new campus buildings with coordinates
3. **Manage Classrooms**: Add classrooms and assign to buildings
4. **View Analytics**: Monitor system usage and popular destinations
5. **Configure Settings**: Update system preferences and API keys
6. **Database Management**: Backup data and perform maintenance

## File Structure

```
smart-campus-navigation/
├── index.php                 # Main navigation interface
├── README.md                 # This file
├── config/
│   └── database.php          # Database configuration
├── api/
│   ├── get_buildings.php     # Buildings API endpoint
│   ├── get_classrooms.php    # Classrooms API endpoint
│   ├── get_route.php         # Route calculation API
│   ├── search.php            # Search API endpoint
│   └── log_navigation.php    # Navigation logging API
├── admin/
│   ├── login.php             # Admin login page
│   ├── dashboard.php         # Admin dashboard
│   ├── buildings.php         # Buildings management
│   ├── classrooms.php        # Classrooms management
│   ├── navigation_logs.php   # Navigation logs
│   ├── analytics.php         # Analytics dashboard
│   ├── settings.php          # System settings
│   ├── database_manager.php  # Database management
│   └── logout.php            # Admin logout
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   └── js/
│       └── app.js            # Main JavaScript application
├── data/
│   └── campus_buildings.geojson  # Campus GeoJSON data
└── database/
    └── campus_navigation.sql # Database schema and data
```

## Browser Compatibility

The system works best with modern browsers:
- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

**Required Features**:
- JavaScript must be enabled
- Geolocation API support
- Web Speech API (for voice navigation)

## Security Considerations

- Admin passwords are hashed using PHP's password_hash()
- SQL injection prevention using prepared statements
- XSS prevention with output escaping
- Session-based authentication for admin panel

## Troubleshooting

### Common Issues

1. **Map not loading**:
   - Check internet connection
   - Verify browser supports JavaScript
   - Check browser console for errors

2. **Location not working**:
   - Ensure location permissions are granted
   - Check if HTTPS is used (required for geolocation)
   - Try refreshing the page

3. **Admin login not working**:
   - Verify database is imported correctly
   - Check database connection settings
   - Verify admin user exists in database

4. **API errors**:
   - Check PHP error logs
   - Verify database connection
   - Ensure all required files exist

### Error Logs
- PHP Error Log: `C:\xampp\apache\logs\error.log`
- Apache Error Log: `C:\xampp\apache\logs\access.log`

## Support

For technical support:
1. Check the troubleshooting section above
2. Verify all installation steps are completed
3. Check browser console for JavaScript errors
4. Review PHP error logs for server-side issues

## License

This project is developed for the Institute of Accountancy Arusha (IAA).

## Version History

- **v1.0.0**: Initial release with core navigation and admin features
  - Interactive map with real-time tracking
  - Building and classroom management
  - Voice navigation
  - Admin dashboard with analytics
  - Database management tools

---

**Institute of Accountancy Arusha (IAA)**  
Njiro, Arusha, Tanzania  
Campus Coordinates: -3.36667, 36.6833
