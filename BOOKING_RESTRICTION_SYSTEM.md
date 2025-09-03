# Booking Restriction System

## Overview
This system allows students to book multiple properties until they receive an approval/reservation. Once a student has an approved booking, they must cancel it before making new bookings. This enables students to apply to multiple properties and choose from approvals.

## Key Features

### 1. Booking Restriction Logic
- **Multiple Pending Bookings**: Students can have multiple bookings with status `pending`
- **One Approved Booking**: Students can only have one booking with status `approved` or `student_confirmed`
- **Prevention**: New booking attempts are blocked only if an approved booking exists
- **User Notification**: Clear warning messages inform students about approved bookings and show pending booking count

### 2. SMS Notifications for Cancellations
- **Landlord Notification**: When a student cancels a booking, the landlord receives an SMS notification
- **Message Content**: Includes property title, check-in/check-out dates, and cancellation notice
- **Fallback**: If SMS is disabled, notifications are logged to `logs/sms.log`

## Technical Implementation

### Database Changes
No schema changes required - uses existing `bookings` table with status field.

### Files Modified

#### `book_property.php`
- **Approved Booking Check**: Added query to check for existing approved bookings before form submission
- **UI Warning**: Displays warning message when approved booking exists
- **Pending Booking Info**: Shows count of pending bookings to inform students
- **Form Disable**: Disables booking form only when approved booking exists
- **Error Handling**: Shows clear error message if booking attempt is made with approved booking

#### `my_bookings.php`
- **SMS Integration**: Added SMS notification to landlord when student cancels booking
- **Phone Number Fetch**: Retrieves landlord phone number for SMS delivery
- **Message Formatting**: Formats SMS content with property and date information

#### `includes/sms_helper.php`
- **SMS Functions**: Provides `sendSms()` and `normalizePhoneToE164()` functions
- **Twilio Integration**: Supports Twilio SMS API with fallback to file logging
- **Phone Normalization**: Handles Ghana phone number formatting

#### `includes/config.php`
- **SMS Configuration**: Added SMS-related constants for Twilio integration
- **Helper Loading**: Includes SMS helper functions

## User Experience

### For Students
1. **Multiple Pending Bookings**: Students can book multiple properties simultaneously:
   - Info message shows count of pending bookings
   - Form remains enabled for new bookings
   - Students can apply to multiple properties until they get approval

2. **Approved Booking Restriction**: When trying to book with an approved booking:
   - Warning message appears showing approved booking details
   - Form is disabled to prevent submission
   - Link provided to view existing bookings

3. **Cancellation Process**: When cancelling a booking:
   - Confirmation dialog appears
   - Landlord receives SMS notification
   - Student can then make new bookings

### For Landlords
1. **SMS Notifications**: Receive immediate SMS when students cancel bookings
2. **Message Content**: Clear information about cancelled booking details
3. **Fallback**: If SMS fails, notifications are logged for review

## Configuration

### SMS Setup (Optional)
To enable SMS notifications, configure in `includes/config.php`:

```php
define('SMS_ENABLED', true);
define('TWILIO_SID', 'your_twilio_sid');
define('TWILIO_TOKEN', 'your_twilio_token');
define('TWILIO_FROM', '+233XXXXXXXXX'); // Your Twilio number
```

### Phone Number Requirements
- **Student Phone**: Required for SMS notifications to landlords
- **Landlord Phone**: Required for receiving SMS notifications
- **Format**: Supports Ghana numbers (starting with 0) and international format

## Benefits

1. **Multiple Applications**: Students can apply to multiple properties until they get approval
2. **Prevents Double Reservations**: Ensures students can't have multiple approved bookings
3. **Clear Communication**: Immediate SMS notifications keep landlords informed
4. **User-Friendly**: Clear warnings and guidance for students
5. **Flexible**: SMS can be disabled for development/testing
6. **Reliable**: Fallback logging ensures no notifications are lost

## Workflow

1. **Student Books Property**: System checks for existing approved bookings
2. **If Approved Booking Exists**: Warning shown, form disabled
3. **If No Approved Booking**: Booking proceeds normally (even with pending bookings)
4. **Multiple Pending Bookings**: Students can have multiple pending bookings simultaneously
5. **Student Gets Approval**: Once approved, they must cancel to book elsewhere
6. **Student Cancels**: SMS sent to landlord, booking marked as cancelled
7. **Student Can Book Again**: After cancellation, new bookings allowed

## Error Handling

- **Database Errors**: Proper rollback and error logging
- **SMS Failures**: Graceful fallback to file logging
- **Invalid Phone Numbers**: SMS skipped with error logging
- **Network Issues**: SMS attempts logged for retry

This system ensures a smooth booking experience while preventing conflicts and maintaining clear communication between students and landlords.
