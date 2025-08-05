
## Laravel + React Hybrid Authentication Project

This project demonstrates a hybrid authentication system using Laravel as the backend and React as the frontend. The application supports two distinct user roles: **Admin** and **User**, with separate authentication flows and dashboards.

## Project Architecture

This project follows a **hybrid architecture**:

1.  **Stateless API (for Users):**
    *   The main application for regular users is a **React Single Page Application (SPA)**.
    *   It communicates with the Laravel backend via a stateless API (`/api/*`).
    *   Authentication is handled using **JSON Web Tokens (JWT)** managed by the `tymon/jwt-auth` package.
    *   The React app is a completely separate project, running on its own development server (e.g., Vite).

2.  **Stateful Web Application (for Admins):**
    *   The admin panel is built directly within Laravel using **Blade templates**.
    *   Authentication is handled using Laravel's default **session and cookie-based** web guard.
    *   This provides a secure and traditional server-rendered admin dashboard.

A special **"Token-to-Session" bridge** has been implemented to allow admins to log in through the React SPA and be seamlessly redirected to the stateful Blade-powered admin panel.

## Key Features

-   **Role-Based Authentication:** `Laratrust` package is used for managing roles (`admin`, `user`).
-   **Hybrid Auth Flow:** JWT for the SPA, Sessions for the admin panel.
-   **Decoupled Frontend:** React SPA for the main user interface.
-   **Server-Rendered Admin Panel:** Secure and robust admin dashboard built with Blade.
-   **Secure API:** API routes are protected with JWT authentication middleware.
-   **Token-to-Session Bridge:** A custom controller (`SessionLoginController`) allows a smooth transition from a stateless JWT login to a stateful session for admins.

## Setup and Installation

This project consists of two main parts: the **Laravel Backend** and the **React Frontend**.

### 1. Laravel Backend Setup

1.  **Clone the repository.**
2.  Navigate to the Laravel project directory.
    ```bash
    cd laravel-backend-directory
    ```
3.  **Install PHP dependencies:**
    ```bash
    composer install
    ```
4.  **Create a copy of the `.env` file:**
    ```bash
    cp .env.example .env
    ```
5.  **Configure your `.env` file:**
    *   Set up your database connection (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
    *   Add the URL for your React frontend application. This is crucial for logout redirection.
        ```env
        FRONTEND_URL=http://localhost:5173
        ```
6.  **Generate an application key:**
    ```bash
    php artisan key:generate
    ```
7.  **Generate a JWT secret key:**
    ```bash
    php artisan jwt:secret
    ```
8.  **Run database migrations and seeders:**
    This will create the necessary tables, including roles and permissions for Laratrust.
    ```bash
    php artisan migrate --seed
    ```
9.  **Serve the Laravel application:**
    ```bash
    php artisan serve
    ```
    The backend will be running on `http://127.0.0.1:8000`.

### 2. React Frontend Setup

1.  Navigate to the React project directory.
    ```bash
    cd react-frontend-directory
    ```
2.  **Install Node.js dependencies:**
    ```bash
    npm install
    ```
3.  **Configure the application URLs:**
    *   Open `src/config/appConfig.js` (or your equivalent config file).
    *   Ensure the `baseurl` and `baseurlAPI` point to your running Laravel backend.
        ```javascript
        const appConfig = {
            baseurl: "http://127.0.0.1:8000",
            baseurlAPI: "http://127.0.0.1:8000/api",
            // ... other settings
        };
        ```
4.  **Run the Vite development server:**
    ```bash
    npm run dev
    ```
    The frontend will be running on `http://localhost:5173` (or another available port).

## How Authentication Works

### For Regular Users (React SPA)

1.  Users register and log in via the React application.
2.  Upon successful login, the Laravel API returns a JWT token.
3.  The React app stores this token in `localStorage` and sends it with every subsequent API request in the `Authorization` header.
4.  Logout is handled by calling the `/api/logout` endpoint, which invalidates the JWT, and clearing the token from `localStorage`.

### For Admins (Hybrid Flow)

1.  An admin user logs in using the **same React login form**.
2.  The Laravel API returns a JWT token and an `'admin'` role.
3.  The React app detects the `'admin'` role and, instead of storing the token, redirects the browser to a special Laravel route: `/auth/session-login?token=<JWT_TOKEN>`.
4.  The `SessionLoginController` in Laravel validates the JWT, creates a standard web session for the admin user, and then redirects them to the Blade-powered admin dashboard (`/admin/dashboard`).
5.  From this point on, the admin's authentication is managed by Laravel's session cookies.
6.  Logging out from the admin panel destroys the web session and redirects the user back to the React application's home page.

## Important Notes for Developers

*   **Dual-Server Environment:** During development, you must keep **two terminals** running simultaneously: one for the Laravel server (`php artisan serve`) and one for the Vite dev server (`npm run dev`).
*   **Cache Clearing:** If you make changes to Laravel's configuration (`.env`) or route files (`routes/*.php`), always clear the cache to see the changes.
    ```bash
    php artisan optimize:clear
    ```
*   **No `@vite` in Admin Panel:** The Laravel Blade files for the admin panel **should not** contain the `@vite` Blade directive. All CSS and JS for the admin panel should be loaded using the `asset()` helper function from the `public` directory. This prevents the "Vite manifest not found" error.
*   **Asset Management:**
    *   **React App Assets:** Managed by Vite within the React project.
    *   **Admin Panel Assets:** Stored in the `laravel-backend/public/backend` directory and loaded via Blade.
