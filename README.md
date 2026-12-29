# UNIX 2026 - Restaurant Synonym Finder

**Course:** UNIX Environment and Tools  
**Project:** CI/CD Automated System  
**Student:** Ali Khuffash  
**Student ID:** 12112518  
**GitHub:** alikhuffash  
**Repository:** `unix2026-restaurant-synonym`

## 1. Project idea

This project implements the required web application using the LAMP stack and the tools covered in the course.

The application asks the user to enter a word. PHP searches the MySQL `words` table and displays the synonym stored for that word.

The project also includes Git/GitHub for version control, a Bash script for uploading the project, Docker for deployment, and Jenkins for automatic build and deployment.

## 2. Project structure

```text
unix2026-restaurant-synonym/
├── app/
│   ├── config.php
│   └── index.php
├── database/
│   └── setup.sql
├── scripts/
│   └── upload_to_github.sh
├── docs/
├── Dockerfile
├── Jenkinsfile
├── PROJECT_INFO.txt
├── README.md
└── .gitignore
```

## 3. Ubuntu LAMP setup

Use an Ubuntu 24.04 LTS server with sudo access.

Update the package list and installed packages:

```bash
sudo apt update
sudo apt upgrade
sudo apt autoremove
```

Install Apache:

```bash
sudo apt install apache2
sudo systemctl start apache2
sudo systemctl enable apache2
sudo systemctl status apache2
```

Install MySQL:

```bash
sudo apt install mysql-server
sudo systemctl start mysql
sudo systemctl enable mysql
sudo systemctl status mysql
```

Install PHP and MySQL support:

```bash
sudo apt install php libapache2-mod-php php-mysql
sudo apt install php-cli
php -v
```

## 4. Create the database

From the project directory run:

```bash
sudo mysql < database/setup.sql
```

This creates:

- Database: `restaurant_db`
- Table: `words`
- User: `restaurant_user`

The table contains restaurant-related words and their synonyms.

## 5. Test the application with LAMP

For a direct Apache test, copy the application files into the Apache directory:

```bash
sudo cp app/index.php /var/www/html/index.php
sudo cp app/config.php /var/www/html/config.php
```

The direct LAMP configuration uses MySQL on the same Ubuntu server. Edit `app/config.php` if necessary and set:

```php
$db_host = '127.0.0.1';
```

Then open:

```text
http://SERVER_IP/index.php
```

## 6. Prepare MySQL for the Docker container

The Docker application container needs to reach MySQL running on the Ubuntu host.

Edit the MySQL configuration:

```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

Set:

```text
bind-address = 0.0.0.0
```

Restart MySQL:

```bash
sudo systemctl restart mysql
```

The database user in `database/setup.sql` is allowed to connect from the Docker network.

## 7. Docker deployment

Verify Docker:

```bash
docker --version
```

Build the image:

```bash
docker build -t restaurant-synonym:latest .
```

Remove an old container if it exists:

```bash
docker rm -f restaurant-synonym 2>/dev/null || true
```

Run the application:

```bash
docker run -d --name restaurant-synonym -p 8080:80 \
  --add-host=host.docker.internal:host-gateway \
  -e DB_HOST=host.docker.internal \
  -e DB_USER=restaurant_user \
  -e DB_PASS=restaurant123 \
  -e DB_NAME=restaurant_db \
  restaurant-synonym:latest
```

Check the container:

```bash
docker ps
docker logs restaurant-synonym
```

Open:

```text
http://SERVER_IP:8080
```

## 8. Git setup

Configure Git once:

```bash
git config --global user.name "Ali Khuffash"
git config --global user.email "YOUR_GITHUB_EMAIL"
```

The course material demonstrates using an SSH key with GitHub. Generate one if needed:

```bash
ssh-keygen -C "YOUR_GITHUB_EMAIL"
```

Show the public key:

```bash
cat ~/.ssh/id_ed25519.pub
```

Add the public key to GitHub and test:

```bash
ssh -T git@github.com
```

## 9. GitHub repository

Create a **public** GitHub repository named:

```text
unix2026-restaurant-synonym
```

Do not add a README when creating the empty repository because this project already contains one.

The expected SSH repository address is:

```text
git@github.com:alikhuffash/unix2026-restaurant-synonym.git
```

## 10. Automated Bash upload

The required upload script is:

```text
scripts/upload_to_github.sh
```

Make it executable:

```bash
chmod +x scripts/upload_to_github.sh
```

Run it from the project directory:

```bash
./scripts/upload_to_github.sh
```

The script initializes Git if needed, adds the project files, creates a commit, connects the local repository to GitHub, and pushes the `main` branch.

## 11. Branching and revision

For a new feature or bug fix:

```bash
git checkout -b feature-update
```

After making changes:

```bash
git add .
git commit -m "Update application"
git push -u origin feature-update
```

Create a Pull Request on GitHub and merge the change into `main`.

Then update the local main branch:

```bash
git checkout main
git pull origin main
```

## 12. Jenkins

Install Jenkins on the Ubuntu server and make sure the Jenkins agent can run Docker commands.

The project contains a `Jenkinsfile` in the root directory.

Create a Jenkins **Pipeline** job and configure it to use the GitHub repository. Select the option for Jenkins to load the `Jenkinsfile` from the repository.

The pipeline performs these steps:

1. Build the Docker image.
2. Check the PHP files.
3. Remove the previous application container.
4. Start the new application container on port 8080.

The pipeline uses the same Docker commands demonstrated in the course Docker/Jenkins material.

## 13. Automatic deployment after changes

Configure the Jenkins job to detect changes to the GitHub repository. A GitHub webhook can trigger the Jenkins Pipeline after a push.

Alternatively, Jenkins can use Poll SCM if that is the method available in the lab environment.

After a successful build, test the application at:

```text
http://SERVER_IP:8080
```

## 14. Useful Docker commands

```bash
docker image ls
docker ps
docker ps -a
docker logs restaurant-synonym
docker stop restaurant-synonym
docker start restaurant-synonym
docker rm -f restaurant-synonym
```

## 15. Updating the project

After fixing a bug or adding a feature:

```bash
git add .
git commit -m "Fix application"
git push origin main
```

Jenkins then builds a new Docker image and deploys the updated container.
