================================================================================
    VENDOR RETURN REQUEST MODULE - VERSION 4.0.0
================================================================================

MODULE INFORMATION
------------------
Name:           Vendor_ReturnRequest
Version:        4.0.0
Compatibility:  Magento 2.4.8-p3
PHP Version:    8.4+
License:        Proprietary
Author:         Ankur Satsangi
Release Date:   January 2026

================================================================================
DESCRIPTION
================================================================================

The Vendor Return Request module provides a comprehensive return management
system for Magento 2 stores. It enables customers to submit return requests
for completed orders and provides administrators with powerful tools to
manage and process these requests efficiently.

================================================================================
KEY FEATURES
================================================================================

CUSTOMER FEATURES:
------------------
✓ Submit return requests from "My Orders" section
✓ Auto-populated order information
✓ Multiple return reasons (configurable)
✓ Detailed description field for return requests
✓ Image upload support for return evidence
✓ View return request history under "My Account > My Returns"
✓ Track return request status in real-time
✓ Email notifications on status changes

ADMIN FEATURES:
---------------
✓ Comprehensive admin grid under Sales > Return Requests
✓ Advanced filtering and sorting capabilities
✓ Inline editing for quick status updates
✓ Mass actions (Approve/Reject multiple requests)
✓ Detailed view of each return request
✓ Image preview in admin form
✓ Status change history tracking
✓ Email notifications to admin on new requests
✓ Configurable return request settings
✓ Manage return reasons from admin panel
✓ Role-based access control (ACL)

TECHNICAL FEATURES:
-------------------
✓ Custom database tables for data storage
✓ Proper setup scripts using declarative schema
✓ Repository pattern implementation
✓ Dependency Injection (DI)
✓ Event-Observer architecture
✓ UI Components for grids and forms
✓ REST API support (optional)
✓ Multi-store compatibility
✓ Translation support (i18n)
✓ PSR-4 autoloading
✓ SOLID principles

================================================================================
SYSTEM REQUIREMENTS
================================================================================

- Magento Open Source or Commerce: 2.4.8-p3 or higher
- PHP: 8.4 or higher
- MySQL: 8.0 or higher
- Composer: 2.x
- Required PHP Extensions: gd, intl, mbstring, pdo_mysql
- Web Server: Apache 2.4+ or Nginx 1.18+

================================================================================
INSTALLATION INSTRUCTIONS
================================================================================

METHOD 1: MANUAL INSTALLATION
------------------------------

1. Download the module package

2. Extract to your Magento installation:
   
   app/code/Vendor/ReturnRequest/

3. Navigate to your Magento root directory:
   
   cd /path/to/magento/root

4. Enable the module:
   
   php bin/magento module:enable Vendor_ReturnRequest

5. Run setup upgrade:
   
   php bin/magento setup:upgrade

6. Generate database schema whitelist:
   
   php bin/magento setup:db-declaration:generate-whitelist --module-name=Vendor_ReturnRequest

7. Compile dependency injection:
   
   php bin/magento setup:di:compile

8. Deploy static content:
   
   php bin/magento setup:static-content:deploy -f

9. Generate translation files (optional):
   
   php bin/magento i18n:collect-phrases --output="app/code/Vendor/ReturnRequest/i18n/en_US.csv" app/code/Vendor/ReturnRequest

10. Set proper permissions:
    
    find app/code/Vendor/ReturnRequest -type d -exec chmod 755 {} \;
    find app/code/Vendor/ReturnRequest -type f -exec chmod 644 {} \;

11. Clear cache:
    
    php bin/magento cache:clean
    php bin/magento cache:flush

12. Reindex (if needed):
    
    php bin/magento indexer:reindex


METHOD 2: COMPOSER INSTALLATION (If available in repository)
-------------------------------------------------------------

1. Add repository to composer.json:
   
   composer config repositories.vendor-returnrequest vcs https://github.com/vendor/returnrequest

2. Require the module:
   
   composer require vendor/module-returnrequest:^4.0

3. Run setup upgrade:
   
   php bin/magento setup:upgrade

4. Follow steps 6-12 from Method 1


PRODUCTION MODE DEPLOYMENT
---------------------------

For production environments, use the following sequence:

