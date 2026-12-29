pipeline {
    agent any

    stages {
        stage('Build image') {
            steps {
                sh 'docker build -t restaurant-synonym:latest .'
            }
        }

        stage('Check PHP') {
            steps {
                sh 'docker run --rm restaurant-synonym:latest php -l /var/www/html/index.php'
                sh 'docker run --rm restaurant-synonym:latest php -l /var/www/html/config.php'
            }
        }

        stage('Deploy container') {
            steps {
                sh 'docker rm -f restaurant-synonym || true'
                sh 'docker run -d --name restaurant-synonym -p 8080:80 --add-host=host.docker.internal:host-gateway -e DB_HOST=host.docker.internal -e DB_USER=restaurant_user -e DB_PASS=restaurant123 -e DB_NAME=restaurant_db restaurant-synonym:latest'
            }
        }
    }
}
