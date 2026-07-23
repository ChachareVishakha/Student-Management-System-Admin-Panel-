# Student Management System Deployment on AWS EKS

## Project Overview

This project demonstrates the deployment of a cloud-based **Student Management System** using Docker, Kubernetes, and AWS services. The application is developed with **HTML, CSS, JavaScript** for the frontend, **PHP** for the backend, and **MySQL** as the database.

The application allows an administrator to manage student records by performing CRUD (Create, Read, Update, Delete) operations. The project showcases containerization, Kubernetes orchestration, and cloud deployment using Amazon EKS and Amazon ECR.

---

## Tech Stack

### Frontend
- HTML
- CSS
- JavaScript

### Backend
- PHP

### Database
- MySQL

### Containerization
- Docker
- Docker Compose

### Orchestration
- Kubernetes

### Cloud Services
- Amazon EKS
- Amazon ECR
- AWS EC2 (Worker Nodes)

---

## Features

- Add new student records
- View student details
- Update existing records
- Delete student records
- Store student information in MySQL database
- Containerized application using Docker
- Kubernetes-based deployment
- Cloud deployment on Amazon EKS

---

## Project Architecture

```
                  User
                    │
                    ▼
         AWS Load Balancer Service
                    │
                    ▼
              PHP Application Pod
                    │
          ClusterIP Service
                    │
                    ▼
              MySQL Database Pod

```

---

## Deployment Workflow

```
Application Source Code
          │
          ▼
Docker Image Creation
          │
          ▼
Docker Compose (Local Testing)
          │
          ▼
Push Docker Images to Amazon ECR
          │
          ▼
Create Amazon EKS Cluster
          │
          ▼
Deploy using Kubernetes YAML Files
          │
          ▼
Access Application through Load Balancer
```

---

## Local Development

The application was initially containerized using Docker.

Separate Dockerfiles were created for:

- PHP Application
- MySQL Database

Docker Compose was used to:

- Build images
- Create containers
- Configure networking
- Test the application locally

Run locally using:

```bash
docker-compose up -d
```

---

## Kubernetes Deployment

Kubernetes Deployment and Service YAML files were created for both PHP and MySQL.

### PHP Application

- Deployment
- LoadBalancer Service
- Accessible from outside the cluster

### MySQL Database

- Deployment
- ClusterIP Service
- Internal communication only

Deploy resources:

```bash
kubectl apply -f php-deployment.yaml
kubectl apply -f php-service.yaml

kubectl apply -f mysql-deployment.yaml
kubectl apply -f mysql-service.yaml
```

---

## AWS EKS Deployment

Deployment Steps:

1. Create Amazon EKS Cluster
2. Create Node Group with two Worker Nodes
3. Build Docker Images
4. Push Images to Amazon ECR
5. Update Deployment YAML with ECR Image URI
6. Deploy application using kubectl
7. Verify Pods and Services
8. Access application using LoadBalancer DNS

---

## Useful Kubernetes Commands

Check Nodes

```bash
kubectl get nodes
```

Check Pods

```bash
kubectl get pods
```

Check Services

```bash
kubectl get svc
```

Describe Pod

```bash
kubectl describe pod <pod-name>
```

View Logs

```bash
kubectl logs <pod-name>
```

---

## Docker Commands

Build Image

```bash
docker build -t student-app .
```

Run Container

```bash
docker run -d -p 80:80 student-app
```

List Running Containers

```bash
docker ps
```

---

## AWS Services Used

- Amazon EKS
- Amazon ECR
- EC2 Worker Nodes
- Elastic Load Balancer

---

## Learning Outcomes

- Containerization using Docker
- Multi-container application using Docker Compose
- Kubernetes Deployments and Services
- Service Types (LoadBalancer & ClusterIP)
- Amazon ECR Image Management
- Amazon EKS Cluster Deployment
- Pod Networking
- Load Balancing
- Kubernetes Orchestration

---

## Future Enhancements

- Implement HTTPS using AWS Certificate Manager
- Configure Horizontal Pod Autoscaler
- Use Persistent Volumes for MySQL
- Integrate Jenkins CI/CD Pipeline
- Monitor application using Prometheus and Grafana

---
