# Laravel Task Lab

A small Laravel application (Lab Task Manager) with a complete Jenkins CI/CD setup.

| Path | Purpose |
| --- | --- |
| `app/`, `routes/`, `resources/`, `database/` | Laravel application: create, view, edit and delete tasks |
| `tests/Feature/TaskTest.php` | Automated tests |
| `ci/` | Scripts for build, test, verification and deployment, used by all Jenkins jobs |
| `deploy/prepare-server.sh` | Prepares MySQL, the web folder and Nginx once |
| `Jenkinsfile` | Pipeline: Checkout, Build, Test, Deploy to EC2 |
