# Dashboard Interface Descriptions for Chapter 4

## 4.2.4 Dashboard Interfaces - Detailed Function Descriptions

### Student Dashboard (Fig 4.7)

**Navigation Menu Functions:**
- **Search Properties**: Redirects to browse_properties.php with advanced search filters
  - Location dropdown (populated from existing properties)
  - Price range sliders (minimum and maximum)
  - Room type selection (Single, Double, Shared, Studio)
  - Amenities checkboxes (WiFi, Parking, Kitchen, etc.)
  - Sort options (Price, Date, Rating)
  - Search results with pagination
- **My Bookings**: Shows all student bookings with status management
  - Status badges (pending, approved, student_confirmed, student_rejected, cancelled, completed)
  - Booking details (property, dates, amount, landlord info)
  - Action buttons based on status
- **Messages**: Communication center for landlord interactions
  - Inbox with unread message indicators
  - Chat interface with message history
  - File attachment support
- **Profile**: User account management
  - Personal information editing
  - Phone number and email updates
  - Profile photo upload
  - Password change functionality
- **Help**: Access to help documentation and support

**Main Dashboard Content:**
- **Welcome Message**: Personalized greeting with user's name and role
- **Quick Stats Cards**: 
  - Total bookings count
  - Pending bookings count
  - Completed stays count
  - Active bookings status
- **Recent Bookings Section**: 
  - Latest 5 bookings with status indicators
  - Quick action buttons (View, Message, Cancel)
  - Property images and basic details
- **Property Recommendations**: 
  - Suggested properties based on search history
  - Featured properties
  - Recently added properties
- **Booking Actions Interface**:
  - Cancel button for pending bookings (with confirmation dialog)
  - Confirm/Reject buttons for approved bookings (with modal forms)
  - View property details and message landlord options

**How it works:** Students log in and are redirected to this dashboard. The system queries the database for user bookings, displays them with appropriate status badges, and provides action buttons based on booking status. All actions are processed via AJAX or form submissions with proper validation.

### Landlord Dashboard (Fig 4.8)

**Navigation Menu Functions:**
- **My Properties**: Property management interface
  - List of all landlord properties with add/edit/delete functionality
  - Property status indicators (approved, pending, rejected)
  - Performance metrics (views, bookings, revenue)
  - Quick actions (Edit, Delete, View Bookings)
- **Manage Bookings**: Comprehensive booking management
  - Pending bookings with approve/reject functionality
  - Approved bookings waiting for student confirmation
  - Student confirmed/rejected bookings with response messages
  - SMS notification system for booking updates
- **Add Property**: Property creation form
  - Property details (title, description, location)
  - Image upload (multiple images)
  - Annual rental pricing settings
  - Room type and amenities selection
- **Messages**: Communication center for tenant interactions
  - Inbox with tenant messages
  - Chat interface with message history
  - Notification system for new messages
- **Profile**: Landlord profile management
  - Personal information editing
  - Verification status and document upload
  - Contact information updates
- **System Stats**: Revenue tracking and property performance
  - Total revenue and earnings
  - Booking statistics
  - Property performance metrics

**Main Dashboard Content:**
- **Property Overview Grid**: 
  - All properties with images, titles, and status
  - Quick edit/delete actions
  - Performance indicators
- **Booking Management Interface**:
  - Pending bookings section with approve/reject buttons
  - Approved bookings section with completion tracking
  - Student confirmed/rejected bookings with response messages
  - SMS notification system for booking updates
- **Quick Actions Panel**:
  - Add new property button
  - View all bookings button
  - Message center access
  - Revenue summary
- **Revenue Summary Cards**:
  - Total earnings
  - Pending payments
  - Completed bookings count
  - Monthly revenue trends

**How it works:** Landlords access this dashboard after login. The system queries properties owned by the landlord and all related bookings. The booking management system allows landlords to approve/reject requests, send SMS notifications, and track booking statuses. All actions update the database and trigger appropriate notifications.

### Admin Dashboard (Fig 4.9)

**Navigation Menu Functions:**
- **Manage Users**: User management interface
  - User list with role assignment and account status control
  - User details (name, email, role, status, registration date)
  - Account actions (approve, suspend, delete)
  - User statistics and activity tracking
- **Manage Properties**: Property verification and approval system
  - Property list with verification status
  - Property details review
  - Approve/reject property submissions
  - Property performance analytics
- **Manage Bookings**: System-wide booking oversight
  - All bookings across the system
  - Booking dispute resolution
  - Revenue tracking and analytics
  - Booking status management
- **Manage Verifications**: Landlord verification process
  - Document review interface
  - Verification status updates
  - Document approval/rejection
  - Verification progress tracking
- **System Stats**: Comprehensive system statistics
  - User statistics (total, active, new registrations)
  - Property statistics (total, approved, pending)
  - Booking statistics (total, completed, revenue)
  - System performance metrics
- **Manage Support**: Support ticket system
  - User support requests
  - Ticket management and resolution
  - User assistance and help
- **Add User**: Direct user creation for administrators
  - User creation form
  - Role assignment
  - Account activation

**Main Dashboard Content:**
- **System Overview Cards**:
  - Total users count (students, landlords, admins)
  - Total properties count (approved, pending, rejected)
  - Total bookings count (pending, approved, completed)
  - System revenue and performance metrics
- **Recent Activity Feed**:
  - Latest user registrations
  - New property submissions
  - Recent booking activities
  - System alerts and notifications
