# Kitchen Worktop Experts - Stone Mason Directory

Full-stack PHP/MySQL web application connecting homeowners with verified stone mason specialists across the UK.

🔗 **Live Site:** https://kitchenworktopexperts.co.uk

## Features

- Postcode-based geolocation search
- Contact reveal tracking system
- Real-time analytics dashboard
- Admin panel with full CRUD operations
- GDPR compliant (Privacy Policy + Terms of Service)
- SEO optimized with structured data
- Mobile responsive design

## Tech Stack

**Frontend:**
- HTML5, CSS3, JavaScript (ES6)
- SVG icons, Google Fonts (Inter)

**Backend:**
- PHP 8.3
- MySQL 8.0
- Apache 2.4

**Infrastructure:**
- AWS EC2 (Ubuntu 24.04)
- AWS RDS (MySQL)
- Let's Encrypt SSL
- Fail2ban security
- Domain via GoDaddy

## Database Schema

- `companies` - Stone mason business information
- `coverage_postcodes` - Service area mapping
- `website_clicks` - Analytics tracking

## Setup Instructions

1. Clone the repository
2. Copy `includes/db_connect.EXAMPLE.php` to `includes/db_connect.php`
3. Copy `admin/login.EXAMPLE.php` to `admin/login.php`
4. Update database credentials in `db_connect.php`
5. Update admin password in `login.php`
6. Import database schema from `schema.sql`
7. Configure Apache virtual host

## Security Features

- Fail2ban protection against brute force
- IP-restricted admin panel
- Security headers (XSS, clickjacking protection)
- SSL/TLS encryption
- Hidden PHP version
- Disabled directory browsing

## Project Status

✅ Live in production with 50+ verified companies
✅ Submitted to Google Search Console
✅ Full security hardening complete

## Author

Built and deployed independently as a portfolio project demonstrating full-stack development and AWS infrastructure skills.