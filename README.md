# Micah Sedigo - Web Developer & UI/UX Designer Portfolio
> **ADS 133 - Web Content Management System (WCMS)**

A bespoke, high-performance portfolio template with an interactive **3-way theme switcher (Light, Dark, or System mode)**, Bento-grid overview, filterable project showcase, deep case studies, interactive local clock, and a full WCMS content management dashboard.

---

## 🌟 Key Highlights & Features

1. **3-Way Theme Switcher (Light / Dark / System)**
   - **☀️ Light Mode**: Crisp, modern editorial tech aesthetic with clean card surfaces, indigo accents, and subtle layered shadows.
   - **🌙 Dark Mode**: Deep obsidian & space slate aesthetic with neon violet/cyan gradients and frosted glassmorphism.
   - **💻 System / Auto Mode**: Automatically tracks the operating system or browser preference and reacts in real-time when the OS toggles between light and dark without requiring a page refresh.
   - **Zero-Flash Technology**: Synchronous script in `<head>` ensures theme is applied before rendering, eliminating theme flicker on page loads.

2. **Hero & Interactive Status Beacon**
   - Role description: *Web Developer & UI/UX Designer*.
   - Live availability beacon (`🟢 Available for Work`).
   - Portrait avatar frame utilizing `MicahSedigo_Photo.jpg`.
   - Quick career metric cards: **3+ Years Experience** and **5 Projects Developed**.

3. **Bento Grid Architecture**
   - **Story & Craft Card**: Coding philosophy and frontend craftsmanship.
   - **Real-Time Hub**: Live digital clock displaying local time in **Zamboanga City, Philippines (GMT+8)** that ticks dynamically every second.
   - **Development Principles**: Clean Architecture, High Performance First, Accessible & Responsive, and Secure by Design.
   - **Key Technologies**: `PHP`, `MySQL`, `JavaScript`, `HTML5 & CSS3`, `Tailwind CSS`, and `Git & GitHub`.

4. **Technical Capabilities & Tooling**
   - Categorized across **Frontend Engineering**, **Backend & Database**, and **Tools & Best Practices**.

5. **Portfolio Gallery & Case Studies**
   - 5 projects developed: **3 Web Applications** and **2 UI/UX Mobile** projects.
   - Interactive category filter tabs (*All Projects*, *Web Applications*, *UI/UX Mobile*).
   - Dedicated case study template (`project-detail.php?id=...`) providing in-depth project overviews, challenges, solutions, and key features.

6. **Work Experience & Academic Foundations**
   - **DICT Internships (2026)**:
     - Web Developer Intern (Barangay Talon-Talon, Zamboanga City)
     - UI/UX Designer Intern (Barangay Talon-Talon, Zamboanga City)
     - Quality Assurance Intern (Barangay Talon-Talon, Zamboanga City)
   - **Education**: Bachelor of Science in Computer Science, Western Mindanao State University (Normal Road, Barangay Baliwasan, Zamboanga City).
   - **Achievements**: 🏆 Champion &mdash; "Build With A.I Hackathon", Google Developer Groups Zamboanga (KCC Mall de Zamboanga, 2026).

