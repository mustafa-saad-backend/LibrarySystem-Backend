<?php

return [

    /*
    |--------------------------------------------------------------------------
    | General texts
    |--------------------------------------------------------------------------
    */
    'app_name' => 'Library',
    'admin_panel' => 'Admin Panel',
    'not_found' => 'The requested item was not found.',
    'unauthenticated' => 'You must be logged in first.',
    'forbidden' => 'You are not authorized to perform this action.',
    'too_many_requests' => 'Too many attempts, please wait a moment and try again.',
    'language' => 'Language',
    'arabic' => 'العربية',
    'english' => 'English',

    /*
    |--------------------------------------------------------------------------
    | Auth & Profile
    |--------------------------------------------------------------------------
    */
    'login' => 'Login',
    'logout' => 'Logout',
    'login_title' => 'Login to the admin panel',
    'phone' => 'Phone number',
    'password' => 'Password',
    'remember_me' => 'Remember me',
    'registered_successfully' => 'Account created successfully.',
    'logged_in_successfully' => 'Logged in successfully.',
    'logged_out_successfully' => 'Logged out successfully.',
    'account_disabled' => 'This account is disabled, please contact the library.',
    'profile_updated' => 'Profile updated successfully.',
    'language_updated' => 'Language updated successfully',
    'password_reset_successfully' => 'Password reset successfully, you can now log in',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    */
    'nav_dashboard' => 'Dashboard',
    'nav_categories' => 'Categories',
    'nav_books' => 'Books',
    'nav_orders' => 'Orders',
    'nav_users' => 'Users',
    'nav_reports' => 'Reports',
    'nav_notifications' => 'Notifications',

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    'dashboard' => 'Dashboard',
    'total_books' => 'Total Books',
    'total_categories' => 'Total Categories',
    'total_customers' => 'Total Customers',
    'total_orders' => 'Total Orders',
    'pending_orders' => 'Pending Orders',
    'unpaid_orders' => 'Unpaid Orders',
    'latest_orders' => 'Latest Orders',
    'low_stock_books' => 'Low Stock Books',

    /*
    |--------------------------------------------------------------------------
    | Shared table & form items
    |--------------------------------------------------------------------------
    */
    'actions' => 'Actions',
    'view' => 'View',
    'add' => 'Add',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'save' => 'Save',
    'cancel' => 'Cancel',
    'search' => 'Search',
    'search_placeholder' => 'Type a search term...',
    'filter' => 'Filter',
    'all' => 'All',
    'from' => 'From date',
    'to' => 'To date',
    'confirm_delete' => 'Are you sure you want to delete?',
    'no_data' => 'No data available.',
    'date' => 'Date',

    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */
    'categories' => 'Categories',
    'add_category' => 'Add Category',
    'edit_category' => 'Edit Category',
    'name_ar' => 'Arabic Name',
    'name_en' => 'English Name',
    'description' => 'Description',
    'books_count' => 'Books Count',
    'category_created' => 'Category created successfully.',
    'category_updated' => 'Category updated successfully.',
    'category_deleted' => 'Category deleted successfully.',
    'catergory_show'    => 'Category founded successfully',
    'category_has_books' => 'This category cannot be deleted because it has books.',

    /*
    |--------------------------------------------------------------------------
    | Books
    |--------------------------------------------------------------------------
    */
    'books' => 'Books',
    'add_book' => 'Add Book',
    'edit_book' => 'Edit Book',
    'book_title' => 'Book Title',
    'author' => 'Author',
    'price' => 'Price',
    'quantity' => 'Available Quantity',
    'category' => 'Category',
    'all_categories' => 'All Categories',
    'image' => 'Cover Image',
    'current_image' => 'Current Image',
    'available' => 'Available',
    'not_available' => 'Not Available',
    'book_created' => 'Book created successfully.',
    'book_updated' => 'Book updated successfully.',
    'book_deleted' => 'Book deleted successfully.',
    'book_not_available' => 'The book ":title" is currently not available in the requested quantity.',

    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */
    'orders' => 'Orders',
    'order_number' => 'Order #',
    'order_details' => 'Order Details',
    'order_books' => 'Order Books',
    'customer' => 'Customer',
    'status' => 'Status',
    'payment' => 'Payment',
    'payment_status' => 'Payment Status',
    'payment_info' => 'Payment Info',
    'location' => 'Location',
    'total' => 'Total',
    'total_price' => 'Total Price',
    'return_date' => 'Return Date',
    'days_left' => 'Days Left',
    'day' => 'day(s)',
    'status_pending' => 'Pending',
    'status_sent' => 'Sent',
    'status_received' => 'Received',
    'payment_unpaid' => 'Unpaid',
    'payment_paid' => 'Paid',
    'mark_sent' => 'Mark as Sent',
    'mark_received' => 'Mark as Received',
    'mark_paid' => 'Mark as Paid',
    'mark_unpaid' => 'Mark as Unpaid',
    'order_created' => 'Borrow order placed successfully.',
    'order_status_updated' => 'Order status updated successfully.',
    'payment_status_updated' => 'Payment status updated successfully.',
    'invalid_status_transition' => 'Cannot move to this status from the current status.',

    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */
    'users' => 'Users',
    'user_name' => 'Name',
    'role' => 'Role',
    'role_admin' => 'Library Owner',
    'role_customer' => 'Customer',
    'orders_count' => 'Orders Count',
    'active' => 'Active',
    'inactive' => 'Disabled',
    'activate' => 'Activate',
    'deactivate' => 'Disable',
    'user_status_updated' => 'User status updated.',
    'user_deleted' => 'User deleted.',
    'cannot_delete_admin' => 'The library owner account cannot be deleted.',
    'cannot_toggle_admin' => 'The library owner account cannot be disabled.',
    'user_has_orders' => 'This user cannot be deleted because they have orders.',

    /*
    |--------------------------------------------------------------------------
    | Favorites
    |--------------------------------------------------------------------------
    */
    'favorites' => 'Favorites',
    'favorite_added' => 'Book added to favorites.',
    'favorite_already_exists' => 'This book is already in your favorites.',
    'favorite_removed' => 'Book removed from favorites.',

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */
    'notifications' => 'Notifications',
    'no_notifications' => 'No notifications.',
    'mark_all_read' => 'Mark all as read',
    'notification_marked_read' => 'Notification marked as read.',
    'notifications_all_read' => 'All notifications marked as read.',
    'notification_new_order' => 'New borrow order from :name (order #:id).',
    'notification_order_status' => 'Your order #:id status changed to: :status.',
    'notification_return_reminder' => 'Reminder: :days day(s) left to return the book ":title".',
    'notification_new_order_title' => 'New Borrow Request',
    'notification_order_status_title' => 'Order Status Updated',
    'notification_return_reminder_title' => 'Book Return Reminder',


    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */
    'reports' => 'Reports',
    'report_borrowed_books' => 'Borrowed Books Report',
    'report_orders_summary' => 'Orders Summary Report',
    'borrow_count' => 'Times Borrowed',
    'total_value' => 'Total Value',
    'total_revenue' => 'Total Paid Revenue',
    'report_retrieved' => 'Activity report retrieved successfully',
    'unknown_author' => 'Unknown Author',


    // OTP & Verification
    'otp_sent' => 'Verification code has been sent to your email.',
    'otp_invalid' => 'The verification code is invalid.',
    'otp_expired' => 'The verification code has expired, please try again.',
    'registration_data_incomplete' => 'Registration data is incomplete, please register again.',
    'email_required' => 'Please enter your email address.',
    'email_invalid' => 'The email address format is invalid.',
    'code_required' => 'Please enter the verification code.',
    'code_size' => 'The verification code must be 6 digits.',
    'otp_verified_successfully' => 'OTP verified successfully, you can now reset your password',
];
