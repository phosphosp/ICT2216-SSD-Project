# Alimama - README

## Team Info
**Team Name:** Ahsen  
**Lab Group Number:** P1-31
| Name | Student ID | GitHub |
|---|---|---|
| Jonathan Goh | 2301792 | [@Jonathan](https://github.com/Jongohzh) |
| Cornelius Fam Kai Rui | 2301868 | [@Cornelius](https://github.com/phosphosp) |
| Tay Kai Xuan | 2301880 | [@KaiXuan](https://github.com/k-x-18) |
| Chia Wen Ming Micah | 2103312 | [@Micah](https://github.com/mycaaz) |
| Lim Jun Wei Fabian | 2103295 | [@Fabian](https://github.com/fabian-l24) |
| Ong Wei Qiang | 2103304 | [@WeiQiang](https://github.com/Arcralius) |
| Che Jing Peng Ivan | 2103291 | [@Ivan](https://github.com/slymice) |
| Joel Chan Wen Jun | 2301874 | [@Joel](https://github.com/JoelChan10) |

## Overview
Alimama is a sleek and secure PHP-based eCommerce web application designed to streamline the online shopping experience for both customers and sellers. Built with simplicity, scalability, and security in mind, Alimama offers all the essential features of a modern online store—packed into a clean and intuitive interface.

## ✨ Features

- 🛒 **Product Browsing & Search**  
  Discover items with advanced search and category filters.

- 👤 **User Registration & Login**  
  Secure account creation, login, and session management.

- 📦 **Cart & Checkout System**  
  Add products to cart, adjust quantities, and place orders easily.

- 💳 **Stripe Payment Integration**  
  Seamless and secure online payments.

- 🔐 **Security Best Practices**  
  Input validation, CSRF protection, and secure password handling.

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

7. **Populate the Website with fake users and products via Faker:**

   * Open a new terminal from the project root directory and run:

      ```bash
      docker compose exec php php populate.php
      ```

## Development & Quality Tools

1. **Access the Database:**

   * You can use **MySQL Workbench** to inspect the database.

   * Use the following credentials (based on your `.env` file):

     * **Password:** *(from your `.env` file)*
     * **Database:** `ict2216db` (or as defined in `.env`)
     * **Host:** `db` (or as defined in `.env`)
     * **User:** `root` (or as defined in `.env`)
     * **Port:** `3308` (or as defined in `.env`)

   > 📌 Make sure Docker is running before trying to connect to the database.

2. **Run Automated Tests with Composer:**

   * You can run PHPUnit tests using a Composer script inside the PHP container.

   * Open a new terminal from the project root directory and run:

      ```bash
      docker compose exec php composer test
      ```

   > 📌 This runs the vendor/bin/phpunit command inside the PHP container. Make sure you have already run `docker-compose up --build` at least once before using this command.

3. **PHP Static Analysis with Psalm:**

   * Psalm is used to identify potential type and logic errors in PHP code.

   * You can run Psalm using a Composer script inside the PHP container.

   * Open a new terminal from the project root directory and run:

      ```bash
      docker compose exec php composer psalm
      ```

   > 📌 This runs the vendor/bin/psalm command inside the PHP container. Make sure you have already run `docker-compose up --build` at least once before using this command.

4. **JavaScript Linting with ESLint:**

      * Open a new terminal from the project root directory and run:

         ```bash
         cd website
         npx eslint . --format @microsoft/eslint-formatter-sarif --output-file reports/eslint-results.sarif
         ```

      > 📌 This saves results in reports/eslint-results.sarif. ESLint configuration is defined in eslint.config.mjs. Vendor files and Bootstrap are excluded.

5. **Static Analysis using SonarQube:**
      #### Start SonarQube Server:
      * Open a new terminal from the project root directory and run:

         ```bash
         docker-compose -f sonarqube-compose.yml up
         ```
      
      * SonarQube UI will be available at http://localhost:9000

      * Default login: admin / admin (You will be prompted to change the password)

      #### SonarQube Setup:
      1. Click the “Create a local project” link, located at the bottom left of the page.
      2. Input the project key and project name (Can be anything, i.e. SSD-Alimama).
      3. Press “Use global settings”.
      4. Press “Locally”.
      5. Generate a token for your local use.

      #### Run SonarQube Scanner locally:
      * Start the SonarQube docker container, open a new terminal from the project root directory and run:

         ```bash
         cd website
         docker run --rm -v "${PWD}:/usr/src" sonarsource/sonar-scanner-cli "-Dsonar.projectKey=<your-project-key>" "-Dsonar.sources=/usr/src" "-Dsonar.host.url=http://host.docker.internal:9000/" "-Dsonar.login=<your-sonarqube-token>" "-Dsonar.exclusions=**/vendor/**,**/node_modules/**,**/assets/js/bootstrap*.js,**/assets/css/bootstrap*.css"
         ```

      *  Replace `<your-project-key>` with your actual SonarQube project key (i.e. SSD-Alimama).

      * Replace `<your-sonarqube-token>` with the token you generated from your SonarQube account.

      > 📌 This setup excludes third-party files: vendor/, node_modules/, and Bootstrap JS/CSS assets. The scan results will be available in your local SonarQube dashboard.