php bin/magento maintenance:enable
php bin/magento module:enable Vendor_ReturnRequest
php bin/magento setup:upgrade
php bin/magento setup:db-declaration:generate-whitelist --module-name=Vendor_ReturnRequest
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy en_US -f
php bin/magento cache:flush
php bin/magento maintenance:disable

================================================================================
CONFIGURATION
================================================================================

1. Navigate to Admin Panel

2. Go to: Stores > Configuration > Return Management > Return Request

3. Configure the following settings:

   GENERAL SETTINGS:
   -----------------
   - Enable Return Request: Yes/No
   - Return Request Period (Days): Number of days after delivery
   
   EMAIL SETTINGS:
   ---------------
   - Enable Admin Notification: Yes/No

4. Manage Return Reasons:
   
   Navigate to: Sales > Manage Return Requests Reason
   Add/Edit/Delete return reasons as needed

5. Set Role Permissions:
   
   Go to: System > User Roles
   Edit role and assign Return Request permissions

================================================================================
USAGE GUIDE
================================================================================

FOR CUSTOMERS:
--------------

1. Submit a Return Request:
   - Login to your account
   - Go to "My Account > My Orders"
   - Click "Return" on eligible orders
   - Fill in reason, description, and upload image
   - Submit request

2. Track Return Requests:
   - Go to "My Account > My Returns"
   - View status of all return requests

FOR ADMINISTRATORS:
-------------------

1. View Return Requests:
   - Go to Sales > Return Requests
   - Use filters to find specific requests
   - Sort by any column

2. Process Return Requests:
   - Click "Edit" on any request
   - Review customer details and images
   - Change status to Approved/Rejected
   - Add comments if needed
   - Save changes

3. Bulk Actions:
   - Select multiple requests using checkboxes
   - Choose "Approve" or "Reject" from Actions dropdown
   - Confirm action

4. View Status History:
   - Open any return request
   - Scroll to "Status History" section
   - View complete audit trail

================================================================================
DATABASE SCHEMA
================================================================================

TABLES CREATED:
---------------

1. vendor_return_request
   - entity_id (Primary Key)
   - order_id
   - customer_id
   - reason
   - description
   - image_path
   - status
   - created_at
   - updated_at

2. vendor_return_request_status_history
   - history_id (Primary Key)
   - return_request_id (Foreign Key)
   - status_from
   - status_to
   - comment
   - admin_user_id
   - admin_user_name
   - created_at

3. vendor_return_reason
   - reason_id (Primary Key)
   - reason_title
   - is_active
   - sort_order
   - created_at
   - updated_at

================================================================================
FILE STRUCTURE
================================================================================

Vendor/ReturnRequest/
├── Api/
│   ├── Data/
│   │   └── ReturnRequestInterface.php
│   └── ReturnRequestRepositoryInterface.php
├── Block/
│   ├── Adminhtml/
│   └── Customer/
├── Controller/
│   ├── Adminhtml/
│   │   ├── ReturnRequest/
│   │   └── Reason/
│   └── Customer/
├── etc/
│   ├── adminhtml/
│   │   ├── menu.xml
│   │   ├── routes.xml
│   │   └── system.xml
│   ├── frontend/
│   │   └── routes.xml
│   ├── acl.xml
│   ├── db_schema.xml
│   ├── db_schema_whitelist.json
│   ├── di.xml
│   ├── email_templates.xml
│   ├── events.xml
│   └── module.xml
├── i18n/
│   └── en_US.csv
├── Model/
│   ├── ResourceModel/
│   ├── ReturnRequest.php
│   ├── StatusHistory.php
│   └── Repository/
├── Observer/
│   ├── SendAdminNotification.php
│   └── LogStatusHistory.php
├── Setup/
│   └── Patch/
├── Ui/
│   └── Component/
├── view/
│   ├── adminhtml/
│   │   ├── email/
│   │   ├── layout/
│   │   └── ui_component/
│   └── frontend/
│       ├── layout/
│       ├── templates/
│       └── web/
├── CHANGELOG.md
├── composer.json
├── LICENSE.txt
├── README.md
└── registration.php

================================================================================
ACL RESOURCES
================================================================================

The module provides the following ACL resources:

