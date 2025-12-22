pipeline {
    agent any
    stages {

        stage('Check Docker') {
            steps {
                bat '"C:\\Windows\\System32\\where.exe" docker'
                bat '"C:\\Program Files\\Docker\\Docker\\resources\\bin\\docker.exe" --version'
            }
        }


        stage('Checkout Source Code') {
            steps {
                git branch: 'main',
                    credentialsId: 'github-token',
                    url: 'https://github.com/DesykaWidya17/CeriToon-Cloud-Tubes.git'
            }
        }

        stage('Build Docker Image') {
            steps {
                bat '"C:\\Program Files\\Docker\\Docker\\resources\\bin\\docker.exe" build -t ceritoon-app .'
            }
        }

    }
}
