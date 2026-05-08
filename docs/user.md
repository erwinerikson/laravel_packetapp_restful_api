# User API Spec
### (in user access)

## Register User

Endpoint : POST /api/users

Request Body :

```json
{
  "username" : "name",
  "password" : "pass",
  "name" : "Name",
  "role" : "admin"      // Optional
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 201,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": {
        "username": "test",
        "name": "Name",
        "role": null
    }
}
```

Response Body (Failed) :

```json
{
    "header": {
        "statusCode": 400,
        "responseType": "application/json"
    },
    "message": "The username already registered",
    "data": null
}
```

## Login User

Endpoint : POST /api/users/login

Request Body :

```json
{
  "username" : "name",
  "password" : "pass" 
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "You have successfully logged in.",
    "data": {
        "username": "test",
        "name": "Name",
        "role": null,
        "token": "42e86de3-65b0-4a77-ac7a-935e042b8873"
    }
}
```

Response Body (Failed, 400) :

```json
{
    "header": {
        "statusCode": 400,
        "responseType": "application/json"
    },
    "message": "The username or password wrong",
    "data": null
}
```

## Get User

Endpoint : GET /api/users/current

Request Header :

- TOKEN_API_KEY : Token (Mandatory) 

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": {
        "username": "test",
        "name": "Name",
        "role": null,
        "token": "42e86de3-65b0-4a77-ac7a-935e042b8873"
    }
}
```

Response Body (Failed, 401) :

```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```

## Update User

Endpoint : PATCH /api/users/current

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Request Body : 

```json
{
  "name" : "Name Only",         // put if only want to update name
  "password" : "newPassword",   // put if only want to update password
  "role" : "admin"              // put if only want to update role
}
```

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "Success",
    "data": {
        "username": "name",
        "name": "Name Only"
        "role": "admin",
        "token": "42e86de3-65b0-4a77-ac7a-935e042b8873"
    }
}
```

Response Body (Failed, 401) :

```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```

## Logout User

Endpoint : DELETE /api/auth/logout

Request Header :

- TOKEN_API_KEY : Token (Mandatory)

Response Body (Success) :

```json
{
    "header": {
        "statusCode": 200,
        "responseType": "application/json"
    },
    "message": "You have successfully logged out.",
    "data": null
}
```
Response Body (Failed, 401) :

```json
{
    "header": {
        "statusCode": 401,
        "responseType": "application/json"
    },
    "message": "Unauthorized",
    "data": null
}
```
