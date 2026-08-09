# The Good Deed — Humanitarian Organization Website

A full-stack PHP/MySQL website built for **The Good Deed**, a volunteer-run
humanitarian organization based in Saida, Lebanon, supporting displaced
families, environmental cleanup efforts, and tutoring for children whose
education was disrupted by conflict.

🔗 **Live site:** [thegooddeed.rf.gd](https://thegooddeed.rf.gd)

🎥 **Demo video:** [Watch here](screenshots/tgd-demo.mp4)

## Features

- **Volunteer management** — sign-up forms for humanitarian aid, environmental,
  and tutoring events, with live event-deadline tracking
- **Member accounts** — signup with email verification, secure login,
  editable profiles with avatars and bios
- **Admin panel** — role-based authorization (not just "logged in," but
  verified admin), manage volunteers, feedback, blog posts, and payment
  options
- **Community blog** — Instagram-style feed with photo/caption posts, likes,
  and comments; posting is optional-caption/optional-photo (either, not
  both required)
- **Donation tracking** — records donor pledges and preferred payment
  method (Cash, OMT, Whish Money, Bank Transfer), editable by admins
- **Contact form** that emails the organization directly
- **Fully responsive**, custom design system (serif display type, pill
  buttons, scroll-reveal animation) built to match a reference NGO template

## Tech stack

- **Backend:** PHP 8, MySQL/MariaDB (prepared statements throughout)
- **Frontend:** Vanilla JS, custom CSS design system, no framework
- **Email:** PHPMailer over SMTP (most free hosts block PHP's built-in
  `mail()` function)
- **Hosting:** InfinityFree

## Security

- Bcrypt password hashing (`password_hash`/`password_verify`)
- CSRF tokens on every form and AJAX action
- Prepared statements everywhere user input touches SQL
- Real admin-role verification (not just a login check) gating the admin
  panel
- File uploads validated by actual image content (`getimagesize()`), not
  the browser-supplied MIME type or filename — prevents disguised
  executable uploads
- Session regeneration on login to prevent session fixation

## Getting started locally

```bash
git clone <this-repo>
cd thegooddeed
cp inc/config.example.php inc/config.php   # then edit with your local DB details
```

Import `database.sql` into a local MySQL/MariaDB database, point
`inc/config.php` at it, and serve the folder with PHP's built-in server or
XAMPP/WAMP/MAMP:

```bash
php -S localhost:8000
```

Full deployment notes (hosting on InfinityFree specifically, SMTP email
setup, and login requirements) are in [`DEPLOYMENT.md`](DEPLOYMENT.md).

## Screenshots

   ### Homepage
   ![Homepage](screenshots/home-page.png)

   ### About
   ![About](screenshots/about-page.png)

   ### Services
   ![Services](screenshots/services-page.png)

   ### Blog Feed
   ![Blog Feed](screenshots/blog-feed-page.png)

   ### Admin Dashboard
   ![Admin Dashboard](screenshots/admin-page.png)

   ### Mobile View
   ![Mobile View](screenshots/phone-view.png)

   <details>
  <summary>More screenshots</summary>
  
  ### Contact
  ![Contact](screenshots/contact-page.png)
  
  ### Donate
  ![Donate](screenshots/donate-page.png)
  
  ### Login
  ![Login](screenshots/login-page.png)
  
  ### Volunteer Sign-up
  ![Volunteer](screenshots/volunteer-page.png)
  
  ### Profile
  ![Profile](screenshots/profile-page.png)
  
  ### Visiting Another Profile
  ![Visit Profile](screenshots/visit-profile-page.png)
  
  </details>

## License

MIT — see [LICENSE](LICENSE).
