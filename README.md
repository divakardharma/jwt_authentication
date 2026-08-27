# REST API with JWT Authentication

## Task ID: 011

A secure REST API built using **Core PHP, MySQL, MVC Architecture and JWT Authentication**.

### Features

* User Registration & Login
* Password Hashing & Verification
* JWT Authentication
* Bearer Token Authorization
* Middleware-based Route Protection
* Patient CRUD APIs
* JSON Request Validation
* Environment Variable Configuration

### Technologies

* PHP
* MySQL
* JWT
* REST API
* Postman
* WAMP

### API Endpoints

```text
POST   /api/register
POST   /api/login

GET    /api/patients
POST   /api/patients
PUT    /api/patients/{id}
DELETE /api/patients/{id}
```

### Authentication

Protected APIs require:

```text
Authorization: Bearer <JWT_TOKEN>
```

### Architecture

```text
Request
   ↓
Router
   ↓
Middleware
   ↓
Controller
   ↓
Model
   ↓
MySQL
```

### Security

* Passwords stored using `password_hash()`
* Password verification using `password_verify()`
* JWT signature & expiry validation
* Sensitive configuration stored in `.env`

### Testing

All APIs were tested using **Postman**, including successful and failure scenarios.


# register
{
    "name": "Divakar",
    "email": "divakar@gmail.com",
    "password": "123456"
}
 


# login 
{
    "email": "user1@gmail.com",
    "password": "1234"
}



# patient add
{
    "name": "Ravi Kumar",
    "age": 35,
    "gender": "Male",
    "phone": "9876543210",
    "address": "Chennai"
}


# update
{
    "name": "Ravi Kumar Updated",
    "age": 36,
    "gender": "Male",
    "phone": "9876543210",
    "address": "Chennai"
}