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
    'login_tagline' => 'Library borrowing management — owner and staff dashboard',
    'phone' => 'Phone number',
    'email' => 'Email address',
    'password' => 'Password',
    'remember_me' => 'Remember me',
    'registered_successfully' => 'Account created successfully.',
    'logged_in_successfully' => 'Logged in successfully.',
    'logged_out_successfully' => 'Logged out successfully.',
    'account_disabled' => 'This account is disabled, please contact the library.',
    'profile_updated' => 'Profile updated successfully.',

    /*
    |--------------------------------------------------------------------------
    | Phone verification (OTP)
    |--------------------------------------------------------------------------
    */
    'registered_verify_phone' => 'Account created successfully. We sent a verification code to your phone number — enter it to activate your account.',
    'account_not_verified' => 'Your account is not activated yet. Enter the verification code sent to your phone.',
    'otp_verified' => 'Phone number verified successfully, welcome!',
    'otp_invalid' => 'The verification code is incorrect.',
    'otp_expired' => 'The verification code has expired, please request a new one.',
    'otp_too_many_attempts' => 'Too many attempts, please request a new code.',
    'otp_resent_if_exists' => 'If the number is registered and unverified, a new code has been sent to it.',
    'otp_wait_before_resend' => 'Please wait :seconds seconds before requesting a new code.',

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
    'nav_employees' => 'Employees',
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
    'total_employees' => 'Total Employees',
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
    'book_details' => 'Book details',
    'category_details' => 'Category details',
    'unread' => 'Unread',
    'view_all' => 'View all',
    'clear_filters' => 'Clear filters',
    'welcome_back' => 'A quick look at your library.',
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
    'validation_failed' => 'Unable to process the request. Please check the entered data.',
    'books_required' => 'Please select at least one book.',
    'books_array' => 'The submitted books data is invalid.',

    'book_required' => 'Please select the book you want to borrow.',
    'book_integer' => 'The book ID must be a valid number.',
    'book_distinct' => 'You cannot select the same book more than once.',
    'book_exists' => 'The selected book does not exist in the library.',

    'return_date_required' => 'Please specify the book return date.',
    'return_date_date' => 'The return date format is invalid.',
    'return_date_after' => 'The return date must be after today.',
    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */
    'users' => 'Users',
    'user_name' => 'Name',
    'role' => 'Role',
    'role_admin' => 'Library Owner',
    'role_employee' => 'Employee',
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
    'cannot_manage_staff_from_users' => 'Employees must be managed from the Employees page.',

    /* Employees and permissions */
    'employees' => 'Employees',
    'add_employee' => 'Add Employee',
    'edit_employee' => 'Edit Employee',
    'employee_details' => 'Employee Details',
    'employees_description' => 'Create employee accounts and choose which sections they can manage.',
    'employee_permissions' => 'Employee Permissions',
    'employee_permissions_hint' => 'Choose the sections this employee can access. The library owner automatically has every permission.',
    'permission_books' => 'Manage Books',
    'permission_categories' => 'Manage Categories',
    'permission_orders' => 'Manage Orders',
    'no_permissions' => 'No permissions assigned',
    'no_employees' => 'There are no employees yet.',
    'employee_created' => 'Employee account created successfully.',
    'employee_updated' => 'Employee details and permissions updated.',
    'employee_status_updated' => 'Employee status updated.',
    'confirm_employee_status' => 'Are you sure you want to change this employee account status?',
    'password_confirmation' => 'Confirm password',
    'password_minimum_hint' => 'The password must contain at least 8 characters.',
    'password_optional_hint' => 'Leave blank if you do not want to change the password.',
    'employee_no_permissions_yet' => 'No permissions are assigned to your account yet. Please contact the library owner.',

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



    'books.*.book_id' => 'book',
    'books.*.return_date' => 'return date',


    'book_exists' => 'One of the selected books does not exist.',
    'book_distinct' => 'Duplicate books are not allowed in the order.',
    'return_date_after' => 'The book return date must be after today.',


    // Library AI
    'nav_ai' => 'AI Assistant',
    'ai_title' => 'LIBRARY AI',
    'ai_eyebrow' => 'EMERALD INTELLIGENCE',
    'ai_description' => 'Your intelligent workspace for library data analysis and insights.',
    'ai_local' => 'Running Locally',
    'ai_model' => 'Model',
    'ai_conversations' => 'Recent Conversations',
    'ai_new_conversation' => 'New Conversation',
    'ai_empty_conversations' => 'No previous conversations yet.',
    'ai_welcome_title' => 'Welcome to Emerald Intelligence',
    'ai_welcome_description' => 'Ask about books, inventory, and borrowing orders. I will analyze the library data available to your account.',
    'ai_suggestion_inventory' => 'Analyze inventory',
    'ai_suggestion_orders' => 'Summarize borrowing orders',
    'ai_suggestion_books' => 'Analyze books and categories',
    'ai_you' => 'You',
    'ai_assistant' => 'LIBRARY AI',
    'ai_input_placeholder' => 'Write your question here...',
    'ai_send' => 'Send Message',
    'ai_footer_note' => 'Answers are based on library data available to your account permissions.',
    'ai_error' => 'Unable to generate an answer right now. Check that Ollama is running and try again.',
    'ai_deleted' => 'Conversation deleted successfully.',
    'ai_confirm_delete' => 'Are you sure you want to delete this conversation and all its messages?',
    'ai_message_hint' => 'Write a clear question for a more accurate analysis.',
    'ai_retry' => 'Retry Response',


];
