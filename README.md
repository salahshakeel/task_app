## 🚀 Setup Instructions

Follow these steps to get the project running locally:

1. **Install**
   composer install

2. **Environment Setup**
   - Copy `.env.example` to `.env`
   - Set your database credentials (MySQL)
   - Generate app key: `php artisan key:generate`

3. **Database & Seeding**
   php artisan migrate --seed
   *This creates a manager account (`manager@example.com` / `password`)*

4. **Serve**
   php artisan serve
   php artisan queue:work

5. **Unit Testing**
    php artisan test

## AI Usage Note
I used AI (ChatGPT/Claude/Windsurf) to help speed up the development process. 
- **Where it helped:** Generating boilerplate for UIUX and Swagger (OpenAPI) annotations.
- **Manual review:** I manually handled the Policy logic, Ajax interactions in the Blade templates, and the custom Service classes to ensure the code stays clean and follows Laravel best practices.
- **Trade-offs:** I focused on a functional UI over a custom design, prioritizing the "logic-first" approach requested.

## Assumptions & Decisions
- **Roles:** I implemented a simple `role` column on the `users` table rather than a using Spatie Roles and Permissions to keep things lightweight.
- **Manager Access:** Only users with the `manager` role can create, view, view status activity logs, delete tasks and  checkout the notifications when task is non compliant.
- **User Access:** Users with the `user` role can update and view the tasks.
- **Ajax:** Status updates on the dashboard happen via Ajax to avoid page reloads, providing a smoother experience.
- **Notifications:** When a task is marked non-compliant, a notification is queued (mocked) to alert relevant parties.


## Next Steps (If I had 2-3 more hours)
If I had more time, I would:
1. **Real-time Updates:** Add Laravel Reverb/Pusher so managers see status changes instantly without refreshing.
2. **File Evidence:** Allow users to upload photos or documents as evidence when completing a task or reporting non-compliance.
3. **Advanced Filtering:** Add date-range filters for the dashboard.
4. **Tailwind:** I'd shift to Tailwind CSS for a more modern, premium feel.

## API Token Setup

1. Go to **Controllers\TaskController**.
2. In the `index()` function, uncomment the following line:

    // dd(auth()->user()->createToken('api-token')->plainTextToken);

3. Open the following URL in your browser:

    http://127.0.0.1:8000/tasks

4. Copy the generated token.
5. Go to:

    /api/documentation

6. Click **Authorize** and paste the token there.

Now your token will be connected and you can access the authenticated API endpoints.

## Tutorial
1. https://www.loom.com/share/ef64a4afa40c4c1992d5c0f0dca6467a
2. https://www.loom.com/share/42f16be31c8c4187abee1a154a8bd31e