- **Quick Management Tools**:
  - User approval/rejection interface
  - Property verification interface
  - Booking dispute resolution
  - System configuration access
- **Analytics Dashboard**:
  - User growth trends
  - Property performance metrics
  - Revenue analytics
  - System usage statistics

**How it works:** Administrators access this dashboard with full system privileges. The system aggregates data from all tables (users, properties, bookings) and provides management interfaces for each component. All admin actions are logged for audit purposes and can affect system-wide settings and user accounts.

### Dashboard Header (Fig 4.10)

**Header Functions:**
- **User Profile Dropdown**:
  - User name and role display
  - Profile access
  - Settings access
  - Logout functionality
- **Notification Bell**:
  - Message notifications
  - Booking updates
  - System alerts
  - Unread count indicators
- **Search Bar**:
  - Quick property search
  - User search (admin only)
  - Global search functionality
- **Logo/Branding**:
  - System branding
  - Home page access
  - Brand consistency

**How it works:** The header is included in all dashboard pages via includes/dashboard_header.php. It provides role-based navigation menus and quick access to common functions. The notification system queries the database for unread messages and displays counts in the header.

### Booking Management Interface (Fig 4.11)

**Landlord Booking Management:**
- **Pending Bookings Section**:
  - Property details with images
  - Student information (name, email, phone)
  - Booking dates and total amount
  - Student's message to landlord
  - Approve/Reject buttons with SMS notifications
  - Direct messaging to students
- **Approved Bookings Section**:
  - Waiting for student confirmation
  - Mark as complete functionality
  - Direct messaging to students
  - Booking details and timeline
- **Student Confirmed Bookings**:
  - Confirmed bookings with student responses
  - Completion tracking
  - Revenue tracking
  - Final confirmation details
- **Student Rejected Bookings**:
  - Rejected bookings with reasons
  - Follow-up communication options
  - Alternative property suggestions

**How it works:** The system queries bookings table with JOIN operations to get property and user details. Each booking status has specific actions available. SMS notifications are sent automatically when landlords approve/reject bookings. The interface updates in real-time as booking statuses change.

### Property Management Interface (Fig 4.12)

**Property Functions:**
- **Add Property Form**:
  - Property title and description
  - Location selection with validation
  - Annual rental price with currency formatting
  - Room type selection (Single, Double, Shared, Studio)
  - Amenities checkboxes (WiFi, Parking, Kitchen, AC, etc.)
  - Image upload (multiple images with preview)
  - Academic year availability settings
- **Edit Property**:
  - Modify existing property details
  - Update images with drag-and-drop
  - Change pricing with validation
  - Update availability calendar
  - Property status management
- **Property List View**:
  - Grid display of all properties
  - Status indicators (approved, pending, rejected)
  - Quick edit/delete actions
  - Performance metrics (views, bookings, revenue)
  - Property analytics and insights

**How it works:** The system validates property data, handles image uploads to the uploads/ directory, and stores property information in the properties table. The interface provides real-time validation and preview functionality. All changes are logged for audit purposes.

### User Management Interface (Fig 4.13)

**Admin User Management:**
- **User List View**:
  - User details (name, email, role, status)
  - Registration date and last login
  - Account status (active, suspended, pending)
  - User activity and engagement metrics
- **User Actions**:
  - Approve/suspend accounts
  - Change user roles (Student, Landlord, Admin)
  - Reset passwords
  - View user activity and history
  - Delete accounts (with confirmation)
- **User Statistics**:
  - Total users by role
  - Active vs inactive users
  - Registration trends and growth
  - User engagement metrics

**How it works:** The system queries the users table and displays user information with appropriate action buttons. All user management actions are logged and require admin confirmation. The interface provides bulk actions for managing multiple users simultaneously.

### Message Center Interface (Fig 4.14)

**Message Functions:**
- **Inbox View**:
  - List of received messages
  - Unread message indicators
  - Message previews and snippets
  - Sender information and timestamps
- **Compose Message**:
  - Recipient selection with search
  - Message composition with rich text
  - File attachment support
  - Message priority settings
- **Chat Interface**:
  - Real-time messaging
  - Message history and threading
  - Online status indicators
  - Message delivery confirmations
  - Typing indicators

**How it works:** The system uses the messages table to store and retrieve conversations. The interface provides real-time updates and notification systems. Messages are linked to users and bookings for context-aware communication.

### Profile Management Interface (Fig 4.15)

**Profile Functions:**
- **Personal Information**:
  - Name, email, phone number
  - Profile photo upload with preview
  - Address information
  - Bio/description
- **Account Settings**:
  - Password change with validation
  - Email preferences
  - Notification settings
  - Privacy settings
- **Verification Status**:
  - Document upload (landlords)
  - Verification progress
  - Status updates and notifications

**How it works:** The system validates user input, handles file uploads, and updates the users table. Profile photos are stored in uploads/profile_photos/ directory. All changes are validated and logged for security purposes.

## Screenshot Guidelines

For each dashboard interface, capture screenshots showing:
1. **Full dashboard view** with navigation menu
2. **Main content area** with data and functionality
3. **Action buttons** and interactive elements
4. **Modal dialogs** and forms
5. **Status indicators** and notifications
6. **Mobile responsive** views (if applicable)

Each screenshot should be labeled as Fig 4.7, Fig 4.8, etc., with descriptive captions explaining the functionality shown.
