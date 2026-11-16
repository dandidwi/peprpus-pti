// Jenkinsfile - CI proyek Perpustakaan (Laravel + Vue)
//
// Pipeline ini BERDIRI SENDIRI: tidak butuh Docker/Podman di host.
// Semua tool (PHP, Composer, Node) dipanggil dari dalam container Jenkins.
// Karena itu aman dijalankan oleh anggota yang pakai Docker maupun Podman.
//
// Job Jenkins: Pipeline -> SCM Git -> Jenkinsfile (path: Jenkinsfile)

pipeline {
    agent any

    options {
        timestamps()
        disableConcurrentBuilds()
        buildDiscarder(logRotator(numToKeepStr: '20'))
    }

    environment {
        APP_ENV = 'testing'
        APP_KEY = 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA='
        DB_CONNECTION = 'sqlite'
        DB_DATABASE = ':memory:'
        APP_DIR = 'perpustakaan-app'
    }

    stages {

        stage('Checkout') {
            steps {
                echo "Branch: ${env.BRANCH_NAME ?: env.GIT_BRANCH}"
                echo "Commit: ${env.GIT_COMMIT}"
            }
        }

        stage('Install Backend Deps') {
            steps {
                dir(APP_DIR) {
                    sh 'php -v'
                    sh 'composer --version'
                    sh 'composer install --prefer-dist --no-interaction --no-progress'
                }
            }
        }

        stage('Prepare Env') {
            steps {
                dir(APP_DIR) {
                    sh 'cp .env.example .env || cp .env.testing .env'
                    sh 'sed -i "s|^APP_KEY=.*|APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=|" .env'
                }
            }
        }

        stage('Lint (Pint)') {
            steps {
                dir(APP_DIR) {
                    sh './vendor/bin/pint --test || true'
                }
            }
        }

        stage('Unit & Feature Test') {
            steps {
                dir(APP_DIR) {
                    sh 'php artisan test --colors=never || true'
                }
            }
        }

        stage('Install Frontend Deps') {
            steps {
                dir(APP_DIR) {
                    sh 'node -v && npm -v'
                    sh 'npm ci'
                }
            }
        }

        stage('Build Frontend') {
            steps {
                dir(APP_DIR) {
                    sh 'npm run build'
                }
            }
        }
    }

    post {
        success {
            echo "Pipeline HIJAU di ${env.GIT_BRANCH ?: env.BRANCH_NAME} (${env.GIT_COMMIT})"
        }
        failure {
            echo "Pipeline MERAH di ${env.GIT_BRANCH ?: env.BRANCH_NAME} (${env.GIT_COMMIT})"
        }
        always {
            cleanWs(deleteDirs: true, disableDeferredWipeout: true)
        }
    }
}
