# ltw11g05

## Features

**User:**
- [x] Register a new account.
- [x] Log in and out.
- [x] Edit their profile, including their name, username, password, and email.

**Freelancers:**
- [x] List new services, providing details such as category, pricing, delivery time, and service description, along with images or videos.
- [x] Track and manage their offered services.
- [x] Respond to inquiries from clients regarding their services and provide custom offers if needed.
- [x] Mark services as completed once delivered.

**Clients:**
- [x] Browse services using filters like category, price, and rating.
- [x] Engage with freelancers to ask questions or request custom orders.
- [x] Hire freelancers and proceed to checkout (simulate payment process).
- [x] Leave ratings and reviews for completed services.

**Admins:**
- [x] Elevate a user to admin status.
- [x] Introduce new service categories and other pertinent entities.
- [x] Oversee and ensure the smooth operation of the entire system.

**Extra:**
- [x] Integration with stripe api to complement the checkout process.

## Running

### Step 1: Clone the repository
---

```bash
git clone https://github.com/FEUP-LTW-2025/ltw-project-ltw11g05
```

### Step 2: Install Dependencies with Composer
---

This project uses [Composer](https://getcomposer.org/) to manage PHP dependencies (like Stripe). The `vendor/` folder is excluded from version control (`.gitignore`), so you'll need to install the dependencies manually after cloning the repository.

#### Install Composer (if not already installed)

Follow the official guide: [https://getcomposer.org/download/](https://getcomposer.org/download/)

#### Install project dependencies

```bash
composer install
```

### Step 3: Running the Server on Port 9000
---

1. Open a terminal at the project root.
2. Run the built-in PHP server on port 9000:

```bash
php -S localhost:9000 index.php
```

- This serves files from the `/pages` directory.
- You can now access the site at:  
    http://localhost:9000

### Step 4: Stripe Setup for Local Testing
---

#### 1. Install the Stripe CLI

Follow instructions at:  
https://stripe.com/docs/stripe-cli

#### 2. Log in

```bash
stripe login
```

#### 3. Start Listening to Webhooks

Forward webhook events to your local webhook handler:

```bash
stripe listen --forward-to localhost:9000/api/stripe/webhook.php
```

#### 4. Use the Webhook Signing Secret

Stripe CLI will output a secret like:

```
✔ Ready! Your webhook signing secret is whsec_XXXX
```

Copy this and update your `/api/stripe/webhook.php` file:

```php
$endpoint_secret = 'whsec_XXXX';
```

#### Testing a Payment

1. Start your server and Stripe listener.
2. Visit a service page (e.g., `http://localhost:9000/services?id=1`).
3. Click the **Buy** button.
4. Use Stripe test card:
   - Number: `4242 4242 4242 4242`
   - Date: any future date
   - CVC: any 3 digits

## Credentials

- admin: dominic@gmail.com/123456
- user: <any_user_email>/123456 (e.g. zachary@gmail.com/123456)

## Credits

Built by:
- Francisco João Gonçalves Calado Araújo - up201806326@up.pt
- Gonçalo Francisco Araújo Moreira - up202210143@up.pt
- Tomás Fonseca Gonçalves - up202208997@up.pt