- Vendor_ReturnRequest::return_requests (Parent)
  - Vendor_ReturnRequest::return_requests_view
  - Vendor_ReturnRequest::return_requests_manage
    - Vendor_ReturnRequest::return_requests_save
    - Vendor_ReturnRequest::return_requests_delete
  - Vendor_ReturnRequest::return_requests_approve
  - Vendor_ReturnRequest::return_requests_reject

- Vendor_ReturnRequest::return_requests_reason
  - Vendor_ReturnRequest::reason_view
  - Vendor_ReturnRequest::reason_manage
    - Vendor_ReturnRequest::reason_save
    - Vendor_ReturnRequest::reason_delete

- Vendor_ReturnRequest::config (Configuration access)

================================================================================
UNINSTALLATION
================================================================================

1. Disable the module:
   
   php bin/magento module:disable Vendor_ReturnRequest

2. Remove module files:
   
   rm -rf app/code/Vendor/ReturnRequest

3. Drop database tables (CAUTION: This will delete all data):
   
   mysql -u [username] -p [database_name]
   DROP TABLE IF EXISTS vendor_return_request_status_history;
   DROP TABLE IF EXISTS vendor_return_request;
   DROP TABLE IF EXISTS vendor_return_reason;
   exit;

4. Run setup upgrade:
   
   php bin/magento setup:upgrade

5. Clear cache:
   
   php bin/magento cache:flush

6. Remove from composer (if installed via composer):
   
   composer remove vendor/module-returnrequest

================================================================================
TROUBLESHOOTING
================================================================================

ISSUE: Module not appearing in module list
SOLUTION: 
- Check registration.php exists and is correct
- Run: php bin/magento module:status
- Clear var/generation and var/cache folders

ISSUE: Database tables not created
SOLUTION:
- Check db_schema.xml syntax
- Run: php bin/magento setup:db-declaration:generate-whitelist --module-name=Vendor_ReturnRequest
- Run: php bin/magento setup:upgrade --dry-run
- Check var/log/system.log for errors

ISSUE: Permission denied errors
SOLUTION:
- Set proper file permissions: chmod -R 755 app/code/Vendor/ReturnRequest
- Check ACL configuration
- Verify user role has required permissions

ISSUE: Image upload not working
SOLUTION:
- Check pub/media/returnrequest/ directory exists and is writable
- Verify max upload size in php.ini
- Check allowed file extensions in configuration

ISSUE: Email notifications not sending
SOLUTION:
- Verify email configuration in Stores > Configuration > General > Store Email Addresses
- Check SMTP settings
- Enable email sending in Stores > Configuration > Advanced > System > Mail Sending Settings
- Check var/log/exception.log for errors

ISSUE: Grid not loading data
SOLUTION:
- Clear cache: php bin/magento cache:flush
- Check data provider configuration in UI component XML
- Verify collection is loading correctly
- Check browser console for JavaScript errors

================================================================================
SUPPORT & DOCUMENTATION
================================================================================

For additional support, please contact:

Email:      support@vendor.com
Website:    https://vendor.com/support
Documentation: https://vendor.com/docs/return-request
GitHub:     https://github.com/vendor/returnrequest

================================================================================
SECURITY CONSIDERATIONS
================================================================================

- All user inputs are validated and sanitized
- File uploads are restricted to allowed extensions
- ACL properly implemented for admin access control
- SQL injection prevention through prepared statements
- XSS protection via output escaping
- CSRF protection enabled for all forms

================================================================================
PERFORMANCE OPTIMIZATION
================================================================================

For optimal performance:

1. Enable Magento cache types:
   php bin/magento cache:enable

2. Enable flat catalog (if needed):
   Stores > Configuration > Catalog > Catalog > Storefront

3. Use Redis for cache and sessions (recommended)

4. Enable full page cache

5. Configure proper indexers:
   php bin/magento indexer:set-mode schedule

================================================================================
CHANGELOG
================================================================================

See CHANGELOG.md for detailed version history.

Version 4.0.0 (January 2026)
- Initial stable release
- Complete return request management system
- Admin grid with advanced features
- Customer dashboard integration
- Email notification system
- Status history tracking
- Multi-language support
- Magento 2.4.8-p3 compatibility
- PHP 8.4 support

================================================================================
LICENSE
================================================================================

This module is proprietary software. All rights reserved.
See LICENSE.txt for full license terms.

================================================================================
END OF README
================================================================================
