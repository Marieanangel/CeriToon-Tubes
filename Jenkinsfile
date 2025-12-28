pipeline {
    agent any

    stages {

        stage('Check Docker') {
            steps {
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

        stage('Check .env File') {
            steps {
                bat '''
                if not exist .env (
                    echo .env file NOT FOUND
                    exit 1
                ) else (
                    echo .env file FOUND
                )
                '''
            }
        }

        stage('Build Docker Image') {
            steps {
                bat '''
                "C:\\Program Files\\Docker\\Docker\\resources\\bin\\docker.exe" build ^
                -t ceritoon-app ^
                .
                '''
            }
        }

        stage('Run Container') {
            steps {
                bat '''
                "C:\\Program Files\\Docker\\Docker\\resources\\bin\\docker.exe" rm -f ceritoon-app || exit 0
                "C:\\Program Files\\Docker\\Docker\\resources\\bin\\docker.exe" run -d ^
                --name ceritoon-app ^
                --env-file .env ^
                -p 8000:8000 ^
                ceritoon-app
                '''
            }
        }

    }
}
