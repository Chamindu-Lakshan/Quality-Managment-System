## 📄 Online Quality Management System Database User Manual

[cite_start]This manual provides steps for setting up the database connection and importing the necessary SQL file for the Online Quality Management System (OQMS)[cite: 2].

---

### Prerequisites

* [cite_start]**XAMPP:** XAMPP is used for MySQL database connections[cite: 3].
* [cite_start]**Downloaded Files:** You need the files, including the compressed file named `Group_83.rar`[cite: 111].

### ⚙️ Step 1: Start XAMPP Modules and Create Database

1.  [cite_start]**Start Modules:** Start the **Apache** and **MySQL** modules on the XAMPP Control Panel[cite: 3]. [cite_start]The control panel version shown is v3.3.0, compiled on April 6th, 2021[cite: 4, 6].
    * [cite_start]Apache typically runs on ports **80** and **443**[cite: 16].
    * [cite_start]MySQL typically runs on port **3306**[cite: 25].

2.  [cite_start]**Access phpMyAdmin:** Type `"localhost/phpmyadmin"` in your web browser and press enter[cite: 64, 81].

3.  [cite_start]**Create Database:** Create a database called **"oqms"**[cite: 72, 84].
    * [cite_start]Enter `"oqms"` in the "Create database" field[cite: 84, 87].
    * [cite_start]Click **"Create"**[cite: 89, 109].

4.  **Database Connection Details (`db_connection.php`):**
    [cite_start]The database connection file, `db_connection.php`[cite: 65], uses the following variables:
    * [cite_start]`$servername = "localhost";` [cite: 68]
    * [cite_start]`$username = "root";` [cite: 69]
    * [cite_start]`$password = "";` [cite: 70] (Empty string)
    * [cite_start]`$dbname = "oqms";` [cite: 72]
    The code uses `mysqli` for the connection and includes an error check: `if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); [cite_start]}`[cite: 73, 74, 76, 77].

---

### 💾 Step 2: Extract Files and Import SQL

1.  [cite_start]**Extract Files:** Extract the downloaded file called `Group_83.rar`[cite: 111].

2.  **Copy Folder:** Copy the **`oqms`** folder to the following location:
    [cite_start]`Local Disk(C:) → xampp → htdocs` [cite: 112]

3.  [cite_start]**Import SQL:** Import the `oqms.sql` file into the `oqms` database[cite: 113].
    * [cite_start]Click the **"Import"** button[cite: 132, 133].

4.  [cite_start]**Verify Import:** After a successful database import, you will see confirmation messages[cite: 134]. [cite_start]You should then be able to see the following tables in the database[cite: 136].

---

### 🌐 Step 3: Access the Website

1.  [cite_start]**Access URL:** Type `"localhost/oqms"` in your web browser and press enter[cite: 143].

2.  [cite_start]**Website Access:** You will now be able to access the website[cite: 145].

[cite_start]The website features include[cite: 150]:

* [cite_start]**Data Visualization:** Transform complex data into clear, actionable insights with powerful visualization tools[cite: 152, 153].
* [cite_start]**Predictive Analytics:** Forecast trends and make data-driven decisions with advanced predictive models[cite: 154, 155].
* [cite_start]**Real-time Analytics:** Monitor and analyze data in real-time to stay ahead of the curve and react quickly[cite: 156, 157].
