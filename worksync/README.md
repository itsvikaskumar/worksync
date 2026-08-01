# WorkSync - Premium Role-Based Task Management Portal

WorkSync is a highly refined, premium task collaboration platform designed for multiple roles. It introduces customized interface elements, SVG dashboard circular loaders, alternating chat-style comment feeds, and a high-end **Midnight Emerald** glassmorphic visual theme.

---

## 🎨 Interface Enhancements (WorkSync Upgrades)
- **Midnight Emerald Theme:** Obsidian base colors (`#070913`) paired with rich emerald (`#10b981`) and teal highlight accents.
- **SVG Circular Progress Indicators:** Project cards compute completed tasks automatically and render progress using beautiful circular SVG ring dials.
- **Chat-Bubble Comment Feeds:** Task discussion comment blocks alternate dynamically: comments posted by you appear as right-aligned emerald bubbles; comments from others display as left-aligned slate cards.
- **Curved Sidebar Dock:** Modern curved sidebar layout with responsive toggle support.

---

## 🛠️ Technology Stack
- **Backend:** PHP (OOP Models & Controllers)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3 (Vanilla CSS variables), Vanilla JavaScript (no frameworks)
- **Styling Layouts:** Premium Midnight Emerald glassmorphic dark theme.

---

## 👥 Roles & Capabilities

1. **Admin:**
   - Full control over user directories (Create, Delete, Role allocation).
   - View all system projects, workspace statistics, and task lists.
2. **Manager:**
   - Start projects and manage project members.
   - Create tasks, specify priorities, set deadlines, and assign members.
3. **Team Lead:**
   - Track team workflows for projects they are assigned to.
   - Modify task scopes (status, priority, deadlines, assignees).
4. **Employee:**
   - Track work assignments and dashboard milestones.
   - Update task status (Pending, In Progress, Under Review, Completed).
   - Post comments in the task chat bubble stream.

---

## 🔑 Default Test Credentials (Indian Data)

All test users utilize high-entropy passwords (minimum 24 characters with uppercase, lowercase, numbers, and symbols) to satisfy secure browser audits.

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Rahul Sharma | `rahul.sharma@example.com` | `Rahul@Sharma#Sync2026!` |
| **Manager** | Priya Verma | `priya.verma@example.com` | `Priya@Verma#Sync2026!` |
| **Team Lead** | Amit Kumar | `amit.kumar@example.com` | `Amit@Kumar#Sync2026!` |
| **Employee** | Neha Singh | `neha.singh@example.com` | `Neha@Singh#Sync2026!` |

---

## 🚀 Setup & Launch Instructions (XAMPP)

1. **Copy Files to XAMPP:**
   Copy the `worksync` directory into your XAMPP server's `htdocs` directory (typically `C:\xampp\htdocs\`).
   Ensure the directory structure matches: `C:\xampp\htdocs\worksync\`

2. **Start Apache and MySQL:**
   Open the **XAMPP Control Panel** and click the **Start** button next to both **Apache** and **MySQL**.

3. **Database Configuration:**
   By default, the database parameters connect to MySQL at `localhost` with user `root` and no password. 
   - If your local setup differs, edit the settings in [db.php](config/db.php).

4. **Launch the Site:**
   Open your browser and navigate to:
   **`http://localhost/worksync/`**

   *Note: On your first visit, the connection helper will automatically build the `worksync_db` database, structure the tables, and seed the demo accounts listed above.*

5. **Verify Database:**
   To test your connection status manually, navigate to:
   **`http://localhost/worksync/verify_db.php`**
