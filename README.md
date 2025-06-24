# Alimama - README

## Team Info
**Team Name:** Ahsen  
**Lab Group Number:** P1-31
| Name | Student ID | GitHub |
|---|---|---|
| Jonathan Goh | 2301792 | [@]() |
| Cornelius Fam Kai Rui | 2301868 | [@Cornelius](https://github.com/phosphosp) |
| Tay Kai Xuan | 2301880 | [@KaiXuan](https://github.com/k-x-18) |
| Chia Wen Ming Micah | 2103312 | [@]() |
| Lim Jun Wei Fabian | 2103295 | [@]() |
| Ong Wei Qiang | 2103304 | [@]() |
| Che Jing Peng Ivan | 2103291 | [@]() |
| Joel Chan Wen Jun | 2301874 | [@]() |

## Overview
TBA

## Setup Instructions

1. **Prerequisites:**

   * Docker Desktop (Windows 11 compatible).
      * Docker Desktop for Windows: Download and install from (https://www.docker.com/products/docker-desktop).

   * WSL 2 (Windows Subsystem for Linux).
      * To install WSL 2, open a terminal and run:
      
         ```bash
         wsl --install
         ```

2. **Configuration:**

   * Clone the repository to your local machine and navigate into the root project directory:

     ```bash
     git clone https://github.com/phosphosp/ICT2216-SSD-Project.git
     cd ICT2216-SSD-Project
     ```
     
   * Create an `.env` file and fill in the necessary values. Follow the `.env.example` file.

3. **Run the Application:**

   * Launch using Docker Compose:

      ```bash
      docker-compose up --build
      ```

   * This will build the PHP container, MySQL database, and the Nginx web server.

4. **Stop the Application:**

   * To stop the containers safely:

      ```bash
      Ctrl + C
      ```

5. **Clean Up (Optional):**

   * If you want to stop and remove all containers and volumes:

      ```bash
      docker-compose down -v
      ```
   * This will permanently delete the MySQL database and any data stored in it.
   * Volumes are used to persist data between container restarts, so removing them will reset your environment to a clean state as if it's the first time running the project.

6. **Access the Website:**

   * Once running, open your browser and go to:

      ```
      http://localhost:8080
      ```

7. **Access the Database (Optional):**

   * You can use **MySQL Workbench** to inspect the database.

   * Use the following credentials (based on your `.env` file):

     * **Password:** *(from your `.env` file)*
     * **Database:** `ict2216db` (or as defined in `.env`)
     * **Host:** `db` (or as defined in `.env`)
     * **User:** `root` (or as defined in `.env`)
     * **Port:** `3308` (or as defined in `.env`)

   > 📌 Make sure Docker is running before trying to connect to the database.

8. **Run Automated Tests with Composer:**

   * You can run PHPUnit tests using a Composer script inside the PHP container.

   * Open a new terminal from the project root directory and run:

      ```bash
      docker compose exec php composer test
      ```

   > 📌 This runs the vendor/bin/phpunit command inside the PHP container. Make sure you have already run `docker-compose up --build` at least once before using this command.

9. **PHP Static Analysis with Psalm:**

   * Psalm is used to identify potential type and logic errors in PHP code.

   * You can run Psalm using a Composer script inside the PHP container.

   * Open a new terminal from the project root directory and run:

      ```bash
      docker compose exec php composer psalm
      ```

   > 📌 This runs the vendor/bin/psalm command inside the PHP container. Make sure you have already run `docker-compose up --build` at least once before using this command.

10. **JavaScript Linting with ESLint:**

      * Open a new terminal from the project root directory and run:

         ```bash
         cd website
         npx eslint . --format @microsoft/eslint-formatter-sarif --output-file reports/eslint-results.sarif
         ```

      > 📌 This saves results in reports/eslint-results.sarif. ESLint configuration is defined in eslint.config.mjs. Vendor files and Bootstrap are excluded.