7. **Interactive Contact & Direct Connections**
   - One-click copy email button with instant animated feedback (*"Email Copied! ✓"*).
   - Direct Email: `micahsedigo200615@gmail.com`
   - Location: `Zamboanga City, Philippines`
   - GitHub: [`https://github.com/micseed`](https://github.com/micseed)
   - LinkedIn: [`https://www.linkedin.com/in/micah-sedigo-6b2926383`](https://www.linkedin.com/in/micah-sedigo-6b2926383?utm_source=share_via&utm_content=profile&utm_medium=member_android)
   - Responsive contact form with client-side validation and PHP submission handling.

8. **Full WCMS Admin Portal**
   - Located at `/admin/` with admin login authentication (`admin` / `admin123`).
   - Project dashboard listing all projects, status indicators, and quick action controls.
   - Project creation form (`add-project.php`) and editor (`edit-project.php`).
   - Safe project deletion handler (`delete-project.php`).
   - Works immediately out of the box with built-in mock fallback data even before MySQL database setup!

---

## 🚀 Quick Start Guide

### Option 1: Using the Built-in PHP Development Server

Open your terminal or PowerShell inside this directory (`ADS133Portfolio_WCMS`):

```bash
php -S localhost:8000
```

Then visit in your web browser:
- **Public Portfolio**: [http://localhost:8000](http://localhost:8000)
- **Contact Page**: [http://localhost:8000/contact.php](http://localhost:8000/contact.php)
- **CMS Admin Portal**: [http://localhost:8000/admin/](http://localhost:8000/admin/)
  - **Username**: `admin`
  - **Password**: `admin123`

### Option 2: Using XAMPP / Apache

1. Copy or move the `ADS133Portfolio_WCMS` folder into your XAMPP `htdocs` directory (e.g. `C:\xampp\htdocs\ADS133Portfolio_WCMS`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `schema.sql` (or create a database named `portfolio_wcms` and run the script).
4. Visit `http://localhost/ADS133Portfolio_WCMS/` in your browser.

---

## 📬 RESTful API & Postman Testing Guide

The portfolio includes a full-featured RESTful API endpoint at `/api/projects.php` supporting all standard CRUD operations (**GET**, **POST**, **PUT**, **DELETE**). All operations persist to both the **MySQL database** and the persistent `data/projects.json` file.

* **Base API URL**: `http://localhost/ADS133Portfolio_WCMS/api/projects.php`
* **Response Format**: `application/json; charset=UTF-8`
* **CORS**: Fully enabled (`*`)

---

### ⚡ 1-Click Postman Collection Import (Fastest Method)

A pre-configured Postman Collection is included in the repository:
`api/ADS133_Portfolio_API.postman_collection.json`

1. Open the **Postman** desktop application (or Postman Web).
2. Click the **Import** button in the upper-left corner of Postman.
3. Drag and drop or browse to select:
   ```
   c:\xampp\htdocs\ADS133Portfolio_WCMS\api\ADS133_Portfolio_API.postman_collection.json
   ```
4. Click **Import**. All **7 pre-built requests** (GET All, GET by ID, Filter, Search, POST, PUT, DELETE) will immediately load in your Postman Collections sidebar, ready to execute with 1 click.

---

### 🧪 Step-by-Step Manual Testing in Postman

Before testing, verify that **Apache** (and optionally MySQL) is running in your **XAMPP Control Panel**.

---

#### 1. GET &mdash; Retrieve Projects

##### A. Retrieve All Projects
* **Method**: `GET`
* **URL**:
  ```
  http://localhost/ADS133Portfolio_WCMS/api/projects.php
  ```
* **Headers**:
  * `Accept`: `application/json`
* **Action**: Click **Send**
* **Expected Status**: `200 OK`
* **Sample Response**:
  ```json
  {
    "status": "success",
    "count": 5,
    "data": [
      {
        "id": 1,
        "title": "DICT SARO Management Portal",
        "category": "Web Applications",
        "category_slug": "webapp",
        "year": "2026",
        "technologies": ["PHP", "MySQL", "JavaScript", "Tailwind CSS"],
        ...
      }
    ]
  }
  ```

##### B. Retrieve Single Project by ID
* **Method**: `GET`
* **URL**:
  ```
  http://localhost/ADS133Portfolio_WCMS/api/projects.php?id=1
  ```
* **Expected Status**: `200 OK` (returns specific project object)
* **Non-existent ID Test** (`?id=999`): Returns `404 Not Found` with `{"status": "error", "message": "Project with ID '999' was not found."}`.

##### C. Filter by Category
* **Method**: `GET`
* **URL**:
  ```
  http://localhost/ADS133Portfolio_WCMS/api/projects.php?category=webapp
  ```
  *(or `?category=uiux`)*

##### D. Keyword Search
* **Method**: `GET`
* **URL**:
  ```
  http://localhost/ADS133Portfolio_WCMS/api/projects.php?search=SARO
  ```

---

#### 2. POST &mdash; Create a New Project

* **Method**: `POST`
* **URL**:
  ```
  http://localhost/ADS133Portfolio_WCMS/api/projects.php
  ```
* **Headers**:
  * `Content-Type`: `application/json`
  * `Accept`: `application/json`
* **Body**:
  1. Click the **Body** tab below the URL bar.
  2. Select the **raw** radio button.
  3. In the dropdown menu on the right, switch from *Text* to **JSON**.
  4. Paste the following JSON payload:
  ```json
  {
    "title": "Smart Campus IoT Monitor",
    "category": "Web Applications",
    "category_slug": "webapp",
    "year": "2026",
    "client": "Western Mindanao State University",
    "role": "Lead Full-Stack Developer",
    "summary": "Real-time classroom ambient temperature and occupancy monitoring dashboard.",
    "description": "Constructed an IoT sensor gateway tracking room climate and power consumption across campus computer labs.",
    "challenge": "Fragmented hardware sensors had no centralized dashboard for administrative reporting.",
    "solution": "Built a responsive RESTful telemetry hub with real-time websocket alerts.",
    "technologies": ["PHP", "MySQL", "JavaScript", "Tailwind CSS", "REST API"],
    "features": [
      "Real-time sensor telemetry streaming",
      "Historical power consumption metrics",
      "Role-based administrative alerts"
    ],
    "demo_url": "https://github.com/micseed",
    "github_url": "https://github.com/micseed",
    "is_featured": 1
  }
  ```
* **Action**: Click **Send**
* **Expected Status**: `201 Created`
* **Sample Response**:
  ```json
  {
    "status": "success",
    "message": "Project successfully created with ID 6.",
    "data": {
      "id": 6,
      "title": "Smart Campus IoT Monitor",
      "slug": "smart-campus-iot-monitor",
      "year": "2026",
      ...
    }
  }
  ```

---

#### 3. PUT &mdash; Update an Existing Project

* **Method**: `PUT`
* **URL**:
  ```
  http://localhost/ADS133Portfolio_WCMS/api/projects.php?id=6
  ```
  *(replace `6` with the ID of the project you want to update)*
* **Headers**:
  * `Content-Type`: `application/json`
  * `Accept`: `application/json`
* **Body**:
  1. Click the **Body** tab & select **raw** &rarr; **JSON**.
  2. Paste the updated JSON payload:
  ```json
  {
    "title": "Smart Campus IoT Monitor (Enterprise v2.0)",
    "summary": "Updated environmental monitoring system with automatic email alerts and backup generator tracking.",
    "technologies": ["PHP", "MySQL", "Vue.js", "Tailwind CSS", "REST API"]
  }
  ```
* **Action**: Click **Send**
* **Expected Status**: `200 OK`
* **Sample Response**:
  ```json
  {
    "status": "success",
    "message": "Project ID 6 was updated successfully.",
    "data": {
      "id": 6,
      "title": "Smart Campus IoT Monitor (Enterprise v2.0)",
      "summary": "Updated environmental monitoring system with automatic email alerts and backup generator tracking.",
      ...
    }
  }
  ```

---

#### 4. DELETE &mdash; Delete a Project

* **Method**: `DELETE`
* **URL**:
  ```
  http://localhost/ADS133Portfolio_WCMS/api/projects.php?id=6
  ```
  *(replace `6` with the ID of the project you wish to delete)*
* **Headers**:
  * `Accept`: `application/json`
* **Action**: Click **Send**
* **Expected Status**: `200 OK`
* **Sample Response**:
  ```json
  {
    "status": "success",
    "message": "Project 'Smart Campus IoT Monitor (Enterprise v2.0)' (ID: 6) was permanently deleted.",
    "deleted_id": 6
  }
  ```
* **Verification**: If you send `GET http://localhost/ADS133Portfolio_WCMS/api/projects.php?id=6` afterwards, the API will respond with `404 Not Found`:
  ```json
  {
    "status": "error",
    "message": "Project with ID '6' was not found."
  }
  ```

---

### 💻 Quick Verification via cURL (Optional CLI Testing)

You can also test directly in PowerShell or Command Prompt:

```bash
# 1. GET all projects
curl.exe -s http://localhost/ADS133Portfolio_WCMS/api/projects.php

# 2. GET single project by ID
curl.exe -s http://localhost/ADS133Portfolio_WCMS/api/projects.php?id=1

# 3. POST new project
curl.exe -s -X POST http://localhost/ADS133Portfolio_WCMS/api/projects.php -H "Content-Type: application/json" -d "{\"title\":\"CLI Test Project\",\"category\":\"Web Applications\",\"year\":\"2026\"}"

# 4. DELETE project
curl.exe -s -X DELETE http://localhost/ADS133Portfolio_WCMS/api/projects.php?id=6
```
