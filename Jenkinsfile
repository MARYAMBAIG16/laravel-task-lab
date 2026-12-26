pipeline {
    agent any

    environment {
        DEPLOY_DIR = '/var/www/task-manager'
    }

    options {
        disableConcurrentBuilds()
        timeout(time: 20, unit: 'MINUTES')
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }
        stage('Build') {
            steps {
                sh 'bash ci/build.sh'
            }
        }
        stage('Test') {
            steps {
                sh 'bash ci/test.sh'
            }
        }
        stage('Deploy to EC2') {
            steps {
                sh 'bash ci/deploy.sh'
            }
        }
    }

    post {
        success {
            echo 'SUCCESS: build, tests and deployment completed.'
        }
        failure {
            echo 'FAILED: check the first red stage. The steps after it did not run.'
        }
    }
}
